<nav id="navbar" x-data="{ mobileMenuOpen: false }"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-700 ease-in-out {{ request()->is('/') ? 'bg-transparent' : 'bg-[#9A7F69]/80 backdrop-blur-md shadow-lg' }}">
    <div class="max-w-7xl mx-auto px-6">
        <div id="navbarWrapper"
            class="flex items-center justify-between transition-all duration-700 ease-in-out {{ request()->is('/') ? 'h-24' : 'h-20' }}">

            {{-- LOGO --}}
            <a href="{{ route('shop.index') }}" class="flex items-center gap-3 group">
                <div id="logoCircle"
                    class="w-12 h-12 md:w-14 md:h-14 rounded-full overflow-hidden bg-white shadow-xl ring-4 ring-white/10 flex items-center justify-center transition-all duration-500">
                    <img src="{{ asset('images/logosyaa.jpg') }}" alt="Logo Syaka.gift"
                        class="w-full h-full object-cover">
                </div>
                <div class="hidden sm:block">
                    <h1 id="logoTitle"
                        class="font-bold text-lg leading-tight text-white transition-all duration-500 drop-shadow">
                        SYAKA.GIFT
                    </h1>
                    <p id="logoSubtitle" class="text-xs text-white/80 transition-all duration-500 drop-shadow">
                        Premium Florist
                    </p>
                </div>
            </a>

            {{-- MENU DESKTOP (Sembunyi di HP) --}}
            <div class="hidden lg:flex items-center gap-8">
                <a href="{{ route('shop.index') }}"
                    class="nav-link font-medium transition drop-shadow pb-1 {{ request()->is('/') ? 'text-white border-b-2 border-white' : 'text-white/90 hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('shop.katalog') }}"
                    class="nav-link font-medium transition drop-shadow pb-1 {{ request()->is('katalog*') ? 'text-white border-b-2 border-white' : 'text-white/90 hover:text-white' }}">
                    Katalog Produk
                </a>
                <a href="{{ route('shop.riwayat') ?? '#' }}"
                    class="nav-link font-medium transition drop-shadow pb-1 {{ request()->is('riwayat*') || request()->is('lacak*') ? 'text-white border-b-2 border-white' : 'text-white/90 hover:text-white' }}">
                    Riwayat Pesanan
                </a>
            </div>

            {{-- SEARCH BAR & RIGHT MENU (Sembunyi di HP) --}}
            <div class="hidden md:flex items-center gap-4">
                <form action="{{ route('shop.index') }}" method="GET" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buket..."
                        class="w-36 lg:w-48 py-2 pl-9 pr-4 bg-white/20 backdrop-blur-md text-white placeholder-white/70 text-xs rounded-full border border-white/30 focus:outline-none focus:ring-2 focus:ring-[#9A7F69] focus:border-[#9A7F69] focus:bg-white/30 focus:w-56 transition-all duration-300 shadow-inner"
                        style="outline: none !important;">
                    <svg class="w-4 h-4 text-white/70 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </form>

                <a href="{{ route('shop.cart') ?? '#' }}" id="cartIcon"
                    class="relative p-3 bg-white/20 backdrop-blur-md rounded-full text-white hover:bg-white/30 transition shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    @php $cartCount = auth()->check() ? \App\Models\Keranjang::jumlahItem(auth()->id()) : 0; @endphp
                    @if($cartCount > 0)
                        <span
                            class="absolute -top-1 -right-1 bg-[#9A7F69] text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-white">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @guest
                    <a id="loginBtn" href="{{ route('login') }}"
                        class="px-5 py-2.5 rounded-full bg-[#9A7F69] text-white text-xs font-semibold shadow-lg transition-all duration-300 hover:bg-[#856b56]">
                        Masuk
                    </a>
                @endguest

                @auth
                    <div x-data="{ open:false }" class="relative">
                        <button @click="open=!open"
                            class="flex items-center gap-2 bg-white/20 backdrop-blur-lg rounded-full px-3 py-1.5 text-white hover:bg-white/30 transition shadow-lg">
                            <div
                                class="w-8 h-8 rounded-full bg-[#EBE2DA] text-[#9A7F69] flex items-center justify-center font-bold text-xs shadow">
                                {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="font-medium text-xs">
                                {{ auth()->user()->nama ?? auth()->user()->name }}
                            </span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition @click.outside="open=false"
                            class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl overflow-hidden py-2 z-50 text-gray-800">
                            <a href="{{ route('profile.edit') }}"
                                class="block px-5 py-3 hover:bg-gray-100 text-xs font-medium">
                                Profil Saya
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-5 py-3 text-red-600 hover:bg-red-50 text-xs font-medium">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>

            {{-- TOMBOL MOBILE MENU (Hanya muncul di HP) --}}
            <div class="flex md:hidden items-center gap-4">
                {{-- Keranjang tetap dimunculkan di luar menu HP agar pembeli mudah melihat --}}
                <a href="{{ route('shop.cart') ?? '#' }}" class="relative text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    @if($cartCount > 0)
                        <span
                            class="absolute -top-1 -right-1 bg-white text-[#9A7F69] text-[9px] font-bold px-1.5 py-0.5 rounded-full">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- Tombol Hamburger (Buka/Tutup) --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-white focus:outline-none p-1">
                    <svg x-show="!mobileMenuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        {{-- PANEL MENU MOBILE (Dropdown dari atas ke bawah) --}}
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="md:hidden bg-white/95 backdrop-blur-xl rounded-2xl p-5 mb-4 shadow-xl border border-gray-100"
            style="display: none;">

            <div class="flex flex-col space-y-4">
                <a href="{{ route('shop.index') }}"
                    class="text-gray-800 font-bold border-b border-gray-100 pb-2">Beranda</a>
                <a href="{{ route('shop.katalog') }}"
                    class="text-gray-800 font-bold border-b border-gray-100 pb-2">Katalog Produk</a>
                <a href="{{ route('shop.riwayat') ?? '#' }}"
                    class="text-gray-800 font-bold border-b border-gray-100 pb-2">Riwayat Pesanan</a>

                <form action="{{ route('shop.index') }}" method="GET" class="pt-2">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buket..."
                            class="w-full py-2.5 pl-10 pr-4 bg-gray-100 text-gray-800 text-sm rounded-xl border-none focus:ring-2 focus:ring-[#9A7F69]">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </form>

                <div class="pt-4 flex flex-col gap-3">
                    @guest
                        <a href="{{ route('login') }}"
                            class="w-full text-center py-3 rounded-xl bg-[#9A7F69] text-white font-bold text-sm">Masuk /
                            Daftar</a>
                    @endguest
                    @auth
                        <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl">
                            <div
                                class="w-10 h-10 rounded-full bg-[#EBE2DA] text-[#9A7F69] flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-gray-800 text-sm">
                                    {{ auth()->user()->nama ?? auth()->user()->name }}</p>
                                <a href="{{ route('profile.edit') }}" class="text-[11px] text-gray-500 underline">Lihat
                                    Profil</a>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                class="w-full text-center py-2.5 rounded-xl border border-red-200 text-red-600 font-bold text-sm bg-red-50">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>