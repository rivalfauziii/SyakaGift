<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">Laporan Penjualan & Stok</h1>
                <p class="text-sm text-gray-500 mt-1">Filter dan pantau performa transaksi serta ketersediaan produk.
                </p>
            </div>
        </div>

        <!-- Form Filter & Tombol Download -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6 flex flex-col sm:flex-row justify-between items-end gap-4">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end w-full">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Laporan</label>
                    <select name="jenis" class="w-full text-sm border-gray-300 rounded-xl focus:ring-[#9A7F69] focus:border-[#9A7F69]">
                        <option value="penjualan" {{ request('jenis') == 'penjualan' ? 'selected' : '' }}>Laporan Penjualan</option>
                        <option value="stok" {{ request('jenis') == 'stok' ? 'selected' : '' }}>Laporan Stok Produk</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full text-sm border-gray-300 rounded-xl focus:ring-[#9A7F69] focus:border-[#9A7F69]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full text-sm border-gray-300 rounded-xl focus:ring-[#9A7F69] focus:border-[#9A7F69]">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="w-full bg-[#9A7F69] text-white py-2.5 px-4 rounded-xl text-sm font-bold hover:bg-[#856D59] transition">
                        Filter
                    </button>
                    <a href="{{ route('admin.laporan.index') }}" class="bg-gray-100 text-gray-600 py-2.5 px-4 rounded-xl text-sm font-bold hover:bg-gray-200 transition text-center flex items-center justify-center">
                        Reset
                    </a>
                </div>
            </form>

            <!-- Tombol Cetak / Download PDF -->
            <div class="w-full sm:w-auto flex-shrink-0">
                <a href="{{ route('admin.laporan.pdf', request()->all()) }}" target="_blank" class="w-full sm:w-auto bg-gray-900 text-white py-2.5 px-5 rounded-xl text-sm font-bold hover:bg-gray-800 transition flex items-center justify-center gap-2 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Cetak / Simpan PDF
                </a>
            </div>
        </div>

        <!-- Tabel Hasil Laporan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                @if(request('jenis', 'penjualan') === 'penjualan')
                    <!-- TABEL LAPORAN PENJUALAN -->
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 font-bold border-b border-gray-100">
                                <th class="p-4">No. Pesanan</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4">Pelanggan</th>
                                <th class="p-4">Total Akhir</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse($data as $pesanan)
                                <tr>
                                    <td class="p-4 font-bold text-gray-900">{{ $pesanan->nomor_pesanan }}</td>
                                    <td class="p-4 text-xs text-gray-500">{{ $pesanan->created_at->format('d M Y, H:i') }}</td>
                                    <td class="p-4">{{ $pesanan->user->name ?? 'Tamu' }}</td>
                                    <td class="p-4 font-bold text-[#9A7F69]">Rp
                                        {{ number_format($pesanan->total_harga_akhir, 0, ',', '.') }}</td>
                                    <td class="p-4">
                                        <span
                                            class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold border border-emerald-200">
                                            {{ $pesanan->status_pesanan }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400">Tidak ada data penjualan pada rentang
                                        tanggal tersebut.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <!-- TABEL LAPORAN STOK -->
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 font-bold border-b border-gray-100">
                                <th class="p-4">Nama Produk</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Harga Satuan</th>
                                <th class="p-4">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse($data as $produk)
                                <tr>
                                    <td class="p-4 font-bold text-gray-900">{{ $produk->nama_produk }}</td>
                                    <td class="p-4 text-gray-500">{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                                    <td class="p-4">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                    <td class="p-4">
                                        <span
                                            class="px-2.5 py-1 rounded-full text-xs font-bold 
                                                    {{ $produk->stok > 5 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                            {{ $produk->stok }} Unit
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-400">Tidak ada produk ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>