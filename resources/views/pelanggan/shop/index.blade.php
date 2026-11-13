@extends('layouts.pelanggan')

@section('content')
    <!-- HERO SECTION FULL SCREEN DENGAN SLIDER BACKGROUND & MENYATU DENGAN NAVBAR -->
    <div class="relative min-h-[640px] lg:min-h-[720px] flex items-center justify-start overflow-hidden text-white">
        
        <!-- Slider Gambar Latar Belakang Penuh -->
        <div class="absolute inset-0 z-0">
            <!-- Slide 1 -->
            <div class="hero-bg-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100">
                <img src="images/Soldout.webp"
                    alt="Buket 1" class="w-full h-full object-cover">
            </div>
            <!-- Slide 2 -->
            <div class="hero-bg-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0">
                <img src="images/GIft.webp"
                    alt="Buket 2" class="w-full h-full object-cover">
            </div>
            <!-- Slide 3 -->
            <div class="hero-bg-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0">
                <img src="images/Edel.webp"
                    alt="Buket 3" class="w-full h-full object-cover">
            </div>

            <!-- Efek Gelap Transparan (Overlay) agar teks kontras -->
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent"></div>
        </div>

        <!-- Konten Utama di Sisi Kiri -->
        <div class="relative z-10 max-w-7xl mx-auto px-6 w-full py-32">
            <div class="max-w-2xl">
                
                <!-- Badge dengan nuansa warna #9A7F69 transparan -->
                <div class="inline-block px-4 py-1.5 rounded-full bg-[#9A7F69]/40 backdrop-blur-md text-white text-xs font-semibold mb-6 border border-white/20 shadow-sm">
                    ✨ Syaka.gift Signature Collection
                </div>

                <!-- Judul Besar -->
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold tracking-tight leading-none mb-6">
                    Buket Bunga untuk <br>Setiap Momen
                </h1>

                <!-- Deskripsi -->
                <p class="text-gray-200 text-base md:text-lg font-light leading-relaxed mb-8 max-w-xl">
                    Website resmi pusat buket bunga dan kado eksklusif. Bersama kami, hadirkan keindahan, ungkapan kasih sayang, dan momen tak terlupakan bagi orang tercinta.
                </p>

                <!-- Tombol Aksi Pill Style -->
                <div class="flex flex-wrap gap-4 items-center">
                    <a href="#katalog" class="px-8 py-3.5 rounded-full bg-[#FAF8F5] text-gray-900 text-sm font-bold shadow-xl hover:bg-white transition-all transform hover:-translate-y-0.5">
                        Jelajahi Katalog
                    </a>
                    <a href="{{ route('shop.index') }}" class="px-8 py-3.5 rounded-full border border-white/60 text-white text-sm font-bold hover:bg-white/10 transition-all backdrop-blur-sm">
                        Tentang Kami
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- AREA KATALOG PRODUK DI BAWAHNYA -->
    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <!-- FILTER KATEGORI -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('shop.index') }}"
                class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all {{ request('kategori') == '' ? 'bg-[#9A7F69] text-white shadow-md' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50' }}">
                Semua
            </a>
            @foreach($kategoris as $kat)
                <a href="{{ route('shop.index', ['kategori' => $kat->id]) }}"
                    class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all {{ request('kategori') == $kat->id ? 'bg-[#9A7F69] text-white shadow-md' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50' }}">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>

        <!-- GRID PRODUK -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-x-6 gap-y-12">
            @forelse($produks as $produk)
                <div class="group relative flex flex-col">
                    <a href="{{ route('shop.show', $produk->id) }}" class="block {{ $produk->stok == 0 ? 'opacity-75' : '' }}">

                        <!-- Gambar Produk -->
                        <div class="relative w-full aspect-square bg-[#F8F6F3] overflow-hidden rounded-2xl shadow-sm">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                    class="object-cover w-full h-full transition-transform duration-700 ease-in-out {{ $produk->stok > 0 ? 'group-hover:scale-105' : 'grayscale' }}">
                            @endif

                            @if($produk->stok > 0)
                                <!-- Badge Label New menggunakan warna #9A7F69 -->
                                <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-[#9A7F69] text-[11px] font-bold px-3 py-1 rounded-full shadow-sm">
                                    New
                                </span>
                            @else
                                <span class="absolute top-3 left-3 bg-red-50 text-red-600 border border-red-100 text-[11px] font-medium px-3 py-1 rounded-full">
                                    Sold Out
                                </span>
                            @endif
                        </div>

                        <!-- Info Produk -->
                        <div class="mt-4 text-left">
                            <h3 class="text-[15px] font-medium text-gray-900 truncate">
                                {{ $produk->nama_produk }}
                            </h3>

                            <div class="mt-1.5 flex justify-between items-center">
                                <span class="text-[15px] font-semibold text-gray-900">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </span>

                                @if($produk->stok == 0)
                                    <span class="text-[12px] text-red-500 font-medium tracking-wide">Stok Habis</span>
                                @else
                                    <span class="text-[12px] text-gray-500 font-medium tracking-wide">Tersedia: {{ $produk->stok }}</span>
                                @endif
                            </div>
                        </div>

                    </a>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-gray-400 font-medium text-sm">Koleksi buket belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT UNTUK SLIDER FOTO OTOMATIS -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const bgSlides = document.querySelectorAll('.hero-bg-slide');
            if (bgSlides.length === 0) return;
            
            let currentBgIndex = 0;

            function nextBackgroundSlide() {
                bgSlides[currentBgIndex].classList.remove('opacity-100');
                bgSlides[currentBgIndex].classList.add('opacity-0');

                currentBgIndex = (currentBgIndex + 1) % bgSlides.length;

                bgSlides[currentBgIndex].classList.remove('opacity-0');
                bgSlides[currentBgIndex].classList.add('opacity-100');
            }

            // Ganti foto latar belakang setiap 4 detik (4000ms)
            setInterval(nextBackgroundSlide, 4000);
        });
    </script>
@endsection