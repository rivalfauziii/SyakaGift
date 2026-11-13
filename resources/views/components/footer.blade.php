<footer class="bg-white border-t border-[#E8E2D9] py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="md:col-span-2">
            <div class="mb-4">
                <img src="{{ asset('images/logosyaa.jpg') }}" alt="Syaka.gift Logo"
                    class="h-10 w-auto grayscale hover:grayscale-0 transition duration-500 rounded-lg">
            </div>
            <p class="text-sm text-gray-500 leading-relaxed max-w-sm">
                Platform e-commerce spesialis kado, buket bunga, dan hampers eksklusif. Dirangkai dengan profesional
                untuk setiap momen spesial Anda.
            </p>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Layanan Pelanggan</h3>
            <ul class="space-y-2 text-sm text-gray-600">
                <li><a href="{{ route('cara.pemesanan') }}" class="hover:text-[#8b7355] transition">Cara Pemesanan</a>
                </li>
                <li><a href="{{ route('kebijakan.pengiriman') }}" class="hover:text-[#8b7355] transition">Kebijakan
                        Pengiriman</a></li>
                <li><a href="{{ route('syarat.ketentuan') }}" class="hover:text-[#8b7355] transition">Syarat &
                        Ketentuan</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Metode Pembayaran</h3>
            <div class="flex flex-wrap gap-2">
                <span
                    class="px-3 py-1.5 bg-blue-50 text-blue-700 font-bold text-[10px] uppercase tracking-wider rounded border border-blue-100">Xendit
                    Secure</span>
                <span
                    class="px-3 py-1.5 bg-gray-50 text-gray-700 font-bold text-[10px] uppercase tracking-wider rounded border border-gray-200">Bank
                    Transfer</span>
            </div>
        </div>
    </div>
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center">
        <p class="text-xs text-gray-400 mb-4 md:mb-0">&copy; {{ date('Y') }} Syaka.gift Indonesia. Hak Cipta Dilindungi.
        </p>
        <p class="text-[10px] text-gray-400 tracking-widest uppercase">Sistem E-Commerce Terintegrasi Xendit</p>
    </div>
</footer>