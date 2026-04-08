@extends('layouts.owner')

@section('title', 'Log User Owner')
@section('header', 'Log User Owner')

@push('style')
<style>
/* MAIN CARD */
.log-card{
    background:#fff;
    border-radius:18px;
    padding:18px;
    box-shadow:0 8px 24px rgba(0,0,0,0.06);
    border:1px solid #eef2f7;
    overflow:hidden;
}

/* FILTER AREA */
.filter-wrapper{
    position:sticky;
    top:0;
    z-index:5;
    background:#fff;
    padding-bottom:14px;
    margin-bottom:14px;
    border-bottom:1px solid #edf2f7;
}

.toolbar{
    display:grid;
    grid-template-columns: minmax(220px, 2fr) repeat(3, minmax(140px, 1fr));
    gap:12px;
    align-items:center;
}

.tool-box{
    position:relative;
    display:flex;
    align-items:center;
    gap:8px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:12px;
    padding:0 12px;
    min-height:46px;
    transition:.2s ease;
}

.tool-box:hover{
    border-color:#cbd5e1;
    background:#fff;
    box-shadow:0 4px 12px rgba(0,0,0,0.03);
}

.tool-box:focus-within{
    border-color:#dc2626;
    background:#fff;
    box-shadow:0 0 0 3px rgba(220,38,38,0.08);
}

.tool-box i{
    color:#94a3b8;
    font-size:14px;
    flex-shrink:0;
}

.tool-box input,
.tool-box select{
    width:100%;
    height:44px;
    border:none;
    outline:none;
    background:transparent;
    font-size:14px;
    color:#334155;
    appearance:none;
}

.tool-box input::placeholder{
    color:#94a3b8;
}

.tool-box select{
    cursor:pointer;
    padding-right:20px;
}

.tool-box .fa-caret-down{
    position:absolute;
    right:12px;
    color:#94a3b8;
    pointer-events:none;
}

/* LOG AREA */
.log-scroll-area{
    max-height:520px;
    overflow-y:auto;
    padding-right:6px;
    margin-right:-2px;
    scroll-behavior:smooth;
}

.log-list{
    border-top:1px solid #edf2f7;
}

.log-item{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:16px;
    padding:14px 4px;
    border-bottom:1px solid #edf2f7;
    transition:.2s ease;
}

.log-item:hover{
    background:#fafafa;
    border-radius:10px;
    padding-left:10px;
    padding-right:10px;
}

.log-text{
    font-size:14px;
    color:#334155;
    font-weight:500;
    line-height:1.65;
    flex:1;
    word-break:break-word;
}

.log-text strong{
    color:#dc2626;
    font-weight:700;
}

.log-time{
    color:#64748b;
    font-weight:600;
    white-space:nowrap;
    font-size:13px;
    flex-shrink:0;
    padding-top:2px;
}

.empty-log{
    padding:28px 8px;
    color:#94a3b8;
    font-size:14px;
    text-align:center;
}

/* RESPONSIVE */
@media (max-width: 768px){
    .toolbar{
        grid-template-columns: 1fr;
        gap:10px;
    }
    .log-card{
        padding:14px;
        border-radius:14px;
    }
    .log-scroll-area{
        max-height:400px;
        padding-right:2px;
    }
    .log-item{
        flex-direction:column;
        align-items:flex-start;
        gap:8px;
        padding:12px 2px;
    }
    .log-text{
        font-size:13px;
    }
    .log-time{
        font-size:12px;
    }
}
</style>
@endpush

@section('content')
<div class="log-card">
    <form method="GET" action="{{ route('owner.log') }}" id="filterForm">
        <div class="filter-wrapper">
            <div class="toolbar">
                <!-- SEARCH -->
                <div class="tool-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input 
                        type="text" 
                        name="search" 
                        id="searchInput"
                        placeholder="Cari aktivitas user..." 
                        value="{{ request('search') }}"
                        autocomplete="off"
                    >
                </div>

                <!-- TANGGAL AWAL -->
                <div class="tool-box">
                    <i class="fa-regular fa-calendar"></i>
                    <input 
                        type="date" 
                        name="tanggal_awal" 
                        id="tanggalAwal"
                        value="{{ request('tanggal_awal') }}"
                    >
                </div>

                <!-- TANGGAL AKHIR -->
                <div class="tool-box">
                    <i class="fa-regular fa-calendar"></i>
                    <input 
                        type="date" 
                        name="tanggal_akhir" 
                        id="tanggalAkhir"
                        value="{{ request('tanggal_akhir') }}"
                    >
                </div>

                <!-- ROLE -->
                <div class="tool-box">
                    <select name="role" id="roleSelect">
                        <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                    </select>
                    <i class="fa-solid fa-caret-down"></i>
                </div>
            </div>
        </div>
    </form>

    <!-- LOG AREA -->
    <div class="log-scroll-area">
        <div class="log-list">
            @forelse($logs as $log)
                <div class="log-item">
                    <div class="log-text">
                        <strong>{{ ucfirst($log->user->role ?? 'User') }}:</strong>
                        {{ $log->aktivitas }}
                    </div>
                    <div class="log-time">
                        {{ $log->waktu ? \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i') : '-' }}
                    </div>
                </div>
            @empty
                <div class="empty-log">
                    Belum ada log aktivitas.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const roleSelect = document.getElementById('roleSelect');
    const tanggalAwal = document.getElementById('tanggalAwal');
    const tanggalAkhir = document.getElementById('tanggalAkhir');

    let debounceTimer;

    // AUTO SUBMIT SEARCH DENGAN DEBOUNCE
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => { form.submit(); }, 400);
    });

    // AUTO SUBMIT TANGGAL
    tanggalAwal.addEventListener('change', function () { form.submit(); });
    tanggalAkhir.addEventListener('change', function () { form.submit(); });

    // AUTO SUBMIT ROLE
    roleSelect.addEventListener('change', function () {
        // Reset search jika memilih Semua Role
        if(roleSelect.value === 'all'){
            searchInput.value = '';
        }
        form.submit();
    });
});
</script>
@endpush