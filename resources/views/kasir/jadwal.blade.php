@extends('layouts.kasir')

@section('content')

<style>
/* WRAP */
.page-title{
    color:#c62828;
    margin-bottom:20px;
    font-size:28px;
    font-weight:700;
}

/* CONTAINER */
.container{
    background:#f5f5f5;
    padding:24px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.04);
}

/* TOP */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:12px;
    flex-wrap:wrap;
}

.search-box{
    background:#fff;
    padding:12px 14px;
    border-radius:10px;
    width:260px;
    border:1px solid #ddd;
    outline:none;
    transition:0.2s ease;
}

.search-box:focus{
    border-color:#c62828;
    box-shadow:0 0 0 3px rgba(198,40,40,0.08);
}

.actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
}

.btn{
    padding:10px 16px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
    transition:0.2s ease;
}

.btn:hover{
    transform:translateY(-1px);
}

.btn:disabled{
    opacity:0.7;
    cursor:not-allowed;
    transform:none;
}

.btn-red{
    background:#c62828;
    color:white;
}

.btn-red:hover{
    background:#b71c1c;
}

.btn-date{
    background:#fff;
    border:1px solid #ddd;
    color:#333;
}

.filter-select{
    background:#fff;
    border:1px solid #ddd;
    color:#333;
    padding:10px 14px;
    border-radius:10px;
    outline:none;
}

/* TABLE */
.table-wrap{
    overflow-x:auto;
    border-radius:16px;
}

table{
    width:100%;
    background:white;
    border-radius:16px;
    overflow:hidden;
    border-collapse:collapse;
    min-width:700px;
}

thead{
    background:#fafafa;
}

th, td{
    padding:15px;
    text-align:left;
    vertical-align:middle;
}

th{
    font-size:14px;
    font-weight:700;
    color:#444;
    border-bottom:1px solid #eee;
}

td{
    font-size:14px;
    color:#333;
}

tr{
    border-bottom:1px solid #eee;
}

tbody tr:hover{
    background:#fcfcfc;
}

.empty-row td{
    text-align:center;
    color:#888;
    padding:30px 15px;
}

/* STATUS */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    display:inline-block;
}

.selesai{
    background:#eeeeee;
    color:#616161;
}

.bermain{
    background:#e8f5e9;
    color:#2e7d32;
}

.menunggu{
    background:#ffebee;
    color:#c62828;
}

/* MODAL */
.modal{
    position:fixed;
    top:0;
    left:0;
    width:100vw;
    height:100vh;
    background:rgba(0,0,0,0.6);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:9999;
    padding:16px;
}

.modal.active{
    display:flex;
}

.modal-content{
    background:white;
    width:520px;
    max-width:95%;
    padding:28px;
    border-radius:18px;
    max-height:90vh;
    overflow-y:auto;
    box-shadow:0 12px 35px rgba(0,0,0,0.2);
}

.modal-title{
    color:#c62828;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    font-size:24px;
    font-weight:700;
}

.close-btn{
    cursor:pointer;
    font-size:22px;
    color:#777;
    transition:0.2s;
}

.close-btn:hover{
    color:#c62828;
}

/* FORM */
.form-label{
    display:block;
    font-size:14px;
    font-weight:600;
    color:#555;
    margin-bottom:6px;
}

.input{
    width:100%;
    border:1px solid #ddd;
    padding:12px 14px;
    margin-bottom:18px;
    outline:none;
    background:#fff;
    border-radius:10px;
    transition:0.2s ease;
    box-sizing:border-box;
}

.input:focus{
    border-color:#c62828;
    box-shadow:0 0 0 3px rgba(198,40,40,0.08);
}

/* ALERT */
.alert{
    display:none;
    padding:12px 14px;
    border-radius:10px;
    margin:10px 0 16px;
    font-size:14px;
    font-weight:500;
}

.alert-error{
    background:#ffebee;
    color:#c62828;
    border:1px solid #ef9a9a;
}

.alert-success{
    background:#e8f5e9;
    color:#2e7d32;
    border:1px solid #a5d6a7;
}

