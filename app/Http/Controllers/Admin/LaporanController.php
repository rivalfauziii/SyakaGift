<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Produk;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenisLaporan = $request->input('jenis', 'penjualan'); // Default laporan penjualan
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $data = [];

        if ($jenisLaporan === 'penjualan') {
            $query = Pesanan::with(['user', 'details.produk'])
                ->where('status_pesanan', 'Selesai'); // Hanya ambil pesanan yang sukses/selesai

            if ($tanggalMulai && $tanggalSelesai) {
                $query->whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
            }

            $data = $query->latest()->get();
        } else {
            // Laporan Stok Produk
            $query = Produk::with('kategori');

            // Jika ingin memfilter berdasarkan tanggal input produk (opsional)
            if ($tanggalMulai && $tanggalSelesai) {
                $query->whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
            }

            $data = $query->latest()->get();
        }

        return view('admin.laporan.index', compact('data', 'jenisLaporan', 'tanggalMulai', 'tanggalSelesai'));
    }

    public function exportPdf(Request $request)
    {
        $jenisLaporan = $request->input('jenis', 'penjualan');
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        $data = [];

        if ($jenisLaporan === 'penjualan') {
            $query = Pesanan::with(['user', 'details.produk'])
                ->where('status_pesanan', 'Selesai');

            if ($tanggalMulai && $tanggalSelesai) {
                $query->whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
            }

            $data = $query->latest()->get();
        } else {
            $query = Produk::with('kategori');

            if ($tanggalMulai && $tanggalSelesai) {
                $query->whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
            }

            $data = $query->latest()->get();
        }

        return view('admin.laporan.pdf', compact('data', 'jenisLaporan', 'tanggalMulai', 'tanggalSelesai'));
    }
}