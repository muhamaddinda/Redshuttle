@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('header', 'Detail Transaksi')

@section('content')

<style>
    .card{
        background:#fff;
        border-radius:16px;
        padding:24px;
        box-shadow:0 6px 18px rgba(0,0,0,0.06);
        margin-bottom:20px;
    }

    .grid{
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
        gap:16px;
        margin-bottom:20px;
    }

    .info-box{
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:16px;
        background:#f9fafb;
    }

    .info-label{
        font-size:12px;
        color:#6b7280;
        margin-bottom:6px;
    }

    .info-value{
        font-size:15px;
        font-weight:700;
        color:#111827;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    table th, table td{
        border-bottom:1px solid #e5e7eb;
        padding:12px 10px;
        text-align:left;
        font-size:14px;
    }

    table th{
        background:#f9fafb;
    }

    .btn{
        border:none;
        border-radius:10px;
        padding:10px 16px;
        cursor:pointer;
        font-weight:600;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        gap:8px;
        background:#2563eb;
        color:#fff;
    }
</style>

<div class="card">
    <a href="{{ route('admin.riwayat.index') }}" class="btn" style="margin-bottom:20px;">Kembali</a>

    <div class="grid">
        <div class="info-box">
            <div class="info-label">Kode Transaksi</div>
            <div class="info-value">{{ $transaksi->kode_transaksi }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Kasir</div>
            <div class="info-value">{{ $transaksi->kasir->name ?? '-' }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Tanggal Transaksi</div>
            <div class="info-value">
                {{ optional($transaksi->tanggal_transaksi)->format('d-m-Y H:i') ?? '-' }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">Grand Total</div>
            <div class="info-value">Rp {{ number_format($transaksi->grand_total ?? 0, 0, ',', '.') }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Uang Bayar</div>
            <div class="info-value">Rp {{ number_format($transaksi->uang_bayar ?? 0, 0, ',', '.') }}</div>
        </div>

        <div class="info-box">
            <div class="info-label">Uang Kembali</div>
            <div class="info-value">Rp {{ number_format($transaksi->uang_kembali ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>

    <h3 style="margin-bottom:15px;">Daftar Booking</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No HP</th>
                <th>Lapangan</th>
                <th>Tanggal Main</th>
                <th>Jam Main</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi->booking as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_pelanggan }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ $item->lapangan->nama_lapangan ?? '-' }}</td>
                    <td>{{ $item->tanggal_main ? \Carbon\Carbon::parse($item->tanggal_main)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                    <td>Rp {{ number_format($item->total ?? 0, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->status ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">Tidak ada data booking.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection