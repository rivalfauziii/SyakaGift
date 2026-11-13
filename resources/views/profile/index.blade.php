@extends('layouts.pelanggan')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header Halaman -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Akun</h1>
            <p class="text-gray-500 mt-1">Kelola informasi data diri dan preferensi keamanan Anda.</p>
        </div>

        <div class="flex flex-col md:flex-row gap-8">

            <!-- Sidebar Menu -->
            <div class="w-full md:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sticky top-28">
                    <nav class="space-y-1">
                        <a href="{{ route('profile.index') }}"
                            class="flex items-center px-4 py-3 bg-[#F8F6F3] text-[#9A7F69] rounded-xl font-semibold text-sm transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profil Saya
                        </a>
                        <a href="#"
                            class="flex items-center px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-[#9A7F69] rounded-xl font-medium text-sm transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Alamat Pengiriman
                        </a>
                        <a href="#"
                            class="flex items-center px-4 py-3 text-gray-500 hover:bg-gray-50 hover:text-[#9A7F69] rounded-xl font-medium text-sm transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            Ubah Kata Sandi
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content (Form Profil) -->
            <div class="w-full md:w-3/4">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

                    <!-- Alert Sukses (Jika ada pesan dari controller) -->
                    @if(session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 m-6 mb-0 rounded-r-lg">
                            <p class="text-green-700 text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" class="p-8">
                        @csrf
                        @method('PUT')

                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Informasi Data Diri
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ auth()->user()->nama ?? auth()->user()->name }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#9A7F69]/50 focus:border-[#9A7F69] outline-none transition-all text-sm"
                                    required>
                            </div>

                            <!-- No Telepon -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon / WA</label>
                                <input type="text" name="no_telepon" value="{{ auth()->user()->no_telepon }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#9A7F69]/50 focus:border-[#9A7F69] outline-none transition-all text-sm">
                            </div>

                            <!-- Email (Disabled/Readonly jika tidak boleh diubah, atau biarkan bisa diedit) -->
                            <div class="col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-[#9A7F69]/50 focus:border-[#9A7F69] outline-none transition-all text-sm"
                                    required>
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
            </div>

        </div>
    </div>
@endsection