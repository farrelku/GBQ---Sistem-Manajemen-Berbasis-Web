
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi GBQ Extra Academy</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #e5e7eb;
            text-align: center;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>GBQ EXTRA ACADEMY</h2>
    <div class="subtitle">
        LAPORAN DATA ABSENSI SISWA
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($absensi as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $item->namaSiswa ?? '-' }}</td>
                    <td>{{ $item->namaGuru ?? '-' }}</td>
                    <td>{{ $item->mataPelajaran ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Tidak ada data absensi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
