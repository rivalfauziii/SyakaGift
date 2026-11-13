@extends('layouts.pelanggan')

@section('content')
    @php
        $ONGKIR = 15000; // harus sama dengan $ongkir di CheckoutController
        $cartItems = $cart ?? [];
        $stokMap = !empty($cartItems)
            ? \App\Models\Produk::whereIn('id', array_keys($cartItems))->pluck('stok', 'id')
            : collect();
    @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

        <!-- Notifikasi -->
        @if(isset($warning))
            <div class="mb-6 p-4 bg-yellow-50 text-yellow-800 rounded-2xl text-sm border border-yellow-200 font-medium">
                {{ $warning }}</div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-2xl text-sm border border-red-200 font-medium">
                {{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-2xl text-sm border border-red-200 font-medium">
                {{ $errors->first() }}</div>
        @endif

        @if(session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-2xl text-sm border border-emerald-200 font-medium flex items-center justify-between shadow-xs transition-all duration-300">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-400 hover:text-emerald-700 font-bold">&times;</button>
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Kiri: Daftar Produk -->
                <div class="lg:w-2/3 space-y-4">
                    @php $total = 0;
                    $totalItem = 0; @endphp
                    @foreach($cartItems as $id => $details)
                        @php
                            $subtotal = $details['harga'] * $details['quantity'];
                            $total += $subtotal;
                            $totalItem += $details['quantity'];
                            $stok = (int) ($stokMap[$id] ?? 0);
                            $maksimal = $details['quantity'] >= $stok;
                            $minimal = $details['quantity'] <= 1;
                        @endphp
                        <div
                            class="bg-white rounded-2xl p-6 border border-[#F0EBE1] shadow-sm relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 transition hover:shadow-md">

                            <!-- Tombol Hapus -->
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="absolute top-4 right-4 sm:static">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus produk ini dari keranjang?')"
                                    class="text-red-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition"
                                    title="Hapus produk">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </form>

                            <!-- Gambar & Info Produk -->
                            <div class="flex items-center gap-5">
                                <div
                                    class="w-24 h-24 bg-[#FBF9F6] rounded-2xl overflow-hidden flex-shrink-0 border border-[#F0EBE1]">
                                    @if(isset($details['gambar']) && $details['gambar'])
                                        <img src="{{ asset('storage/' . $details['gambar']) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">Foto</div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-base mb-1">{{ $details['nama_produk'] }}</h3>
                                    <span
                                        class="inline-block bg-[#FBF9F6] border border-[#F0EBE1] text-[#9A7F69] text-xs font-semibold px-3 py-0.5 rounded-full mb-2">
                                        Buket Pilihan
                                    </span>
                                    <p class="text-gray-900 font-extrabold text-sm">Rp
                                        {{ number_format($details['harga'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-400 mt-1">Stok tersedia: {{ $stok }}</p>
                                </div>
                            </div>

                            <!-- Kontrol Jumlah -->
                            <div
                                class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-8 pt-4 sm:pt-0 border-t sm:border-t-0 border-gray-100">

                                <div class="flex items-center bg-[#FBF9F6] border border-[#F0EBE1] rounded-full p-1 shadow-xs">
                                    <!-- Kurang (-) -->
                                    <form action="{{ route('cart.update', $id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="{{ max(1, $details['quantity'] - 1) }}">
                                        <button type="submit" @disabled($minimal)
                                            class="w-8 h-8 flex items-center justify-center rounded-full bg-white text-gray-600 hover:bg-gray-100 shadow-xs transition font-bold text-sm disabled:opacity-40 disabled:cursor-not-allowed">
                                            &minus;
                                        </button>
                                    </form>

                                    <span class="w-10 text-center font-bold text-gray-800 text-sm">
                                        {{ $details['quantity'] }}
                                    </span>

                                    <!-- Tambah (+) -->
                                    <form action="{{ route('cart.update', $id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="{{ $details['quantity'] + 1 }}">
                                        <button type="submit" @disabled($maksimal)
                                            class="w-8 h-8 flex items-center justify-center rounded-full bg-white text-gray-600 hover:bg-gray-100 shadow-xs transition font-bold text-sm disabled:opacity-40 disabled:cursor-not-allowed">
                                            &#43;
                                        </button>
                                    </form>
                                </div>

                                <!-- Subtotal Per Produk -->
                                <div class="text-right min-w-[100px]">
                                    <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold mb-0.5">Subtotal</p>
                                    <p class="font-extrabold text-gray-900 text-base">Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Kanan: Ringkasan Pesanan -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-2xl p-6 border border-[#F0EBE1] shadow-sm sticky top-28 space-y-4">
                        <h3 class="font-bold text-gray-900 text-base mb-2">Ringkasan Pesanan</h3>

                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal ({{ $totalItem }} item)</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 pb-4 border-b border-gray-100">
                            <span>Ongkos Kirim</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($ONGKIR, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-extrabold text-gray-900 pt-2 mb-6">
                            <span>Total</span>
                            <span class="text-gray-900">Rp {{ number_format($total + $ONGKIR, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('shop.checkout') }}"
                            class="w-full block text-center bg-[#9A7F69] text-white py-3.5 rounded-xl font-bold hover:bg-[#856D59] transition shadow-md">
                            Lanjut ke Checkout &rarr;
                        </a>
                        <a href="{{ route('shop.index') }}"
                            class="w-full block text-center bg-white border border-[#9A7F69] text-[#9A7F69] py-3.5 rounded-xl font-bold hover:bg-[#FBF9F6] transition">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>

            </div>
        @else
            <!-- Keranjang Kosong -->
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-[#F0EBE1] shadow-sm">
                <div
                    class="w-16 h-16 bg-[#FBF9F6] rounded-full flex items-center justify-center mx-auto mb-4 border border-[#F0EBE1]">
                    <svg class="w-8 h-8 text-[#9A7F69]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Keranjang Belanja Anda Kosong</h3>
                <p class="text-gray-500 text-sm mb-6 max-w-sm mx-auto">Yuk pilih buket bunga tercantik untuk orang spesial Anda
                    sekarang!</p>
                <a href="{{ route('shop.index') }}"
                    class="inline-block bg-[#9A7F69] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#856D59] transition shadow-md">
                    Mulai Belanja &rarr;
                </a>
            </div>
        @endif
    </div>
@endsection