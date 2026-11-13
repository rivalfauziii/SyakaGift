<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

protected $fillable = [
        'nomor_pesanan',
        'id_user',
        'id_alamat',
        'tanggal_pengiriman',
        'waktu_pengiriman',
        'subtotal_produk',
        'ongkos_kirim',
        'total_harga_akhir',
        'status_pesanan',
        'invoice_url',
        'nama_kurir',
        'no_telepon_kurir',
        'pesan_kartu',
        'nama_pengirim',
    ];

    // Relasi: Pesanan dibuat oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi: Pesanan dikirim ke satu Alamat
    public function alamat()
    {
        return $this->belongsTo(Alamat::class, 'id_alamat');
    }

    // Relasi: Satu Pesanan memiliki banyak Detail Pesanan (Composition)
    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    // Relasi ke Detail Pesanan (Produk yang dibeli)
    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    // Relasi: Satu Pesanan memiliki tepat satu Pembayaran (1-to-1)
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan');
    }
}