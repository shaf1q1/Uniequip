<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\EquipmentModel;
use App\Models\NotificationModel;

class Booking extends BaseController
{
    public function history()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'student') {
            return redirect()->to('/login')->with('error', 'Please log in as a student.');
        }

        $userId       = session()->get('id');
        $bookingModel = new BookingModel();
        $fineRate     = defined('LATE_FINE_PER_DAY') ? constant('LATE_FINE_PER_DAY') : 5.00;

        $bookings = $bookingModel->getStudentBookings($userId);

        // Live overdue check for user display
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
        return view('user/booking_history', $data);
    }

    public function store()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'student') {
            return redirect()->to('/login')->with('error', 'Please log in as a student.');
        }

        $rules = [
            'equipment_id' => 'required|is_natural_no_zero',
            'quantity'     => 'required|is_natural_no_zero',
            'start_time'   => 'required',
            'end_time'     => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $equipmentModel = new EquipmentModel();
        $bookingModel   = new BookingModel();
        $notifModel     = new NotificationModel();

        $equipmentId  = (int)$this->request->getPost('equipment_id');
        $requestedQty = (int)$this->request->getPost('quantity');
        $startTime    = $this->request->getPost('start_time');
        $endTime      = $this->request->getPost('end_time');
        $userId       = session()->get('id');

        $startTimestamp = strtotime($startTime);
        $endTimestamp   = strtotime($endTime);
        $nowTimestamp   = time();

        if (!$startTimestamp || !$endTimestamp) {
            return redirect()->back()->withInput()->with('error', 'Invalid date/time format.');
        }

        if ($startTimestamp < ($nowTimestamp - 300)) {
            return redirect()->back()->withInput()->with('error', 'Start time cannot be in the past.');
        }

        if ($endTimestamp <= $startTimestamp) {
            return redirect()->back()->withInput()->with('error', 'Return time must be after the start time.');
        }

        $minLoan = defined('MIN_LOAN_SECONDS') ? constant('MIN_LOAN_SECONDS') : 3600;
        $maxLoan = defined('MAX_LOAN_SECONDS') ? constant('MAX_LOAN_SECONDS') : 1209600;

        $durationSeconds = $endTimestamp - $startTimestamp;
        if ($durationSeconds < $minLoan) {
            return redirect()->back()->withInput()->with('error', 'Minimum loan duration is 1 hour.');
        }
        if ($durationSeconds > $maxLoan) {
            return redirect()->back()->withInput()->with('error', 'Maximum loan duration cannot exceed 14 days.');
        }

        $equipment = $equipmentModel->find($equipmentId);
        if (!$equipment || strtolower($equipment['status']) === 'maintenance') {
            return redirect()->back()->withInput()->with('error', 'This equipment is not available for booking.');
        }

        // Check physical stock availability
        $availableStock = (int)($equipment['available_quantity'] ?? 0);
        if ($requestedQty > $availableStock) {
            return redirect()->back()->withInput()->with('error', "Requested quantity exceeds available stock ({$availableStock} units).");
        }

        // Schedule overlap validation
        $db = \Config\Database::connect();
        $overlapBuilder = $db->table('bookings')
            ->where('equipment_id', $equipmentId)
            ->whereIn('status', ['Pending', 'Approved', 'Borrowed'])
            ->where('start_time <', date('Y-m-d H:i:s', $endTimestamp))
            ->where('end_time >', date('Y-m-d H:i:s', $startTimestamp));

        $overlappingBookings = $overlapBuilder->get()->getResultArray();
        $totalOverlappedUnits = 0;
        foreach ($overlappingBookings as $ob) {
            $totalOverlappedUnits += (int)$ob['quantity'];
        }

        $maxCapacity = (int)$equipment['total_quantity'];
        if (($totalOverlappedUnits + $requestedQty) > $maxCapacity) {
            return redirect()->back()->withInput()->with('error', 'The equipment capacity for that time slot is full. Please choose another time.');
        }

        // Save & deduct stock atomically
        $db->transStart();

        $bookingData = [
            'user_id'      => $userId,
            'equipment_id' => $equipmentId,
            'quantity'     => $requestedQty,
            'start_time'   => date('Y-m-d H:i:s', $startTimestamp),
            'end_time'     => date('Y-m-d H:i:s', $endTimestamp),
            'status'       => 'Pending',
        ];

        $bookingModel->save($bookingData);
        $equipmentModel->deductStock($equipmentId, $requestedQty);

        // Send booking submission notification
        $notifModel->insert([
            'user_id'    => $userId,
            'title'      => 'Booking Submitted',
            'message'    => "Loan application for {$equipment['name']} ({$requestedQty} units) was submitted successfully for review.",
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to process the booking request.');
        }

        return redirect()->to('/booking/history')->with('success', 'Booking request submitted successfully! Equipment stock has been reserved.');
    }

    public function cancel($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'student') {
            return redirect()->to('/login')->with('error', 'Please log in as a student.');
        }

        $userId         = session()->get('id');
        $bookingModel   = new BookingModel();
        $equipmentModel = new EquipmentModel();

        $booking = $bookingModel->where('id', $id)
                                ->where('user_id', $userId)
                                ->first();

        if (!$booking) {
            return redirect()->to('/booking/history')->with('error', 'Record not found.');
        }

        $statusLower = strtolower(trim($booking['status'] ?? ''));
        if ($statusLower !== 'pending' && $statusLower !== 'pending review') {
            return redirect()->to('/booking/history')->with('error', 'Only Pending bookings can be cancelled.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Return the quantity to the inventory catalog and delete the record at the same time
        $equipmentModel->restoreStock((int)$booking['equipment_id'], (int)$booking['quantity']);
        $bookingModel->delete($id);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/booking/history')->with('error', 'Failed to cancel booking. Please try again.');
        }

        return redirect()->to('/booking/history')->with('success', 'Booking cancelled. Quantity has been returned to inventory.');
    }

    public function returnItem($bookingId = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in.');
        }

        $bookingModel   = new BookingModel();
        $equipmentModel = new EquipmentModel();
        $notifModel     = new NotificationModel();

        $id            = (int)($bookingId ?? $this->request->getPost('booking_id') ?? $this->request->getGet('id'));
        $role          = strtolower(session()->get('role') ?? '');
        $currentUserId = (int)session()->get('id');

        $booking = $bookingModel->find($id);

        if (!$booking) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        // 1. Semak pemilik rekod (hanya admin atau pelajar pemilik tempahan sahaja dibenarkan)
        if ($role !== 'admin' && (int)$booking['user_id'] !== $currentUserId) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // 2. Pastikan hanya status 'Borrowed' sahaja boleh dipulangkan
        if (strtolower(trim($booking['status'] ?? '')) !== 'borrowed') {
            return redirect()->back()->with('error', 'Only currently Borrowed equipment can be returned.');
        }

        $fineRate    = defined('LATE_FINE_PER_DAY') ? constant('LATE_FINE_PER_DAY') : 5.00;
        $now         = date('Y-m-d H:i:s');
        $dueTime     = new \DateTime($booking['end_time']);
        $currentTime = new \DateTime($now);

        $lateDays   = 0;
        $fineAmount = 0.00;
        $fineStatus = 'none';

        if ($currentTime > $dueTime) {
            $interval = $dueTime->diff($currentTime);
            $lateDays = (int)$interval->days;
            if ($lateDays === 0 && ($interval->h > 0 || $interval->i > 0)) {
                $lateDays = 1;
            }
            $fineAmount = $lateDays * $fineRate;
            $fineStatus = 'unpaid';
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $bookingModel->update($id, [
            'status'      => 'Returned',
            'qr_token'    => null,
            'returned_at' => $now,
            'late_days'   => $lateDays,
            'fine_amount' => $fineAmount,
            'fine_status' => $fineStatus,
            'updated_at'  => $now
        ]);

        $equipmentModel->restoreStock((int)$booking['equipment_id'], (int)$booking['quantity']);

        // 3. Rekod notifikasi pemulangan & maklumat denda (jika ada)
        $notifMessage = ($fineAmount > 0)
            ? "Your equipment for booking #{$id} has been returned {$lateDays} day(s) late. Outstanding fine: RM " . number_format($fineAmount, 2) . ". Please settle it at the counter."
            : "Your equipment for booking #{$id} has been returned on time. Thank you!";

        $notifModel->insert([
            'user_id'    => $booking['user_id'],
            'title'      => ($fineAmount > 0) ? 'Equipment Returned (Fine Applied)' : 'Equipment Returned',
            'message'    => $notifMessage,
            'is_read'    => 0,
            'created_at' => $now
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to process equipment return. Please try again.');
        }

        $redirectUrl = ($role === 'admin') ? '/admin/bookings' : '/booking/history';

        if ($fineAmount > 0) {
            return redirect()->to($redirectUrl)->with('warning', "Equipment returned {$lateDays} day(s) late. Outstanding fine: RM " . number_format($fineAmount, 2) . ".");
        }

        return redirect()->to($redirectUrl)->with('success', 'Equipment returned successfully.');
    }
}