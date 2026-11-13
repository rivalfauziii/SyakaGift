<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Tombol Navigasi & Aksi (Disembunyikan saat cetak) -->
        <div class="flex justify-between items-center mb-6 no-print">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Detail Pesanan: {{ $pesanan->nomor_pesanan }}</h2>
                <p class="text-sm text-gray-500">Dibuat pada: {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- TOMBOL CETAK RESI -->
                <a href="{{ route('admin.pesanan.cetak', $pesanan->id) }}" target="_blank"
                    class="bg-[#8B624A] text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-[#5C4033] transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                        </path>
                    </svg>
                    Cetak Resi / Label
                </a>

                <a href="{{ route('admin.pesanan.index') }}"
                    class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-sm font-bold hover:bg-gray-200 transition">
                    &larr; Kembali
                </a>
            </div>
        </div>

        @if(session('success'))
            <div
                class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-medium no-print">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium no-print">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kiri: KARTU RESI / LABEL PENGIRIMAN (Fokus Utama yang Dicetak) -->
            <div class="lg:col-span-2 space-y-6">

                <div id="print-resi"
                    class="bg-white rounded-2xl p-6 border-2 border-dashed border-[#8B624A] shadow-sm space-y-4">
                    <!-- Header Resi -->
                    <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                        <div>
                            <h1 class="text-xl font-black text-[#5C4033] tracking-wider">Syaka.gift</h1>
                            <p class="text-[10px] text-gray-500 uppercase tracking-widest">Florist & Gift Delivery</p>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-xs font-bold bg-[#F8F6F3] text-[#8B624A] px-3 py-1 rounded-lg border border-[#E8E2D9]">
                                {{ $pesanan->nomor_pesanan }}
                            </span>
                        </div>
                    </div>

                    <!-- Informasi Pengirim & Penerima -->
                    <div class="grid grid-cols-2 gap-4 text-sm bg-[#F8F6F3] p-4 rounded-xl border border-[#E8E2D9]">
                        <div>
                            <p class="text-[11px] text-gray-400 font-semibold uppercase">Pengirim:</p>
                            <!-- BARU: Logika Nama Pengirim Dinamis -->
                            <p class="font-bold text-gray-900">{{ $pesanan->nama_pengirim ?: 'Syaka.gift Official' }}
                            </p>
                            <p class="text-xs text-gray-600">Cianjur, Jawa Barat</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400 font-semibold uppercase">Jadwal Kirim:</p>
                            <p class="font-bold text-[#8B624A]">{{ $pesanan->tanggal_pengiriman }}</p>
                            <p class="text-xs font-bold text-gray-700">Sesi: Pukul {{ $pesanan->waktu_pengiriman }}</p>
                        </div>
                    </div>

                    <!-- Alamat Penerima Utama -->
                    <div class="border-t border-b border-gray-200 py-3">
                        <p class="text-[11px] text-gray-400 font-semibold uppercase mb-1">Kepada (Penerima):</p>
                        <p class="text-base font-extrabold text-gray-900">
                            {{ $pesanan->alamat->nama_penerima ?? $pesanan->user->name }}
                            <span
                                class="text-sm font-normal text-gray-600">({{ $pesanan->alamat->no_telepon_penerima ?? '-' }})</span>
                        </p>
                        <p class="text-sm font-medium text-gray-800 mt-1 leading-relaxed">
                            {{ $pesanan->alamat->detail_alamat ?? 'Alamat tidak tersedia' }}
                            @if($pesanan->alamat)
                                <br>Kec. {{ $pesanan->alamat->kecamatan }}, {{ $pesanan->alamat->kota_kabupaten }},
                                {{ $pesanan->alamat->provinsi }}
                            @endif
                        </p>
                    </div>

                    <!-- BARU: Blok Pesan Kartu Ucapan -->
                    @if($pesanan->pesan_kartu)
                        <div class="my-4 p-4 bg-[#FBF9F6] border border-[#F0EBE1] rounded-xl">
                            <p class="text-[11px] font-bold text-gray-500 mb-1 tracking-wider">PESAN KARTU UCAPAN:</p>
                            <p class="text-sm italic text-gray-800 leading-relaxed">
                                "{{ $pesanan->pesan_kartu }}"
                            </p>
                        </div>
                    @endif

                    <!-- Daftar Produk / Buket -->
                    <div>
                        <p class="text-[11px] text-gray-400 font-semibold uppercase mb-2">Detail Buket Pesanan:</p>
                        <div class="space-y-2">
                            @foreach($pesanan->details as $item)
                                <div
                                    class="flex justify-between items-center text-sm bg-gray-50 p-2.5 rounded-lg border border-gray-100">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $item->produk->nama_produk ?? 'Produk' }}</p>
                                        <p class="text-xs text-gray-500">Qty: {{ $item->kuantitas }} pcs</p>
                                    </div>
                                    <p class="font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Catatan / Footer Resi -->
                    <div class="text-center pt-2 border-t border-dashed border-gray-300">
                        <p class="text-[11px] text-gray-500 italic">"Terima kasih telah memesan di Syaka.gift. Harap
                            tangani dengan hati-hati (Bunga Segar)."</p>
                    </div>
                </div>
            </div>

            <!-- Kanan: Form Kelola & Pembayaran (Diberi ID panel-pengelolaan agar hilang mutlak saat dicetak) -->
            <div id="panel-pengelolaan" class="space-y-6">
                <!-- Form Update Kurir & Status -->
                <div class="bg-white rounded-2xl p-6 border border-[#E8E2D9] shadow-sm">
                    <h3 class="font-bold text-gray-900 mb-4 text-base">Kelola Pengiriman & Status</h3>

                    <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST"
                        class="space-y-4">
                        @csrf
                        @method('PATCH')

                        @php
                            // Ambil tanggal hari ini dan bandingkan dengan jadwal pengiriman
                            $hariIni = \Carbon\Carbon::today()->format('Y-m-d');
                            $belumSaatnyaKirim = $hariIni < $pesanan->tanggal_pengiriman;
                        @endphp

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Status Pesanan</label>
                            <select name="status_pesanan"
                                class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl p-2.5">
                                
                                <option value="Menunggu" {{ $pesanan->status_pesanan == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>
                                <option value="Diproses" {{ $pesanan->status_pesanan == 'Diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <!-- Opsi Dikirim & Selesai dikunci (disabled) jika belum jadwalnya -->
                                <option value="Dikirim" 
                                    {{ $pesanan->status_pesanan == 'Dikirim' ? 'selected' : '' }}
                                    {{ $belumSaatnyaKirim && $pesanan->status_pesanan != 'Dikirim' ? 'disabled' : '' }}>
                                    Dikirim {{ $belumSaatnyaKirim && $pesanan->status_pesanan != 'Dikirim' ? '🔒' : '' }}
                                </option>
                                
                                <option value="Selesai" 
                                    {{ $pesanan->status_pesanan == 'Selesai' ? 'selected' : '' }}
                                    {{ $belumSaatnyaKirim && $pesanan->status_pesanan != 'Selesai' ? 'disabled' : '' }}>
                                    Selesai {{ $belumSaatnyaKirim && $pesanan->status_pesanan != 'Selesai' ? '🔒' : '' }}
                                </option>
                                
                                <option value="Dibatalkan" {{ $pesanan->status_pesanan == 'Dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>
                            </select>

                            <!-- Pesan Peringatan Bantuan untuk Admin -->
                            @if($belumSaatnyaKirim)
                                <p class="text-[10px] text-red-500 mt-1.5 italic font-medium leading-tight">
                                    *Status Dikirim/Selesai terkunci karena jadwal pengiriman ({{ $pesanan->tanggal_pengiriman }}) belum tiba.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kurir Pengantar</label>
                            <input type="text" name="nama_kurir" value="{{ $pesanan->nama_kurir }}"
                                placeholder="Contoh: Budi (GoSend)"
                                class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl p-2.5">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">No. Telepon Kurir</label>
                            <input type="text" name="no_telepon_kurir" value="{{ $pesanan->no_telepon_kurir }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl p-2.5">
                        </div>

                        <button type="submit"
                            class="w-full bg-[#8B624A] text-white py-3 rounded-xl text-sm font-bold hover:bg-[#5C4033] transition shadow-md">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- Rincian Pembayaran -->
                <div class="bg-white rounded-2xl p-6 border border-[#E8E2D9] shadow-sm">
                    <h3 class="font-bold text-gray-900 mb-4 text-base">Rincian Pembayaran</h3>
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Subtotal Produk</span>
                        <span class="font-bold">Rp {{ number_format($pesanan->subtotal_produk, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600 mb-4 pb-4 border-b border-gray-100">
                        <span>Ongkos Kirim</span>
                        <span class="font-bold">Rp {{ number_format($pesanan->ongkos_kirim, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-gray-900">
                        <span>Total Akhir</span>
                        <span class="text-[#8B624A]">Rp
                            {{ number_format($pesanan->total_harga_akhir, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CSS KHUSUS PRINT FORMAT RESI -->
    @push('styles')
        <style>
            @media print {

                /* Sembunyikan SEMUA elemen layout admin, navigasi, dan panel kanan secara mutlak */
                nav,
                aside,
                header,
                footer,
                .sidebar,
                .no-print,
                #panel-pengelolaan {
                    display: none !important;
                }

                body {
                    background-color: white !important;
                    color: black !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* Pastikan kontainer utama tidak membatasi area cetak */
                .max-w-7xl,
                .grid {
                    display: block !important;
                    width: 100% !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                .lg\:col-span-2 {
                    width: 100% !important;
                }

                /* Tampilkan hanya kotak resi #print-resi */
                #print-resi {
                    display: block !important;
                    position: absolute !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    border: 2px solid #000 !important;
                    box-shadow: none !important;
                    margin: 0 !important;
                    padding: 15px !important;
                    background: white !important;
                }
            }
        </style>
    @endpush
</x-app-layout>