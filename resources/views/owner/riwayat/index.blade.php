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

    .empty-state{
        text-align:center;
        padding:30px;
        color:#6b7280;
        font-weight:600;
    }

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

        .filter-group{
            min-width:100%;
        }
    }
</style>
@endpush

@section('content')

<div class="riwayat-card">

    @if(session('success'))
        <div style="margin-bottom:16px; padding:12px; background:#fee2e2; color:#991b1b; border-radius:10px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= FILTER ================= --}}
    <form method="GET" action="{{ route('owner.riwayat.index') }}" id="autoFilterForm" autocomplete="off">
        <div class="filter-box">

            <div class="filter-group">
                <label>Cari</label>
                <input type="text" name="search" id="searchInput"
                    value="{{ request('search') }}"
                    placeholder="Cari kode transaksi / pelanggan / no hp...">
            </div>

            <div class="filter-group">
                <label>Arena</label>
                <select name="lapangan_id" id="lapanganSelect" class="auto-submit">
                    <option value="">Semua Arena</option>
                    @foreach($lapangans as $lapangan)
                        <option value="{{ $lapangan->id }}"
                            {{ request('lapangan_id') == $lapangan->id ? 'selected' : '' }}>
                            {{ $lapangan->nama_arena ?? $lapangan->nama_lapang ?? $lapangan->nama_lapangan ?? 'Arena' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal"
                    value="{{ request('tanggal_awal') }}"
                    class="auto-submit">
            </div>

            <div class="filter-group">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                    class="auto-submit">
            </div>

            
            <div class="top-actions">

                
                <button type="submit" class="btn" style="background:#991b1b; color:#fff;">
                    <i class="fas fa-search"></i> Filter
                </button>
            
          
                <a href="{{ route('owner.riwayat.pdf', request()->query()) }}" class="btn btn-success">
                    Export PDF
                </a>
            
            </div>

        </div>
    </form>

    {{-- ================= TABLE ================= --}}
    <div class="table-wrap">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Arena</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_transaksi }}</td>
                    <td>{{ $item->nama_pelanggan }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>{{ optional($item->lapangan)->nama_arena }}</td>
                    <td>{{ $item->tanggal_main }}</td>
                    <td>{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                    <td>Rp {{ number_format($item->total ?? 0,0,',','.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- ================= AUTO FILTER FIX ================= --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const baseUrl = "{{ route('owner.riwayat.index') }}";

    function submitFilter() {
        const search = document.querySelector('[name="search"]').value;
        const lapangan = document.querySelector('[name="lapangan_id"]').value;
        const tglAwal = document.querySelector('[name="tanggal_awal"]').value;
        const tglAkhir = document.querySelector('[name="tanggal_akhir"]').value;

        let params = new URLSearchParams();

        if (search) params.append('search', search);
        if (lapangan) params.append('lapangan_id', lapangan);
        if (tglAwal) params.append('tanggal_awal', tglAwal);
        if (tglAkhir) params.append('tanggal_akhir', tglAkhir);

        window.location.href = baseUrl + '?' + params.toString();
    }

    // =========================
    // DROPDOWN ARENA (INSTANT)
    // =========================
    const lapangan = document.querySelector('[name="lapangan_id"]');
    if (lapangan) {
        lapangan.addEventListener('change', submitFilter);
    }

    // =========================
    // DATE (INSTANT)
    // =========================
    document.querySelectorAll('input[type="date"]').forEach(el => {
        el.addEventListener('change', submitFilter);
    });

    // =========================
    // SEARCH (AUTO TANPA ENTER)
    // =========================
    const search = document.querySelector('[name="search"]');

    let timer;
    if (search) {
        search.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(submitFilter, 400);
        });

        search.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') e.preventDefault();
        });
    }

});
</script>
@endpush
@endsection