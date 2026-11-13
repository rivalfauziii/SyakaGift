<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Pesanan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal otomatis untuk membatalkan pesanan yang belum dibayar selama > 24 jam
Schedule::call(function () {
    $expiredPesanans = Pesanan::where('status_pesanan', 'Menunggu')
        ->where('created_at', '<', now()->subHours(24))
        ->get();

    foreach ($expiredPesanans as $pesanan) {
        // 1. Ubah status menjadi Dibatalkan
        $pesanan->update(['status_pesanan' => 'Dibatalkan']);

        // 2. Kembalikan stok produk
        foreach ($pesanan->details as $detail) {
            $produk = \App\Models\Produk::find($detail->id_produk); // Sesuaikan foreign key produk di detail pesanan Anda
            if ($produk) {
                $produk->stok += $detail->kuantitas;
                $produk->save();
            }
        }
    }
})->hourly(); // Berjalan setiap 1 jam sekali