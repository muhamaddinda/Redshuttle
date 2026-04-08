@extends('layouts.admin')

@section('title','Riwayat Transaksi')
@section('header','Riwayat Transaksi')

@section('content')
<style>
    .riwayat-card{
        background:#fff;
        border-radius:18px;
        padding:24px;
        box-shadow:0 2px 10px rgba(0,0,0,0.05);
        overflow:hidden;
    }

    .filter-bar{
        display:flex;
        gap:14px;
        align-items:center;
        flex-wrap:wrap;
        margin-bottom:18px;
    }

    .filter-item{
        background:#f5f5f5;
        border-radius:12px;
        height:44px;
        display:flex;
        align-items:center;
        padding:0 14px;
        border:1px solid #eee;
    }

    .filter-item select,
    .filter-item input{
        border:none;
        outline:none;
        background:transparent;
        font-size:15px;
        font-weight:600;
        color:#666;
        width:100%;
    }

    .filter-item i{
        color:#d03817;
        margin-right:10px;
        font-size:16px;
    }

    .filter-select{
        min-width:170px;
    }

    .filter-date{
        min-width:170px;
    }

    .filter-search{
        flex:1;
        min-width:250px;
    }

    .btn-pdf{
        background:#c52b1f;
        color:#fff;
        border:none;
        border-radius:10px;
        height:44px;
        padding:0 20px;
        font-weight:700;
        font-size:15px;
        display:flex;
        align-items:center;
        gap:10px;
        cursor:pointer;
        text-decoration:none;
        transition:.2s;
    }

    .btn-pdf:hover{
        background:#ad2218;
        color:#fff;
    }

    .table-wrap{
        overflow-x:auto;
        border-top:1px solid #ddd;
        padding-top:18px;
    }

    table{
        width:100%;
        border-collapse:collapse;
        min-width:1100px;
    }

    thead th{
        text-align:left;
        font-size:14px;
        color:#777;
        font-weight:700;
        padding:14px 10px;
        white-space:nowrap;
    }

    tbody td{
        padding:16px 10px;
        font-size:15px;
        color:#222;
        font-weight:500;
        white-space:nowrap;
        border-bottom:1px solid #f2f2f2;
    }

    tbody tr:last-child td{
        border-bottom:none;
    }

    .alert-success{
        background:#e8f7ee;
        color:#1e7a46;
        border:1px solid #bfe6cc;
        padding:12px 16px;
        border-radius:10px;
        margin-bottom:16px;
        font-weight:600;
    }

    .alert-danger{
        background:#fdecec;
        color:#b42318;
        border:1px solid #f5c2c7;
        padding:12px 16px;
        border-radius:10px;
        margin-bottom:16px;
        font-weight:600;
    }

    .filter-summary{
        margin-bottom:16px;
        padding:12px 14px;
        background:#fafafa;
        border:1px solid #eee;
        border-radius:12px;
        font-size:14px;
        color:#666;
        font-weight:600;
    }

    .filter-summary strong{
        color:#222;
    }

    .table-footer{
        margin-top:10px;
        font-size:14px;
        color:#555;
    }

</style>

<div class="riwayat-card">

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FILTER BAR AUTO SUBMIT --}}
    <form method="GET" action="{{ route('admin.riwayat.index') }}" class="filter-bar" id="filterForm">

        {{-- Dropdown Arena --}}
        <div class="filter-item filter-select">
            <i class="fa-solid fa-caret-down"></i>
            <select name="arena" id="filterArena">
                <option value="all" {{ request('arena', 'all') == 'all' ? 'selected' : '' }}>Semua Arena</option>
                @foreach($arenaList as $arena)
                    @php
                        $namaArena = $arena->nama_arena ?? $arena->nama_lapangan ?? $arena->nama ?? 'Arena';
                    @endphp
                    <option value="{{ $arena->id }}" {{ request('arena') == $arena->id ? 'selected' : '' }}>
                        {{ $namaArena }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal transaksi dari --}}
        <div class="filter-item filter-date">
            <i class="fa-regular fa-calendar-days"></i>
            <input type="date" name="tanggal_dari" id="tanggalDari" value="{{ request('tanggal_dari') }}">
        </div>

        {{-- Tanggal transaksi sampai --}}
        <div class="filter-item filter-date">
            <i class="fa-regular fa-calendar-days"></i>
            <input type="date" name="tanggal_sampai" id="tanggalSampai" value="{{ request('tanggal_sampai') }}">
        </div>

        {{-- Search --}}
        <div class="filter-item filter-search">
            <i class="fa-solid fa-magnifying-glass" style="color:#777;"></i>
            <input
                type="text"
                name="search"
                id="searchInput"
                placeholder="Cari kode transaksi / pelanggan / no hp / arena / kasir"
                value="{{ request('search') }}"
                autocomplete="off"
            >
        </div>

        {{-- Cetak PDF --}}
        <a href="{{ route('admin.riwayat.pdf', request()->query()) }}" class="btn-pdf">
            <i class="fa-solid fa-print"></i> Cetak Pdf
        </a>
    </form>

    {{-- FILTER SUMMARY --}}
    @if(request()->filled('search') || request('arena') !== null || request()->filled('tanggal_dari') || request()->filled('tanggal_sampai'))
        <div class="filter-summary">
            Menampilkan hasil filter:
            <strong>
                Arena:
                @if(request('arena') && request('arena') !== 'all')
                    @php
                        $selectedArena = $arenaList->firstWhere('id', request('arena'));
                    @endphp
                    {{ $selectedArena->nama_arena ?? $selectedArena->nama_lapangan ?? $selectedArena->nama ?? 'Arena' }}
                @else
                    Semua
                @endif
            </strong>
            |
            <strong>Dari:</strong> {{ request('tanggal_dari') ? \Carbon\Carbon::parse(request('tanggal_dari'))->format('d-m-Y') : '-' }}
            |
            <strong>Sampai:</strong> {{ request('tanggal_sampai') ? \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d-m-Y') : '-' }}
            |
            <strong>Search:</strong> {{ request('search') ?: '-' }}
        </div>
    @endif

    {{-- TABLE SCROLL --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Transaksi</th>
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
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>{{ $arenaName }}</td>
                        <td>{{ $kasirName }}</td>
                        <td>{{ $item->nama_pelanggan }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $tanggalTransaksi }}</td>
                        <td>{{ $item->tanggal_main ? \Carbon\Carbon::parse($item->tanggal_main)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $item->jam_mulai ? \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') : '-' }}</td>
                        <td>{{ $item->jam_selesai ? \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') : '-' }}</td>
                        <td>Rp. {{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align:center; color:#888; padding:30px;">
                            Belum ada data riwayat transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Keterangan jumlah data --}}
    <div class="table-footer">
        Menampilkan {{ $riwayat->count() }} riwayat transaksi
    </div>

</div>

<script>
(function () {
    const form = document.getElementById('filterForm');
    const arena = document.getElementById('filterArena');
    const tanggalDari = document.getElementById('tanggalDari');
    const tanggalSampai = document.getElementById('tanggalSampai');
    const searchInput = document.getElementById('searchInput');

    let searchTimer = null;

    function submitFilter() {
        form.submit();
    }

    arena.addEventListener('change', submitFilter);
    tanggalDari.addEventListener('change', submitFilter);
    tanggalSampai.addEventListener('change', submitFilter);

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(submitFilter, 500);
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            submitFilter();
        }
    });
})();
</script>
@endsection