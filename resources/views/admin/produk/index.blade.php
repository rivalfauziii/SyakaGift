<x-app-layout>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Katalog Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data barang dagangan toko Syaka.gift Anda.</p>
        </div>

        <!-- FORM FILTER & PENCARIAN -->
        <form method="GET" action="{{ route('admin.produk.index') }}"
            class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">

            <!-- Dropdown Filter Kategori -->
            <select name="kategori" onchange="this.form.submit()"
                class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full sm:w-44 p-2 shadow-sm transition">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <!-- Dropdown Filter Stok Menipis -->
            <select name="filter_stok" onchange="this.form.submit()"
                class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full sm:w-44 p-2 shadow-sm transition">
                <option value="">Semua Stok</option>
                <option value="menipis" {{ request('filter_stok') == 'menipis' ? 'selected' : '' }}>Stok Menipis (<
                        3)</option>
            </select>

            <!-- Input Pencarian Produk -->
            <div class="relative w-full sm:w-56">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full pl-10 p-2 shadow-sm transition"
                    placeholder="Cari produk...">
            </div>

            @if(request('kategori') || request('filter_stok') || request('search'))
                <a href="{{ route('admin.produk.index') }}"
                    class="text-xs text-[#8B624A] font-bold hover:underline whitespace-nowrap">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- TABEL DAFTAR PRODUK -->
    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead
                    class="bg-[#F8F6F3] border-b border-[#E8E2D9] text-[#5C4033] uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Informasi Produk</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E2D9]">
                    @forelse ($produks as $index => $produk)
                        <tr class="hover:bg-[#F8F6F3] transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                @if($produk->gambar)
                                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}"
                                        class="w-12 h-12 object-cover rounded-xl border border-[#E8E2D9]">
                                @else
                                    <div
                                        class="w-12 h-12 bg-gray-100 flex items-center justify-center text-[10px] text-gray-400 rounded-xl border border-[#E8E2D9]">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $produk->nama_produk }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                            @if($produk->stok < 3) bg-red-100 text-red-700 animate-pulse 
                                            @else bg-green-100 text-green-800 @endif">
                                    {{ $produk->stok }} Pcs
                                </span>
                            </td>
                            <td class="px-6 py-4 flex items-center justify-center gap-2">
                                <a href="{{ route('admin.produk.edit', $produk->id) }}"
                                    class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition"
                                    title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition"
                                        title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center bg-white">
                                <p class="text-gray-400 text-sm">Tidak ada produk yang sesuai dengan filter atau pencarian
                                    Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-[#E8E2D9] text-sm text-gray-500">
            Menampilkan seluruh data produk
        </div>
    </div>
</x-app-layout>