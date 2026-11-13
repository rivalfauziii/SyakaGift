<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // Menampilkan daftar pesanan masuk
    public function index(Request $request)
    {
        $query = Pesanan::with(['user', 'alamat'])->latest();

        // Filter berdasarkan status pesanan
        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        // Filter berdasarkan jam/sesi pengiriman
        if ($request->filled('waktu')) {
            $query->where('waktu_pengiriman', $request->waktu);
        }

        // Filter berdasarkan pencarian nomor pesanan
        if ($request->filled('search')) {
            $query->where('nomor_pesanan', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal_pengiriman', $request->tanggal);
        }

        $pesanans = $query->get();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function cekPesananBaru()
    {
        $jumlahMenunggu = \App\Models\Pesanan::where('status_pesanan', 'Menunggu')->count();

        // Wajib mengembalikan response json
        return response()->json(['count' => $jumlahMenunggu]);
    }

    // Mengubah status pesanan (misal: Diproses, Dikirim, Selesai)
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        // Cek jika admin mencoba mengubah ke status 'Dikirim' atau 'Selesai'
        if (in_array($request->status_pesanan, ['Dikirim', 'Selesai'])) {

            // Ambil tanggal hari ini (tanpa jam)
            $hariIni = \Carbon\Carbon::today()->format('Y-m-d');

            // Jika hari ini masih lebih kecil (sebelum) dari tanggal pengiriman
            if ($hariIni < $pesanan->tanggal_pengiriman) {
                return back()->with('error', 'Status ditolak! Pesanan tidak bisa ditandai Dikirim/Selesai sebelum jadwal tanggal pengirimannya tiba.');
            }
        }

        // Jika aman (atau statusnya selain Dikirim/Selesai), lanjutkan update
        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
            'nama_kurir' => $request->nama_kurir,
            'no_telepon_kurir' => $request->no_telepon_kurir,
        ]);

        return back()->with('success', 'Status dan informasi pesanan berhasil diperbarui!');
    }

    // Menampilkan detail pesanan
    public function show(Pesanan $pesanan)
    {
        // Memuat relasi user, alamat, dan produk di dalam detail pesanan
        $pesanan->load(['user', 'alamat', 'details.produk']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function cetakResi($id)
    {
        $pesanan = Pesanan::with(['user', 'alamat', 'details.produk'])->findOrFail($id);
        return view('admin.pesanan.cetak', compact('pesanan'));
    }

    // 1. Menampilkan halaman input nama kurir di HP
    public function formScanKurir($nomor_pesanan)
    {
        $pesanan = \App\Models\Pesanan::where('nomor_pesanan', $nomor_pesanan)->firstOrFail();
        $statusSaatIni = strtolower($pesanan->status_pesanan);

        if ($statusSaatIni == 'dibatalkan') {
            $pesan = "Gagal. Pesanan ini telah DIBATALKAN dan tidak dapat dikirim.";
            $warna = "red";
            return view('admin.pesanan.scan-sukses', compact('pesanan', 'pesan', 'warna'));
        }

        // Tampilkan halaman form input untuk kurir
        return view('admin.pesanan.scan-form', compact('pesanan'));
    }

    // 2. Memproses data dari form HP kurir
    public function prosesScanKurir(Request $request, $nomor_pesanan)
    {
        $request->validate([
            'nama_kurir' => 'required|string|max:255',
            'no_telepon_kurir' => 'required|string|max:20',
        ]);

        $pesanan = \App\Models\Pesanan::where('nomor_pesanan', $nomor_pesanan)->firstOrFail();

        // Update status menjadi Dikirim beserta nama & no HP kurir
        $pesanan->update([
            'status_pesanan' => 'Dikirim',
            'nama_kurir' => $request->nama_kurir,
            'no_telepon_kurir' => $request->no_telepon_kurir,
        ]);

        $pesan = "Berhasil! Pesanan {$nomor_pesanan} telah dicatat dikirim oleh " . $request->nama_kurir . ".";
        $warna = "green";

        return view('admin.pesanan.scan-sukses', compact('pesanan', 'pesan', 'warna'));
    }
}