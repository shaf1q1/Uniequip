<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\EquipmentModel;
use App\Models\NotificationModel;

class AdminBooking extends BaseController
{
    /**
     * Generate a short, human-friendly unique pickup code (e.g., UE-A8F92B).
     */
    private function generateUniquePickupCode(BookingModel $bookingModel): string
    {
        do {
            $code = 'UE-' . strtoupper(bin2hex(random_bytes(3)));
            $exists = $bookingModel->where('qr_token', $code)->first();
        } while ($exists);

        return $code;
    }

    /**
     * Check and auto-cancel approved reservations that were not collected within 2 hours of start_time.
     */
    private function autoMaintenanceCheck()
    {
        $db = \Config\Database::connect();
        $bookingModel   = new BookingModel();
        $equipmentModel = new EquipmentModel();
        $notifModel     = new NotificationModel();

        $now = date('Y-m-d H:i:s');

        $expiredBookings = $bookingModel->where('status', 'Approved')
                                       ->where('collected_at', null)
                                       ->where('start_time <', date('Y-m-d H:i:s', strtotime('-2 hours')))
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
                'message'    => "Your booking #{$b['id']} has been automatically cancelled as the equipment was not collected at the counter within the specified time frame.",             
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
        $bookings = $bookingModel->getAdminBookings();

        // Real-time overdue detection and fine estimation
        $now = new \DateTime();
        foreach ($bookings as &$b) {
            $b['is_overdue'] = false;
            $b['live_late_days'] = 0;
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
                    $b['live_late_days'] = $days;
                    $b['live_fine_amount'] = $days * 5.00;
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
        if (!in_array($newStatus, $allowedStatuses)) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        $bookingModel   = new BookingModel();
        $equipmentModel = new EquipmentModel();
        $notifModel     = new NotificationModel();

        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking record not found.');
        }

        $currentStatus = strtolower(trim($booking['status'] ?? ''));

        if (in_array($newStatus, ['Approved', 'Rejected']) && $currentStatus !== 'pending') {
            return redirect()->back()->with('error', "Cannot change status to '{$newStatus}' because this booking is already '{$booking['status']}'.");
        }

        if ($newStatus === 'Returned' && $currentStatus !== 'borrowed') {
            return redirect()->back()->with('error', 'Only active Borrowed equipment can be marked as Returned.');
        }

        $now = date('Y-m-d H:i:s');
        $updateBookingData = [
            'status'     => $newStatus,
            'updated_at' => $now
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        $fineAmount = 0.00;
        $lateDays   = 0;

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
                $fineAmount = $lateDays * 5.00;
                $fineStatus = 'unpaid';
            }

            $updateBookingData['late_days']   = $lateDays;
            $updateBookingData['fine_amount'] = $fineAmount;
            $updateBookingData['fine_status'] = $fineStatus;

            $equipmentModel->restoreStock((int)$booking['equipment_id'], (int)$booking['quantity']);

            $notifModel->insert([
                'user_id'    => $booking['user_id'],
                'title'      => 'Equipment Returned',
                'message'    => "Your equipment for booking #{$booking['id']} has been confirmed as returned. Thank you!",
                'is_read'    => 0,
                'created_at' => $now
            ]);
        }

        $bookingModel->update($bookingId, $updateBookingData);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to update booking status. Please try again.');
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

        $bookingModel = new BookingModel();
        $notifModel   = new NotificationModel();

        $booking = $bookingModel->where('qr_token', $token)
                               ->where('status', 'Approved')
                               ->where('collected_at', null)
                               ->first();

        if (!$booking) {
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

        return $this->response->setJSON([
            'status'  => 'success', 
            'message' => "Pickup verified ({$token}). Booking #{$booking['id']} is now marked as Borrowed."
        ]);
    }

    /**
     * Export booking logs to CSV format.
     */
    public function exportCsv()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $bookingModel = new BookingModel();
        $bookings = $bookingModel->getAdminBookings();

        $filename = 'UniEquip_Booking_Report_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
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

        fclose($output);
        exit;
    }
    /**
     * Tandakan denda lewat sebagai sudah dibayar (Paid) di kaunter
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