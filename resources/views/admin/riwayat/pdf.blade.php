<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi Admin</title>
    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color:#222;
        }
        h2{
            text-align:center;
            margin-bottom:15px;
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th, td{
            border:1px solid #999;
            padding:6px;
            text-align:left;
            font-size:10px;
        }
        th{
            background:#f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Riwayat Transaksi Admin</h2>

    <table>
        <thead>
            <tr>
                <th>No Transaksi</th>
                <th>Nama Arena</th>
                <th>Nama Kasir</th>
                <th>Nama Pelanggan</th>
                <th>No Hp</th>
                <th>Tanggal Transaksi</th>
                <th>Tanggal Main</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $item)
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
                @endphp
                <tr>
                    <td>#{{ $item->kode_transaksi }}</td>
                    <td>{{ $arenaName }}</td>
                    <td>{{ $kasirName }}</td>
                    <td>{{ $item->nama_pelanggan }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $tanggalTransaksi }}</td>
                    <td>{{ $item->tanggal_main ? $item->tanggal_main->format('d-m-Y') : '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>