@extends('layouts.pelanggan')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header Halaman -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Akun</h1>
            <p class="text-gray-500 mt-1">Kelola informasi data diri, keamanan, dan pengaturan akun Anda.</p>
        </div>

        <div class="flex flex-col md:flex-row gap-8">

            <!-- Sidebar Menu -->
            <div class="w-full md:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sticky top-28">
                    <nav class="space-y-1">
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center px-4 py-3 bg-[#F8F6F3] text-[#9A7F69] rounded-xl font-semibold text-sm transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profil Saya
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content (Form Profil & Hapus Akun) -->
            <div class="w-full md:w-3/4 space-y-8">

                <!-- Alert Sukses (Bawaan Laravel Breeze) -->
                @if (session('status') === 'profile-updated')
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                        <p class="text-green-700 text-sm font-medium">Profil berhasil diperbarui!</p>
                    </div>
                @endif

                <!-- KARTU 1: Edit Profil -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <form action="{{ route('profile.update') }}" method="POST" class="p-8">
                        @csrf
                        @method('PATCH')

                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Informasi Data Diri
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->nama) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#9A7F69]/50 focus:border-[#9A7F69] outline-none transition-all text-sm"
                                    required autofocus>
                                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#9A7F69]/50 focus:border-[#9A7F69] outline-none transition-all text-sm"
                                    required>
                                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- No Telepon -->
                            <div class="col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon / WA</label>
                                <input type="text" name="no_telepon"
                                    value="{{ old('no_telepon', auth()->user()->no_telepon) }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#9A7F69]/50 focus:border-[#9A7F69] outline-none transition-all text-sm">
                            </div>
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="mt-8 flex justify-end">
                            <button type="submit"
                                class="px-8 py-3 bg-[#9A7F69] text-white text-sm font-bold rounded-xl hover:bg-[#836a56] transition-colors shadow-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- KARTU 2: Hapus Akun (Danger Zone) -->
                <div class="bg-white rounded-3xl shadow-sm border border-red-100 overflow-hidden">
                    <div class="p-8">
                        <h2 class="text-xl font-bold text-red-600 mb-2">Hapus Akun Permanen</h2>
                        <p class="text-sm text-gray-500 mb-6 leading-relaxed">
                            Setelah akun Anda dihapus, semua data profil, riwayat pesanan, dan alamat yang terkait akan
                            dihapus secara permanen dan tidak dapat dipulihkan. Sebelum menghapus, pastikan Anda telah
                            menyelesaikan semua transaksi.
                        </p>

                        <form action="{{ route('profile.destroy') }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <div class="mb-6 max-w-md">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
                                <input type="password" name="password" placeholder="Masukkan kata sandi Anda..."
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-red-500/50 focus:border-red-500 outline-none transition-all text-sm"
                                    required>

                                <!-- Bawaan Breeze menggunakan error bag 'userDeletion' -->
                                @error('password', 'userDeletion')
                                    <span class="text-red-500 text-xs mt-2 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit"
                                onclick="return confirm('APAKAH ANDA YAKIN? Tindakan ini tidak dapat dibatalkan.')"
                                class="px-6 py-3 bg-white text-red-600 border-2 border-red-100 text-sm font-bold rounded-xl hover:bg-red-500 hover:text-white hover:border-red-500 transition-all shadow-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                                Hapus Akun Saya
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection