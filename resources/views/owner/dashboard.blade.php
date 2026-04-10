@extends('layouts.owner')

@section('title', 'Data Lapang Owner')
@section('header', 'Data Lapang')

@push('style')
<style>
.owner-page{width:100%}

/* TOOLBAR (TETAP) */
.toolbar{
    display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap;
}
.tool-box{
    display:flex;align-items:center;gap:10px;
    background:#fff;border:1px solid #ececec;
    border-radius:8px;padding:10px 14px;
    max-width:260px;width:100%;
}
.tool-box input,.tool-box select{
    border:none;outline:none;width:100%;font-size:13px;
}

/* GRID */
.lapang-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:16px;
}

/* CARD UPGRADE */
.lapang-card{
    background:#fff;
    border:1px solid #ececec;
    border-radius:12px;
    padding:12px;
    min-height:330px; /* 🔥 lebih panjang */
    display:flex;
    flex-direction:column;
    cursor:pointer;
    transition:0.2s;
}
.lapang-card:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

.lapang-img{
    width:100%;
    height:140px;
    object-fit:cover;
    border-radius:8px;
}

.lapang-title{
    font-size:14px;
    font-weight:800;
    margin-top:8px;
}

.harga{
    color:#d84315;
}

.lapang-desc{
    font-size:11px;
    margin-top:6px;
    line-height:1.4;
    white-space:pre-line;
    flex-grow:1;
}

/* STATUS */
.status{
    margin-top:10px;
    font-size:11px;
    font-weight:700;
    padding:6px;
    border-radius:6px;
    text-align:center;
    color:#fff;
}
.aktif{background:#c62828}
.nonaktif{background:#9e9e9e}

/* MODAL PRO */
.modal-overlay{
    position:fixed;inset:0;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
}
.modal-overlay.active{display:flex}

.modal-box{
    width:100%;
    max-width:600px;
    background:#fff;
    border-radius:14px;
    overflow:hidden;
    animation:fade .2s ease;
}

@keyframes fade{
from{opacity:0;transform:translateY(10px)}
to{opacity:1}
}

.modal-header{
    background:#c62828;
    color:#fff;
    padding:14px;
    font-weight:700;
    display:flex;
    justify-content:space-between;
}

.modal-body{padding:16px}

.modal-img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:8px;
}

.modal-price{
    font-size:20px;
    font-weight:800;
    color:#d84315;
    margin:10px 0;
}

.modal-status{
    display:inline-block;
    padding:6px 12px;
    border-radius:6px;
    color:#fff;
    font-size:12px;
    margin-bottom:10px;
}

.modal-desc{
    font-size:13px;
    line-height:1.6;
    white-space:pre-line;
}

.modal-footer{
    padding:16px;
    text-align:right;
}
.close-btn{
    background:#c62828;
    color:#fff;
    border:none;
    padding:8px 14px;
    border-radius:6px;
}

/* RESPONSIVE */
@media(max-width:992px){
    .lapang-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:576px){
    .lapang-grid{grid-template-columns:1fr}
}
</style>
@endpush

@section('content')

<div class="owner-page">

{{-- FILTER --}}
<form method="GET" action="{{ route('owner.dashboard') }}" id="filterForm">
    <div class="toolbar">

        <div class="tool-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="searchInput" name="search" placeholder="Cari Lapang" value="{{ request('search') }}">
        </div>

        <div class="tool-box">
            <select name="status">
                <option value="all">Semua Status</option>
                <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Tersedia</option>
                <option value="nonaktif" {{ request('status')=='nonaktif'?'selected':'' }}>Perbaikan</option>
            </select>
        </div>

    </div>
</form>

{{-- GRID --}}
<div class="lapang-grid">
@forelse($lapangans as $lapang)

<div class="lapang-card"
data-nama="{{ $lapang->nama_arena ?? $lapang->nama_lapang }}"
data-harga="Rp {{ number_format($lapang->harga_per_jam,0,',','.') }}"
data-status="{{ strtolower($lapang->status) }}"
data-deskripsi="Include:
-{{ str_replace([',',';'],"\n-",$lapang->deskripsi) }}"
data-foto="{{ $lapang->foto ? asset('storage/'.$lapang->foto) : asset('images/default-lapangan.jpg') }}"
>

<img src="{{ $lapang->foto ? asset('storage/'.$lapang->foto) : asset('images/default-lapangan.jpg') }}" class="lapang-img">

<div class="lapang-title">
{{ $lapang->nama_arena ?? $lapang->nama_lapang }}
<span class="harga">| Rp {{ number_format($lapang->harga_per_jam,0,',','.') }}</span>
</div>

<div class="lapang-desc">
Include:
-{{ \Illuminate\Support\Str::limit(str_replace([',',';'],"\n-",$lapang->deskripsi),120) }}
</div>

<div class="status {{ strtolower($lapang->status)=='nonaktif'?'nonaktif':'aktif' }}">
{{ strtolower($lapang->status)=='nonaktif'?'Perbaikan':'Tersedia' }}
</div>

</div>

@empty
<p>Tidak ada data</p>
@endforelse
</div>

{{-- PAGINATION --}}
<div style="margin-top:20px">
{{ $lapangans->links() }}
</div>

</div>

{{-- MODAL --}}
<div class="modal-overlay" id="modal">
<div class="modal-box">

<div class="modal-header">
<span id="mNama">Detail</span>
<button onclick="closeModal()" style="background:none;border:none;color:#fff;font-size:20px">&times;</button>
</div>

<div class="modal-body">
<img id="mFoto" class="modal-img">

<div class="modal-price" id="mHarga"></div>

<div id="mStatus" class="modal-status aktif">Tersedia</div>

<div class="modal-desc" id="mDesc"></div>
</div>
</div>
</div>

<script>
    
/* AUTO SEARCH */
let timer;
const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('input', function(){
    clearTimeout(timer);

    timer = setTimeout(()=>{
        if(this.value.trim().length === 0 || this.value.trim().length >= 2){
            document.getElementById('filterForm').submit();
        }
    },400);
});

/* AUTO FILTER */
document.querySelectorAll('select,input[type=number]').forEach(el=>{
el.addEventListener('change',()=>{document.getElementById('filterForm').submit();});
});

/* CLICK CARD */
document.querySelectorAll('.lapang-card').forEach(card=>{
card.onclick=function(){
document.getElementById('mNama').innerText=this.dataset.nama;
document.getElementById('mFoto').src=this.dataset.foto;
document.getElementById('mHarga').innerText=this.dataset.harga;
document.getElementById('mDesc').innerText=this.dataset.deskripsi;

let status=this.dataset.status;
let el=document.getElementById('mStatus');

if(status=='nonaktif'){
el.innerText='Perbaikan';
el.classList.remove('aktif');
el.classList.add('nonaktif');
}else{
el.innerText='Tersedia';
el.classList.remove('nonaktif');
el.classList.add('aktif');
}

document.getElementById('modal').classList.add('active');
}
});

function closeModal(){
document.getElementById('modal').classList.remove('active');
}
</script>

@endsection