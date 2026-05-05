<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teknisi extends Model
{
    // Relasi ke WorkOrder
    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'nama_teknisi', 'nama_teknisi');
    }

    protected $fillable = [
        'nama_teknisi',
        'no_telp',
    ];
}
