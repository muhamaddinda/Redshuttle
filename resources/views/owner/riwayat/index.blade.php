@extends('layouts.owner')

@section('title','Riwayat Transaksi')
@section('header','Riwayat Transaksi')

@push('style')
<style>
    .riwayat-card{
        background:#fff;
        border-radius:18px;
        padding:24px;
        box-shadow:0 6px 20px rgba(0,0,0,0.06);
    }

    /* ================= FILTER ================= */
    .filter-box{
        display:flex;
        flex-wrap:wrap;
        gap:12px;
        margin-bottom:20px;
        align-items:end;
    }

    .filter-group{
        display:flex;
        flex-direction:column;
        gap:6px;
        min-width:180px;
        flex:1;
    }

    .filter-group label{
        font-size:13px;
        font-weight:600;
        color:#374151;
    }

    .filter-group input,
    .filter-group select{
        height:42px;
        border:1px solid #d1d5db;
        border-radius:10px;
        padding:0 12px;
        font-size:14px;
        outline:none;
        background:#fff;
        width:100%;
        transition:.2s ease;
    }

    .filter-group input:focus,
    .filter-group select:focus{
        border-color:#2563eb;
        box-shadow:0 0 0 3px rgba(37,99,235,0.10);
    }

    .top-actions{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        align-items:end;
    }

    .btn{
        border:none;
        border-radius:10px;
        padding:10px 16px;
        font-size:14px;
        font-weight:600;
        cursor:pointer;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        transition:.2s ease;
        min-height:42px;
    }

    .btn:hover{
        transform:translateY(-1px);
    }

    .btn-success{
        background:#991b1b;
        color:#fff;
    }

    .btn-success:hover{
        background:#991b1b;
        color:#fff;
    }

    /* ================= TABLE ================= */
    .table-wrap{
        overflow-x:auto;
        border-radius:14px;
        border:1px solid #e5e7eb;
        background:#fff;
    }

    .riwayat-table{
        width:100%;
        border-collapse:collapse;
        min-width:1250px;
        background:#fff;
    }

    .riwayat-table thead{
        background:#f9fafb;
    }

    .riwayat-table th,
    .riwayat-table td{
        padding:14px 12px;
        border-bottom:1px solid #e5e7eb;
        text-align:left;
        font-size:14px;
        vertical-align:middle;
        white-space:nowrap;
    }

    .riwayat-table th{
        font-weight:700;
        color:#374151;
    }

    .riwayat-table td{
        color:#4b5563;
    }

    .riwayat-table tbody tr:hover{
        background:#fafafa;
    }

    .text-center{
        text-align:center;
    }

    /* ================= EMPTY ================= */
    .empty-state{
        text-align:center;
        padding:30px;
        color:#6b7280;
        font-weight:600;
    }

    /* ================= RESPONSIVE ================= */
    @media(max-width:992px){
        .filter-group{
            min-width:calc(50% - 6px);
        }
    }

    @media(max-width:768px){
        .riwayat-card{
            padding:16px;
            border-radius:14px;
        }

        .filter-box{
            gap:10px;
        }

        .filter-group{
            min-width:100%;
        }

        .top-actions{
            width:100%;
        }

        .top-actions .btn{
            flex:1;
        }
    }
</style>
@endpush

@section('content')

