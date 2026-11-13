<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengiriman</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-sm w-full text-center border-t-4 border-{{ $warna }}-500">
        <h1 class="text-2xl font-black text-gray-800 mb-2">Syaka.gift</h1>
        <p class="text-gray-500 text-sm mb-6">Update Pengiriman Kurir</p>

        <div class="bg-{{ $warna }}-50 text-{{ $warna }}-700 p-4 rounded-xl mb-6 font-medium">
            {{ $pesan }}
        </div>

        <div class="text-left text-sm bg-gray-50 p-4 rounded-lg border border-gray-100 space-y-2">
            <p><strong>Penerima:</strong> {{ $pesanan->alamat->nama_penerima ?? $pesanan->user->name }}</p>
            <p><strong>Alamat:</strong> {{ $pesanan->alamat->detail_alamat ?? '-' }}</p>
        </div>

        <p class="mt-8 text-xs text-gray-400">Anda bisa menutup halaman ini.</p>
    </div>
</body>

</html>