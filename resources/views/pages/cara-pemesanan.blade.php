<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cara Pemesanan - Syaka.gift</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F8F6F3] text-gray-800">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Tombol Kembali / Header Singkat -->
            <div class="mb-6 flex items-center justify-between">
                <a href="/" class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 bg-[#9A7F69] rounded-lg flex items-center justify-center text-white font-bold text-sm">
                        S</div>
                    <span class="font-extrabold text-lg text-gray-900">Syaka<span
                            class="text-[#9A7F69]">.gift</span></span>
                </a>
                <a href="/" class="text-xs font-semibold text-[#9A7F69] hover:underline">&larr; Kembali ke Beranda</a>
            </div>

            <div class="bg-white rounded-2xl p-8 sm:p-10 shadow-sm border border-[#E8E2D9] space-y-6">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Cara Pemesanan</h1>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Berbelanja buket bunga dan kado spesial di Syaka.gift sangatlah mudah. Ikuti langkah-langkah di
                    bawah ini untuk melakukan pemesanan:
                </p>

                <div class="space-y-6 pt-2">
                    <div class="flex gap-4 items-start">
                        <div
                            class="w-8 h-8 rounded-full bg-[#9A7F69] text-white flex items-center justify-center font-bold flex-shrink-0 text-sm">
                            1</div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-base">Pilih Produk Favorit</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Jelajahi katalog produk kami, pilih buket bunga atau
                                kado yang Anda inginkan, lalu klik tombol pesan.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="w-8 h-8 rounded-full bg-[#9A7F69] text-white flex items-center justify-center font-bold flex-shrink-0 text-sm">
                            2</div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-base">Lakukan Checkout</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Periksa kembali pesanan Anda di keranjang, isi
                                alamat pengiriman dengan lengkap, lalu lanjutkan ke proses pembayaran.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="w-8 h-8 rounded-full bg-[#9A7F69] text-white flex items-center justify-center font-bold flex-shrink-0 text-sm">
                            3</div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-base">Selesaikan Pembayaran</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Pilih metode pembayaran melalui sistem aman Xendit
                                (Virtual Account, QRIS, e-Wallet) dan selesaikan pembayaran.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="w-8 h-8 rounded-full bg-[#9A7F69] text-white flex items-center justify-center font-bold flex-shrink-0 text-sm">
                            4</div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-base">Pesanan Diproses</h3>
                            <p class="text-sm text-gray-600 mt-0.5">Setelah pembayaran terkonfirmasi otomatis, tim
                                florist kami akan segera merangkai pesanan dan mengirimkannya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>