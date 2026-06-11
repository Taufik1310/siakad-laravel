<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2,
        .header h3,
        .header p {
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 8px;
        }

        table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>UNIVERSITAS TEKNOLOGI BANDUNG</h2>
        <h3>LAPORAN DATA MATA KULIAH</h3>
        <p>Tahun Akademik {{ date('Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th>Nama Mata Kuliah</th>
                <th width="20%">SKS</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mataKuliah as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_matakuliah }}</td>
                    <td class="text-center">{{ $item->sks }}</td>
                    <td>{{ $item->jurusan->nama_jurusan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Data mata kuliah tidak tersedia
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Bandung, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>Administrator</strong></p>
    </div>

</body>
</html>