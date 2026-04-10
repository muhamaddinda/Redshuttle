@extends('layouts.kasir')

@section('title','Tambah Transaksi')
@section('header','Data Lapang')

@push('style')
<style>

/* WRAPPER HALAMAN */
.page-wrap{
    display:flex;
    flex-direction:column;
    gap:25px;
    height:100%;
    min-height:0;
}

/* GRID ATAS */
.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
    align-items:start;
}

/* PANEL */
.panel{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

/* TOP */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
    gap:12px;
    flex-wrap:wrap;
}

.search{
    padding:10px 15px;
    border-radius:8px;
    border:1px solid #ddd;
    width:220px;
    outline:none;
}

/* SLIDER */
.slider-wrapper{
    overflow:hidden;
    width:100%;
}

.lapang-slider{
    display:flex;
    gap:20px;
    transition:0.4s;
    will-change:transform;
}

.lapang-card{
    min-width:calc(100% / 3 - 14px);
    background:white;
    padding:18px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.06);
    transition:0.2s;
    border:1px solid #f2f2f2;
    cursor:pointer;
    position:relative;
}

.lapang-card:hover{
    transform:translateY(-4px);
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.lapang-card img{
    width:100%;
    height:160px;
    object-fit:cover;
    border-radius:10px;
    background:#f5f5f5;
}

.lapang-title{
    margin-top:12px;
    font-weight:600;
    font-size:15px;
    line-height:1.5;
}

.lapang-title span{
    color:#c62828;
    font-weight:700;
}

.lapang-desc{
    font-size:12px;
    color:#666;
    margin:10px 0;
    line-height:1.5;
    min-height:54px;
    max-height:54px;
    overflow:hidden;
}

.btn{
    display:block;
    text-align:center;
    padding:10px;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
    margin-top:8px;
    text-decoration:none;
}

.btn-merah{
    background:#c62828;
    color:white;
}

.btn-gray{
    background:#999;
    color:white;
}

.detail-hint{
    margin-top:8px;
    font-size:12px;
    color:#c62828;
    font-weight:600;
    text-align:center;
}

/* INFO */
.slider-info{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:14px;
    gap:10px;
    flex-wrap:wrap;
}

.info-text{
    color:#c62828;
    font-size:13px;
}

.dots{
    display:flex;
    gap:6px;
    align-items:center;
}

.dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#ccc;
}

.dot.active{
    background:#c62828;
}

.nav{
    display:flex;
    align-items:center;
    gap:8px;
}

.nav button{
    border:1px solid #ccc;
    background:white;
    padding:4px 10px;
    cursor:pointer;
    border-radius:6px;
    font-weight:bold;
}

#pageInfo{
    font-size:13px;
    color:#555;
    min-width:36px;
    text-align:center;
}

/* CALENDAR */
.calendar-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
    gap:12px;
    flex-wrap:wrap;
}

.calendar-time{
    font-size:28px;
    font-weight:bold;
    color:#c62828;
}

.calendar-month{
    display:flex;
    align-items:center;
    gap:8px;
    color:#c62828;
    font-weight:600;
}

.calendar-grid{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:10px;
    text-align:center;
    padding-top:10px;
    min-height:240px;
}

.day-name{
    font-size:13px;
    font-weight:600;
    color:#c62828;
}

.day{
    padding:10px 6px;
    font-weight:600;
    border-radius:10px;
}

.today{
    background:#c62828;
    color:white;
    border-radius:10px;
}

/* TABLE CARD */
.table-card{
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

.table-title{
    color:#c62828;
    margin-bottom:15px;
}

/* TABLE WRAP */
.table-wrap{
    width:100%;
    overflow-x:auto;
}

table{
    width:100%;
    min-width:1100px;
    border-collapse:collapse;
    font-size:14px;
    background:white;
}

th{
    text-align:left;
    color:#888;
    padding:12px 10px;
    font-weight:600;
    white-space:nowrap;
}

td{
    padding:14px 10px;
    border-top:1px solid #eee;
    white-space:nowrap;
}

tr:hover{
    background:#fafafa;
}

/* EMPTY */
.empty-box{
    text-align:center;
    padding:30px;
    border:2px dashed #eee;
    border-radius:12px;
    color:#777;
    margin-top:15px;
}

.empty-box i{
    font-size:30px;
    color:#c62828;
    margin-bottom:8px;
    display:block;
}

.empty-box strong{
    color:#c62828;
}

/* =========================
   MODAL DETAIL LAPANG
========================= */
.modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.55);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
    padding:20px;
}

