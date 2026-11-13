<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Syaka.gift</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
            line-height: 1.4;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            color: #9A7F69;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 12px;
        }

        .info {
            margin-bottom: 15px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: #FBF9F6;
            color: #333;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <h2>Syaka.gift - Laporan {{ ucfirst($jenisLaporan) }}</h2>
        <p>Dicetak pada: {{ date('d M Y H:i') }}</p>
    </div>

    <div class="info">
        @if($tanggalMulai && $tanggalSelesai)
            <p><strong>Periode Filter:</strong> {{ $tanggalMulai }} s/d {{ $tanggalSelesai }}</p>
        @else
            <p><strong>Periode Filter:</strong> Seluruh Waktu</p>
        @endif
    </div>

    <table>
        @if($jenisLaporan === 'penjualan')
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-right">Total Akhir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $pesanan)
                    <tr>
                        <td>{{ $pesanan->nomor_pesanan }}</td>
                        <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $pesanan->user->name ?? 'Tamu' }}</td>
                        <td class="text-right">Rp {{ number_format($pesanan->total_harga_akhir, 0, ',', '.') }}</td>
                        <td>{{ $pesanan->status_pesanan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #777;">Tidak ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        @else
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Sisa Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $produk)
                    <tr>
                        <td>{{ $produk->nama_produk }}</td>
                        <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                        <td class="text-right">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td class="text-right">{{ $produk->stok }} Unit</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #777;">Tidak ada produk ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        @endif
    </table>

    <div style="margin-top: 30px; text-align: right;" class="no-print">
        <button onclick="window.print()"
            style="padding: 10px 20px; background: #9A7F69; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Cetak
            Ulang / Simpan PDF</button>
    </div>

</body>

</html>