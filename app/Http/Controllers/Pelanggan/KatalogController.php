<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class KatalogController extends Controller
{
    // Halaman Beranda
    public function index(Request $request)
    {
        $kategoris = Kategori::all();

        $produks = Produk::when($request->kategori, function ($query, $kategori) {
            return $query->where('id_kategori', $kategori);
        })
            ->when($request->search, function ($query, $search) {
                return $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->get();

        return view('pelanggan.shop.index', compact('produks', 'kategoris'));
    }

    // Halaman Katalog Terpisah
    public function katalog(Request $request)
    {
        $kategoris = Kategori::all();

        $produks = Produk::when($request->kategori, function ($query, $kategori) {
            return $query->where('id_kategori', $kategori);
        })
            ->when($request->search, function ($query, $search) {
                return $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->get();

        return view('pelanggan.shop.katalog', compact('produks', 'kategoris'));
    }

    // TAMBAHKAN METHOD SHOW INI UNTUK DETAIL PRODUK
    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        // Sesuaikan dengan letak view detail produk Anda (misal: pelanggan.shop.show)
        return view('pelanggan.shop.show', compact('produk'));
    }
}
