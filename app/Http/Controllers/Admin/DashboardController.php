<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung data dinamis dari database secara real-time
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();

        // Total Pesanan masuk
        $totalPesanan = Pesanan::count();

        // Total Pendapatan (Menghitung total harga dari pesanan yang sukses/selesai, atau semua pesanan jika ingin diakumulasikan)
        // Anda bisa ubah kondisi where-nya sesuai kebutuhan (misal: 'Selesai' atau abaikan where jika ingin semua status)
        $totalPendapatan = Pesanan::sum('total_harga_akhir');

        // Total Pelanggan (Pengguna selain admin, misal role_id != 1 atau sesuaikan dengan sistem role Anda)
        $totalPelanggan = User::count();

        // Mengambil daftar pesanan terbaru untuk ditampilkan di tabel dashboard
        $pesananTerbaru = Pesanan::with(['user', 'details.produk'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalPendapatan',
            'totalPesanan',
            'totalPelanggan',
            'pesananTerbaru'
        ));
    }
}