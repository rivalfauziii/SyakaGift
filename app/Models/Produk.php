<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    // Pastikan SEMUA nama di bawah ini sama persis dengan kolom di database Anda
    protected $fillable = [
        'id_kategori', // Diubah menjadi id_kategori
        'nama_produk',
        'slug',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
    ];

    public function kategori(): BelongsTo
    {
        // Tambahkan 'id_kategori' agar Laravel tahu kunci relasinya
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // Relasi One-to-Many ke Galeri Gambar
    public function produkGambars()
    {
        // Sesuaikan dengan foreign key milik Anda yaitu 'id_produk'
        return $this->hasMany(ProdukGambar::class, 'id_produk', 'id');
    }
}