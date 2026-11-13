<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class XenditWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // 1. Verifikasi pengirim
        $tokenSeharusnya = (string) config('services.xendit.callback_token');
        $tokenDiterima = (string) $request->header('x-callback-token');

        if ($tokenSeharusnya === '' || !hash_equals($tokenSeharusnya, $tokenDiterima)) {
            Log::warning('Webhook Xendit ditolak: token tidak valid.');
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // 2. Ambil data penting dari payload
        $data = $request->json()->all();
        $externalId = $data['external_id'] ?? null;
        $status = strtoupper((string) ($data['status'] ?? ''));

        if (!$externalId) {
            return response()->json(['message' => 'External ID not found'], 400);
        }

        Log::info('Webhook Xendit diterima', ['external_id' => $externalId, 'status' => $status]);

        // 3. Proses dalam transaksi
        $hasil = DB::transaction(function () use ($externalId, $status, $data) {
            $pesanan = Pesanan::where('nomor_pesanan', $externalId)->lockForUpdate()->first();

            if (!$pesanan) {
                return 'not_found';
            }

            if ($pesanan->status_pesanan !== 'Menunggu') {
                Log::info('Webhook diabaikan, pesanan sudah diproses.', [
                    'external_id' => $externalId,
                    'status_pesanan' => $pesanan->status_pesanan,
                ]);
                return 'ignored';
            }

            if (in_array($status, ['PAID', 'SETTLED'], true)) {
                $nominal = $data['paid_amount'] ?? $data['amount'] ?? null;
                if ($nominal !== null && (int) $nominal !== (int) $pesanan->total_harga_akhir) {
                    Log::warning('Nominal webhook tidak cocok dengan pesanan.', [
                        'external_id' => $externalId,
                        'nominal_xendit' => $nominal,
                        'nominal_pesanan' => $pesanan->total_harga_akhir,
                    ]);
                    return 'amount_mismatch';
                }

                $pesanan->update(['status_pesanan' => 'Lunas / Diproses']);

                $metode = $data['payment_channel'] ?? $data['payment_method'] ?? null;
                $waktuBayar = !empty($data['paid_at'])
                    ? Carbon::parse($data['paid_at'])->setTimezone(config('app.timezone'))
                    : now();

                $this->simpanPembayaran($pesanan, [
                    'metode_pembayaran' => $metode ? Str::limit($metode, 50, '') : null,
                    'status_pembayaran' => 'Paid',
                    'waktu_dibayar' => $waktuBayar,
                ]);

                return 'paid';
            }

            if ($status === 'EXPIRED') {
                $pesanan->update(['status_pesanan' => 'Kedaluwarsa']);

                $details = DetailPesanan::where('id_pesanan', $pesanan->id)->get();
                foreach ($details as $d) {
                    Produk::where('id', $d->id_produk)->increment('stok', $d->kuantitas);
                }

                $this->simpanPembayaran($pesanan, [
                    'status_pembayaran' => 'Expired',
                ]);

                return 'expired';
            }

            return 'ignored';
        });

        if ($hasil === 'not_found') {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        if ($hasil === 'amount_mismatch') {
            return response()->json(['message' => 'Nominal tidak sesuai'], 400);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Perbarui baris pembayaran yang sudah ada (tanpa menimpa id_invoice_xendit
     * dan url_pembayaran). Bila belum ada, buat dengan id cadangan yang unik.
     */
    private function simpanPembayaran(Pesanan $pesanan, array $nilai): void
    {
        $pembayaran = Pembayaran::where('id_pesanan', $pesanan->id)->first();

        if ($pembayaran) {
            $pembayaran->update($nilai);
            return;
        }

        Pembayaran::create($nilai + [
            'id_pesanan' => $pesanan->id,
            'id_invoice_xendit' => 'manual-' . $pesanan->nomor_pesanan,
            'url_pembayaran' => $pesanan->invoice_url ?? '',
        ]);
    }
}