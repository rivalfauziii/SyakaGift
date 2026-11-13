<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - Syaka.gift</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font Elegan -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FAF8F5] text-gray-800 antialiased">

    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <!-- Card Container Utama -->
        <div
            class="max-w-4xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-[#E8E2D9]">

            <!-- SISI KIRI: Brand & Pesan Eksklusif (Nuansa Gelap Elegan) -->
            <div class="bg-[#2C221C] p-8 md:p-12 flex flex-col justify-between relative overflow-hidden text-white">
                <!-- Aksen Cahaya Halus -->
                <div
                    class="absolute -top-24 -left-24 w-64 h-64 rounded-full bg-[#9A7F69]/20 blur-3xl pointer-events-none">
                </div>

                <!-- Logo & Brand -->
                <div class="relative z-10 flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full overflow-hidden bg-white shadow-md flex items-center justify-center border border-white/20">
                        <img src="{{ asset('images/logosyaa.jpg') }}" alt="Syaka.gift Logo"
                            class="w-full h-full object-cover">
                    </div>
                    <span class="font-bold tracking-wider text-sm text-[#EBE2DA]">Syaka<span
                            class="text-[#9A7F69]">.gift</span></span>
                </div>

                <!-- Konten Teks Tengah -->
                <div class="relative z-10 my-8">
                    <span
                        class="inline-block text-[10px] font-semibold tracking-widest uppercase text-[#9A7F69] mb-3 px-3 py-1 rounded-full bg-white/5 border border-white/10">
                        Gabung Bersama Kami
                    </span>
                    <h1 class="text-2xl md:text-4xl font-serif font-bold tracking-tight leading-snug mb-4 text-white">
                        Mulai Pengalaman Belanja Buket Terbaik Anda.
                    </h1>
                    <p class="text-gray-300 text-xs md:text-sm font-light leading-relaxed">
                        Buat akun Syaka.gift untuk memesan rangkaian bunga tercantik dengan mudah, pantau pengiriman
                        secara langsung, dan nikmati berbagai promo menarik.
                    </p>
                </div>

                <!-- Footer Kiri -->
                <div class="relative z-10 text-[10px] text-gray-400 tracking-wider">
                    &copy; {{ date('Y') }} SYAKA.GIFT. ALL RIGHTS RESERVED.
                </div>
            </div>

            <!-- SISI KANAN: Form Register -->
            <div class="p-8 md:p-12 flex flex-col justify-center bg-white">

                <div class="mb-6">
                    <h2 class="text-2xl md:text-3xl font-serif font-bold text-gray-900 mb-1">Buat Akun Baru</h2>
                    <p class="text-xs md:text-sm text-gray-500 font-light">Daftar sekarang dan temukan kado bunga impian
                        Anda.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap (Ubah name jadi "nama") -->
                    <div>
                        <label for="nama"
                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1.5">Nama
                            Lengkap</label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autofocus
                            autocomplete="name" placeholder="Nama lengkap Anda"
                            class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('nama')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email"
                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1.5">Alamat
                            Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autocomplete="username" placeholder="nama@email.com"
                            class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('email')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nomor Telepon (Ubah name jadi "no_telepon") -->
                    <div>
                        <label for="no_telepon"
                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1.5">Nomor
                            Telepon / WhatsApp</label>
                        <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                            placeholder="081234567890"
                            class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('no_telepon')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1.5">Kata
                            Sandi</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            placeholder="••••••••••••"
                            class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('password')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1.5">Konfirmasi
                            Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            autocomplete="new-password" placeholder="••••••••••••"
                            class="w-full px-4 py-2.5 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('password_confirmation')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tombol Daftar -->
                    <button type="submit"
                        class="w-full py-3.5 px-4 bg-[#9A7F69] hover:bg-[#856b56] text-white text-xs font-bold uppercase tracking-widest rounded-xl shadow-lg shadow-[#9A7F69]/20 transition-all duration-300 transform hover:-translate-y-0.5 mt-2">
                        Daftar Akun Baru
                    </button>

                    <!-- Link Masuk / Login -->
                    <div class="text-center mt-5">
                        <p class="text-xs text-gray-500">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}" class="text-[#9A7F69] font-bold hover:underline ml-1">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </form>

            </div>

        </div>
    </div>

</body>

</html>