<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Syaka.gift') }} Panel Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F8F6F3] text-gray-800 flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-[260px] bg-white border-r border-[#E8E2D9] flex flex-col h-screen hidden lg:flex">
        <!-- Brand -->
        <div class="h-20 flex items-center gap-3 px-6 border-b border-[#E8E2D9]">
            <div class="w-8 h-8 bg-[#8B624A] rounded-lg flex items-center justify-center shadow-md">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-lg text-[#5C4033] leading-tight">Syaka.gift</h1>
                <p class="text-[10px] text-gray-400 font-semibold tracking-wider uppercase">Panel Admin</p>
            </div>
        </div>

        <!-- Menu Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto custom-scrollbar">

            <!-- Section: RINGKASAN -->
            <div>
                <h2 class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Utama</h2>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#8B624A] text-white shadow-md' : 'text-gray-600 hover:bg-[#F8F6F3] hover:text-[#5C4033]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                            </path>
                        </svg>
                        <span class="text-sm font-medium">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Section: TOKO -->
            <div>
                <h2 class="px-3 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Toko</h2>
                <div class="space-y-1">
                    <!-- Pesanan -->
                    <a href="{{ route('admin.pesanan.index') }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.pesanan.*') ? 'bg-[#8B624A] text-white shadow-md' : 'text-gray-600 hover:bg-[#F8F6F3] hover:text-[#5C4033]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span class="text-sm font-medium">Kelola Pesanan</span>
                        </div>
                        <span
                            class="py-0.5 px-2 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.pesanan.*') ? 'bg-white text-[#8B624A]' : 'bg-blue-100 text-blue-600' }}">
                            {{ \App\Models\Pesanan::where('status_pesanan', 'Menunggu')->count() }}
                        </span>
                    </a>

                    <!-- Kategori Produk -->
                    <a href="{{ route('admin.kategori.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.kategori.*') ? 'bg-[#8B624A] text-white shadow-md' : 'text-gray-600 hover:bg-[#F8F6F3] hover:text-[#5C4033]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                        <span class="text-sm font-medium">Kelola Kategori</span>
                    </a>

                    <!-- Katalog Produk -->
                    <a href="{{ route('admin.produk.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.produk.*') ? 'bg-[#8B624A] text-white shadow-md' : 'text-gray-600 hover:bg-[#F8F6F3] hover:text-[#5C4033]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span class="text-sm font-medium">Kelola Produk</span>
                    </a>

                    <!-- Pelanggan -->
                    <a href="{{ route('admin.pelanggan') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.pelanggan') ? 'bg-[#8B624A] text-white shadow-md' : 'text-gray-600 hover:bg-[#F8F6F3] hover:text-[#5C4033]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                        <span class="text-sm font-medium">Data Pelanggan</span>
                    </a>

                    <!-- Laporan -->
                    <a href="{{ route('admin.laporan.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all {{ request()->routeIs('admin.laporan.*') ? 'bg-[#8B624A] text-white shadow-md' : 'text-gray-600 hover:bg-[#F8F6F3] hover:text-[#5C4033]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <span class="text-sm font-medium">Laporan</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Bottom Profile -->
        <a href="{{ route('profile.edit') }}"
            class="p-4 border-t border-[#E8E2D9] flex items-center justify-between bg-gray-50 hover:bg-[#F8F6F3] transition-colors cursor-pointer block">
            <div class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-full bg-[#8B624A] text-white flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <div class="text-sm font-bold text-gray-900 leading-tight">
                        {{ Auth::user()->nama ?? Auth::user()->name }}
                    </div>
                    <div class="text-[11px] text-gray-500">Administrator</div>
                </div>
            </div>
            <!-- Tombol Keluar -->
            <form method="POST" action="{{ route('logout') }}" onclick="event.stopPropagation();">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-red-500 p-1" title="Keluar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                </button>
            </form>
        </a>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">

        <!-- TOPBAR -->
        <header class="h-20 bg-white border-b border-[#E8E2D9] flex items-center justify-between px-8 z-10 shadow-sm">
            <!-- Search Bar yang Aktif & Berfungsi -->
            <form action="{{ route('admin.search') }}" method="GET" class="relative w-96">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="bg-[#F8F6F3] border-none text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] block w-full pl-10 p-2.5 placeholder-gray-400 transition"
                    placeholder="Cari produk, pesanan, kategori, pelanggan...">
            </form>

            <!-- Right Menu -->
            <div class="flex items-center gap-5">
                <!-- Tombol Tambah Produk -->
                <a href="{{ route('admin.produk.create') }}"
                    class="bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-gray-800 transition shadow-sm flex items-center gap-2">
                    <span>+</span> Tambah Produk
                </a>

                <div class="h-6 w-px bg-gray-200"></div>

                <!-- Dropdown Notifikasi Murni JavaScript -->
                <div class="relative">
                    <button onclick="toggleNotification(event)"
                        class="text-gray-400 hover:text-[#8B624A] relative focus:outline-none p-1 transition"
                        title="Notifikasi" type="button">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                        <span
                            class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-red-400"></span>
                    </button>

                    <!-- Kotak Menu Dropdown (Hidden secara default) -->
                    <div id="notificationDropdown"
                        class="hidden absolute right-0 mt-2 w-80 bg-white border border-[#E8E2D9] rounded-2xl shadow-lg py-3 z-50">

                        <div class="px-4 pb-2 border-b border-gray-100 flex justify-between items-center">
                            <h4 class="text-sm font-bold text-gray-900">Notifikasi Pesanan</h4>
                            <span class="text-xs text-gray-400">Terbaru</span>
                        </div>

                        <div class="divide-y divide-gray-50 max-h-64 overflow-y-auto">
                            <a href="{{ route('admin.pesanan.index') }}"
                                class="block px-4 py-3 hover:bg-gray-50 transition">
                                <p class="text-xs font-semibold text-gray-800">Pesanan Baru Masuk</p>
                                <p class="text-xs text-gray-500 mt-0.5">Periksa daftar pesanan pelanggan yang menunggu
                                    konfirmasi.</p>
                                <span class="text-[10px] text-[#8B624A] mt-1 block">Sistem Syaka.gift</span>
                            </a>
                        </div>

                        <div class="px-4 pt-2 border-t border-gray-100 text-center">
                            <a href="{{ route('admin.pesanan.index') }}"
                                class="text-xs font-semibold text-[#8B624A] hover:underline">
                                Kelola Semua Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#F8F6F3] p-8">
            {{ $slot }}
        </main>

    </div>

    <!-- AUDIO NOTIFIKASI PESANAN BARU -->
    <audio id="notifAudio" preload="auto">
        <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
    </audio>

    <!-- Tombol Aktivasi Suara Manual (Hanya muncul sekali jika memori browser belum terekam) -->
    <div id="audioUnlockBanner" style="display: none;"
        class="fixed bottom-4 right-4 bg-[#8B624A] text-white px-4 py-3 rounded-2xl shadow-xl z-50 text-xs flex items-center gap-3 cursor-pointer border border-[#A67C60]"
        onclick="unlockAudio()">
        🔊 <strong id="bannerText">Klik di sini sekali agar suara notifikasi aktif</strong>
    </div>

    <script>
        function toggleNotification(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function (event) {
            const dropdown = document.getElementById('notificationDropdown');
            if (!dropdown.classList.contains('hidden')) {
                dropdown.classList.add('hidden');
            }
        });

        // 1. Manajemen Izin Audio dengan LocalStorage
        document.addEventListener("DOMContentLoaded", function () {
            if (!localStorage.getItem('audio_allowed')) {
                document.getElementById('audioUnlockBanner').style.display = 'flex';
            }
        });

        function unlockAudio() {
            const audio = document.getElementById('notifAudio');
            audio.play().then(() => {
                audio.pause();
                audio.currentTime = 0;
                localStorage.setItem('audio_allowed', 'true');

                const banner = document.getElementById('audioUnlockBanner');
                banner.style.backgroundColor = '#2D6A4F';
                document.getElementById('bannerText').innerText = "Suara Notifikasi Siap Sidang!";

                setTimeout(() => {
                    banner.style.display = 'none';
                }, 1500);
            }).catch(e => {
                console.log("Gagal membuka audio:", e);
            });
        }

        // 2. CEK PESANAN BARU LANGSUNG DARI HALAMAN UTAMA (TANPA API)
        // Kita pantau angka badge 'Menunggu' yang ada di sidebar secara berkala
        let lastKnownWaitingCount = {{ \App\Models\Pesanan::where('status_pesanan', 'Menunggu')->count() }};

        setInterval(function () {
            // Lakukan pengecekan senyap dengan mengambil ulang halaman dashboard secara background
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    // Buat elemen sementara untuk membaca HTML dari response
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Cari elemen angka badge 'Menunggu' di sidebar halaman yang di-fetch
                    // (Kita cari elemen span atau counter di menu Kelola Pesanan)
                    const badgeElement = doc.querySelector('aside a[href*="pesanan"] span.rounded-full');

                    if (badgeElement) {
                        const currentCount = parseInt(badgeElement.textContent.trim()) || 0;

                        // Jika jumlah pesanan menunggu bertambah dibanding sebelumnya
                        if (currentCount > lastKnownWaitingCount) {
                            const audio = document.getElementById('notifAudio');
                            audio.play().catch(err => {
                                console.log("Autoplay diblokir browser");
                                if (!localStorage.getItem('audio_allowed')) {
                                    document.getElementById('audioUnlockBanner').style.display = 'flex';
                                }
                            });

                            // Perbarui nilai acuan
                            lastKnownWaitingCount = currentCount;

                            // Opsional: Berikan sedikit notifikasi di console
                            console.log("Pesanan baru terdeteksi via background sync!");
                        } else if (currentCount < lastKnownWaitingCount) {
                            lastKnownWaitingCount = currentCount;
                        }
                    }
                })
                .catch(err => {
                    // Abaikan error jaringan kecil agar tidak mengganggu
                });
        }, 10000); // Cek setiap 10 detik sekali di latar belakang
    </script>

</body>

</html>