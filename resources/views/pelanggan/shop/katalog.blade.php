@extends('layouts.pelanggan')

@section('content')
    <!-- UBAH pt-32 MENJADI pt-24 ATAU pt-20 AGAR POSISINYA LEBIH KE ATAS -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16">

        <!-- Judul Halaman -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-serif font-bold text-gray-900 mb-2">Katalog Produk</h1>
            <p class="text-gray-500 text-xs md:text-sm font-light">
                Pilih rangkaian buket bunga dan kado eksklusif terbaik untuk momen spesial Anda.
            </p>
        </div>

        <!-- FILTER KATEGORI -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <a href="{{ route('shop.katalog') }}"
                class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all {{ request('kategori') == '' ? 'bg-[#9A7F69] text-white shadow-md' : 'bg-white text-gray-500 border border-gray-200 hover:bg-gray-50' }}">
                Semua Koleksi
            </a>
            @foreach($kategoris as $kat)
                <a href="{{ route('shop.katalog', ['kategori' => $kat->id]) }}"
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
                    <p class="text-gray-400 font-medium text-sm">Belum ada produk yang ditemukan dalam kategori ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection