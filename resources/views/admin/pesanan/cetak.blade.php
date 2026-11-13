<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Resi - {{ $pesanan->nomor_pesanan }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body {
                background: white !important;
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen p-4" onload="window.print()">

    <!-- Tombol Kembali / Tutup (Hilang saat diprint) -->
    <div class="mb-4 no-print flex gap-4">
        <button onclick="window.print()" class="bg-[#8B624A] text-white px-4 py-2 rounded-xl text-sm font-bold shadow">
            Cetak Ulang
        </button>
        <a href="{{ url()->previous() }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-xl text-sm font-bold">
            Kembali
        </a>
    </div>

    <!-- Kotak Resi Bersih -->
    <div class="bg-white w-full max-w-lg p-6 border-2 border-dashed border-[#8B624A] rounded-2xl shadow-sm space-y-4">
        <!-- Header Resi -->
        <div class="flex justify-between items-center border-b border-gray-200 pb-3">
            <div>
                <h1 class="text-xl font-black text-[#5C4033] tracking-wider">Syaka.gift</h1>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest">Florist & Gift Delivery</p>
            </div>
            <div class="text-right">
                <span
                    class="text-xs font-bold bg-[#F8F6F3] text-[#8B624A] px-3 py-1 rounded-lg border border-[#E8E2D9]">
                    {{ $pesanan->nomor_pesanan }}
                </span>
            </div>
        </div>

        <!-- Informasi Pengirim & Penerima -->
        <div class="grid grid-cols-2 gap-4 text-sm bg-[#F8F6F3] p-4 rounded-xl border border-[#E8E2D9]">
            <div>
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Pengirim:</p>
                <!-- BARU: Nama Pengirim Dinamis -->
                <p class="font-bold text-gray-900">{{ $pesanan->nama_pengirim ?: 'Syaka.gift Official' }}</p>
                <p class="text-xs text-gray-600">Cianjur, Jawa Barat</p>
            </div>
            <div>
                <p class="text-[11px] text-gray-400 font-semibold uppercase">Jadwal Kirim:</p>
                <p class="font-bold text-[#8B624A]">{{ $pesanan->tanggal_pengiriman }}</p>
                <p class="text-xs font-bold text-gray-700">Sesi: Pukul {{ $pesanan->waktu_pengiriman }}</p>
            </div>
        </div>

        <!-- Alamat Penerima Utama -->
        <div class="border-t border-b border-gray-200 py-3">
            <p class="text-[11px] text-gray-400 font-semibold uppercase mb-1">Kepada (Penerima):</p>
            <p class="text-base font-extrabold text-gray-900">
                {{ $pesanan->alamat->nama_penerima ?? $pesanan->user->name }}
                <span
                    class="text-sm font-normal text-gray-600">({{ $pesanan->alamat->no_telepon_penerima ?? '-' }})</span>
            </p>
            <p class="text-sm font-medium text-gray-800 mt-1 leading-relaxed">
                {{ $pesanan->alamat->detail_alamat ?? 'Alamat tidak tersedia' }}
                @if($pesanan->alamat)
                    <br>Kec. {{ $pesanan->alamat->kecamatan }}, {{ $pesanan->alamat->kota_kabupaten }},
                    {{ $pesanan->alamat->provinsi }}
                @endif
            </p>
        </div>

        <!-- BARU: Blok Pesan Kartu Ucapan -->
        @if($pesanan->pesan_kartu)
            <div class="my-4 p-4 bg-[#FBF9F6] border border-[#F0EBE1] rounded-xl">
                <p class="text-[11px] font-bold text-gray-500 mb-1 tracking-wider">PESAN KARTU UCAPAN:</p>
                <p class="text-sm italic text-gray-800 leading-relaxed">
                    "{{ $pesanan->pesan_kartu }}"
                </p>
            </div>
        @endif

        <!-- Daftar Produk / Buket -->
        <div>
            <p class="text-[11px] text-gray-400 font-semibold uppercase mb-2">Detail Buket Pesanan:</p>
            <div class="space-y-2">
                @foreach($pesanan->details as $item)
                    <div
                        class="flex justify-between items-center text-sm bg-gray-50 p-2.5 rounded-lg border border-gray-100">
                        <div>
                            <p class="font-bold text-gray-900">{{ $item->produk->nama_produk ?? 'Produk' }}</p>
                            <p class="text-xs text-gray-500">Qty: {{ $item->kuantitas }} pcs</p>
                        </div>
                        <p class="font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Tampilkan QR Code -->
        <div class="text-center">
            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate(route('pesanan.scan', $pesanan->nomor_pesanan)) !!}
            <p style="font-size: 10px; margin-top: 5px;">Scan untuk kirim</p>
        </div>

        <!-- Catatan / Footer Resi -->
        <div class="text-center pt-2 border-t border-dashed border-gray-300">
            <p class="text-[11px] text-gray-500 italic">"Terima kasih telah memesan di Syaka.gift. Harap tangani dengan
                hati-hati (Bunga Segar)."</p>
        </div>
    </div>

</body>

</html>