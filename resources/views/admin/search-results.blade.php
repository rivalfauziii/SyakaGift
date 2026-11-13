<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Hasil Pencarian: "{{ $keyword }}"</h2>
            <p class="text-sm text-gray-500 mt-1">Menampilkan hasil kecocokan data dari seluruh fitur toko Syaka.gift.
            </p>
        </div>

        <div class="space-y-8">

            <!-- 1. HASIL PESANAN -->
            <div class="bg-white border border-[#E8E2D9] rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                    📦 Pesanan <span
                        class="text-xs bg-[#8B624A] text-white px-2.5 py-0.5 rounded-full">{{ count($pesanans) }}</span>
                </h3>
                @if(count($pesanans) > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($pesanans as $pesanan)
                            <div class="py-3 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $pesanan->nomor_pesanan }}</p>
                                    <p class="text-xs text-gray-500">Penerima:
                                        {{ $pesanan->alamat->nama_penerima ?? 'Pelanggan' }} | Status:
                                        {{ $pesanan->status_pesanan }}</p>
                                </div>
                                <a href="{{ route('admin.pesanan.show', $pesanan->id) }}"
                                    class="text-xs bg-[#8B624A] text-white px-3 py-1.5 rounded-lg font-bold hover:bg-[#5C4033] transition">Detail</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic">Tidak ada pesanan yang cocok dengan kata kunci ini.</p>
                @endif
            </div>

            <!-- 2. HASIL PRODUK -->
            <div class="bg-white border border-[#E8E2D9] rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                    💐 Produk <span
                        class="text-xs bg-[#8B624A] text-white px-2.5 py-0.5 rounded-full">{{ count($produks) }}</span>
                </h3>
                @if(count($produks) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($produks as $produk)
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl border border-gray-100">
                                <img src="{{ asset('storage/' . $produk->gambar) }}"
                                    class="w-12 h-12 object-cover rounded-lg border">
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-gray-900 text-sm truncate">{{ $produk->nama_produk }}</p>
                                    <p class="text-xs text-gray-500">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                    class="text-xs text-[#8B624A] font-bold hover:underline">Edit</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic">Tidak ada produk yang cocok dengan kata kunci ini.</p>
                @endif
            </div>

            <!-- 3. HASIL KATEGORI -->
            <div class="bg-white border border-[#E8E2D9] rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                    🏷️ Kategori <span
                        class="text-xs bg-[#8B624A] text-white px-2.5 py-0.5 rounded-full">{{ count($kategoris) }}</span>
                </h3>
                @if(count($kategoris) > 0)
                    <div class="flex flex-wrap gap-3">
                        @foreach($kategoris as $kategori)
                            <div class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-800">
                                {{ $kategori->nama_kategori }}
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic">Tidak ada kategori yang cocok dengan kata kunci ini.</p>
                @endif
            </div>

            <!-- 4. HASIL PELANGGAN -->
            <div class="bg-white border border-[#E8E2D9] rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-gray-900 text-base mb-4 flex items-center gap-2">
                    👤 Pelanggan <span
                        class="text-xs bg-[#8B624A] text-white px-2.5 py-0.5 rounded-full">{{ count($pelanggans) }}</span>
                </h3>
                @if(count($pelanggans) > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($pelanggans as $pelanggan)
                            <div class="py-3 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $pelanggan->name ?? $pelanggan->nama }}</p>
                                    <p class="text-xs text-gray-500">{{ $pelanggan->email }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-400 italic">Tidak ada pelanggan yang cocok dengan kata kunci ini.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>