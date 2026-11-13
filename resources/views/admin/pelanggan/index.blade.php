<x-app-layout>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Data Pelanggan</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar akun dan ringkasan aktivitas belanja pelanggan Syaka.gift.</p>
        </div>
    </div>

    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead
                    class="bg-[#F8F6F3] border-b border-[#E8E2D9] text-[#5C4033] uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Lengkap & Email</th>
                        <th class="px-6 py-4 text-center">Total Pesanan</th>
                        <th class="px-6 py-4">Status Pesanan Terakhir</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E2D9]">
                    @forelse ($pelanggans as $index => $pelanggan)
                        <tr class="hover:bg-[#F8F6F3] transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4">
                                <!-- Ubah $pelanggan->name sesuai dengan nama kolom di tabel users Anda (bisa name / nama_lengkap) -->
                                <div class="font-semibold text-gray-900">
                                    {{ $pelanggan->name ?? $pelanggan->nama ?? 'Pelanggan' }}</div>
                                <div class="text-xs text-gray-500">{{ $pelanggan->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="bg-[#F8F6F3] text-[#8B624A] font-bold px-3 py-1 rounded-full text-xs border border-[#E8E2D9]">
                                    {{ $pelanggan->pesenans_count ?? 0 }} Transaksi
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $latestOrder = $pelanggan->pesenans->first();
                                @endphp

                                @if($latestOrder)
                                    <div class="text-xs font-bold text-gray-900">{{ $latestOrder->nomor_pesanan }}</div>
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold 
                                                                            @if($latestOrder->status_pesanan == 'Menunggu') bg-yellow-100 text-yellow-800
                                                                            @elseif($latestOrder->status_pesanan == 'Diproses') bg-blue-100 text-blue-800
                                                                            @elseif($latestOrder->status_pesanan == 'Dikirim') bg-purple-100 text-purple-800
                                                                            @elseif($latestOrder->status_pesanan == 'Selesai') bg-green-100 text-green-800
                                                                            @else bg-red-100 text-red-800 @endif">
                                        {{ $latestOrder->status_pesanan }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 italic">Belum ada transaksi</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($latestOrder)
                                    <a href="{{ route('admin.pesanan.show', $latestOrder->id) }}"
                                        class="inline-flex items-center gap-1.5 bg-[#8B624A] text-white px-3 py-1.5 rounded-lg hover:bg-[#5C4033] transition text-xs font-medium">
                                        Cek Pesanan
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center bg-white">
                                <p class="text-gray-400 text-sm">Belum ada data pelanggan terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-6 py-4 border-t border-[#E8E2D9] text-sm text-gray-500">
            Menampilkan total {{ $pelangganCount ?? count($pelanggans) }} akun pelanggan.
        </div>
    </div>
</x-app-layout>