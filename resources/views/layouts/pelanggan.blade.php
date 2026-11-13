<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syaka.gift - Premium Florist & Gifting</title>

    <!-- Memanggil CSS Laravel (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Elegan -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body
    class="bg-[#FAF8F5] text-gray-800 antialiased flex flex-col min-h-screen selection:bg-[#8b7355] selection:text-white">

    <!-- Memanggil Komponen Navbar -->
    <x-navbar />

    {{-- KONTEN UTAMA --}}
    <main class="flex-grow {{ request()->is('/') ? '' : 'pt-28' }}">
        @yield('content')
    </main>

    <!-- Memanggil Komponen Footer -->
    <x-footer />

    <script>
        @if(request()->is('/'))
            window.addEventListener('scroll', function () {
                const navbar = document.getElementById('navbar');
                const wrapper = document.getElementById('navbarWrapper');

                if (window.scrollY > 40) {
                    // Tanpa border putih, murni transisi warna cokelat lembut & shadow
                    navbar.classList.add('bg-[#9A7F69]/75', 'backdrop-blur-md', 'shadow-lg');
                    navbar.classList.remove('bg-transparent');
                    wrapper.classList.remove('h-24');
                    wrapper.classList.add('h-20');
                } else {
                    navbar.classList.remove('bg-[#9A7F69]/75', 'backdrop-blur-md', 'shadow-lg');
                    navbar.classList.add('bg-transparent');
                    wrapper.classList.remove('h-20');
                    wrapper.classList.add('h-24');
                }
            });
        @endif
    </script>

</body>

</html>