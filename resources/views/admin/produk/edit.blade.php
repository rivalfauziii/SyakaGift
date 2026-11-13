<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Edit Produk</h2>
        <p class="text-sm text-gray-500 mt-1">Ubah detail barang, harga, stok, atau perbarui foto produk dan galeri.</p>
    </div>

    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm p-6 max-w-3xl">
        <!-- FORM UTAMA EDIT PRODUK -->
        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <!-- Nama Produk -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}"
                        required
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                    @error('nama_produk') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                    <select name="kategori_id" required
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ (old('kategori_id', $produk->kategori_id) == $kategori->id) ? 'selected' : '' }}>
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
                    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" required min="0"
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                    @error('harga') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" required min="0"
                        class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                    @error('stok') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Preview & Ganti Foto Utama -->
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-3">Foto Utama Saat Ini</label>
                <div class="flex items-start gap-4">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Foto Produk"
                            class="w-24 h-24 object-cover rounded-xl border border-[#E8E2D9] shadow-sm">
                    @endif
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Ganti Foto Utama
                            (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-2 transition file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300 cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">Abaikan jika tidak ingin mengganti gambar utama.</p>
                        @error('gambar') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Bagian Galeri Tambahan & Foto Saat Ini (Digabung agar rapi di atas) -->
            <div class="mb-6 p-5 border border-[#E8E2D9] rounded-xl bg-[#F8F6F3]/50 space-y-4">
                <label class="block text-sm font-bold text-gray-700">Kelola Galeri Tambahan</label>

                <!-- 1. Daftar Foto Galeri Saat Ini -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Foto Galeri Saat Ini (Klik ikon sampah
                        untuk menghapus)</label>
                    @if(isset($produk->produkGambars) && $produk->produkGambars->count() > 0)
                        <div class="flex flex-wrap gap-3 p-3 bg-white rounded-xl border border-gray-200">
                            @foreach($produk->produkGambars as $galeri)
                                <div
                                    class="relative group w-20 h-24 rounded-lg overflow-hidden border border-gray-200 shadow-sm bg-white">
                                    <img src="{{ asset('storage/' . $galeri->nama_file_gambar) }}"
                                        class="w-full h-full object-cover">

                                    <!-- Tombol hapus satuan -->
                                    <div
                                        class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <button type="button"
                                            onclick="if(confirm('Yakin ingin menghapus foto ini?')) { document.getElementById('delete-galeri-{{ $galeri->id }}').submit(); }"
                                            class="p-2 bg-red-600 text-white rounded-full hover:bg-red-700 transition shadow"
                                            title="Hapus Foto">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-500 italic">Belum ada foto galeri tambahan.</p>
                    @endif
                </div>

                <!-- 2. Input Tambah Foto Baru -->
                <div class="pt-2 border-t border-gray-200">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tambah Foto Galeri Baru</label>
                    <input type="file" name="galeri[]" accept="image/*" multiple
                        class="w-full text-gray-900 text-sm transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300 cursor-pointer">
                    <p class="text-xs text-gray-500 mt-1">Pilih lebih dari 1 gambar sekaligus jika ingin menambah banyak
                        foto.</p>
                    @error('galeri') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    @error('galeri.*') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Produk (Opsional)</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                @error('deskripsi') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-center gap-4 pt-4 border-t border-[#E8E2D9]">
                <button type="submit"
                    class="bg-[#8B624A] text-white px-6 py-2.5 rounded-lg hover:bg-[#5C4033] transition shadow-sm text-sm font-medium">Update
                    Produk</button>
                <a href="{{ route('admin.produk.index') }}"
                    class="text-gray-500 hover:text-gray-700 text-sm font-medium transition">Batal</a>
            </div>
        </form>

        <!-- Form Tersembunyi untuk Eksekusi Hapus Satuan Galeri secara Aman -->
        @if(isset($produk->produkGambars))
            @foreach($produk->produkGambars as $galeri)
                <form id="delete-galeri-{{ $galeri->id }}" action="{{ route('admin.produk.galeri.destroy', $galeri->id) }}"
                    method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>
</x-app-layout>