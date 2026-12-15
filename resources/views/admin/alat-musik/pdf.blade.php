<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Alat Musik - MUSIKA</title>

    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #6C3CE9;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 20px;
            color: #17152B;
            margin: 0 0 5px;
        }

        .header h2 {
            font-size: 13px;
            color: #6C3CE9;
            margin: 0 0 5px;
        }

        .header p {
            font-size: 9px;
            color: #666;
            margin: 0;
        }

        .info {
            margin-bottom: 12px;
            width: 100%;
        }

        .info td {
            padding: 4px 0;
        }

        .summary {
            margin-bottom: 12px;
            padding: 9px;
            background: #F2EEFF;
            border-left: 4px solid #6C3CE9;
        }

        .summary strong {
            color: #6C3CE9;
            font-size: 11px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.data th {
            background: #17152B;
            color: white;
            padding: 8px 4px;
            text-align: center;
            font-size: 8px;
        }

        table.data td {
            border: 1px solid #D8D8E0;
            padding: 6px 4px;
            text-align: center;
            vertical-align: top;
            font-size: 8px;
            overflow-wrap: break-word;
        }

        table.data tr:nth-child(even) {
            background: #F7F6FA;
        }

        .nama,
        .deskripsi {
            text-align: left !important;
        }

        .deskripsi {
            line-height: 1.4;
        }

        .footer {
            margin-top: 20px;
            font-size: 8px;
            color: #666;
            text-align: right;
        }

        .status {
            font-weight: bold;
        }

        .ttd {
            width: 100%;
            margin-top: 25px;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 9px;
        }

        .ruang-ttd {
            height: 45px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>MUSIKA</h1>
        <h2>MANAJEMEN INVENTARIS STUDIO MUSIK</h2>
        <p>LAPORAN DATA INVENTARIS ALAT MUSIK</p>
    </div>

    <table class="info">
        <tr>
            <td width="18%">Tanggal Cetak</td>
            <td width="2%">:</td>
            <td>{{ now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Waktu Cetak</td>
            <td>:</td>
            <td>{{ now()->format('H:i') }} WIB</td>
        </tr>
    </table>

    <div class="summary">
        <strong>Total Inventaris: {{ $alatMusiks->count() }} Alat Musik</strong>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="10%">ID Alat</th>
                <th width="15%">Nama Alat</th>
                <th width="9%">Jenis</th>
                <th width="9%">Merk</th>
                <th width="10%">Kondisi</th>
                <th width="11%">Status</th>
                <th width="32%">Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($alatMusiks as $index => $alat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alat->kode_alat }}</td>
                    <td class="nama">{{ $alat->nama_alat }}</td>
                    <td>{{ $alat->jenis }}</td>
                    <td>{{ $alat->merk }}</td>
                    <td>{{ $alat->kondisi }}</td>
                    <td class="status">{{ $alat->status }}</td>
                    <td class="deskripsi">
                        {{ $alat->deskripsi ?: 'Belum ada deskripsi.' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        Belum terdapat data inventaris alat musik.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Mengetahui,
                <br>Penanggung Jawab
                <div class="ruang-ttd"></div>
                (................................)
            </td>

            <td>
                Dicetak pada,
                <br>{{ now()->translatedFormat('d F Y') }}
                <div class="ruang-ttd"></div>
                (Administrator MUSIKA)
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh sistem MUSIKA.
    </div>

</body>
</html>