.modal-overlay.show{
    display:flex;
}

.modal-box{
    width:100%;
    max-width:700px;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
    animation:fadeInScale .25s ease;
}

@keyframes fadeInScale{
    from{
        opacity:0;
        transform:scale(0.96);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 22px;
    border-bottom:1px solid #eee;
    background:#fff;
}

.modal-title{
    font-size:20px;
    font-weight:700;
    color:#c62828;
    margin:0;
}

.modal-close{
    border:none;
    background:#f5f5f5;
    width:38px;
    height:38px;
    border-radius:50%;
    cursor:pointer;
    font-size:18px;
    font-weight:bold;
    color:#555;
    transition:0.2s;
}

.modal-close:hover{
    background:#c62828;
    color:white;
}

.modal-body{
    padding:22px;
}

.detail-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.detail-image{
    width:100%;
    height:280px;
    object-fit:cover;
    border-radius:14px;
    background:#f5f5f5;
}

.detail-info{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.detail-name{
    font-size:22px;
    font-weight:700;
    color:#222;
    line-height:1.4;
}

.detail-price{
    font-size:20px;
    font-weight:700;
    color:#c62828;
}

.detail-badge{
    display:inline-block;
    padding:7px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    width:fit-content;
}

.badge-aktif{
    background:#e8f5e9;
    color:#2e7d32;
}

.badge-perbaikan{
    background:#ffebee;
    color:#c62828;
}

.detail-desc-box{
    background:#fafafa;
    border:1px solid #eee;
    border-radius:12px;
    padding:14px;
    color:#555;
    line-height:1.7;
    font-size:14px;
    min-height:120px;
    white-space:pre-line;
}

.modal-footer{
    margin-top:18px;
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.modal-btn{
    text-decoration:none;
    border:none;
    cursor:pointer;
    padding:11px 16px;
    border-radius:10px;
    font-weight:700;
    font-size:14px;
}

.modal-btn-merah{
    background:#c62828;
    color:white;
}

.modal-btn-gray{
    background:#e0e0e0;
    color:#555;
}

/* RESPONSIVE */
@media (max-width: 1200px){
    .lapang-card{
        min-width:calc(100% / 2 - 10px);
    }
}

@media (max-width: 992px){
    .grid{
        grid-template-columns:1fr;
    }

    .lapang-card{
        min-width:100%;
    }

    .search{
        width:100%;
    }

    .detail-grid{
        grid-template-columns:1fr;
    }

    .detail-image{
        height:220px;
    }
}

</style>
@endpush


@section('content')

<div class="page-wrap">

    <!-- GRID ATAS -->
    <div class="grid">

        <!-- DATA LAPANG -->
        <div class="panel">

            <div class="top-bar">
                <input type="text" id="searchLapang" class="search" placeholder="Cari Lapang...">
            </div>

            <div class="slider-wrapper">
                <div class="lapang-slider" id="slider">

                    @foreach($lapangans as $lapang)
                    <div class="lapang-card lapang-item"
                        onclick="showLapangDetail(event, this)"
                        data-id="{{ $lapang->id }}"
                        data-nama="{{ $lapang->nama_arena }}"
                        data-harga="{{ number_format($lapang->harga_per_jam,0,',','.') }}"
                        data-status="{{ $lapang->status }}"
                        data-deskripsi="{{ e($lapang->deskripsi) }}"
                        data-foto="{{ asset('storage/'.$lapang->foto) }}"
                        data-jadwal="{{ route('kasir.jadwal',$lapang->id) }}"
                    >

                        <img src="{{ asset('storage/'.$lapang->foto) }}" alt="{{ $lapang->nama_arena }}">

                        <div class="lapang-title">
                            {{ $lapang->nama_arena }} |
                            <span>Rp {{ number_format($lapang->harga_per_jam,0,',','.') }}</span>
                        </div>

                        <div class="lapang-desc">
                            {!! nl2br(e($lapang->deskripsi)) !!}
                        </div>

                        @if($lapang->status == 'aktif')
                            <a href="{{ route('kasir.jadwal',$lapang->id) }}" class="btn btn-merah">
                                Lihat Jadwal Main
                            </a>
                        @else
                            <div class="btn btn-gray">Perbaikan</div>
                        @endif

                        <div class="detail-hint">
                            Klik card untuk lihat detail
                        </div>

                    </div>
                    @endforeach

                </div>
            </div>

            <div class="slider-info">
                <div class="info-text">
                    Menampilkan <b id="jumlahTampil">3</b> dari {{ count($lapangans) }} Data Lapang
                </div>

                <div class="dots" id="dots"></div>

                <div class="nav">
                    <button type="button" onclick="prevSlide()">‹</button>
                    <span id="pageInfo">1-3</span>
                    <button type="button" onclick="nextSlide()">›</button>
                </div>
            </div>

        </div>

        <!-- CALENDAR -->
        <div class="panel">
            <div class="calendar-header">
                <div class="calendar-time" id="clock"></div>

                <div class="calendar-month">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span id="calendar-title"></span>
                </div>
            </div>

            <div class="calendar-grid" id="calendar"></div>
        </div>

    </div>

    <!-- TRANSAKSI -->
    <div class="table-card">

        <h3 class="table-title">Transaksi Terbaru</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No Transaksi</th>
                        <th>Nama Arena</th>
                        <th>Nama Pelanggan</th>
                        <th>No Hp</th>
                        <th>Tgl Transaksi</th>
                        <th>Tgl Main</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @if($transaksis->count())
                        @foreach($transaksis as $trx)
                        <tr>
                            <td>{{ $trx->kode_transaksi ?? '-' }}</td>
                            <td>{{ $trx->lapangan->nama_arena ?? '-' }}</td>
                            <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                            <td>{{ $trx->no_hp ?? '-' }}</td>
                            <td>{{ optional($trx->transaksi?->tanggal_transaksi)->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>{{ $trx->tanggal_main ? \Carbon\Carbon::parse($trx->tanggal_main)->format('d-m-Y') : '-' }}</td>
                            <td>{{ $trx->jam_mulai ?? '-' }}</td>
                            <td>{{ $trx->jam_selesai ?? '-' }}</td>
                            <td>Rp {{ number_format($trx->total_final ?? 0,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        @if(!$transaksis->count())
        <div class="empty-box">
            <i class="fa-solid fa-receipt"></i>
            <strong>Belum Ada Transaksi</strong>
            <p>Transaksi akan muncul di sini</p>
        </div>
        @endif

    </div>

</div>

<!-- =========================
     MODAL DETAIL LAPANG
========================= -->
<div class="modal-overlay" id="lapangModal">
    <div class="modal-box" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">Detail Lapang</h3>
            <button type="button" class="modal-close" onclick="closeLapangModal()">×</button>
        </div>

        <div class="modal-body">
            <div class="detail-grid">
                <div>
                    <img src="" alt="Detail Lapang" class="detail-image" id="modalFoto">
                </div>

                <div class="detail-info">
                    <div class="detail-name" id="modalNama">-</div>
                    <div class="detail-price" id="modalHarga">Rp 0</div>

                    <div id="modalStatusWrap"></div>

                    <div class="detail-desc-box" id="modalDeskripsi">-</div>

                    <div class="modal-footer" id="modalFooterAction"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@push('script')
<script>

/* CLOCK */
function updateClock(){
    const clock = document.getElementById('clock');
    if(!clock) return;

    clock.innerHTML = new Date().toLocaleTimeString('id-ID',{
        hour:'2-digit',
        minute:'2-digit',
        second:'2-digit'
    });
}
setInterval(updateClock,1000);
updateClock();

/* CALENDAR */
const calendar = document.getElementById("calendar");
const title = document.getElementById("calendar-title");

if(calendar && title){
    const now = new Date();
    title.innerHTML = now.toLocaleString('id-ID',{month:'long'}) + " " + now.getFullYear();

    const firstDay = new Date(now.getFullYear(), now.getMonth(), 1).getDay();
    const days = new Date(now.getFullYear(), now.getMonth()+1, 0).getDate();

    const dayNames = ["M","S","S","R","K","J","S"];

    calendar.innerHTML = "";

    dayNames.forEach(d => {
        calendar.innerHTML += `<div class="day-name">${d}</div>`;
    });

    for(let i=0; i<firstDay; i++){
        calendar.innerHTML += `<div></div>`;
    }

    for(let d=1; d<=days; d++){
        calendar.innerHTML += `<div class="day ${d===now.getDate() ? 'today' : ''}">${d}</div>`;
    }
}

/* SLIDER */
let index = 0;
let perPage = 3;
const slider = document.getElementById('slider');

function updatePerPage(){
    if(window.innerWidth <= 992){
        perPage = 1;
    }else if(window.innerWidth <= 1200){
        perPage = 2;
    }else{
        perPage = 3;
    }
}

function getVisibleItems(){
    return document.querySelectorAll('.lapang-item:not([style*="display: none"])');
}

function getMaxPage(){
    const totalVisible = getVisibleItems().length;
    return Math.max(0, Math.ceil(totalVisible / perPage) - 1);
}

function updateSlider(){

    updatePerPage();

    const visibleItems = getVisibleItems();
    const totalVisible = visibleItems.length;

    if(index > getMaxPage()) index = getMaxPage();
    if(index < 0) index = 0;

    const card = document.querySelector('.lapang-item:not([style*="display: none"])') || document.querySelector('.lapang-card');

    if(card && slider){
        const gap = 20;
        const cardWidth = card.offsetWidth + gap;
        slider.style.transform = `translateX(-${index * perPage * cardWidth}px)`;
    }

    if(totalVisible === 0){
        document.getElementById('pageInfo').innerText = '0-0';
        document.getElementById('jumlahTampil').innerText = 0;
        renderDots();
        return;
    }

    document.getElementById('pageInfo').innerText =
        `${index * perPage + 1}-${Math.min((index + 1) * perPage, totalVisible)}`;

    document.getElementById('jumlahTampil').innerText = totalVisible;

    renderDots();
}

function nextSlide(){
    if(index < getMaxPage()){
        index++;
        updateSlider();
    }
}

function prevSlide(){
    if(index > 0){
        index--;
        updateSlider();
    }
}

function renderDots(){
    let dots = '';
    const maxDots = getMaxPage() + 1;

    for(let i=0; i<maxDots; i++){
        dots += `<div class="dot ${i===index ? 'active' : ''}"></div>`;
    }

    document.getElementById('dots').innerHTML = dots;
}

/* FILTER */
document.getElementById('searchLapang').addEventListener('keyup', function(){

    let keyword = this.value.toLowerCase();
    let items = document.querySelectorAll('.lapang-item');

    items.forEach(item => {
        let text = item.innerText.toLowerCase();

        if(text.includes(keyword)){
            item.style.display = '';
        }else{
            item.style.display = 'none';
        }
    });

    index = 0;
    updateSlider();

});

window.addEventListener('resize', updateSlider);

updateSlider();

/* =========================
   MODAL DETAIL LAPANG
========================= */
const lapangModal = document.getElementById('lapangModal');
const modalFoto = document.getElementById('modalFoto');
const modalNama = document.getElementById('modalNama');
const modalHarga = document.getElementById('modalHarga');
const modalStatusWrap = document.getElementById('modalStatusWrap');
const modalDeskripsi = document.getElementById('modalDeskripsi');
const modalFooterAction = document.getElementById('modalFooterAction');

function showLapangDetail(event, el){
    // Kalau klik tombol link jadwal, jangan munculin modal
    if(event.target.closest('a')) return;

    const nama = el.dataset.nama || '-';
    const harga = el.dataset.harga || '0';
    const status = (el.dataset.status || '').toLowerCase();
    const deskripsi = el.dataset.deskripsi || '-';
    const foto = el.dataset.foto || '';
    const jadwal = el.dataset.jadwal || '#';

    modalFoto.src = foto;
    modalNama.textContent = nama;
    modalHarga.textContent = 'Rp ' + harga;
    modalDeskripsi.textContent = deskripsi;

    if(status === 'aktif'){
        modalStatusWrap.innerHTML = `<span class="detail-badge badge-aktif">Status: Aktif</span>`;
        modalFooterAction.innerHTML = `
            <a href="${jadwal}" class="modal-btn modal-btn-merah">
                Lihat Jadwal Main
            </a>
            <button type="button" class="modal-btn modal-btn-gray" onclick="closeLapangModal()">
                Tutup
            </button>
        `;
    }else{
        modalStatusWrap.innerHTML = `<span class="detail-badge badge-perbaikan">Status: Perbaikan</span>`;
        modalFooterAction.innerHTML = `
            <button type="button" class="modal-btn modal-btn-gray" onclick="closeLapangModal()">
                Tutup
            </button>
        `;
    }

    lapangModal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeLapangModal(){
    lapangModal.classList.remove('show');
    document.body.style.overflow = '';
}

/* klik backdrop = tutup */
lapangModal.addEventListener('click', function(e){
    if(e.target === lapangModal){
        closeLapangModal();
    }
});

/* tekan ESC = tutup */
document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && lapangModal.classList.contains('show')){
        closeLapangModal();
    }
});

</script>
@endpush