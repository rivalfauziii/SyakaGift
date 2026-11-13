<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Tambah Produk Baru</h2>
        <p class="text-sm text-gray-500 mt-1">Masukkan detail produk lengkap dengan gambar utama dan galeri tambahan.
        </p>
    </div>

    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm p-6 max-w-3xl">
        <!-- PASTIKAN enctype="multipart/form-data" TETAP ADA -->
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <!-- Nama Produk -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                        placeholder="Contoh: Hampers Bayi Premium"
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                    @error('nama_produk') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                    <select name="kategori_id" required
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <!-- Harga -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" required min="0"
                        placeholder="Contoh: 150000"
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                    @error('harga') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Stok Awal</label>
                    <input type="number" name="stok" value="{{ old('stok') }}" required min="0" placeholder="Contoh: 50"
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                    @error('stok') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Upload Gambar Utama -->
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Foto Utama (Wajib)</label>
                <input type="file" name="gambar" required accept="image/*"
                    class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-2.5 transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#8B624A] file:text-white hover:file:bg-[#5C4033] cursor-pointer">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB. Gambar ini akan tampil di
                    halaman depan.</p>
                @error('gambar') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Upload Galeri Tambahan (BARU) -->
            <div class="mb-6 p-5 border-2 border-dashed border-[#8B624A]/40 rounded-xl bg-[#F8F6F3]/50">
                <label class="block text-sm font-bold text-gray-700 mb-2">Galeri Tambahan (Opsional)</label>
                <!-- Atribut "multiple" dan name="galeri[]" sangat penting disini -->
                <input type="file" name="galeri[]" accept="image/*" multiple
                    class="w-full text-gray-900 text-sm transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300 cursor-pointer">
                <p class="text-xs text-gray-500 mt-2 font-medium">
                    💡 Tips: Anda bisa memilih lebih dari 1 gambar sekaligus (Tahan tombol <kbd
                        class="px-1 bg-gray-100 border rounded">CTRL</kbd> atau <kbd
                        class="px-1 bg-gray-100 border rounded">CMD</kbd> saat klik foto).
                </p>
                @error('galeri') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                @error('galeri.*') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Produk (Opsional)</label>
                <textarea name="deskripsi" rows="4"
                    placeholder="Jelaskan detail bahan, ukuran, atau isi dari produk ini..."
                    class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-center gap-4 pt-4 border-t border-[#E8E2D9]">
                <button type="submit"
                    class="bg-[#8B624A] text-white px-6 py-2.5 rounded-lg hover:bg-[#5C4033] transition shadow-sm text-sm font-medium">Simpan
                    Produk</button>
                <a href="{{ route('admin.produk.index') }}"
                    class="text-gray-500 hover:text-gray-700 text-sm font-medium transition">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>