/* TOTAL BOX */
.total-box{
    background:#fafafa;
    border:1px solid #eee;
    border-radius:12px;
    padding:14px 16px;
    margin-bottom:16px;
    font-size:16px;
    font-weight:600;
}

.total-box span{
    color:#c62828;
}

/* INFO BOX */
.info-box{
    background:#fff8e1;
    border:1px solid #ffe082;
    color:#8d6e63;
    border-radius:12px;
    padding:12px 14px;
    margin-bottom:16px;
    font-size:14px;
    font-weight:600;
}

/* SUCCESS */
.success-box{
    display:none;
    margin-top:15px;
    padding:18px;
    border-radius:12px;
    background:#e8f5e9;
    border:1px solid #2ecc71;
}

.success-title{
    color:#2e7d32;
    font-weight:bold;
    margin-bottom:10px;
    font-size:18px;
}

/* RESPONSIVE */
@media (max-width: 768px){
    .container{
        padding:16px;
    }

    .page-title{
        font-size:22px;
    }

    .search-box{
        width:100%;
    }

    .actions{
        width:100%;
    }

    .actions input,
    .actions button,
    .actions select{
        flex:1;
    }

    .modal-content{
        padding:20px;
    }
}
</style>

<h2 class="page-title">
    Jadwal Main {{ $lapangan->nama_arena }}
</h2>

