<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukGambar extends Model
{
    use HasFactory;

    // Beritahu Laravel nama tabel yang benar sesuai database Anda
    protected $table = 'produk_gambars';

    protected $fillable = [
        'id_produk',
        'nama_file_gambar',
        'sort_order',
    ];

    // Relasi: Gambar ini milik satu Produk tertentu
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id');
    }
}