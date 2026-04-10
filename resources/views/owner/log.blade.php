@extends('layouts.owner')

@section('title', 'Log User Owner')
@section('header', 'Log User Owner')

@push('style')
<style>

:root{
    --red:#dc2626;
    --red-soft:#fee2e2;
}

/* CARD */
.log-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 10px 28px rgba(0,0,0,0.06);
    border:1px solid #eef2f7;

    display:flex;
    flex-direction:column;
    height:80vh; /* penting buat scroll */
}

/* FILTER (FIXED) */
.filter-wrapper{
    position:sticky;
    top:0;
    z-index:10;
    background:#fff;
    padding-bottom:10px;
}

/* TOOLBAR */
.toolbar{
    display:grid;
    grid-template-columns: minmax(220px,2fr) repeat(4,1fr);
    gap:12px;
}

.tool-box{
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:12px;
    padding:0 12px;
    display:flex;
    align-items:center;
}

.tool-box input,
.tool-box select{
    width:100%;
    border:none;
    background:transparent;
    height:44px;
    outline:none;
}

/* BUTTON */
.filter-btn{
    height:46px;
    border:none;
    border-radius:12px;
    background:var(--red);
    color:#fff;
    font-weight:600;
    cursor:pointer;
}

/* LIST SCROLL */
.log-list{
    margin-top:10px;
    overflow-y:auto;
    flex:1;
    padding-right:4px;
}

/* ITEM */
.log-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 16px;
    border-radius:12px;
    margin-bottom:10px;
    background:#fff;
    border:1px solid #f1f5f9;
    cursor:pointer;
    transition:.2s;
}

.log-item:hover{
    background:var(--red-soft);
    border-color:var(--red);
}

.log-role{
    font-size:12px;
    font-weight:700;
    color:var(--red);
    text-transform:uppercase;
}

.log-text{
    font-size:14px;
}

.log-time{
    font-size:12px;
    color:#64748b;
}

/* MODAL */
.modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.5);
    display:none;
    align-items:center;
    justify-content:center;
}

.modal.show{
    display:flex;
}

.modal-box{
    background:#fff;
    border-radius:16px;
    width:400px;
    padding:20px;
}

.modal-close{
    margin-top:16px;
    width:100%;
    height:42px;
    border:none;
    border-radius:10px;
    background:var(--red);
    color:#fff;
}

</style>
@endpush

@section('content')
<div class="log-card">

<form method="GET" action="{{ route('owner.log') }}" id="filterForm">

<div class="filter-wrapper">
<div class="toolbar">

<div class="tool-box">
<input type="text" name="search" id="searchInput"
placeholder="Cari aktivitas..."
value="{{ request('search') }}">
</div>

<div class="tool-box">
<input type="date" name="tanggal_awal" id="tanggalAwal"
value="{{ request('tanggal_awal') }}">
</div>

<div class="tool-box">
<input type="date" name="tanggal_akhir" id="tanggalAkhir"
value="{{ request('tanggal_akhir') }}">
</div>

<div class="tool-box">
<select name="role" id="roleSelect">
<option value="all">Semua Role</option>
<option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
<option value="kasir" {{ request('role')=='kasir'?'selected':'' }}>Kasir</option>
<option value="owner" {{ request('role')=='owner'?'selected':'' }}>Owner</option>
</select>
</div>

<button type="submit" class="filter-btn">Filter</button>

</div>
</div>

</form>

<!-- LIST -->
<div class="log-list">

@forelse($logs as $log)
<div class="log-item"
data-role="{{ ucfirst($log->user->role ?? 'User') }}"
data-aktivitas="{{ $log->aktivitas }}"
data-waktu="{{ $log->waktu ? \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i') : '-' }}"
>

<div>
<div class="log-role">{{ $log->user->role ?? 'user' }}</div>
<div class="log-text">{{ $log->aktivitas }}</div>
</div>

<div class="log-time">
{{ $log->waktu ? \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i') : '-' }}
</div>

</div>
@empty
<div style="padding:20px;text-align:center;">Tidak ada data</div>
@endforelse

</div>

</div>

<!-- MODAL -->
<div class="modal" id="modalDetail">
<div class="modal-box">
<h3 style="color:#dc2626;">Detail Aktivitas</h3>
<div id="modalContent"></div>
<button class="modal-close" onclick="closeModal()">Tutup</button>
</div>
</div>

@endsection

@push('scripts')
<script>

const form = document.getElementById('filterForm');
const search = document.getElementById('searchInput');
const role = document.getElementById('roleSelect');
const tglAwal = document.getElementById('tanggalAwal');
const tglAkhir = document.getElementById('tanggalAkhir');

let timeout;

// AUTO FILTER
search.addEventListener('input', function(){
clearTimeout(timeout);
timeout = setTimeout(() => form.submit(), 400);
});

role.addEventListener('change', () => form.submit());
tglAwal.addEventListener('change', () => form.submit());
tglAkhir.addEventListener('change', () => form.submit());

// CLICK ITEM (AMAN)
document.querySelectorAll('.log-item').forEach(item => {
item.addEventListener('click', function(){

const role = this.dataset.role;
const aktivitas = this.dataset.aktivitas;
const waktu = this.dataset.waktu;

document.getElementById('modalContent').innerHTML = `
<b>Role:</b> ${role}<br><br>
<b>Aktivitas:</b><br>${aktivitas}<br><br>
<b>Waktu:</b> ${waktu}
`;

document.getElementById('modalDetail').classList.add('show');

});
});

// CLOSE
function closeModal(){
document.getElementById('modalDetail').classList.remove('show');
}

window.onclick = function(e){
let modal = document.getElementById('modalDetail');
if(e.target === modal){
modal.classList.remove('show');
}
}

</script>
@endpush