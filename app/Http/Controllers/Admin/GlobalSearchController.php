<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\Kategori;
use App\Models\User;

class GlobalSearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        // Jika kolom pencarian kosong, kembalikan ke halaman sebelumnya
        if (!$keyword) {
            return redirect()->back();
        }

        // 1. Cari di Produk (berdasarkan nama produk)
        $produks = Produk::where('nama_produk', 'like', '%' . $keyword . '%')->get();

        // 2. Cari di Pesanan (berdasarkan nomor pesanan atau nama penerima)
        $pesanans = Pesanan::where('nomor_pesanan', 'like', '%' . $keyword . '%')
            ->orWhereHas('alamat', function ($q) use ($keyword) {
                $q->where('nama_penerima', 'like', '%' . $keyword . '%');
            })->get();

        // 3. Cari di Kategori (berdasarkan nama kategori)
        $kategoris = Kategori::where('nama_kategori', 'like', '%' . $keyword . '%')->get();

        // 4. Cari di Pelanggan / User (berdasarkan nama atau email)
        $pelanggans = User::where(function ($query) use ($keyword) {
            $query->where('nama', 'like', '%' . $keyword . '%')
                ->orWhere('email', 'like', '%' . $keyword . '%');
        })->get();

        return view('admin.search-results', compact('keyword', 'produks', 'pesanans', 'kategoris', 'pelanggans'));
    }
}
