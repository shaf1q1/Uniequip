<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\EquipmentModel;
use App\Models\NotificationModel;
use App\Models\UserModel;

class AdminBooking extends BaseController
{
    /**
     * Generate a short, human-friendly unique pickup code (e.g., UE-A8F92B).
     */
    private function generateUniquePickupCode(BookingModel $bookingModel): string
    {
        do {
            $code   = 'UE-' . strtoupper(bin2hex(random_bytes(3)));
            $exists = $bookingModel->where('qr_token', $code)->first();
        } while ($exists);

        return $code;
    }

    /**
     * Helper untuk hantar e-mel tanpa mengganggu aliran transaksi jika gagal.
     */
    private function sendEmailNotification(?array $student, string $subject, string $htmlMessage): void
    {
        if (!$student || empty($student['email'])) {
            return;
        }

        try {
            $emailService = \Config\Services::email();
            $emailService->clear();
            $emailService->setTo($student['email']);
            $emailService->setSubject($subject);
            $emailService->setMessage($htmlMessage);

            if (!$emailService->send()) {
                log_message('error', "Email failed ({$subject}): " . $emailService->printDebugger(['headers']));
            }
        } catch (\Throwable $e) {
            log_message('error', "Email exception ({$subject}): " . $e->getMessage());
        }
    }

    /**
     * Check and auto-cancel approved reservations that were not collected within grace hours.
     */
    private function autoMaintenanceCheck(): void
    {
        $db             = \Config\Database::connect();
        $bookingModel   = new BookingModel();
        $equipmentModel = new EquipmentModel();
        $notifModel     = new NotificationModel();

        $graceHours = defined('PICKUP_GRACE_HOURS') ? constant('PICKUP_GRACE_HOURS') : 2;
        $now        = date('Y-m-d H:i:s');

        $expiredBookings = $bookingModel->where('status', 'Approved')
                                        ->where('collected_at', null)
                                        ->where('start_time <', date('Y-m-d H:i:s', strtotime("-{$graceHours} hours")))
                                        ->findAll();

        foreach ($expiredBookings as $b) {
            $db->transStart();

            $equipmentModel->restoreStock((int)$b['equipment_id'], (int)$b['quantity']);

            $bookingModel->update($b['id'], [
                'status'     => 'Cancelled',
                'qr_token'   => null,
                'updated_at' => $now
            ]);

            $notifModel->insert([
                'user_id'    => $b['user_id'],
                'title'      => 'Booking Expired & Cancelled',
                'message'    => "Your booking #{$b['id']} has been automatically cancelled as the equipment was not collected at the counter within {$graceHours} hours of the start time.",
                'is_read'    => 0,
                'created_at' => $now
            ]);

            $db->transComplete();
        }
    }

    /**
     * Display all student booking requests for administrative review.
     */
    public function index()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $this->autoMaintenanceCheck();

        $bookingModel = new BookingModel();
        $bookings     = $bookingModel->getAdminBookings();
        $fineRate     = defined('LATE_FINE_PER_DAY') ? constant('LATE_FINE_PER_DAY') : 5.00;

        // Real-time overdue detection and fine estimation
        $now = new \DateTime();
        foreach ($bookings as &$b) {
            $b['is_overdue']       = false;
            $b['live_late_days']   = 0;
            $b['live_fine_amount'] = 0.00;

            if ($b['status'] === 'Borrowed' && !empty($b['end_time'])) {
                $endTime = new \DateTime($b['end_time']);
                if ($now > $endTime) {
                    $b['is_overdue'] = true;
                    $diff = $endTime->diff($now);
                    $days = (int)$diff->days;
                    if ($days === 0 && ($diff->h > 0 || $diff->i > 0)) {
                        $days = 1;
                    }
                    $b['live_late_days']   = $days;
                    $b['live_fine_amount'] = $days * $fineRate;
                }
            }
        }

