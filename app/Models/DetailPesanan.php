<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pesanan',
        'id_produk',
        'harga_satuan',
        'kuantitas',
        'subtotal',
    ];

    // Relasi: Detail ini adalah bagian dari satu Pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    // Relasi: Detail ini merujuk pada satu Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}