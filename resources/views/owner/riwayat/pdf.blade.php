<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi PDF</title>
    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        .title{
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .subtitle{
            text-align: center;
            font-size: 12px;
            margin-bottom: 18px;
            color: #4b5563;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td{
            border: 1px solid #d1d5db;
            padding: 8px;
            font-size: 11px;
            text-align: left;
            vertical-align: top;
        }

        th{
            background: #f3f4f6;
            font-weight: bold;
        }

        .text-center{
            text-align: center;
        }

        .text-right{
            text-align: right;
        }

        .empty{
            text-align: center;
            padding: 20px;
            font-weight: bold;
            color: #6b7280;
        }
    </style>
</head>
<body>

    <div class="title">Riwayat Transaksi</div>
    <div class="subtitle">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Kode</th>
                <th>Arena</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>No HP</th>
                <th>Tanggal Main</th>
                <th>Jam</th>
                <th>Total Booking</th>
                <th>Grand Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse($riwayats as $trx)
                @php
                    $namaArena = optional($trx->lapangan)->nama_arena
                        ?? optional($trx->lapangan)->nama_lapang
                        ?? optional($trx->lapangan)->nama_lapangan
                        ?? optional($trx->arena)->nama_arena
                        ?? optional($trx->arena)->nama_lapang
                        ?? optional($trx->arena)->nama_lapangan
                        ?? optional($trx->arena)->nama
                        ?? '-';

                    $namaKasir = optional(optional($trx->transaksi)->kasir)->name
                        ?? optional($trx->kasir)->name
                        ?? '-';

                    $tanggalMain = $trx->tanggal_main ?? $trx->tanggal ?? null;
                    $jamMulai = $trx->jam_mulai ?? $trx->jam_masuk ?? '-';
                    $jamSelesai = $trx->jam_selesai ?? $trx->jam_keluar ?? '-';

                    $totalBooking = $trx->total ?? 0;
                    $grandTotal = optional($trx->transaksi)->grand_total ?? $trx->grand_total ?? $trx->total ?? 0;
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $trx->kode_transaksi ?? '-' }}</td>
                    <td>{{ $namaArena }}</td>
                    <td>{{ $namaKasir }}</td>
                    <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $trx->no_hp ?? '-' }}</td>
                    <td>
                        @if($tanggalMain)
                            {{ \Carbon\Carbon::parse($tanggalMain)->format('d-m-Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $jamMulai }} - {{ $jamSelesai }}</td>
                    <td>Rp {{ number_format($totalBooking, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">Tidak ada data riwayat transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>