<div class="container">

    <div class="top-bar">
        <input class="search-box" placeholder="Cari Booking" id="searchBooking">

        <div class="actions">
            <select id="filterMode" class="filter-select">
                <option value="tanggal" {{ $filter == 'tanggal' ? 'selected' : '' }}>Per Tanggal</option>
                <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>Semua Jadwal</option>
            </select>

            <input type="date"
                id="filterTanggal"
                value="{{ $tanggal }}"
                class="btn btn-date"
                {{ $filter == 'all' ? 'disabled' : '' }}>

            <button onclick="openModal()" class="btn btn-red" type="button">
                + Booking
            </button>
        </div>
    </div>

    <div class="table-wrap">
        <table id="bookingTable">
            <thead>
                <tr>
                    <th style="width:70px;">No</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Tanggal Main</th>
                    <th>Jam Mulai</th>
                    <th>Durasi</th>
                    <th>Jam Selesai</th>
                    <th>Total</th>
                    <th style="width:140px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $i => $b)
                    @php
                        /*
                        ==========================================================
                        LOGIKA STATUS OTOMATIS BERDASARKAN TANGGAL + JAM SEKARANG
                        ==========================================================
                        - sebelum jam main   => menunggu
                        - sedang berlangsung => bermain
                        - sudah lewat        => selesai
                        */

                        $tanggalBooking = $b->tanggal_main instanceof \Carbon\Carbon
                            ? $b->tanggal_main->format('Y-m-d')
                            : \Carbon\Carbon::parse($b->tanggal_main)->format('Y-m-d');

                        $tanggalHariIni = now()->format('Y-m-d');
                        $sekarang = now();

                        $mulai = \Carbon\Carbon::parse($tanggalBooking . ' ' . $b->jam_mulai);
                        $selesai = \Carbon\Carbon::parse($tanggalBooking . ' ' . $b->jam_selesai);

                        $statusOtomatis = 'menunggu';

                        if ($sekarang->lt($mulai)) {
                            $statusOtomatis = 'menunggu';
                        } elseif ($sekarang->gte($mulai) && $sekarang->lt($selesai)) {
                            $statusOtomatis = 'bermain';
                        } else {
                            $statusOtomatis = 'selesai';
                        }

                        if ($tanggalBooking > $tanggalHariIni) {
                            $statusOtomatis = 'menunggu';
                        } elseif ($tanggalBooking < $tanggalHariIni) {
                            $statusOtomatis = 'selesai';
                        }

                        $durasiMenit = (strtotime($b->jam_selesai) - strtotime($b->jam_mulai)) / 60;
                        $durasiJamTampil = rtrim(rtrim(number_format($durasiMenit / 60, 2, '.', ''), '0'), '.');
                    @endphp

                    <tr class="booking-row">
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $b->nama_pelanggan }}</td>
                        <td>{{ $b->no_hp }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->tanggal_main)->format('d-m-Y') }}</td>
                        <td>{{ substr($b->jam_mulai, 0, 5) }}</td>
                        <td>{{ $durasiJamTampil }} Jam</td>
                        <td>{{ substr($b->jam_selesai, 0, 5) }}</td>
                        <td>Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                        <td>
                            @if($statusOtomatis == 'selesai')
                                <span class="status selesai">Selesai</span>
                            @elseif($statusOtomatis == 'bermain')
                                <span class="status bermain">Bermain</span>
                            @else
                                <span class="status menunggu">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="9">Belum ada booking untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div id="modal" class="modal">
    <div class="modal-content">

        <div class="modal-title">
            <span>Booking Arena</span>
            <span onclick="closeModal()" class="close-btn">✖</span>
        </div>

        <div id="alertError" class="alert alert-error"></div>
        <div id="alertSuccess" class="alert alert-success"></div>

        <div id="formArea">
            <input id="nama" class="input" placeholder="Nama">

            {{-- NO HP HANYA ANGKA --}}
            <input 
                id="hp" 
                class="input" 
                placeholder="No HP"
                inputmode="numeric"
                autocomplete="off"
                maxlength="15"
            >

            <input id="tanggal" type="date" class="input" min="{{ date('Y-m-d') }}" value="{{ $tanggal }}">

            <label class="form-label">Jam Mulai</label>
            {{-- MENIT BEBAS / CUSTOM --}}
            <input 
                id="masuk" 
                type="time" 
                class="input"
                min="07:00"
                max="22:59"
                step="60"
                value=""
            >

            <label class="form-label">Durasi Main</label>
            <select id="durasi" class="input">
                <option value="">-- pilih durasi --</option>
            </select>

            <div class="info-box">
                Jam Selesai Otomatis: <b id="jamSelesaiPreview">-</b>
            </div>

            <div class="total-box">
                Total: Rp <span id="total">0</span>
            </div>

            {{-- NOMINAL UANG HANYA ANGKA + FORMAT RUPIAH --}}
            <input 
                id="bayar" 
                class="input" 
                placeholder="Nominal Uang"
                inputmode="numeric"
                autocomplete="off"
            >

            <button id="btnBayar" onclick="bayar()" class="btn btn-red" style="width:100%" type="button">
                Bayar Sekarang
            </button>
        </div>

        <div id="successFull" class="success-box">
            <div class="success-title">
                ✔ Pembayaran Berhasil
            </div>

            <div style="margin-top:10px; line-height:1.8;">
                <p>Total: Rp <b id="sTotal"></b></p>
                <p>Bayar: Rp <b id="sBayar"></b></p>
                <p>Kembalian: Rp <b id="sKembali"></b></p>
            </div>

            <button id="btnCetak" class="btn btn-red" style="width:100%;margin-top:20px" type="button">
                Cetak Struk
            </button>

            <button onclick="reloadHalaman()" class="btn" style="width:100%;margin-top:10px;background:#2e7d32;color:white;" type="button">
                Refresh Jadwal
            </button>
        </div>

    </div>
</div>

@endsection

@push('script')
<script>
const el = {
    modal: document.getElementById('modal'),
    nama: document.getElementById('nama'),
    hp: document.getElementById('hp'),
    tanggal: document.getElementById('tanggal'),
    masuk: document.getElementById('masuk'),
    durasi: document.getElementById('durasi'),
    total: document.getElementById('total'),
    bayar: document.getElementById('bayar'),
    alertError: document.getElementById('alertError'),
    alertSuccess: document.getElementById('alertSuccess'),
    btnBayar: document.getElementById('btnBayar'),
    successFull: document.getElementById('successFull'),
    formArea: document.getElementById('formArea'),
    jamSelesaiPreview: document.getElementById('jamSelesaiPreview'),
    filterMode: document.getElementById('filterMode'),
    filterTanggal: document.getElementById('filterTanggal')
};

/* DATA BOOKING BY TANGGAL UNTUK BIKIN DURASI DINAMIS */
const bookingsByDate = @json($bookingsByDate);

/* JAM OPERASIONAL */
const OPEN_HOUR = 7;
const CLOSE_HOUR = 23; // tutup 23:00
const MAX_DURATION = 10; // max 10 jam

