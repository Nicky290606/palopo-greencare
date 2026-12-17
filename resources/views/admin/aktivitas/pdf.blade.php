<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Aktivitas Palopo GreenCare</title>

    <style>
        @page {
    size: A4 portrait;
    margin: 3cm 3cm 3cm 4cm;
}

    body {
        font-family: sans-serif;
        font-size: 11px;
    }

        .header {
            background: #153d2c;
            color: white;
            padding: 18px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 19px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 6px 0 0;
            font-size: 9px;
        }

        .subtitle {
            text-align: center;
            margin: 20px 0;
        }

        .subtitle h2 {
            color: #14532d;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .info {
            width: 100%;
            margin-bottom: 15px;
        }

        .info td {
            padding: 6px;
            background: #f0f7f1;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th {
            background: #1b5738;
            color: white;
            padding: 9px 5px;
            border: 1px solid #1b5738;
            font-size: 8px;
        }

        .data td {
            padding: 7px 5px;
            border: 1px solid #dce7df;
            vertical-align: top;
            line-height: 1.5;
        }

        .data tr:nth-child(even) {
            background: #f5f9f5;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #dce7df;
            text-align: center;
            color: #718078;
            font-size: 8px;
        }

        .badge {
            color: #14532d;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>PALOPO GREENCARE</h1>
        <p>ENVIRONMENTAL CARE SYSTEM</p>
        <p>Sistem Informasi Pengaduan Masyarakat</p>
    </div>

    <div class="subtitle">
        <h2>LAPORAN AKTIVITAS SISTEM</h2>
        <p>Riwayat Aktivitas Administrator dan Masyarakat</p>
    </div>

    <table class="info">
        <tr>
            <td width="50%">
                <strong>Tanggal Cetak:</strong>
                {{ $tanggalCetak->format('d/m/Y H:i:s') }}
            </td>
            <td width="50%">
                <strong>Total Aktivitas:</strong>
                {{ $aktivitas->count() }} aktivitas
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">NO</th>
                <th width="14%">PENGGUNA</th>
                <th width="12%">AKTIVITAS</th>
                <th width="10%">MODUL</th>
                <th width="30%">KETERANGAN</th>
                <th width="10%">IP ADDRESS</th>
                <th width="20%">WAKTU</th>
            </tr>
        </thead>

        <tbody>
            @forelse($aktivitas as $index => $item)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $item->nama_pengguna ?? 'Sistem' }}
                    </td>

                    <td class="badge">
                        {{ match($item->aktivitas) {
                            'ubah_status' => 'Perubahan Status',
                            'update_catatan' => 'Perubahan Catatan',
                            default => ucfirst($item->aktivitas),
                        } }}
                    </td>

                    <td>
                        {{ $item->modul ?? '-' }}
                    </td>

                    <td>
                        {{ $item->deskripsi ?? '-' }}
                    </td>

                    <td>
                        {{ $item->ip_address ?? '-' }}
                    </td>

                    <td>
                        {{ $item->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Tidak ada aktivitas yang ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Palopo GreenCare &copy; {{ $tanggalCetak->format('Y') }}
        <br>
        Dokumen ini dibuat secara otomatis oleh sistem.
    </div>

</body>
</html>
