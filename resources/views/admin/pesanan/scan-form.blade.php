<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pengiriman Kurir - Syaka.gift</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FAF8F5] flex items-center justify-center min-h-screen p-4 font-sans">
    <div class="bg-white p-6 md:p-8 rounded-3xl shadow-xl max-w-sm w-full border border-[#E8E2D9]">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-serif font-bold text-gray-900">Syaka.gift</h1>
            <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Konfirmasi Kurir Pengantar</p>
        </div>

        <!-- Info Ringkas Pesanan -->
        <div class="bg-[#F8F6F3] p-3.5 rounded-2xl mb-5 text-xs space-y-1.5 border border-[#E8E2D9]">
            <p class="font-bold text-[#8B624A]">No. Pesanan: {{ $pesanan->nomor_pesanan }}</p>
            <p class="text-gray-700"><strong>Penerima:</strong>
                {{ $pesanan->alamat->nama_penerima ?? $pesanan->user->name }}</p>
            <p class="text-gray-600 truncate"><strong>Alamat:</strong> {{ $pesanan->alamat->detail_alamat ?? '-' }}</p>
        </div>

        <!-- Form Input Kurir -->
        <form action="{{ route('pesanan.scan.proses', $pesanan->nomor_pesanan) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Nama Anda
                    (Kurir)</label>
                <input type="text" name="nama_kurir" required placeholder="Contoh: Budi GoSend"
                    class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm focus:ring-2 focus:ring-[#9A7F69] focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">No. WhatsApp /
                    Telepon</label>
                <input type="text" name="no_telepon_kurir" required placeholder="Contoh: 081234567890"
                    class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm focus:ring-2 focus:ring-[#9A7F69] focus:outline-none">
            </div>

            <button type="submit"
                class="w-full py-3 bg-[#8B624A] hover:bg-[#5C4033] text-white text-xs font-bold uppercase tracking-widest rounded-xl shadow-md transition">
                Konfirmasi & Kirim Paket
            </button>
        </form>

    </div>
</body>

</html>     