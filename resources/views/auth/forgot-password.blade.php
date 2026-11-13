<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — Syaka.gift</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        .font-serif-custom {
            font-family: 'Cormorant Garamond', serif;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #FDFCFB 0%, #F5F1EB 100%);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6">

    <div
        class="max-w-md w-full bg-white/90 backdrop-blur-xl rounded-[2.5rem] shadow-[0_20px_50px_rgba(44,34,28,0.07)] p-8 lg:p-12 border border-[#EFECE6]">

        <!-- Header / Logo -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#2C221C] text-[#D4A373] text-base font-semibold tracking-widest mb-4 shadow-md">
                S
            </div>
            <h1 class="font-serif-custom text-3xl font-semibold text-[#2C221C] tracking-wide mb-2">Lupa Kata Sandi?</h1>
            <p class="text-xs lg:text-sm text-stone-500 font-light leading-relaxed">
                Jangan khawatir. Cukup masukkan alamat email Anda dan kami akan mengirimkan tautan pemulihan kata sandi.
            </p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div
                class="mb-6 p-4 text-xs bg-[#F4F8F5] text-[#2D5A3F] rounded-2xl border border-[#D8E8DD] font-medium text-center">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Input Email -->
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-[0.15em] text-stone-500 mb-2">Alamat
                    Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3.5 bg-[#FAF8F5] border border-stone-200/80 rounded-2xl text-sm text-[#2C221C] focus:outline-none focus:border-[#8B7355] focus:bg-white focus:ring-1 focus:ring-[#8B7355] transition-all placeholder:text-stone-400 font-light"
                    placeholder="nama@email.com">
                @error('email')
                    <span class="text-xs text-rose-500 mt-1.5 block font-medium">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tombol Kirim Tautan -->
            <button type="submit"
                class="w-full py-4 px-4 bg-[#8B7355] hover:bg-[#745F45] text-white font-medium rounded-2xl shadow-[0_10px_20px_rgba(139,115,85,0.2)] transition-all duration-300 text-sm tracking-widest uppercase">
                Kirim Tautan Pemulihan
            </button>

            <!-- Kembali ke Login -->
            <div class="text-center mt-6">
                <a href="{{ route('login') }}"
                    class="text-xs lg:text-sm text-stone-500 hover:text-[#8B7355] font-light tracking-wide transition-colors">
                    &larr; Kembali ke halaman Masuk
                </a>
            </div>
        </form>

    </div>

</body>

</html>