        $data['bookings'] = $bookings;
        return view('admin/booking_index', $data);
    }

    /**
     * Update booking status (Approved, Rejected, Returned) with strict state transition guards.
     */
    public function updateStatus()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $bookingId = (int)$this->request->getPost('booking_id');
        $newStatus = trim($this->request->getPost('status'));

        $allowedStatuses = ['Approved', 'Rejected', 'Returned'];
        if (!in_array($newStatus, $allowedStatuses, true)) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        $bookingModel   = new BookingModel();
        $equipmentModel = new EquipmentModel();
        $notifModel     = new NotificationModel();
        $userModel      = new UserModel();

        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking record not found.');
        }

        $currentStatus = strtolower(trim($booking['status'] ?? ''));

        if (in_array($newStatus, ['Approved', 'Rejected'], true) && $currentStatus !== 'pending') {
            return redirect()->back()->with('error', "Cannot change status to '{$newStatus}' because this booking is already '{$booking['status']}'.");
        }

        if ($newStatus === 'Returned' && $currentStatus !== 'borrowed') {
            return redirect()->back()->with('error', 'Only active Borrowed equipment can be marked as Returned.');
        }

        $fineRate   = defined('LATE_FINE_PER_DAY') ? constant('LATE_FINE_PER_DAY') : 5.00;
        $graceHours = defined('PICKUP_GRACE_HOURS') ? constant('PICKUP_GRACE_HOURS') : 2;
        $student    = $userModel->find($booking['user_id']);
        $now        = date('Y-m-d H:i:s');

        $updateBookingData = [
            'status'     => $newStatus,
            'updated_at' => $now
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        $fineAmount   = 0.00;
        $lateDays     = 0;
        $emailSubject = '';
        $emailBody    = '';

        if ($newStatus === 'Approved') {
            $pickupCode = !empty($booking['qr_token'])
                ? $booking['qr_token']
                : $this->generateUniquePickupCode($bookingModel);

            $updateBookingData['qr_token'] = $pickupCode;

            $notifModel->insert([
                'user_id'    => $booking['user_id'],
                'title'      => 'Booking Approved',
                'message'    => "Your booking #{$booking['id']} has been approved. Pickup Code: {$pickupCode}. Show your QR code or Unique ID at the counter.",
                'is_read'    => 0,
                'created_at' => $now
            ]);

            $emailSubject = "UniEquip: Booking #{$booking['id']} Approved";
            $emailBody    = "
                <h3>Hi " . esc($student['name'] ?? 'Student') . ",</h3>
                <p>Your equipment booking request (<strong>#{$booking['id']}</strong>) has been <strong>Approved</strong>.</p>
                <p><strong>Unique Pickup ID:</strong> <span style='font-size:18px; color:#7c3aed;'>{$pickupCode}</span></p>
                <p>Please show your QR code or provide this Unique Pickup ID at the counter within {$graceHours} hours of your start time.</p>
                <br>
                <p>Thank you,<br>UniEquip UiTM System</p>
            ";
        }

        if ($newStatus === 'Rejected') {
            $updateBookingData['qr_token'] = null;
            $equipmentModel->restoreStock((int)$booking['equipment_id'], (int)$booking['quantity']);

            $notifModel->insert([
                'user_id'    => $booking['user_id'],
                'title'      => 'Booking Rejected',
                'message'    => "Booking #{$booking['id']} was rejected by the management.",
                'is_read'    => 0,
                'created_at' => $now
            ]);

            $emailSubject = "UniEquip: Booking #{$booking['id']} Rejected";
            $emailBody    = "
                <h3>Hi " . esc($student['name'] ?? 'Student') . ",</h3>
                <p>We regret to inform you that your equipment booking request (<strong>#{$booking['id']}</strong>) was <strong>Rejected</strong> by the management.</p>
                <p>Please contact the counter or submit a new booking request for another time slot.</p>
                <br>
                <p>Thank you,<br>UniEquip UiTM System</p>
            ";
        }

        if ($newStatus === 'Returned') {
            $updateBookingData['qr_token']    = null;
            $updateBookingData['returned_at'] = $now;

            $dueTime     = new \DateTime($booking['end_time']);
            $currentTime = new \DateTime($now);
            $fineStatus  = 'none';

            if ($currentTime > $dueTime) {
                $interval = $dueTime->diff($currentTime);
                $lateDays = (int)$interval->days;
                if ($lateDays === 0 && ($interval->h > 0 || $interval->i > 0)) {
                    $lateDays = 1;
                }
                $fineAmount = $lateDays * $fineRate;
                $fineStatus = 'unpaid';
            }

            $updateBookingData['late_days']   = $lateDays;
            $updateBookingData['fine_amount'] = $fineAmount;
            $updateBookingData['fine_status'] = $fineStatus;

            $equipmentModel->restoreStock((int)$booking['equipment_id'], (int)$booking['quantity']);

            $notifMsg = ($fineAmount > 0)
                ? "Your equipment for booking #{$booking['id']} has been returned {$lateDays} day(s) late. Outstanding fine: RM " . number_format($fineAmount, 2) . ". Please settle it at the counter."
                : "Your equipment for booking #{$booking['id']} has been confirmed as returned. Thank you!";

            $notifModel->insert([
                'user_id'    => $booking['user_id'],
                'title'      => ($fineAmount > 0) ? 'Equipment Returned (Fine Applied)' : 'Equipment Returned',
                'message'    => $notifMsg,
                'is_read'    => 0,
                'created_at' => $now
            ]);
        }

        $bookingModel->update($bookingId, $updateBookingData);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to update booking status. Please try again.');
        }

        // Hantar e-mel selepas transaksi DB berjaya
        if (!empty($emailSubject)) {
            $this->sendEmailNotification($student, $emailSubject, $emailBody);
        }

        return redirect()->to('/admin/bookings')->with('success', "Booking status updated to '{$newStatus}'.");
    }

    /**
     * Verify student QR code or Unique Pickup ID at counter and transition status to Borrowed.
     */
    public function verifyPickup()
    {
        if ($response = $this->requireAdmin()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access denied.']);
        }

        $token = strtoupper(trim($this->request->getPost('qr_token') ?? ''));
        if (empty($token)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please scan a valid QR code or enter the Unique Pickup ID.']);
        }

        $db           = \Config\Database::connect();
        $bookingModel = new BookingModel();
        $notifModel   = new NotificationModel();

        $db->transStart();

        $booking = $bookingModel->where('qr_token', $token)
                                ->where('status', 'Approved')
                                ->where('collected_at', null)
                                ->first();

        if (!$booking) {
            $db->transRollback();
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid code, already collected, or reservation expired/cancelled.'
            ]);
        }

        $now = date('Y-m-d H:i:s');
        $bookingModel->update($booking['id'], [
            'status'       => 'Borrowed',
            'collected_at' => $now,
            'updated_at'   => $now
        ]);

        $notifModel->insert([
            'user_id'    => $booking['user_id'],
            'title'      => 'Equipment Collected',
            'message'    => "Your equipment (Code: {$token}) has been collected. Please return it before " . date('d M Y, h:i A', strtotime($booking['end_time'])) . ".",
            'is_read'    => 0,
            'created_at' => $now
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Database error while verifying pickup.']);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => "Pickup verified ({$token}). Booking #{$booking['id']} is now marked as Borrowed."
        ]);
    }

    /**
     * Export booking logs to CSV format (CodeIgniter 4 clean response).
     */
    public function exportCsv()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $bookingModel = new BookingModel();
        $bookings     = $bookingModel->getAdminBookings();
        $filename     = 'UniEquip_Booking_Report_' . date('Ymd_His') . '.csv';

        $output = fopen('php://temp', 'r+');
        fputcsv($output, ['ID', 'Pickup Code', 'Student Name', 'Student Email', 'Equipment', 'Category', 'Quantity', 'Loan Start', 'Loan End', 'Status', 'Collected At', 'Returned At', 'Fine (RM)', 'Fine Status']);

        foreach ($bookings as $b) {
            fputcsv($output, [
                $b['id'],
                $b['qr_token'] ?? '-',
                $b['student_name'] ?? 'N/A',
                $b['student_email'] ?? 'N/A',
                $b['equipment_name'] ?? 'N/A',
                $b['equipment_category'] ?? 'N/A',
                $b['quantity'],
                $b['start_time'],
                $b['end_time'],
                $b['status'],
                $b['collected_at'] ?? '-',
                $b['returned_at'] ?? '-',
                number_format((float)($b['fine_amount'] ?? 0), 2),
                $b['fine_status'] ?? 'none'
            ]);
        }

        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->download($filename, $csvData);
    }

    /**
     * Tandakan denda lewat sebagai sudah dibayar (Paid) di kaunter.
     */
    public function markFinePaid()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $bookingId    = (int)$this->request->getPost('booking_id');
        $bookingModel = new BookingModel();
        $notifModel   = new NotificationModel();

        $booking = $bookingModel->find($bookingId);
        if (!$booking || ($booking['fine_status'] ?? 'none') !== 'unpaid') {
            return redirect()->back()->with('error', 'No unpaid fine found for this record.');
        }

        $now = date('Y-m-d H:i:s');
        $bookingModel->update($bookingId, [
            'fine_status' => 'paid',
            'updated_at'  => $now
        ]);

        $notifModel->insert([
            'user_id'    => $booking['user_id'],
            'title'      => 'Fine Payment Confirmed',
            'message'    => "Your late fine of RM " . number_format((float)$booking['fine_amount'], 2) . " for booking #{$bookingId} has been marked as paid.",
            'is_read'    => 0,
            'created_at' => $now
        ]);

        return redirect()->to('/admin/bookings')->with('success', "Fine for booking #{$bookingId} marked as Paid.");
    }
}