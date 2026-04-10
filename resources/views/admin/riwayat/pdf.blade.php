<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi Admin</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color:#2c3e50;
        }

        /* ================= HEADER ================= */
        .header{
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2{
            margin: 0;
            font-size: 18px;
            letter-spacing: 1px;
        }

        .header p{
            margin: 2px 0;
            font-size: 10px;
            color: #555;
        }

        .divider{
            border-bottom: 2px solid #2c3e50;
            margin: 10px 0 15px 0;
        }

        /* ================= INFO ================= */
        .info{
            width: 100%;
            margin-bottom: 10px;
        }

        .info td{
            font-size: 10px;
            padding: 2px 0;
        }

        /* ================= TABLE ================= */
        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#34495e;
            color:#fff;
            font-size:10px;
            padding:7px;
            text-align:center;
        }

        td{
            border:1px solid #ddd;
            padding:6px;
            font-size:10px;
        }

        tbody tr:nth-child(even){
            background:#f9f9f9;
        }

        /* ================= FOOTER ================= */
        .footer{
            margin-top: 15px;
            font-size: 10px;
        }

        .total{
            margin-top:10px;
            text-align:right;
            font-weight:bold;
            font-size:12px;
        }

    </style>
</head>

<body>

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <h2>LAPORAN RIWAYAT TRANSAKSI</h2>
        <p>Sistem Admin</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>
    </div>

    <div class="divider"></div>

    {{-- ================= TABLE ================= --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Arena</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>No HP</th>
                <th>Tgl Transaksi</th>
                <th>Tgl Main</th>
                <th>Jam</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @php $grandTotal = 0; @endphp

            @forelse($riwayat as $index => $item)
                @php
                    $arenaName = $item->lapangan->nama_arena
                        ?? $item->lapangan->nama_lapangan
                        ?? $item->lapangan->nama
                        ?? '-';

                    $kasirName = $item->transaksi?->user?->name
                        ?? $item->transaksi?->kasir?->name
                        ?? '-';

                    $tanggalTransaksi = $item->transaksi && $item->transaksi->tanggal_transaksi
                        ? \Carbon\Carbon::parse($item->transaksi->tanggal_transaksi)->format('d-m-Y')
                        : '-';

                    $jam = \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') . ' - ' .
                           \Carbon\Carbon::parse($item->jam_selesai)->format('H:i');

                    $grandTotal += $item->total;
                @endphp

                <tr>
                    <td style="text-align:center;">{{ $index + 1 }}</td>
                    <td>#{{ $item->kode_transaksi }}</td>
                    <td>{{ $arenaName }}</td>
                    <td>{{ $kasirName }}</td>
                    <td>{{ $item->nama_pelanggan }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $tanggalTransaksi }}</td>
                    <td>{{ $item->tanggal_main ? $item->tanggal_main->format('d-m-Y') : '-' }}</td>
                    <td style="text-align:center;">{{ $jam }}</td>
                    <td style="text-align:right;">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>

            @empty
                <tr>
                    <td colspan="10" style="text-align:center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= TOTAL ================= --}}
    <div class="total">
        Total Pendapatan: Rp {{ number_format($grandTotal, 0, ',', '.') }}
    </div>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">
        <p>Dicetak oleh sistem secara otomatis.</p>
    </div>

</body>
</html>