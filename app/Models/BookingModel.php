<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields    = [
        'user_id',
        'equipment_id',
        'quantity',
        'start_time',
        'end_time',
        'status',
        'qr_token',
        'collected_at',
        'returned_at',
        'late_days',
        'fine_amount',
        'fine_status',
        'created_at',
        'updated_at',
    ];

    /**
     * Dapatkan senarai tempahan untuk Pelajar (Singkirkan rekod 'Cancelled')
     */
    public function getStudentBookings(int $userId): array
    {
        return $this->select('bookings.*, equipments.name AS equipment_name, equipments.category AS equipment_category, equipments.image AS equipment_image')
            ->join('equipments', 'equipments.id = bookings.equipment_id')
            ->where('bookings.user_id', $userId)
            ->where('bookings.status !=', 'Cancelled')
            ->orderBy('bookings.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Dapatkan senarai tempahan untuk Admin (Singkirkan rekod 'Cancelled')
     */
    public function getAdminBookings(?string $status = null): array
    {
        $builder = $this->select('bookings.*, users.name AS student_name, users.email AS student_email, users.phone AS student_phone, users.ic_number AS student_ic, equipments.name AS equipment_name, equipments.category AS equipment_category')
            ->join('users', 'users.id = bookings.user_id')
            ->join('equipments', 'equipments.id = bookings.equipment_id')
            ->where('bookings.status !=', 'Cancelled');

        if (!empty($status)) {
            $builder->where('bookings.status', $status);
        }

        return $builder->orderBy('bookings.created_at', 'DESC')->findAll();
    }

    /**
     * Cari tempahan sah berdasarkan qr_token untuk pengesahan pengambilan di kaunter
     */
    public function getBookingByQrToken(string $token): ?array
    {
        return $this->select('bookings.*, users.name AS student_name, users.phone AS student_phone, equipments.name AS equipment_name')
            ->join('users', 'users.id = bookings.user_id')
            ->join('equipments', 'equipments.id = bookings.equipment_id')
            ->where('bookings.qr_token', $token)
            ->where('bookings.status', 'Approved')
            ->where('bookings.collected_at', null)
            ->first();
    }
}