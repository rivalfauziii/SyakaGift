@extends('layouts.pelanggan')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-gray-900 mb-8">Checkout Pesanan</h1>

        <!-- 1. Menampilkan Error dari Xendit -->
        @if(session('error'))
            <div class="p-4 bg-red-100 text-red-700 rounded-xl text-sm mb-6 border border-red-200 font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- 2. Menampilkan Error Validasi Form Laravel -->
        @if ($errors->any())
            <div class="p-4 bg-red-100 text-red-700 rounded-xl text-sm mb-6 border border-red-200 font-medium">
                <p class="font-bold mb-2">Gagal memproses pesanan:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('shop.process') }}" method="POST">
            @csrf
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Kiri: Form Data Pengiriman -->
                <div class="lg:w-2/3 space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <h3 class="font-bold text-gray-900 mb-5 text-lg">Informasi Pengiriman</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Nama Penerima -->
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-2">Nama Penerima *</label>
                                <input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}" required
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                            </div>

                            <!-- No Telepon -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-2">No. Telepon Aktif *</label>
                                <input type="text" name="telepon_penerima" value="{{ old('telepon_penerima') }}" required
                                    placeholder="Contoh: 08123456789"
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                            </div>

                            <!-- Tanggal Pengiriman -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-2">Tanggal Pengiriman *</label>
                                <input type="date" name="tanggal_pengiriman" value="{{ old('tanggal_pengiriman') }}"
                                    min="{{ date('Y-m-d') }}" required
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                            </div>

                            <!-- Nama Pengirim -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-2">Nama Pengirim (Opsional)</label>
                                <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim') }}"
                                    placeholder="Kosongkan jika sama dengan penerima"
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-2">Email Aktif (Untuk Struk
                                    Pembayaran) *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                                    required placeholder="Contoh: pelanggan@gmail.com"
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                            </div>
                            
                            <!-- Sesi Waktu Pengiriman -->
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-2">Sesi Waktu Pengiriman *</label>
                                <select name="waktu_pengiriman" required
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                                    <option value="" disabled selected>-- Pilih Sesi Waktu --</option>
                                    <option value="10.00" {{ old('waktu_pengiriman') == '10.00' ? 'selected' : '' }}>Pagi
                                        (10:00 - 12:00)</option>
                                    <option value="14.00" {{ old('waktu_pengiriman') == '14.00' ? 'selected' : '' }}>Siang
                                        (14:00 - 16:00)</option>
                                </select>
                                <div class="mt-2 flex items-start gap-1.5 text-[11px] text-[#856D59]">
                                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p><strong>Catatan:</strong> Jika Anda memesan untuk pengiriman hari ini namun melewati
                                        batas waktu sesi yang dipilih, pesanan Anda akan <strong>otomatis diproses pada hari
                                            berikutnya</strong>.</p>
                                </div>
                            </div>
                            <!-- Provinsi (Dikunci ke Jawa Barat) -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-2">Provinsi *</label>
                                <select name="provinsi" required
                                    class="w-full border border-gray-200 bg-gray-100 rounded-xl px-4 py-3 text-sm text-gray-600 cursor-not-allowed pointer-events-none"
                                    tabindex="-1">
                                    <option value="Jawa Barat" selected>Jawa Barat</option>
                                </select>
                            </div>

                            <!-- Kabupaten / Kota (Dikunci ke Cianjur) -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-2">Kabupaten / Kota *</label>
                                <select name="kota_kabupaten" required
                                    class="w-full border border-gray-200 bg-gray-100 rounded-xl px-4 py-3 text-sm text-gray-600 cursor-not-allowed pointer-events-none"
                                    tabindex="-1">
                                    <option value="Kabupaten Cianjur" selected>Kabupaten Cianjur</option>
                                </select>
                            </div>

                            <!-- Kecamatan -->
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-2">Kecamatan *</label>
                                <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" required
                                    placeholder="Contoh: Cianjur / Karangtengah / Cipanas"
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">
                                <div class="mt-2 flex items-start gap-1.5 text-[11px] text-red-600">
                                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p><strong>Perhatian:</strong> Saat ini layanan pengiriman <u>tidak mencakup wilayah
                                            Cianjur Selatan</u> (seperti Sindangbarang, Cidaun, Agrabinta, Cibinong,
                                        Naringgul, dll). Pesanan ke area tersebut akan otomatis dibatalkan.</p>
                                </div>
                            </div>

                            <!-- Alamat Lengkap & Patokan -->
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-2">Alamat Lengkap & Detail Jalan
                                    *</label>
                                <textarea name="alamat_lengkap" rows="3" required
                                    placeholder="Nama jalan, nomor rumah, RT/RW, dan patokan rumah..."
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">{{ old('alamat_lengkap') }}</textarea>
                            </div>

                            <!-- Pesan Kartu Ucapan -->
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-2">Pesan Kartu Ucapan
                                    (Opsional)</label>
                                <textarea name="pesan_kartu" rows="2" placeholder="Tulis pesan manis untuk penerima..."
                                    class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 focus:bg-white focus:ring-[#9A7F69] focus:border-[#9A7F69] text-sm transition">{{ old('pesan_kartu') }}</textarea>
                            </div>

                        </div>
                    </div>

                    <!-- Info Metode Pembayaran -->
                    <div class="bg-[#FBF9F6] rounded-2xl p-6 border border-[#F0EBE1]">
                        <h3 class="font-bold text-gray-900 mb-4 text-lg">Metode Pembayaran</h3>
                        <div class="flex items-start gap-4">
                            <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                                <svg class="w-6 h-6 text-[#9A7F69]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm">Pembayaran Instan via Xendit</p>
                                <p class="text-xs text-gray-500 mb-3">Aman, Terpercaya, dan Otomatis</p>
                                <ul class="text-xs text-gray-600 space-y-1.5 font-medium">
                                    <li class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-emerald-500"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg> Virtual Account & E-Wallet</li>
                                    <li class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5 text-emerald-500"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg> QRIS (Semua Dompet Digital)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Ringkasan Final & Tombol Bayar -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm sticky top-28">
                        <h3 class="font-bold text-gray-900 mb-4">Ringkasan Pesanan</h3>

                        <div class="space-y-4 mb-6 border-b border-gray-100 pb-6 max-h-64 overflow-y-auto">
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $details)
                                @php $total += $details['harga'] * $details['quantity']; @endphp
                                <div class="flex gap-3 items-center">
                                    <div
                                        class="w-12 h-12 bg-[#F8F6F3] rounded-lg overflow-hidden flex-shrink-0 border border-gray-100">
                                        @if(isset($details['gambar']) && $details['gambar'])
                                            <img src="{{ asset('storage/' . $details['gambar']) }}"
                                                class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-grow">
                                        <p class="text-xs font-bold text-gray-900 line-clamp-1">{{ $details['nama_produk'] }}
                                        </p>
                                        <p class="text-[10px] text-gray-500 mt-1">{{ $details['quantity'] }} x Rp
                                            {{ number_format($details['harga'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between text-sm text-gray-600 mb-3">
                            <span>Subtotal</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 mb-4 pb-4 border-b border-gray-100">
                            <span>Ongkos Kirim (Flat)</span>
                            <span class="font-bold text-gray-900">Rp 15.000</span>
                        </div>
                        <div class="flex justify-between text-lg font-extrabold text-gray-900 mb-6">
                            <span>Total Bayar</span>
                            <span class="text-[#9A7F69]">Rp {{ number_format($total + 15000, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit"
                            class="w-full block text-center bg-[#9A7F69] text-white py-3.5 rounded-xl font-bold hover:bg-[#856D59] transition shadow-md">
                            Lanjut ke Pembayaran &rarr;
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
@endsection