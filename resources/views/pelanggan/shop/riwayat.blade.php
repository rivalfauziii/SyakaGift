@extends('layouts.pelanggan')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Pesanan Anda</h1>
            <p class="text-gray-500 text-sm mt-1">Pantau status pengiriman dan detail transaksi buket bunga Anda di sini.
            </p>
        </div>

        {{-- Pesan hasil aksi --}}
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-50 text-green-700 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ session('error') }}</div>
        @endif

        <!-- Sistem Tab Filter -->
        <div class="flex space-x-6 border-b border-gray-200 mb-6 overflow-x-auto scrollbar-hide">
            <button onclick="filterPesanan('semua', this)"
                class="tab-btn text-[#9A7F69] border-[#9A7F69] font-bold border-b-2 pb-2 whitespace-nowrap transition-colors">Semua</button>
            <button onclick="filterPesanan('menunggu', this)"
                class="tab-btn text-gray-500 border-transparent hover:text-[#9A7F69] border-b-2 pb-2 whitespace-nowrap transition-colors">Menunggu</button>
            <button onclick="filterPesanan('lunas', this)"
                class="tab-btn text-gray-500 border-transparent hover:text-[#9A7F69] border-b-2 pb-2 whitespace-nowrap transition-colors">Lunas
                / Diproses</button>
            <button onclick="filterPesanan('dikirim', this)"
                class="tab-btn text-gray-500 border-transparent hover:text-[#9A7F69] border-b-2 pb-2 whitespace-nowrap transition-colors">Dikirim</button>
            <button onclick="filterPesanan('selesai', this)"
                class="tab-btn text-gray-500 border-transparent hover:text-[#9A7F69] border-b-2 pb-2 whitespace-nowrap transition-colors">Selesai</button>
            <button onclick="filterPesanan('dibatalkan', this)"
                class="tab-btn text-gray-500 border-transparent hover:text-[#9A7F69] border-b-2 pb-2 whitespace-nowrap transition-colors">Dibatalkan
                / Kedaluwarsa</button>
        </div>

        <!-- Daftar Pesanan -->
        <div id="daftar-pesanan" class="space-y-6">
            @forelse($pesanans as $pesanan)
                @php
                    $status = strtolower($pesanan->status_pesanan);
                    // Kedaluwarsa dikelompokkan ke tab "Dibatalkan / Kedaluwarsa"
                    $statusFilter = $status === 'kedaluwarsa' ? 'dibatalkan' : $status;
                @endphp

                <div class="pesanan-item bg-white p-6 rounded-2xl shadow-sm border border-gray-100"
                    data-status="{{ $statusFilter }}">

                    <div class="flex justify-between items-center mb-4 border-b pb-4">
                        <div>
                            <h3 class="font-bold text-gray-900">{{ $pesanan->nomor_pesanan }}</h3>
                            <p class="text-xs text-gray-400">Dibuat pada:
                                {{ \Carbon\Carbon::parse($pesanan->created_at)->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <!-- Badge Status -->
                        <span class="px-3 py-1 text-xs font-bold rounded-full
                                                            {{ $status == 'menunggu' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                            {{ $status == 'lunas' ? 'bg-blue-100 text-blue-700' : '' }}
                                                            {{ $status == 'dikirim' ? 'bg-purple-100 text-purple-700' : '' }}
                                                            {{ $status == 'selesai' ? 'bg-green-100 text-green-700' : '' }}
                                                            {{ $status == 'dibatalkan' ? 'bg-red-100 text-red-700' : '' }}
                                                            {{ $status == 'kedaluwarsa' ? 'bg-gray-100 text-gray-600' : '' }}">
                            Status: {{ ucfirst($pesanan->status_pesanan) }}
                        </span>
                    </div>

                    <!-- Informasi Pengirim & Kartu Ucapan -->
                    <div class="mb-5 bg-[#FBF9F6] p-4 rounded-xl text-sm border border-[#F0EBE1]">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-[11px] text-gray-500 font-bold mb-1 tracking-wider">NAMA PENGIRIM:</p>
                                <p class="font-semibold text-gray-900">{{ $pesanan->nama_pengirim ?: 'Diri Sendiri' }}</p>
                            </div>
                            @if($pesanan->pesan_kartu)
                                <div>
                                    <p class="text-[11px] text-gray-500 font-bold mb-1 tracking-wider">PESAN KARTU UCAPAN:</p>
                                    <p class="italic text-gray-800 leading-relaxed">"{{ $pesanan->pesan_kartu }}"</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @foreach($pesanan->details as $detail)
                        <div class="flex items-center gap-4 mb-4">
                            @if($detail->produk && $detail->produk->gambar)
                                <img src="{{ asset('storage/' . $detail->produk->gambar) }}"
                                    class="w-16 h-16 rounded-xl object-cover border" alt="Produk">
                            @else
                                <div class="w-16 h-16 rounded-xl bg-gray-100 border"></div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900">{{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}
                                </h4>
                                <p class="text-sm text-gray-500">{{ $detail->kuantitas }}x @ Rp
                                    {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="font-bold text-gray-900">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach

                    <!-- BARU: Jadwal Kirim, Total Akhir, dan Info Kurir -->
                    <div
                        class="bg-[#F8F6F3] p-4 rounded-xl flex flex-col sm:flex-row sm:justify-between sm:items-center mt-4 gap-4">
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>
                                <span class="font-medium">Jadwal Kirim:</span> {{ $pesanan->tanggal_pengiriman }} (Sesi
                                {{ $pesanan->waktu_pengiriman }})
                            </p>
                            <!-- Menampilkan info kurir jika admin sudah mengisinya -->
                            @if($pesanan->nama_kurir || $pesanan->no_telepon_kurir)
                                <p class="text-gray-800 bg-[#E8E2D9] inline-block px-2 py-1 rounded">
                                    <span class="font-bold">Kurir:</span> {{ $pesanan->nama_kurir ?? 'Belum ada nama' }}
                                    @if($pesanan->no_telepon_kurir)
                                        - <a href="https://wa.me/{{ preg_replace('/^0/', '62', $pesanan->no_telepon_kurir) }}"
                                            target="_blank"
                                            class="text-blue-600 hover:underline font-medium">({{ $pesanan->no_telepon_kurir }})</a>
                                    @endif
                                </p>
                            @endif
                        </div>
                        <div class="font-bold text-lg text-gray-900 sm:text-right">
                            Total Akhir: Rp {{ number_format($pesanan->total_harga_akhir, 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Tombol Aksi (Bayar/Batal) -->
                    @if($status == 'menunggu')
                        <div class="mt-4 flex gap-3 justify-end">
                            <form action="{{ route('shop.cancel', $pesanan->id) }}" method="POST"
                                onsubmit="return confirm('Batalkan pesanan ini? Tindakan ini tidak dapat diurungkan.')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="px-4 py-2 text-sm text-red-600 font-bold border border-red-200 rounded-lg hover:bg-red-50">Batalkan
                                    Pesanan</button>
                            </form>
                            @if($pesanan->invoice_url)
                                <a href="{{ $pesanan->invoice_url }}" target="_blank"
                                    class="px-4 py-2 text-sm text-white font-bold bg-[#9A7F69] rounded-lg hover:bg-[#836a56]">Bayar
                                    Sekarang</a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-10 text-gray-500">Belum ada pesanan.</div>
            @endforelse
        </div>
    </div>

    <!-- Script Logika Filter Tab -->
    <script>
        function filterPesanan(statusTarget, btnElement) {
            // 1. Atur ulang gaya semua tombol tab ke mode tidak aktif
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('text-[#9A7F69]', 'border-[#9A7F69]', 'font-bold');
                btn.classList.add('text-gray-500', 'border-transparent');
            });

            // 2. Berikan gaya aktif pada tombol yang sedang diklik
            btnElement.classList.remove('text-gray-500', 'border-transparent');
            btnElement.classList.add('text-[#9A7F69]', 'border-[#9A7F69]', 'font-bold');

            // 3. Tampilkan/Sembunyikan kartu pesanan berdasarkan data-status
            document.querySelectorAll('.pesanan-item').forEach(item => {
                const itemStatus = item.getAttribute('data-status');
                if (statusTarget === 'semua' || itemStatus === statusTarget) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>
@endsection