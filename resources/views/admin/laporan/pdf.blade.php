<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Palopo GreenCare</title>

    <style>
         @page {
    size: A4 portrait;
    margin: 3cm 3cm 3cm 4cm;
}

    body {
        font-family: sans-serif;
        font-size: 11px;
    }

        /* JUDUL LAPORAN */

        .header {
            text-align: center;
            margin-bottom: 28px;
        }

        h1 {
            color: #14532d;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 7px 0;
        }

        h2.brand {
            color: #14532d;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin: 0 0 8px 0;
        }

        .subtitle {
            text-align: center;
            margin: 0;
            color: #555;
            font-size: 11px;
        }

        /* STATISTIK */

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            padding: 12px;
            background: #edf7ef;
            border: 1px solid #d5e8d9;
            text-align: center;
        }

        .summary h2 {
            color: #14532d;
            font-size: 20px;
            margin: 8px 0 0;
        }

        /* TABEL DATA */

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #14532d;
            color: white;
            padding: 9px;
            text-align: left;
        }

        table.data td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        table.data tr:nth-child(even) td {
            background: #f7faf7;
        }

        .section {
            margin-top: 25px;
            margin-bottom: 12px;
            color: #14532d;
            font-size: 13px;
        }

        /* TANGGAL CETAK DI KANAN BAWAH */

        .print-date {
            position: fixed;
            bottom: -35px;
            right: 0;
            width: 100%;
            text-align: right;
            font-size: 10px;
            color: #666;
        }

    </style>
</head>

<body>

    <!-- HEADER LAPORAN -->

    <div class="header">

        <h1>
            LAPORAN AKTIVITAS SISTEM
        </h1>

        <h2 class="brand">
            PALOPO GREENCARE
        </h2>

        <p class="subtitle">
            Periode: {{ $labelPeriode }}
        </p>

    </div>


    <!-- RINGKASAN STATISTIK -->

    <table class="summary">

        <tr>

            <td>
                <strong>Total Aktivitas</strong>
                <h2>{{ $totalAktivitas }}</h2>
            </td>

            <td>
                <strong>Pengguna Beraktivitas</strong>
                <h2>{{ $totalPengguna }}</h2>
            </td>

            <td>
                <strong>Jumlah Modul</strong>
                <h2>{{ $rekapModul->count() }}</h2>
            </td>

        </tr>

    </table>


    <!-- RINCIAN AKTIVITAS -->

    <h3 class="section">
        Rincian Aktivitas
    </h3>

    <table class="data">

        <thead>

            <tr>
                <th>No.</th>
                <th>Pengguna</th>
                <th>Aktivitas</th>
                <th>Modul</th>
                <th>Deskripsi</th>
                <th>Waktu</th>
            </tr>

        </thead>

        <tbody>

            @forelse($semuaAktivitas as $index => $item)

                <tr>

                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $item->nama_pengguna ?? 'Pengguna' }}
                    </td>

                    <td>
                        {{ $item->aktivitas }}
                    </td>

                    <td>
                        {{ $item->modul ?? 'Lainnya' }}
                    </td>

                    <td>
                        {{ $item->deskripsi ?? '-' }}
                    </td>

                    <td>
                        {{ $item->created_at?->format('d/m/Y H:i') }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" style="text-align:center;">
                        Tidak ada aktivitas pada periode ini.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    <!-- REKAP PENGGUNAAN MODUL -->

    <h3 class="section">
        Rekap Penggunaan Modul
    </h3>

    <table class="data">

        <thead>

            <tr>
                <th>Nama Modul</th>
                <th>Total Aktivitas</th>
            </tr>

        </thead>

        <tbody>

            @forelse($rekapModul as $item)

                <tr>

                    <td>
                        {{ $item['modul'] }}
                    </td>

                    <td>
                        {{ $item['total'] }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="2" style="text-align:center;">
                        Belum terdapat rekap modul.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    <!-- TANGGAL CETAK -->

    <div class="print-date">
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