<div class="riwayat-card">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div style="margin-bottom:16px; padding:12px 14px; background:#fee2e2; color:#991b1b; border-radius:10px; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div style="margin-bottom:16px; padding:12px 14px; background:#fee2e2; color:#991b1b; border-radius:10px; font-weight:600;">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ================= FILTER FORM (AUTO SUBMIT) ================= --}}
    <form method="GET" action="{{ route('owner.riwayat.index') }}" id="autoFilterForm">
        <div class="filter-box">

            {{-- SEARCH --}}
            <div class="filter-group">
                <label>Cari</label>
                <input
                    type="text"
                    name="search"
                    id="searchInput"
                    value="{{ request('search') }}"
                    placeholder="Cari kode transaksi / pelanggan / no hp..."
                    autocomplete="off"
                >
            </div>

            {{-- FILTER ARENA --}}
            <div class="filter-group">
                <label>Arena</label>
                <select name="lapangan_id" class="auto-submit">
                    <option value="">Semua Arena</option>
                    @foreach($lapangans as $lapangan)
                        <option value="{{ $lapangan->id }}"
                            {{ request('lapangan_id') == $lapangan->id ? 'selected' : '' }}>
                            {{ $lapangan->nama_arena ?? $lapangan->nama_lapang ?? $lapangan->nama_lapangan ?? 'Arena' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TANGGAL AWAL --}}
            <div class="filter-group">
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="auto-submit">
            </div>

            {{-- TANGGAL AKHIR --}}
            <div class="filter-group">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="auto-submit">
            </div>

            {{-- BUTTON EXPORT PDF --}}
            <div class="top-actions">
                <a href="{{ route('owner.riwayat.pdf', request()->query()) }}" class="btn btn-success" id="pdfExportBtn">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>

        </div>
    </form>

    {{-- ================= TABLE ================= --}}
    <div class="table-wrap">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>No HP</th>
                    <th>Arena</th>
                    <th>Tanggal Main</th>
                    <th>Jam</th>
                    <th>Total Booking</th>
                    <th>Grand Total</th>
                    <th>Kasir</th>
                    <th>Tgl Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $item)
                    @php
                        $no = ($riwayats->currentPage() - 1) * $riwayats->perPage() + $loop->iteration;

                        $namaArena = optional($item->lapangan)->nama_arena
                            ?? optional($item->lapangan)->nama_lapang
                            ?? optional($item->lapangan)->nama_lapangan
                            ?? optional($item->arena)->nama_arena
                            ?? optional($item->arena)->nama_lapang
                            ?? optional($item->arena)->nama_lapangan
                            ?? '-';

                        $tanggalMain = $item->tanggal_main ?? $item->tanggal ?? null;

                        $jamMulai = $item->jam_mulai ?? $item->jam_masuk ?? '-';
                        $jamSelesai = $item->jam_selesai ?? $item->jam_keluar ?? '-';

                        $totalBooking = $item->total ?? 0;

                        $grandTotal = optional($item->transaksi)->grand_total ?? $item->grand_total ?? $item->total ?? 0;

                        $namaKasir = optional(optional($item->transaksi)->kasir)->name
                            ?? optional($item->kasir)->name
                            ?? '-';

                        $tanggalTransaksi = optional($item->transaksi)->tanggal_transaksi
                            ?? $item->tanggal_transaksi
                            ?? $item->created_at
                            ?? null;
                    @endphp

                    <tr>
                        <td class="text-center">{{ $no }}</td>
                        <td>{{ $item->kode_transaksi ?? '-' }}</td>
                        <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $item->no_hp ?? '-' }}</td>
                        <td>{{ $namaArena }}</td>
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
                        <td>{{ $namaKasir }}</td>
                        <td>
                            @if($tanggalTransaksi)
                                {{ \Carbon\Carbon::parse($tanggalTransaksi)->format('d-m-Y H:i') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="empty-state">
                            Tidak ada data riwayat transaksi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- ================= AUTO SUBMIT SCRIPT ================= --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('autoFilterForm');
    const searchInput = document.getElementById('searchInput');
    const autoSubmitFields = document.querySelectorAll('.auto-submit');

    let debounceTimer;

    // Search otomatis tanpa enter
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                form.submit();
            }, 500); // delay 0.5 detik biar ga terlalu sering reload
        });

        // Biar enter ga wajib, tapi kalau dipencet juga tetap aman
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    }

    // Select & tanggal otomatis submit
    autoSubmitFields.forEach(field => {
        field.addEventListener('change', function () {
            form.submit();
        });
    });
});
</script>
@endpush

@endsection