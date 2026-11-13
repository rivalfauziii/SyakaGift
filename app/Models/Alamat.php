<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'label_alamat',
        'nama_penerima',
        'no_telepon_penerima',
        'provinsi',
        'kota_kabupaten',
        'kecamatan',
        'detail_alamat',
        'catatan_patokan',
        'is_utama',
    ];

    // Relasi: Alamat ini milik satu User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi: Satu Alamat bisa digunakan untuk banyak Pesanan
    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_alamat');
    }
}