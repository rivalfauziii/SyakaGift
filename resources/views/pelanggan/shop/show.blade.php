@extends('layouts.pelanggan')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Breadcrumb Menu -->
        <a href="{{ route('shop.index') }}"
            class="inline-flex items-center text-sm text-gray-500 hover:text-[#9A7F69] mb-8 font-medium transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            Kembali ke Katalog
        </a>

        <div class="bg-white rounded-[2rem] p-6 sm:p-10 shadow-sm border border-gray-100 flex flex-col md:flex-row gap-10">

            <!-- Kiri: Galeri Gambar & Slider (Bisa diklik/slide & dinamis) -->
            <div class="w-full md:w-1/2 flex flex-col-reverse sm:flex-row gap-4">

                <!-- Daftar Thumbnail Galeri (Kiri gambar utama) -->
                <div class="flex sm:flex-col gap-3 overflow-x-auto sm:overflow-y-auto sm:w-24 shrink-0 no-scrollbar">

                    <!-- 1. Thumbnail Gambar Utama -->
                    @if($produk->gambar)
                        <button onclick="changeMainImage('{{ asset('storage/' . $produk->gambar) }}')"
                            class="relative w-20 h-24 shrink-0 rounded-xl overflow-hidden border-2 border-transparent focus:border-[#9A7F69] transition-all bg-[#F8F6F3]">
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-full h-full object-cover">
                        </button>
                    @endif

                    <!-- 2. Thumbnail Galeri Tambahan (Dari relasi produkGambars) -->
                    @if(isset($produk->produkGambars) && $produk->produkGambars->count() > 0)
                        @foreach($produk->produkGambars as $galeri)
                            <button onclick="changeMainImage('{{ asset('storage/' . $galeri->nama_file_gambar) }}')"
                                class="relative w-20 h-24 shrink-0 rounded-xl overflow-hidden border-2 border-transparent focus:border-[#9A7F69] transition-all opacity-70 hover:opacity-100 bg-[#F8F6F3]">
                                <img src="{{ asset('storage/' . $galeri->nama_file_gambar) }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    @endif
                </div>

                <!-- Gambar Utama Besar -->
                <div class="w-full rounded-3xl overflow-hidden h-[500px] bg-[#F8F6F3] relative">
                    @if($produk->gambar)
                        <img id="mainImage" src="{{ asset('storage/' . $produk->gambar) }}"
                            class="w-full h-full object-cover transition-opacity duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">Tidak ada gambar</div>
                    @endif

                    <!-- Badge Habis jika stok 0 -->
                    @if($produk->stok == 0)
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <span
                                class="text-white text-base font-bold tracking-widest uppercase bg-black/60 px-5 py-2 rounded-xl">Stok
                                Habis</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kanan: Detail & Form Add to Cart -->
            <div class="w-full md:w-1/2 flex flex-col justify-center">

                <span
                    class="inline-block border border-gray-200 text-gray-500 text-xs font-bold px-3 py-1 rounded-full w-max mb-4">
                    {{ $produk->kategori->nama_kategori ?? 'Kategori' }}
                </span>

                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $produk->nama_produk }}</h1>
                <p class="text-2xl font-bold text-gray-800 mb-6">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>

                <!-- Kotak Deskripsi -->
                <div class="bg-[#FBF9F6] p-5 rounded-2xl mb-6 border border-[#F0EBE1]">
                    <h4 class="text-xs font-bold text-gray-900 mb-2 uppercase tracking-wider">Deskripsi</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $produk->deskripsi ?? 'Buket bunga premium yang dirangkai khusus. Cocok untuk hadiah perayaan, hari jadi, atau sekadar memberi kejutan manis untuk orang terkasih.' }}
                    </p>
                </div>

                <!-- Indikator Stok Real-Time dari Database Admin -->
                <p class="text-sm text-gray-500 font-medium mb-4">
                    Stok tersedia:
                    @if($produk->stok == 0)
                        <span class="text-red-500 font-bold">Stok Habis</span>
                    @elseif($produk->stok <= 5)
                        <span class="text-amber-600 font-bold">Tersedia: {{ $produk->stok }} (Terbatas!)</span>
                    @else
                        <span class="text-gray-900 font-bold">Tersedia: {{ $produk->stok }}</span>
                    @endif
                </p>

                <!-- Form Transaksi -->
                <form action="{{ route('shop.add', $produk->id) }}" method="POST" class="mt-auto">
                    @csrf

                    <!-- Kuantitas -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Jumlah</label>
                        <div class="flex items-center w-max bg-gray-50 border border-gray-200 rounded-xl p-1">
                            <button type="button" onclick="decrementQty()"
                                class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-white rounded-lg transition">-</button>

                            <input type="number" id="qtyInput" name="quantity" value="1" min="1"
                                max="{{ $produk->stok > 0 ? $produk->stok : 1 }}"
                                class="w-12 text-center bg-transparent border-0 text-sm font-bold focus:ring-0 p-0 text-gray-800"
                                readonly>

                            <button type="button" onclick="incrementQty({{ $produk->stok }})"
                                class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-white rounded-lg transition">+</button>
                        </div>
                    </div>

                    <!-- Tombol Action -->
                    <div class="flex flex-col gap-3 mt-2">
                        <!-- Tombol Beli Sekarang (Langsung Checkout) -->
                        <button type="submit" name="action" value="buy_now" @if($produk->stok == 0) disabled @endif
                            class="w-full bg-[#9A7F69] text-white py-3.5 rounded-xl text-sm font-bold hover:bg-[#856D59] transition shadow-md flex justify-center items-center gap-2 disabled:bg-gray-300 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            Beli Sekarang
                        </button>

                        <!-- Tombol Tambah ke Keranjang Biasa (Hapus atribut name="action" dan value="add_cart") -->
                        <button type="submit" @if($produk->stok == 0) disabled @endif
                            class="w-full bg-white border border-[#9A7F69] text-[#9A7F69] py-3.5 rounded-xl text-sm font-bold hover:bg-[#F8F6F3] transition flex justify-center items-center gap-2 disabled:border-gray-200 disabled:text-gray-300 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                    </div>
                </form>

                <!-- Informasi Tambahan -->
                <div class="mt-8 border-t border-gray-100 pt-6">
                    <h4 class="text-sm font-bold text-gray-900 mb-3">Informasi Tambahan</h4>
                    <ul class="text-xs text-gray-500 space-y-2">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Bunga segar pilihan terbaik</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Gratis kartu ucapan</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg> Pengiriman aman & tepat waktu</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- SCRIPT INTERAKTIF (SLIDER & STOK KUANTITAS) -->
    <script>
        // Fungsi untuk mengganti gambar utama saat thumbnail galeri diklik
        function changeMainImage(imgSrc) {
            const mainImage = document.getElementById('mainImage');
            mainImage.style.opacity = '0.3';
            setTimeout(() => {
                mainImage.src = imgSrc;
                mainImage.style.opacity = '1';
            }, 150);
        }

        // Fungsi Kuantitas (+ dan -) yang dibatasi maksimal sesuai stok database
        function incrementQty(maxStok) {
            let input = document.getElementById('qtyInput');
            let currentVal = parseInt(input.value);
            if (currentVal < maxStok) {
                input.value = currentVal + 1;
            }
        }

        function decrementQty() {
            let input = document.getElementById('qtyInput');
            let currentVal = parseInt(input.value);
            if (currentVal > 1) {
                input.value = currentVal - 1;
            }
        }
    </script>
@endsection