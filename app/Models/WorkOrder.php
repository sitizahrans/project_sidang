<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'nama_user',
        'nama_teknisi',
        'nama_customer',
        'tanggal',
        'status',
        'kendala',
        'tindakan',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'nama_user', 'nama_user');
    }

    // Relasi ke Teknisi
    public function teknisi()
    {
        return $this->belongsTo(Teknisi::class, 'nama_teknisi', 'nama_teknisi');
    }

    // Relasi ke Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'nama_customer', 'nama_customer');
    }
}
