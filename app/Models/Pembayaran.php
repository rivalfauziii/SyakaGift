<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pesanan',
        'id_invoice_xendit',
        'url_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
        'waktu_dibayar',
    ];

    protected function casts(): array
    {
        return [
            'waktu_dibayar' => 'datetime',
        ];
    }

    // Relasi: Pembayaran ini untuk satu Pesanan (1-to-1)
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}