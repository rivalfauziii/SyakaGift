<x-app-layout>
    <!-- Header Halaman & Aksi -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Kategori Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data kategori untuk pengelompokan produk toko Anda.</p>
        </div>
        
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <!-- Search Box Khusus Tabel -->
            <div class="relative w-full sm:w-64">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" class="bg-white border border-[#E8E2D9] text-gray-900 text-sm rounded-lg focus:ring-[#8B624A] focus:border-[#8B624A] block w-full pl-10 p-2 shadow-sm transition" placeholder="Cari kategori...">
            </div>
            
            <!-- Tombol Tambah -->
            <a href="{{ route('admin.kategori.create') }}" class="bg-[#8B624A] text-white px-4 py-2 rounded-lg hover:bg-[#5C4033] transition shadow-sm text-sm font-medium flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kategori
            </a>
        </div>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-3 animate-pulse">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-[#F8F6F3] border-b border-[#E8E2D9] text-[#5C4033] uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4 w-16">No</th>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4 text-center w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8E2D9]">
                    @forelse ($kategoris as $kategori)
                        <tr class="hover:bg-[#F8F6F3] transition-colors">
                            <td class="px-6 py-4">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $kategori->nama_kategori }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $kategori->slug }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ Str::limit($kategori->deskripsi ?? 'Tidak ada deskripsi.', 50) }}</td>
                            <td class="px-6 py-4 flex justify-center gap-2">
                                <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                                <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <!-- Empty State Illustration -->
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center bg-white">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-[#F8F6F3] rounded-full flex items-center justify-center mb-4 border border-[#E8E2D9] shadow-sm">
                                        <svg class="w-10 h-10 text-[#8B624A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <h3 class="text-gray-900 font-bold text-lg mb-1">Kategori Masih Kosong</h3>
                                    <p class="text-gray-500 text-sm max-w-sm mx-auto mb-5">Anda belum menambahkan kategori produk apapun. Silakan buat kategori pertama Anda.</p>
                                    <a href="{{ route('admin.kategori.create') }}" class="text-[#8B624A] hover:text-[#5C4033] font-semibold text-sm flex items-center gap-1 transition bg-[#F8F6F3] px-4 py-2 rounded-lg border border-[#E8E2D9] hover:bg-[#E8E2D9]">
                                        <span>+ Buat Kategori Baru</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Footer Tabel (Visual) -->
        <div class="bg-gray-50 px-6 py-4 border-t border-[#E8E2D9] flex items-center justify-between text-sm text-gray-500">
            <span>Menampilkan <span class="font-bold text-gray-900">{{ $kategoris->count() }}</span> data kategori</span>
        </div>
    </div>
</x-app-layout>