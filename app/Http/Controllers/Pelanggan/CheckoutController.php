<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Alamat;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function checkoutForm()
    {
        $cart = session('checkout_langsung') ?? Keranjang::bacaUntukUser(Auth::id());
        if (empty($cart)) {
            return $this->redirectKarenaKeranjangKosong();
        }
        return view('pelanggan.shop.checkout', compact('cart'));
    }

    // Simpan pesanan, kurangi stok, lalu buat invoice Xendit
    public function processCheckout(Request $request)
    {
        // 1. TAMBAHAN BARU PADA VALIDASI
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'telepon_penerima' => 'required|string|max:15',
            'tanggal_pengiriman' => 'required|date|after_or_equal:today',
            'waktu_pengiriman' => 'required|string',
            'provinsi' => 'required|in:Jawa Barat',
            'kota_kabupaten' => 'required|in:Kabupaten Cianjur',
            'kecamatan' => 'required|string|max:255',
            'alamat_lengkap' => 'required|string',

            // Kolom baru untuk struk & kartu ucapan
            'email' => 'required|email',
            'pesan_kartu' => 'nullable|string|max:500',
            'nama_pengirim' => 'nullable|string|max:255',
        ]);

        $cart = session('checkout_langsung') ?? Keranjang::bacaUntukUser(Auth::id());
        if (empty($cart)) {
            return $this->redirectKarenaKeranjangKosong();
        }

        // Cek konfigurasi lebih awal, sebelum ada pesanan atau stok yang tersentuh
        $secretKey = config('services.xendit.secret_key');
        if (empty($secretKey)) {
            Log::error('Checkout dibatalkan: XENDIT_SECRET_KEY belum dikonfigurasi.');
            return back()->with('error', 'Pembayaran sedang tidak dapat diproses. Silakan hubungi admin toko.');
        }

        // TAHAP 1: simpan alamat, pesanan, detail, dan kurangi stok dalam satu transaksi
        try {
            $pesanan = DB::transaction(function () use ($request, $cart) {
                // Kunci baris produk agar dua pembeli tidak mengambil stok yang sama
                $produks = Produk::whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Validasi stok sebelum apa pun disimpan
                foreach ($cart as $id => $details) {
                    $produk = $produks->get($id);
                    if (!$produk || $produk->stok < $details['quantity']) {
                        $nama = $details['nama'] ?? $details['nama_produk'] ?? 'yang dipilih';
                        throw new \DomainException("Stok produk {$nama} tidak mencukupi.");
                    }
                }

                $alamat = Alamat::create([
                    'id_user' => Auth::id(),
                    'label_alamat' => 'Alamat Pengiriman',
                    'nama_penerima' => $request->nama_penerima,
                    'no_telepon_penerima' => $request->telepon_penerima,
                    'detail_alamat' => $request->alamat_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota_kabupaten' => $request->kota_kabupaten,
                    'kecamatan' => $request->kecamatan,
                    'catatan_patokan' => '-',
                    'is_utama' => 1,
                ]);

                $subtotal = 0;
                foreach ($cart as $details) {
                    $subtotal += $details['harga'] * $details['quantity'];
                }
                $ongkir = 15000;
                $totalAkhir = (int) ($subtotal + $ongkir);

                $pesanan = Pesanan::create([
                    'nomor_pesanan' => 'INV-' . strtoupper(Str::random(8)),
                    'id_user' => Auth::id(),
                    'id_alamat' => $alamat->id,
                    'tanggal_pengiriman' => $request->tanggal_pengiriman,
                    'waktu_pengiriman' => $request->waktu_pengiriman,
                    'subtotal_produk' => $subtotal,
                    'ongkos_kirim' => $ongkir,
                    'total_harga_akhir' => $totalAkhir,
                    'status_pesanan' => 'Menunggu',

                    // 2. TAMBAHAN BARU PADA PESANAN
                    'pesan_kartu' => $request->pesan_kartu,
                    'nama_pengirim' => $request->nama_pengirim,
                ]);

                foreach ($cart as $id => $details) {
                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id,
                        'id_produk' => $id,
                        'kuantitas' => $details['quantity'],
                        'harga_satuan' => $details['harga'],
                        'subtotal' => $details['harga'] * $details['quantity'],
                    ]);

                    $produks->get($id)->decrement('stok', $details['quantity']);
                }

                return $pesanan;
            });
        } catch (\DomainException $e) {
            // Stok tidak cukup: pesan ini aman ditampilkan ke pelanggan
            return redirect()->route('shop.cart')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Checkout gagal menyimpan pesanan: ' . $e->getMessage());
            return back()->with('error', 'Pesanan gagal diproses. Silakan coba lagi.');
        }

        // TAHAP 2: buat invoice di Xendit (di luar transaksi agar kunci database tidak tertahan)
        try {
            $response = Http::withBasicAuth($secretKey, '')
                ->timeout(15)
                ->post('https://api.xendit.co/v2/invoices', [
                    'external_id' => $pesanan->nomor_pesanan,
                    'amount' => (int) $pesanan->total_harga_akhir,
                    'currency' => 'IDR',

                    // 3. TAMBAHAN BARU: Gunakan email dari input form agar invoice masuk ke email pelanggan
                    'payer_email' => $request->email,

                    'description' => 'Pembayaran Pesanan Syaka.gift #' . $pesanan->nomor_pesanan,
                    'invoice_duration' => 86400, // masa berlaku invoice: 24 jam
                    'success_redirect_url' => route('shop.riwayat'),
                    'failure_redirect_url' => route('shop.riwayat'),
                ]);
        } catch (\Throwable $e) {
            Log::error('Koneksi ke Xendit gagal: ' . $e->getMessage());
            $this->batalkanPesananGagal($pesanan);
            return back()->with('error', 'Layanan pembayaran sedang tidak dapat dihubungi. Silakan coba lagi.');
        }

        if (!$response->successful()) {
            Log::warning('Xendit menolak pembuatan invoice', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            $this->batalkanPesananGagal($pesanan);
            return back()->with('error', 'Gagal membuat tagihan pembayaran. Silakan coba lagi.');
        }

        $invoiceUrl = $response->json('invoice_url');

        // Simpan data pembayaran. Kegagalan di sini tidak boleh memblokir pelanggan:
        // invoice di Xendit sudah terbit, jadi cukup dicatat di log.
        try {
            Pembayaran::create([
                'id_pesanan' => $pesanan->id,
                'id_invoice_xendit' => $response->json('id'),
                'url_pembayaran' => $invoiceUrl,
                'status_pembayaran' => 'Pending',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan data pembayaran: ' . $e->getMessage());
        }

        $pesanan->update(['invoice_url' => $invoiceUrl]);

        // Bersihkan sumber yang dipakai: "Beli Sekarang" tidak menghapus keranjang tersimpan
        if (session()->has('checkout_langsung')) {
            session()->forget('checkout_langsung');
        } else {
            Keranjang::where('id_user', Auth::id())->delete();
        }

        return redirect()->away($invoiceUrl);
    }

    // Keranjang kosong: kalau pelanggan baru saja membuat pesanan yang menunggu pembayaran
    // (misalnya menekan tombol kembali dari halaman Xendit), arahkan ke Riwayat Pesanan.
    private function redirectKarenaKeranjangKosong()
    {
        $adaPesananMenunggu = Pesanan::where('id_user', Auth::id())
            ->where('status_pesanan', 'Menunggu')
            ->where('created_at', '>=', now()->subDay())
            ->exists();

        if ($adaPesananMenunggu) {
            return redirect()->route('shop.riwayat')
                ->with('success', 'Pesanan Anda menunggu pembayaran. Lanjutkan pembayaran atau batalkan pesanan di halaman ini.');
        }

        return redirect()->route('shop.cart')->with('error', 'Keranjang belanja Anda masih kosong.');
    }

    // Batalkan pesanan yang gagal dibuatkan invoice: kembalikan stok, hapus pesanan
    private function batalkanPesananGagal(Pesanan $pesanan): void
    {
        try {
            DB::transaction(function () use ($pesanan) {
                $details = DetailPesanan::where('id_pesanan', $pesanan->id)->get();

                foreach ($details as $d) {
                    Produk::where('id', $d->id_produk)->increment('stok', $d->kuantitas);
                }

                DetailPesanan::where('id_pesanan', $pesanan->id)->delete();
                $pesanan->delete();
            });
        } catch (\Throwable $e) {
            Log::error('Gagal membatalkan pesanan ' . $pesanan->nomor_pesanan . ': ' . $e->getMessage());
        }
    }
}