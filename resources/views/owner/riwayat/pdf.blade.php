<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi PDF</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
        }

        /* ================= HEADER ================= */
        .header{
            text-align: center;
        }

        .header h1{
            font-size: 18px;
            margin: 0;
            letter-spacing: 1px;
        }

        .header p{
            font-size: 11px;
            margin: 2px 0;
            color: #6b7280;
        }

        .divider{
            border-bottom: 2px solid #111827;
            margin: 10px 0 15px 0;
        }

        /* ================= TABLE ================= */
        table{
            width: 100%;
            border-collapse: collapse;
        }

        th{
            background: #111827;
            color: #fff;
            font-size: 10px;
            padding: 7px;
            text-align: center;
        }

        td{
            border: 1px solid #e5e7eb;
            padding: 6px;
            font-size: 10px;
        }

        tbody tr:nth-child(even){
            background: #f9fafb;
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

        /* ================= TOTAL ================= */
        .summary{
            margin-top: 10px;
            width: 100%;
        }

        .summary td{
            padding: 6px;
            font-size: 11px;
        }

        .grand-total{
            text-align: right;
            font-weight: bold;
            font-size: 12px;
        }

        /* ================= FOOTER ================= */
        .footer{
            margin-top: 15px;
            font-size: 10px;
            color: #6b7280;
        }

    </style>
</head>
<body>

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <h1>LAPORAN RIWAYAT TRANSAKSI</h1>
        <p>Sistem Owner</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>
    </div>

    <div class="divider"></div>

    {{-- ================= TABLE ================= --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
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
            @php 
                $totalSemua = 0;
            @endphp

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

                    $totalSemua += $grandTotal;
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>#{{ $trx->kode_transaksi ?? '-' }}</td>
                    <td>{{ $namaArena }}</td>
                    <td>{{ $namaKasir }}</td>
                    <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $trx->no_hp ?? '-' }}</td>
                    <td class="text-center">
                        @if($tanggalMain)
                            {{ \Carbon\Carbon::parse($tanggalMain)->format('d-m-Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">{{ $jamMulai }} - {{ $jamSelesai }}</td>
                    <td class="text-right">Rp {{ number_format($totalBooking, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>

            @empty
                <tr>
                    <td colspan="10" class="empty">Tidak ada data riwayat transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= GRAND TOTAL ================= --}}
    <table class="summary">
        <tr>
            <td class="grand-total">
                Total Keseluruhan: Rp {{ number_format($totalSemua, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh sistem.</p>
    </div>

</body>
</html>