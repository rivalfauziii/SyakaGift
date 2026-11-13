<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user',
        'id_produk',
        'kuantitas',
        'subtotal',
    ];

    // Relasi: Keranjang ini milik satu User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi: Data di keranjang ini mengacu pada satu Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    /**
     * Isi keranjang satu pengguna dalam bentuk yang sama dengan data session lama:
     * [id_produk => ['nama_produk', 'harga', 'gambar', 'quantity']]
     * Dengan begitu view keranjang dan checkout tetap bisa memakai format yang sama.
     */
    public static function bacaUntukUser(int $userId): array
    {
        return static::with('produk')
            ->where('id_user', $userId)
            ->get()
            ->filter(fn ($k) => $k->produk)
            ->mapWithKeys(fn ($k) => [
                $k->id_produk => [
                    'nama_produk' => $k->produk->nama_produk,
                    'harga' => $k->produk->harga,
                    'gambar' => $k->produk->gambar,
                    'quantity' => (int) $k->kuantitas,
                ],
            ])
            ->all();
    }

    // Jumlah jenis produk di keranjang (untuk lencana di navbar)
    public static function jumlahItem(int $userId): int
    {
        return static::where('id_user', $userId)->count();
    }
}