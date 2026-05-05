<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Relasi ke WorkOrder
    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'nama_customer', 'nama_customer');
    }

    protected $fillable = [
        'nama_customer',
        'kendala',
        'status',
        'alamat',
        'no_telp',
    ];
}
