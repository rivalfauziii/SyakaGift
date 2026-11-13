<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Tambah Kategori</h2>
        <p class="text-sm text-gray-500 mt-1">Tambahkan kategori produk baru ke dalam sistem.</p>
    </div>

    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm p-6 max-w-2xl">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" required placeholder="Contoh: Hampers Pernikahan" class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                @error('nama_kategori') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" rows="4" placeholder="Tuliskan deskripsi singkat mengenai kategori ini..." class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-[#E8E2D9]">
                <button type="submit" class="bg-[#8B624A] text-white px-5 py-2.5 rounded-lg hover:bg-[#5C4033] transition shadow-sm text-sm font-medium">Simpan Data</button>
                <a href="{{ route('admin.kategori.index') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium transition">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>