@extends('layouts.kasir')

@section('title','Dashboard Kasir')
@section('header','Log Activity')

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

/* GRID */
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

/* LOG CONTAINER */
#log-container{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

/* LOG */
.log-item{
    display:flex;
    justify-content:space-between;
    gap:15px;
    border-bottom:1px solid #ddd;
    padding:12px 0;
    font-size:14px;
    align-items:flex-start;
    flex-wrap:wrap;
}

.log-item:last-child{
    border-bottom:none;
}

.log-item span{
    color:#c62828;
    font-weight:600;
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
}

th{
    text-align:left;
    color:#777;
    padding:12px 10px;
    font-size:14px;
    font-weight:600;
    white-space:nowrap;
}

td{
    padding:12px 10px;
    border-top:1px solid #eee;
    font-size:14px;
    white-space:nowrap;
}

tr:hover{
    background:#fafafa;
}

/* EMPTY */
.empty-box{
    text-align:center;
    padding:25px;
    border:2px dashed #eee;
    border-radius:10px;
    margin-top:15px;
    color:#777;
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

/* RESPONSIVE */
@media (max-width: 992px){
    .grid{
        grid-template-columns:1fr;
    }
}

</style>
@endpush

@section('content')

<div class="page-wrap">

    <div class="grid">

        <!-- LOG -->
        <div id="log-container">

            @forelse($logs as $log)
            <div class="log-item">

                <div>
                    <span>{{ ucfirst($log->user->role ?? 'Kasir') }}:</span>
                    {{ $log->aktivitas }}
                </div>

                <div>
                    {{ \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i:s') }}
                </div>

            </div>
            @empty
            <div class="empty-box" style="margin-top:0;">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <strong>Belum Ada Aktivitas</strong>
                <p>Log aktivitas akan muncul di sini</p>
            </div>
            @endforelse

        </div>

        <!-- CALENDAR -->
        <div class="panel">

            <div class="calendar-header">

                <div class="calendar-time" id="clock">00:00</div>

                <div class="calendar-month">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span id="calendar-title">Loading...</span>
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
                            <td>
                                {{ optional($trx->transaksi?->tanggal_transaksi)->format('d-m-Y H:i') ?? '-' }}
                            </td>
                            <td>
                                {{ $trx->tanggal_main ? \Carbon\Carbon::parse($trx->tanggal_main)->format('d-m-Y') : '-' }}
                            </td>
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

@endsection


@push('script')
<script>

/* ================= CLOCK ================= */
function updateClock(){
    const el = document.getElementById('clock');
    if(!el) return;

    const now = new Date();

    el.innerHTML = now.toLocaleTimeString('id-ID',{
        hour:'2-digit',
        minute:'2-digit',
        second:'2-digit'
    });
}

setInterval(updateClock,1000);
updateClock();

/* ================= CALENDAR ================= */
document.addEventListener("DOMContentLoaded", function(){

    const calendar = document.getElementById("calendar");
    const title    = document.getElementById("calendar-title");

    if(!calendar || !title) return;

    const now   = new Date();
    const year  = now.getFullYear();
    const month = now.getMonth();
    const today = now.getDate();

    title.innerHTML = now.toLocaleString('id-ID',{month:'long'}) + " " + year;

    const firstDay = new Date(year,month,1).getDay();
    const days     = new Date(year,month+1,0).getDate();

    const dayNames = ["M","S","S","R","K","J","S"];

    calendar.innerHTML = "";

    /* HEADER */
    dayNames.forEach(d=>{
        calendar.innerHTML += `<div class="day-name">${d}</div>`;
    });

    /* OFFSET */
    for(let i=0;i<firstDay;i++){
        calendar.innerHTML += `<div></div>`;
    }

    /* DATE */
    for(let d=1; d<=days; d++){

        if(d===today){
            calendar.innerHTML += `<div class="day today">${d}</div>`;
        }else{
            calendar.innerHTML += `<div class="day">${d}</div>`;
        }

    }

});

</script>
@endpush