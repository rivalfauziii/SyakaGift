<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Syaka.gift</title>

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

            <!-- SISI KIRI: Brand & Pesan Eksklusif -->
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
                        Signature Florist & Gift
                    </span>
                    <h1 class="text-2xl md:text-4xl font-serif font-bold tracking-tight leading-snug mb-4 text-white">
                        Keindahan di Setiap Kelopak, Kasih di Setiap Momen.
                    </h1>
                    <p class="text-gray-300 text-xs md:text-sm font-light leading-relaxed">
                        Masuk untuk mengelola pesanan buket eksklusif Anda dan nikmati kemudahan layanan kurasi kado
                        terbaik kami.
                    </p>
                </div>

                <!-- Footer Kiri -->
                <div class="relative z-10 text-[10px] text-gray-400 tracking-wider">
                    &copy; {{ date('Y') }} SYAKA.GIFT. ALL RIGHTS RESERVED.
                </div>
            </div>

            <!-- SISI KANAN: Form Login -->
            <div class="p-8 md:p-12 flex flex-col justify-center bg-white">

                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-serif font-bold text-gray-900 mb-2">Selamat Datang</h2>
                    <p class="text-xs md:text-sm text-gray-500 font-light">Silakan masuk menggunakan akun terdaftar
                        Anda.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 text-xs font-medium text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email"
                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-2">Alamat
                            Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" placeholder="nama@email.com"
                            class="w-full px-4 py-3 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('email')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password"
                                class="block text-[11px] font-bold uppercase tracking-wider text-gray-600">Kata
                                Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-xs text-[#9A7F69] hover:underline font-medium">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••••••"
                            class="w-full px-4 py-3 bg-[#FAF8F5] border border-[#E8E2D9] rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] transition-all">
                        @error('password')
                            <span class="mt-1 text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded border-gray-300 text-[#9A7F69] focus:ring-[#9A7F69] w-4 h-4">
                            <span class="ml-2 text-xs text-gray-600 font-medium">Ingat sesi saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk -->
                    <button type="submit"
                        class="w-full py-3.5 px-4 bg-[#9A7F69] hover:bg-[#856b56] text-white text-xs font-bold uppercase tracking-widest rounded-xl shadow-lg shadow-[#9A7F69]/20 transition-all duration-300 transform hover:-translate-y-0.5">
                        Masuk ke Akun
                    </button>

                    <!-- Link Daftar -->
                    <div class="text-center mt-6">
                        <p class="text-xs text-gray-500">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}" class="text-[#9A7F69] font-bold hover:underline ml-1">
                                Buat akun baru
                            </a>
                        </p>
                    </div>
                </form>

            </div>

        </div>
    </div>

</body>

</html>