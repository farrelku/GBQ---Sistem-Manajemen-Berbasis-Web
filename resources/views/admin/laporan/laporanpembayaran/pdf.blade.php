<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        .header p {
            margin: 0;
            font-size: 11px;
        }

        .info {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #444;
            padding: 7px 5px;
            text-align: center;
        }

        th {
            background-color: #e5e7eb;
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>GBQ EXTRA ACADEMY</h2>
        <p>LAPORAN PEMBAYARAN SISWA</p>
        <p>Periode: {{ request('tanggal_mulai') ?? 'Semua Tanggal' }}
            s/d {{ request('tanggal_selesai') ?? 'Semua Tanggal' }}</p>
        <hr>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ date('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pembayaran</th>
                <th>Nama Siswa</th>
                <th>Bulan Tagihan</th>
                <th>Tanggal Pembayaran</th>
                <th>Jumlah</th>
                <th>Metode Pembayaran</th>
                <th>Gateway</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pembayaran as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->idPembayaran }}</td>
                    <td class="text-left">{{ $item->namaSiswa }}</td>
                    <td>{{ $item->bulan }}</td>
                    <td>
                        {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') : '-' }}
                    </td>
                    <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $item->paymentMethod ?? '-' }}</td>
                    <td>{{ $item->paymentGateway ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Tidak ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total Transaksi:
        {{ $pembayaran->count() }} transaksi
        <br>
        Total Pembayaran:
        Rp {{ number_format($pembayaran->sum('jumlah'), 0, ',', '.') }}
    </div>

    <div class="footer">
        Dicetak pada {{ date('d-m-Y H:i') }}
    </div>

</body>
</html>
```