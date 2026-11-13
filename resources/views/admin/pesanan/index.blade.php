<x-app-layout>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Kelola Pesanan Masuk</h2>
            <p class="text-sm text-gray-500 mt-1">Pantau transaksi dan perbarui status pengiriman pesanan pelanggan.</p>
        </div>

        <!-- FORM FILTER & PENCARIAN -->
        <form method="GET" action="{{ route('admin.pesanan.index') }}"
            class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">

            <!-- Dropdown Filter Status -->
            <select name="status" onchange="this.form.submit()"
                class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full sm:w-40 p-2 shadow-sm transition">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Dikirim" {{ request('status') == 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <!-- Input Filter Tanggal Pengiriman -->
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" onchange="this.form.submit()"
                class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block p-2 shadow-sm transition">

            <!-- Dropdown Filter Jam / Sesi Pengiriman -->
            <select name="waktu" onchange="this.form.submit()"
                class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full sm:w-44 p-2 shadow-sm transition">
                <option value="">Semua Jam Kirim</option>
                <option value="10.00" {{ request('waktu') == '10.00' ? 'selected' : '' }}>Sesi 1 (10.00)</option>
                <option value="14.00" {{ request('waktu') == '14.00' ? 'selected' : '' }}>Sesi 2 (14.00)</option>
            </select>

            <!-- Input Pencarian Nomor Pesanan -->
            <div class="relative w-full sm:w-56">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full pl-10 p-2 shadow-sm transition"
                    placeholder="Cari nomor...">
            </div>

            @if(request('status') || request('waktu') || request('search'))
                <a href="{{ route('admin.pesanan.index') }}"
                    class="text-xs text-[#8B624A] font-bold hover:underline whitespace-nowrap">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Sisa kode tabel daftar pesanan tetap seperti sebelumnya -->
    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead
                    class="bg-[#F8F6F3] border-b border-[#E8E2D9] text-[#5C4033] uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No. Pesanan</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Jadwal Kirim</th>
                        <th class="px-6 py-4">Total Akhir</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi / Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E2D9]">
                    @forelse ($pesanans as $pesanan)
                        <tr class="hover:bg-[#F8F6F3] transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $pesanan->nomor_pesanan }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $pesanan->user->name ?? 'Pelanggan' }}</div>
                                <div class="text-xs text-gray-500">ID: #{{ $pesanan->id_user }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 text-xs">
                                <div class="font-bold">{{ $pesanan->tanggal_pengiriman }}</div>
                                <div class="text-[#8B624A]">Sesi: Pukul {{ $pesanan->waktu_pengiriman }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                Rp {{ number_format($pesanan->total_harga_akhir, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                                        @if($pesanan->status_pesanan == 'Menunggu') bg-yellow-100 text-yellow-800
                                                        @elseif($pesanan->status_pesanan == 'Diproses') bg-blue-100 text-blue-800
                                                        @elseif($pesanan->status_pesanan == 'Dikirim') bg-purple-100 text-purple-800
                                                        @elseif($pesanan->status_pesanan == 'Selesai') bg-green-100 text-green-800
                                                        @else bg-red-100 text-red-800 @endif">
                                    {{ $pesanan->status_pesanan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 flex items-center justify-center gap-2">
                                <a href="{{ route('admin.pesanan.show', $pesanan->id) }}"
                                    class="p-2 text-[#8B624A] bg-[#F8F6F3] hover:bg-[#E8E2D9] rounded-lg transition"
                                    title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </a>

                                <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_pesanan"
                                        class="bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-xs rounded-lg p-1.5 focus:ring-[#8B624A] focus:border-[#8B624A]">
                                        <option value="Menunggu" {{ $pesanan->status_pesanan == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Diproses" {{ $pesanan->status_pesanan == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Dikirim" {{ $pesanan->status_pesanan == 'Dikirim' ? 'selected' : '' }}>
                                            Dikirim</option>
                                        <option value="Selesai" {{ $pesanan->status_pesanan == 'Selesai' ? 'selected' : '' }}>
                                            Selesai</option>
                                        <option value="Dibatalkan" {{ $pesanan->status_pesanan == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button type="submit"
                                        class="bg-[#8B624A] text-white px-3 py-1.5 rounded-lg hover:bg-[#5C4033] transition text-xs font-medium">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center bg-white">
                                <p class="text-gray-400 text-sm">Tidak ada pesanan yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>