function openModal(){
    el.modal.classList.add('active');
    reset();
}

function closeModal(){
    el.modal.classList.remove('active');
}

function reset(){
    hideAlerts();
    el.successFull.style.display = "none";
    el.formArea.style.display = "block";

    // reset field biar bersih pas buka modal
    el.nama.value = '';
    el.hp.value = '';
    el.masuk.value = '';
    el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
    el.bayar.value = '';
    el.total.innerText = '0';
    el.jamSelesaiPreview.innerText = '-';

    // default tanggal ngikut filter aktif
    el.tanggal.value = "{{ $tanggal }}";

    el.btnBayar.disabled = false;
    el.btnBayar.innerText = 'Bayar Sekarang';

    refreshJamMulaiByTanggal();
}

function showError(msg){
    el.alertError.style.display = 'block';
    el.alertError.innerHTML = msg;
    el.alertSuccess.style.display = 'none';
}

function showSuccess(msg){
    el.alertSuccess.style.display = 'block';
    el.alertSuccess.innerHTML = msg;
    el.alertError.style.display = 'none';
}

function hideAlerts(){
    el.alertError.style.display = 'none';
    el.alertSuccess.style.display = 'none';
}

/* FORMAT RUPIAH */
function parseRupiah(value){
    if(!value) return 0;
    return parseInt(String(value).replace(/[^\d]/g, '')) || 0;
}

function formatRupiah(angka){
    if(!angka) return '';
    return Number(angka).toLocaleString('id-ID');
}

/* 🔥 FILTER ANGKA SAJA */
function onlyNumber(value){
    return String(value).replace(/\D/g, '');
}

/* 🔥 BLOK KARAKTER SELAIN ANGKA SAAT KEYDOWN */
function allowOnlyNumberKey(e){
    const allowedKeys = [
        'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
        'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
        'Home', 'End'
    ];

    if (allowedKeys.includes(e.key)) return;

    // izinkan Ctrl/Cmd + A/C/V/X
    if ((e.ctrlKey || e.metaKey) && ['a', 'c', 'v', 'x'].includes(e.key.toLowerCase())) return;

    // kalau bukan angka, blok
    if (!/^\d$/.test(e.key)) {
        e.preventDefault();
    }
}

/* 🔥 NO HP HANYA ANGKA */
el.hp.addEventListener('keydown', allowOnlyNumberKey);

el.hp.addEventListener('input', function(){
    this.value = onlyNumber(this.value);
});

/* 🔥 NOMINAL BAYAR HANYA ANGKA + FORMAT RUPIAH */
el.bayar.addEventListener('keydown', allowOnlyNumberKey);

el.bayar.addEventListener('input', function(){
    let angka = onlyNumber(this.value);
    this.value = angka ? formatRupiah(angka) : '';
});

/* ================= HELPER JAM MENIT ================= */
function getBookingsForDate(tanggal){
    return bookingsByDate[tanggal] || [];
}

function timeToMinutes(jam){
    if(!jam || !String(jam).includes(':')) return 0;
    const parts = String(jam).split(':');
    const h = parseInt(parts[0]) || 0;
    const m = parseInt(parts[1]) || 0;
    return (h * 60) + m;
}

function minutesToTime(totalMinutes){
    const h = Math.floor(totalMinutes / 60);
    const m = totalMinutes % 60;
    return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
}

