<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
        <p class="text-sm text-gray-500 mt-1">Selamat datang kembali, {{ explode(' ', Auth::user()->nama)[0] }}. Berikut
            adalah ringkasan toko Syaka.gift Anda hari ini.</p>
    </div>

    <!-- 4 Cards Row (Dinamis) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <!-- Card 1: Pendapatan -->
        <div
            class="bg-white border border-[#E8E2D9] rounded-2xl p-5 shadow-sm relative overflow-hidden group hover:border-[#8B624A] transition">
            <div class="flex justify-between items-start mb-2 relative z-10">
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Total Pendapatan</h3>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900 relative z-10">Rp
                {{ number_format($totalPendapatan, 0, ',', '.') }}
            </div>
            <div class="flex items-center gap-1 mt-1 mb-2 relative z-10">
                <span class="text-gray-400 text-xs">Akumulasi penjualan</span>
            </div>
        </div>

        <!-- Card 2: Pesanan -->
        <div
            class="bg-white border border-[#E8E2D9] rounded-2xl p-5 shadow-sm relative overflow-hidden group hover:border-[#8B624A] transition">
            <div class="flex justify-between items-start mb-2 relative z-10">
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Total Pesanan</h3>
                <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900 relative z-10">{{ $totalPesanan }}</div>
            <div class="flex items-center gap-1 mt-1 mb-2 relative z-10">
                <span class="text-gray-400 text-xs">Pesanan masuk</span>
            </div>
        </div>

        <!-- Card 3: Pelanggan -->
        <div
            class="bg-white border border-[#E8E2D9] rounded-2xl p-5 shadow-sm relative overflow-hidden group hover:border-[#8B624A] transition">
            <div class="flex justify-between items-start mb-2 relative z-10">
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Pelanggan</h3>
                <div class="w-8 h-8 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900 relative z-10">{{ $totalPelanggan }}</div>
            <div class="flex items-center gap-1 mt-1 mb-2 relative z-10">
                <span class="text-gray-400 text-xs">Akun terdaftar</span>
            </div>
        </div>

        <!-- Card 4: Produk (Dinamis dari Database) -->
        <div
            class="bg-white border border-[#E8E2D9] rounded-2xl p-5 shadow-sm relative overflow-hidden group hover:border-[#8B624A] transition">
            <div class="flex justify-between items-start mb-2 relative z-10">
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wide">Total Produk</h3>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-gray-900 relative z-10">{{ $totalProduk }}</div>
            <div class="flex items-center gap-1 mt-1 mb-2 relative z-10">
                <span class="text-gray-400 text-xs">Katalog aktif ({{ $totalKategori }} Kategori)</span>
            </div>
        </div>
    </div>

    <!-- Area Tabel Pesanan Terbaru (Dinamis) -->
    <div class="bg-white border border-[#E8E2D9] rounded-2xl p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Pesanan Terbaru</h3>

        @if(isset($pesananTerbaru) && $pesananTerbaru->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 text-xs uppercase tracking-wider">
                            <th class="py-3 px-4 font-semibold">No. Pesanan</th>
                            <th class="py-3 px-4 font-semibold">Pelanggan</th>
                            <th class="py-3 px-4 font-semibold">Tanggal Kirim</th>
                            <th class="py-3 px-4 font-semibold">Total Akhir</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pesananTerbaru as $pesanan)
                            <tr class="text-sm text-gray-700 hover:bg-gray-50/50 transition">
                                <td class="py-3.5 px-4 font-semibold text-[#8B624A]">{{ $pesanan->nomor_pesanan }}</td>
                                <td class="py-3.5 px-4">{{ $pesanan->user->nama ?? 'Pelanggan' }}</td>
                                <td class="py-3.5 px-4">{{ $pesanan->tanggal_pengiriman }}</td>
                                <td class="py-3.5 px-4 font-bold text-gray-900">Rp
                                    {{ number_format($pesanan->total_harga_akhir, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full 
                                                {{ in_array($pesanan->status_pesanan, ['Selesai', 'paid']) ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ucfirst($pesanan->status_pesanan) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                    </path>
                </svg>
                <p class="text-gray-500 font-medium">Belum ada pesanan masuk</p>
                <p class="text-sm text-gray-400 mt-1">Transaksi pelanggan akan muncul di sini.</p>
            </div>
        @endif
    </div>
</x-app-layout>