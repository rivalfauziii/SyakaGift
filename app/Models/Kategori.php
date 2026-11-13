<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Menonaktifkan timestamps karena di tabel kategoris tidak kita buat
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
    ];

    // Relasi: Satu Kategori memiliki banyak Produk
    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}