function getTodayDateString(){
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

function getCurrentMinutesNow(){
    const now = new Date();
    return (now.getHours() * 60) + now.getMinutes();
}

function isPastDate(tanggal){
    if(!tanggal) return false;
    return tanggal < getTodayDateString();
}

function isToday(tanggal){
    if(!tanggal) return false;
    return tanggal === getTodayDateString();
}

function isStartTimePassed(tanggal, startMinutes){
    // hanya dicek kalau booking untuk hari ini
    if(!isToday(tanggal)) return false;

    const nowMinutes = getCurrentMinutesNow();

    // kalau jam mulai <= waktu sekarang, anggap kelewat
    return startMinutes <= nowMinutes;
}

function isWithinOperationalTime(startMinutes){
    const min = OPEN_HOUR * 60;     // 07:00
    const max = (23 * 60) - 1;      // 22:59
    return startMinutes >= min && startMinutes <= max;
}

function isRangeAvailable(tanggal, startMinutes, endMinutes){
    if(startMinutes < OPEN_HOUR * 60) return false;
    if(endMinutes > CLOSE_HOUR * 60) return false; // maksimal boleh pas 23:00
    if(endMinutes <= startMinutes) return false;

    const bookings = getBookingsForDate(tanggal);

    for(const b of bookings){
        const bookedStart = timeToMinutes(b.jam_mulai);
        const bookedEnd = timeToMinutes(b.jam_selesai);

        // overlap menit
        if(startMinutes < bookedEnd && endMinutes > bookedStart){
            return false;
        }
    }

    return true;
}

/* 🔥 VALIDASI JAM CUSTOM + WARNING REALTIME */
function validateCustomStartTime(){
    hideAlerts();

    if(!el.tanggal.value){
        return false;
    }

    // VALIDASI TANGGAL LEWAT (antisipasi browser / manual edit)
    if(isPastDate(el.tanggal.value)){
        showError("Tanggal main sudah lewat. Pilih tanggal hari ini atau setelahnya.");
        el.masuk.value = '';
        el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
        el.total.innerText = '0';
        el.jamSelesaiPreview.innerText = '-';
        return false;
    }

    if(!el.masuk.value){
        return false;
    }

    const startMinutes = timeToMinutes(el.masuk.value);

    if(!isWithinOperationalTime(startMinutes)){
        showError("Jam mulai hanya boleh antara 07:00 sampai 22:59.");
        el.masuk.value = '';
        el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
        el.total.innerText = '0';
        el.jamSelesaiPreview.innerText = '-';
        return false;
    }

    // 🔥 VALIDASI JAM SUDAH KELEWAT (KHUSUS HARI INI)
    if(isStartTimePassed(el.tanggal.value, startMinutes)){
        showError("Jam mulai sudah lewat dari waktu sekarang. Pilih jam lain.");
        el.masuk.value = '';
        el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
        el.total.innerText = '0';
        el.jamSelesaiPreview.innerText = '-';
        return false;
    }

    // cek apakah titik mulai jatuh di slot yang sudah dibooking
    const bookings = getBookingsForDate(el.tanggal.value);
    for(const b of bookings){
        const bookedStart = timeToMinutes(b.jam_mulai);
        const bookedEnd = timeToMinutes(b.jam_selesai);

        if(startMinutes >= bookedStart && startMinutes < bookedEnd){
            showError("Jam mulai berada di dalam slot yang sudah dibooking. Pilih jam lain.");
            el.masuk.value = '';
            el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
            el.total.innerText = '0';
            el.jamSelesaiPreview.innerText = '-';
            return false;
        }
    }

    return true;
}

/* 🔥 DIPERTAHANKAN NAMANYA BIAR FUNGSI LU TETEP ADA */
function refreshJamMulaiByTanggal(){
    hideAlerts();
    el.masuk.value = '';
    el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
    el.total.innerText = '0';
    el.jamSelesaiPreview.innerText = '-';

    // warning realtime kalau tanggal lewat (kalau ada bypass)
    if(el.tanggal.value && isPastDate(el.tanggal.value)){
        showError("Tanggal main sudah lewat. Pilih tanggal yang valid.");
    }
}

/* 🔥 BIKIN DURASI DINAMIS BERDASARKAN JAM MULAI CUSTOM */
function refreshDurasiOptions(){
    hideAlerts();

    const tanggal = el.tanggal.value;
    const jamMulai = el.masuk.value;

    el.durasi.innerHTML = '<option value="">-- pilih durasi --</option>';
    el.jamSelesaiPreview.innerText = '-';
    el.total.innerText = '0';

    if(!tanggal || !jamMulai){
        return;
    }

    if(!validateCustomStartTime()){
        return;
    }

    const startMinutes = timeToMinutes(jamMulai);
    let hasOption = false;

    for(let durasi = 1; durasi <= MAX_DURATION; durasi++){
        const endMinutes = startMinutes + (durasi * 60);

        if(endMinutes > CLOSE_HOUR * 60){
            break;
        }

        if(isRangeAvailable(tanggal, startMinutes, endMinutes)){
            const opt = document.createElement('option');
            opt.value = durasi;
            opt.textContent = `${durasi} Jam (${jamMulai} - ${minutesToTime(endMinutes)})`;
            el.durasi.appendChild(opt);
            hasOption = true;
        } else {
            // stop saat mulai nabrak booking berikutnya
            break;
        }
    }

    if(!hasOption){
        showError("Jam mulai ini tidak punya slot durasi yang tersedia / sudah dibooking. Pilih jam lain.");
    }
}

/* 🔥 HITUNG TOTAL + JAM SELESAI OTOMATIS */
function hitungTotal(){
    hideAlerts();

    if(!el.masuk.value || !el.durasi.value){
        el.total.innerText = "0";
        el.jamSelesaiPreview.innerText = "-";
        return;
    }

    // validasi lagi biar realtime
    if(!validateCustomStartTime()){
        return;
    }

    const startMinutes = timeToMinutes(el.masuk.value);
    const durasi = parseInt(el.durasi.value);
    const endMinutes = startMinutes + (durasi * 60);

    if(endMinutes > CLOSE_HOUR * 60){
        showError("Durasi melebihi jam operasional.");
        el.total.innerText = "0";
        el.jamSelesaiPreview.innerText = "-";
        return;
    }

    // cek ulang biar aman
    if(!isRangeAvailable(el.tanggal.value, startMinutes, endMinutes)){
        showError("Durasi bentrok dengan jadwal yang sudah dibooking.");
        el.total.innerText = "0";
        el.jamSelesaiPreview.innerText = "-";
        return;
    }

    let harga = {{ $lapangan->harga_per_jam }};
    let total = durasi * harga;

    el.jamSelesaiPreview.innerText = minutesToTime(endMinutes);
    el.total.innerText = total.toLocaleString('id-ID');
}

/* EVENT */
el.tanggal.addEventListener('change', function(){
    refreshJamMulaiByTanggal();
});

el.masuk.addEventListener('change', function(){
    refreshDurasiOptions();
    hitungTotal();
});

el.durasi.addEventListener('change', hitungTotal);

/* FILTER TABLE MODE - AUTO */
el.filterMode.addEventListener('change', function(){
    el.filterTanggal.disabled = this.value === 'all';
    applyFilter();
});

/* FILTER TANGGAL AUTO */
el.filterTanggal.addEventListener('change', function(){
    if(el.filterMode.value === 'tanggal'){
        applyFilter();
    }
});

function applyFilter(){
    const mode = el.filterMode.value;
    const tanggal = el.filterTanggal.value || "{{ date('Y-m-d') }}";

    let url = new URL(window.location.href);

    if(mode === 'all'){
        url.searchParams.set('filter', 'all');
        url.searchParams.delete('tanggal');
    } else {
        url.searchParams.set('filter', 'tanggal');
        url.searchParams.set('tanggal', tanggal);
    }

    window.location.href = url.toString();
}

/* BAYAR */
function bayar(){
    hideAlerts();

    if(!el.nama.value.trim()){
        showError("Nama pelanggan wajib diisi.");
        return;
    }

    if(!el.hp.value.trim()){
        showError("No HP wajib diisi.");
        return;
    }

    // VALIDASI EXTRA NO HP
    if(!/^\d+$/.test(el.hp.value)){
        showError("No HP hanya boleh angka.");
        return;
    }

    if(el.hp.value.length < 10){
        showError("No HP minimal 10 digit.");
        return;
    }

    if(!el.tanggal.value){
        showError("Tanggal main wajib diisi.");
        return;
    }

    // VALIDASI EXTRA TANGGAL LEWAT
    if(isPastDate(el.tanggal.value)){
        showError("Tanggal main sudah lewat. Pilih tanggal yang valid.");
        return;
    }

    if(!el.masuk.value){
        showError("Jam mulai wajib diisi.");
        return;
    }

    if(!validateCustomStartTime()){
        return;
    }

    if(!el.durasi.value){
        showError("Durasi main wajib dipilih.");
        return;
    }

    const startMinutes = timeToMinutes(el.masuk.value);
    const durasi = parseInt(el.durasi.value);
    const endMinutes = startMinutes + (durasi * 60);
    const jamSelesai = minutesToTime(endMinutes);

    let totalVal = parseRupiah(el.total.innerText);
    let bayarVal = parseRupiah(el.bayar.value);

    if(totalVal <= 0){
        showError("Total transaksi belum valid.");
        return;
    }

    if(!el.bayar.value.trim()){
        showError("Masukkan nominal uang bayar.");
        return;
    }

    // VALIDASI EXTRA NOMINAL
    if(!/^\d+$/.test(onlyNumber(el.bayar.value))){
        showError("Nominal uang hanya boleh angka.");
        return;
    }

    if(!bayarVal){
        showError("Masukkan nominal uang bayar.");
        return;
    }

    if(bayarVal < totalVal){
        showError("Uang bayar kurang dari total transaksi.");
        return;
    }

    // 🔥 CEK ULANG JAM KELEWAT PAS MAU SUBMIT (antisipasi user diem lama di modal)
    if(isStartTimePassed(el.tanggal.value, startMinutes)){
        showError("Jam mulai sudah lewat dari waktu sekarang. Silakan pilih jam lain.");
        return;
    }

    // cek ulang bentrok sebelum submit
    if(!isRangeAvailable(el.tanggal.value, startMinutes, endMinutes)){
        showError("Jadwal bentrok dengan booking lain. Silakan pilih jam / durasi lain.");
        return;
    }

    el.btnBayar.disabled = true;
    el.btnBayar.innerText = 'Memproses...';

    fetch("{{ route('kasir.booking.store') }}", {
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}',
            'Content-Type':'application/json',
            'Accept':'application/json'
        },
        body:JSON.stringify({
            nama_pelanggan: el.nama.value,
            no_hp: el.hp.value,
            lapangan_id: {{ $lapangan->id }},
            tanggal_main: el.tanggal.value,
            jam_mulai: el.masuk.value,
            jam_selesai: jamSelesai,
            bayar: bayarVal
        })
    })
    .then(async response => {
        const data = await response.json();
        return data;
    })
    .then(r => {
        el.btnBayar.disabled = false;
        el.btnBayar.innerText = 'Bayar Sekarang';

        if(!r.success){
            showError(r.msg ?? "Gagal menyimpan transaksi.");
            return;
        }

        showSuccess(r.msg ?? "Pembayaran berhasil.");

        let kembali = r.kembalian ?? (bayarVal - totalVal);

        /* HIDE FORM */
        el.formArea.style.display = 'none';

        /* SHOW FULL SUCCESS */
        el.successFull.style.display = "block";

        document.getElementById('sTotal').innerText = Number(r.total ?? totalVal).toLocaleString('id-ID');
        document.getElementById('sBayar').innerText = Number(bayarVal).toLocaleString('id-ID');
        document.getElementById('sKembali').innerText = Number(kembali).toLocaleString('id-ID');

        document.getElementById('btnCetak').onclick = () => {
            let frame = document.createElement("iframe");
            frame.style.display = "none";
            frame.src = "/kasir/struk/" + r.kode;

            document.body.appendChild(frame);

            frame.onload = function(){
                frame.contentWindow.focus();
                frame.contentWindow.print();
            };

            // optional: reload setelah print
            setTimeout(() => {
                reloadHalaman();
            }, 800);
        };
    })
    .catch(err => {
        el.btnBayar.disabled = false;
        el.btnBayar.innerText = 'Bayar Sekarang';
        showError("Terjadi kesalahan sistem. Silakan coba lagi.");
        console.error(err);
    });
}

function reloadHalaman(){
    window.location.reload();
}

/* SEARCH TABLE */
document.getElementById('searchBooking').addEventListener('keyup', function(){
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('.booking-row');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});

/* CLOSE MODAL SAAT KLIK BACKDROP */
el.modal.addEventListener('click', function(e){
    if(e.target === el.modal){
        closeModal();
    }
});

/* INIT */
document.addEventListener('DOMContentLoaded', function(){
    refreshJamMulaiByTanggal();
});
</script>
@endpush