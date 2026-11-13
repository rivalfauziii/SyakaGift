<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Edit Kategori</h2>
        <p class="text-sm text-gray-500 mt-1">Ubah informasi kategori produk yang sudah ada.</p>
    </div>

    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm p-6 max-w-2xl">
        <!-- Perhatikan method PUT di bawah ini -->
        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">
                @error('nama_kategori') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" rows="4" class="w-full bg-[#F8F6F3] border border-[#E8E2D9] text-gray-900 text-sm rounded-xl focus:ring-[#8B624A] focus:border-[#8B624A] block p-3 transition">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-[#E8E2D9]">
                <button type="submit" class="bg-[#8B624A] text-white px-5 py-2.5 rounded-lg hover:bg-[#5C4033] transition shadow-sm text-sm font-medium">Update Data</button>
                <a href="{{ route('admin.kategori.index') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium transition">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>