<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PesananPelangganController extends Controller
{
    public function riwayatPesanan()
    {
        $pesanans = Pesanan::where('id_user', Auth::id())
            ->with('details.produk')
            ->latest()
            ->get();

        return view('pelanggan.shop.riwayat', compact('pesanans'));
    }

    public function cancelOrder($id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        if ($pesanan->status_pesanan !== 'Menunggu') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        // 1. Nonaktifkan invoice di Xendit lebih dulu agar tidak bisa dibayar lagi
        $pembayaran = Pembayaran::where('id_pesanan', $pesanan->id)->first();
        $idInvoice = $pembayaran->id_invoice_xendit ?? null;

        if ($idInvoice && !str_starts_with($idInvoice, 'manual-')) {
            $hasil = $this->nonaktifkanInvoice($idInvoice);

            if ($hasil === 'paid') {
                return redirect()->back()->with('error', 'Pembayaran untuk pesanan ini sudah diterima, jadi pesanan tidak dapat dibatalkan. Status akan diperbarui sebentar lagi.');
            }

            if ($hasil === 'error') {
                return redirect()->back()->with('error', 'Layanan pembayaran sedang tidak dapat dihubungi. Silakan coba lagi.');
            }
        }

        // 2. Batalkan di database dalam satu transaksi, dengan baris pesanan dikunci
        try {
            $berhasil = DB::transaction(function () use ($pesanan) {
                $p = Pesanan::where('id', $pesanan->id)->lockForUpdate()->first();

                // Bisa saja webhook (EXPIRED/PAID) sudah memprosesnya saat ini
                if (!$p || $p->status_pesanan !== 'Menunggu') {
                    return false;
                }

                $p->update(['status_pesanan' => 'Dibatalkan']);

                $details = DetailPesanan::where('id_pesanan', $p->id)->get();
                foreach ($details as $d) {
                    Produk::where('id', $d->id_produk)->increment('stok', $d->kuantitas);
                }

                Pembayaran::where('id_pesanan', $p->id)->update(['status_pembayaran' => 'Cancelled']);

                return true;
            });
        } catch (\Throwable $e) {
            Log::error('Gagal membatalkan pesanan ' . $pesanan->nomor_pesanan . ': ' . $e->getMessage());
            return redirect()->back()->with('error', 'Pesanan gagal dibatalkan. Silakan coba lagi.');
        }

        if (!$berhasil) {
            return redirect()->back()->with('error', 'Status pesanan sudah berubah. Silakan muat ulang halaman.');
        }

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    /**
     * Nonaktifkan invoice Xendit.
     * Mengembalikan 'ok' (aman dibatalkan), 'paid' (sudah dibayar), atau 'error'.
     */
    private function nonaktifkanInvoice(string $idInvoice): string
    {
        $secretKey = config('services.xendit.secret_key');
        if (empty($secretKey)) {
            Log::error('Pembatalan gagal: XENDIT_SECRET_KEY belum dikonfigurasi.');
            return 'error';
        }

        try {
            $expire = Http::withBasicAuth($secretKey, '')
                ->timeout(15)
                ->post("https://api.xendit.co/invoices/{$idInvoice}/expire!");

            if ($expire->successful()) {
                return 'ok';
            }

            // Gagal expire: cek status sebenarnya (mungkin sudah dibayar atau sudah kedaluwarsa)
            $cek = Http::withBasicAuth($secretKey, '')
                ->timeout(15)
                ->get("https://api.xendit.co/v2/invoices/{$idInvoice}");

            if ($cek->successful()) {
                $status = strtoupper((string) $cek->json('status'));

                if (in_array($status, ['PAID', 'SETTLED'], true)) {
                    return 'paid';
                }
                if ($status === 'EXPIRED') {
                    return 'ok';
                }
            }

            Log::warning('Xendit gagal menonaktifkan invoice', [
                'status' => $expire->status(),
                'body' => $expire->json(),
            ]);
            return 'error';
        } catch (\Throwable $e) {
            Log::error('Koneksi ke Xendit gagal saat pembatalan: ' . $e->getMessage());
            return 'error';
        }
    }
}