<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipmentModel extends Model
{
    protected $table            = 'equipments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'name',
        'category', // Contoh: 'Lab Equipment', 'Sports Equipment'
        'total_quantity',
        'available_quantity',
        'status',
        'image',
    ];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Tolak baki stok semasa pelajar buat tempahan (Lab / Sukan)
     */
    public function deductStock(int $id, int $qty): bool
    {
        $equipment = $this->find($id);
        if (!$equipment || strtolower($equipment['status']) !== 'available' || (int) $equipment['available_quantity'] < $qty) {
            return false;
        }

        $newQty    = (int) $equipment['available_quantity'] - $qty;
        
        // Jika stok baki jatuh ke 0, tukar jadi 'fully reserved'
        $newStatus = ($newQty === 0) ? 'fully reserved' : 'available';

        return $this->update($id, [
            'available_quantity' => $newQty,
            'status'             => $newStatus,
        ]);
    }

    public function restoreStock(int $id, int $qty): bool
    {
        $equipment = $this->find($id);
        if (!$equipment) {
            return false;
        }

        $newQty = min((int) $equipment['total_quantity'], (int) $equipment['available_quantity'] + $qty);

        // Jika sebelum ni 'fully reserved' dan sekarang dah ada stok balik (> 0), tukar ke 'available'
        $newStatus = (strtolower($equipment['status']) === 'fully reserved' && $newQty > 0)
            ? 'available'
            : $equipment['status'];

        return $this->update($id, [
            'available_quantity' => $newQty,
            'status'             => $newStatus,
        ]);
    }
}