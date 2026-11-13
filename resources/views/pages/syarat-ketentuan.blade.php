<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Syarat & Ketentuan - Syaka.gift</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F8F6F3] text-gray-800">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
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
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Syarat & Ketentuan</h1>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Selamat datang di Syaka.gift. Dengan mengakses dan berbelanja di situs web kami, Anda menyetujui
                    syarat dan ketentuan berikut:
                </p>

                <div class="space-y-4 text-sm text-gray-600 pt-2">
                    <h3 class="font-bold text-gray-900 text-base">1. Akun Pengguna</h3>
                    <p class="leading-relaxed">Anda bertanggung jawab menjaga kerahasiaan akun dan password Anda serta
                        seluruh aktivitas yang terjadi di bawah akun Anda.</p>

                    <h3 class="font-bold text-gray-900 text-base">2. Ketersediaan Produk & Konfirmasi</h3>
                    <p class="leading-relaxed">Karena produk kami sebagian besar berupa rangkaian bunga segar (fresh
                        flowers), ketersediaan jenis atau warna bunga tertentu dapat sedikit menyesuaikan musim dengan
                        kualitas setara.</p>

                    <h3 class="font-bold text-gray-900 text-base">3. Pembayaran & Pembatalan</h3>
                    <p class="leading-relaxed">Pembayaran diproses melalui gateway pembayaran resmi yang terintegrasi
                        (Xendit). Pesanan yang belum dibayar dalam batas waktu tertentu akan otomatis dibatalkan oleh
                        sistem.</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>