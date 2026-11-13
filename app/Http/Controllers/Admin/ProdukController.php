<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\ProdukGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // 1. READ: Menampilkan daftar produk
    public function index(Request $request)
    {
        $query = Produk::with('kategori')->latest();

        // 1. Filter berdasarkan Kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // 2. Filter berdasarkan Stok Menipis (kurang dari 3)
        if ($request->filled('filter_stok') && $request->filter_stok == 'menipis') {
            $query->where('stok', '<', 3);
        }

        // 3. Filter berdasarkan Pencarian Nama Produk
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        $produks = $query->get();
        $kategoris = Kategori::all(); // Mengambil data untuk pilihan dropdown kategori

        return view('admin.produk.index', compact('produks', 'kategoris'));
    }

    // 2. CREATE: Menampilkan form tambah
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produk.create', compact('kategoris'));
    }

    // 3. STORE: Menyimpan data baru & Upload Gambar (Termasuk Galeri)
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'galeri' => 'nullable|array',
            'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Proses upload gambar utama
        $gambarPath = $request->file('gambar')->store('produk', 'public');

        // Simpan data ke tabel produks
        $produk = Produk::create([
            'id_kategori' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug($request->nama_produk),
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,
        ]);

        // PROSES UPLOAD GALERI (DIPERBAIKI)
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                $pathGaleri = $file->store('galeri', 'public');

                ProdukGambar::create([
                    'id_produk' => $produk->id,           // Sesuai DB Anda
                    'nama_file_gambar' => $pathGaleri,           // Sesuai DB Anda
                ]);
            }
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk dan galeri berhasil ditambahkan!');
    }

    // 4. EDIT: Menampilkan form ubah data
    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();
        $produk->load('produkGambars');
        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    // 5. UPDATE: Menyimpan perubahan data & Ganti Gambar (opsional)
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'galeri' => 'nullable|array',
            'galeri.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'id_kategori' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug($request->nama_produk),
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        // JIKA ADMIN MENAMBAHKAN FOTO GALERI BARU SAAT UPDATE (DIPERBAIKI)
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                $pathGaleri = $file->store('galeri', 'public');
                ProdukGambar::create([
                    'id_produk' => $produk->id,           // Sesuai DB Anda
                    'nama_file_gambar' => $pathGaleri,           // Sesuai DB Anda
                ]);
            }
        }

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    // Hapus foto galeri satuan secara AJAX / Redirect kembali
    public function destroyGaleri($id)
    {
        $galeri = ProdukGambar::findOrFail($id);

        // Hapus file fisik dari storage
        if ($galeri->nama_file_gambar && Storage::disk('public')->exists($galeri->nama_file_gambar)) {
            Storage::disk('public')->delete($galeri->nama_file_gambar);
        }

        // Hapus data dari database
        $galeri->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus!');
    }

    // 6. DESTROY: Menghapus data & Menghapus file gambar
    public function destroy(Produk $produk)
    {
        // 1. Hapus file gambar utama dari storage
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        // 2. Hapus fisik gambar-gambar dari galeri di storage (DIPERBAIKI)
        $galeris = ProdukGambar::where('id_produk', $produk->id)->get();
        foreach ($galeris as $galeri) {
            if (Storage::disk('public')->exists($galeri->nama_file_gambar)) {
                Storage::disk('public')->delete($galeri->nama_file_gambar);
            }
        }

        // 3. Hapus data galeri dari tabel produk_gambars (DIPERBAIKI)
        ProdukGambar::where('id_produk', $produk->id)->delete();

        // 4. Hapus data produk
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk dan seluruh gambarnya berhasil dihapus!');
    }
}