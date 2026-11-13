<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller implements HasMiddleware
{
    // Keranjang terikat ke akun, jadi semua aksi mewajibkan login
    public static function middleware(): array
    {
        return ['auth'];
    }

    public function addToCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
            'action' => 'nullable|in:buy_now',
        ]);

        $produk = Produk::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);

        if ($produk->stok < 1) {
            return redirect()->back()->with('error', $produk->nama_produk . ' sedang habis.');
        }

        // "Beli Sekarang": barang ini dibeli langsung tanpa menyentuh isi keranjang tersimpan
        if ($request->input('action') === 'buy_now') {
            $quantity = min($quantity, $produk->stok);

            session()->put('checkout_langsung', [
                $produk->id => $this->itemKeranjang($produk, $quantity),
            ]);

            return redirect()->route('shop.checkout');
        }

        // "Tambah ke Keranjang": simpan ke database
        session()->forget('checkout_langsung');

        $item = Keranjang::firstOrNew([
            'id_user' => Auth::id(),
            'id_produk' => $produk->id,
        ]);

        $total = ($item->exists ? (int) $item->kuantitas : 0) + $quantity;
        $pesan = $produk->nama_produk . ' berhasil ditambahkan ke keranjang!';

        if ($total > $produk->stok) {
            $total = $produk->stok;
            $pesan = 'Jumlah disesuaikan dengan stok yang tersedia (' . $produk->stok . ').';
        }

        $item->kuantitas = $total;
        $item->subtotal = $produk->harga * $total;
        $item->save();

        return redirect()->back()->with('success', $pesan);
    }

    // Halaman keranjang: sinkronkan harga dan stok dengan data produk terbaru
    public function cart()
    {
        session()->forget('checkout_langsung');

        $catatan = [];
        $items = Keranjang::with('produk')->where('id_user', Auth::id())->get();

        foreach ($items as $item) {
            $produk = $item->produk;

            if (!$produk || $produk->stok < 1) {
                $catatan[] = ($produk->nama_produk ?? 'Sebuah produk') . ' dihapus dari keranjang karena tidak tersedia.';
                $item->delete();
                continue;
            }

            if ($item->kuantitas > $produk->stok) {
                $catatan[] = 'Jumlah ' . $produk->nama_produk . ' disesuaikan dengan stok (' . $produk->stok . ').';
                $item->kuantitas = $produk->stok;
            }

            $item->subtotal = $produk->harga * $item->kuantitas;

            if ($item->isDirty()) {
                $item->save();
            }
        }

        $cart = Keranjang::bacaUntukUser(Auth::id());

        $view = view('pelanggan.shop.cart', compact('cart'));
        if (!empty($catatan)) {
            $view->with('warning', implode(' ', $catatan));
        }

        return $view;
    }

    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $item = Keranjang::where('id_user', Auth::id())->where('id_produk', $id)->first();
        if (!$item) {
            return redirect()->back()->with('error', 'Produk tidak ada di keranjang.');
        }

        $produk = Produk::find($id);
        if (!$produk || $produk->stok < 1) {
            $item->delete();
            return redirect()->back()->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }

        $qty = (int) $request->quantity;
        $pesan = 'Jumlah produk berhasil diperbarui!';

        if ($qty > $produk->stok) {
            $qty = $produk->stok;
            $pesan = 'Jumlah disesuaikan dengan stok yang tersedia (' . $produk->stok . ').';
        }

        $item->kuantitas = $qty;
        $item->subtotal = $produk->harga * $qty;
        $item->save();

        return redirect()->back()->with('success', $pesan);
    }

    public function removeFromCart($id)
    {
        Keranjang::where('id_user', Auth::id())->where('id_produk', $id)->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Bentuk satu item untuk "Beli Sekarang", sama dengan bentuk data keranjang
    private function itemKeranjang(Produk $produk, int $quantity): array
    {
        return [
            'nama_produk' => $produk->nama_produk,
            'harga' => $produk->harga,
            'gambar' => $produk->gambar,
            'quantity' => $quantity,
        ];
    }
}