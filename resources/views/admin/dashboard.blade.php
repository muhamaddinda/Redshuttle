@extends('layouts.admin')

@section('title','Dashboard')

@section('header','Log Activity')

@push('style')
<style>

/* GRID */
.grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

/* LOG ACTIVITY */
.log-item{
    display:flex;
    justify-content:space-between;
    border-bottom:1px solid #ddd;
    padding:10px 0;
    font-size:14px;
    gap:15px;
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
    gap:12px;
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
    padding:10px;
    font-weight:600;
}

.today{
    background:#c62828;
    color:white;
    border-radius:10px;
}

/* TABLE */
.transaksi{
    margin-top:25px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    color:#777;
    padding-bottom:10px;
}

td{
    padding:12px 0;
    border-top:1px solid #eee;
}

/* EMPTY STATE */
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

@media(max-width: 992px){
    .grid{
        grid-template-columns:1fr;
    }

    .log-item{
        flex-direction:column;
        align-items:flex-start;
    }

    .calendar-time{
        font-size:24px;
    }

    .calendar-grid{
        gap:8px;
    }

    .transaksi{
        overflow-x:auto;
    }

    .transaksi table{
        min-width:1000px;
    }
}

</style>
@endpush


@section('content')

<div class="grid">

    <!-- LOG ACTIVITY -->
    <div id="log-container">
        @forelse($logs as $log)
            <div class="log-item">
                <div>
                    <span>{{ $log->user->name ?? 'Admin' }}:</span>
                    {{ $log->aktivitas }}
                </div>

                <div>
                    {{ \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i:s') }}
                </div>
            </div>
        @empty
            <p>Belum ada aktivitas</p>
        @endforelse
    </div>

    <!-- CALENDAR -->
    <div class="card">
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

<!-- TRANSAKSI TERBARU -->
<div class="card transaksi">

    <h3 style="color:#c62828;margin-bottom:15px;">Transaksi Terbaru</h3>

    <table>
        <thead>
            <tr>
                <th>Nama Arena</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>No Hp</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @if($transaksiTerbaru->count())
                @foreach($transaksiTerbaru as $trx)
                    <tr>
                        <td>{{ $trx->lapangan->nama_arena ?? '-' }}</td>
                        <td>{{ optional(optional($trx->transaksi)->kasir)->name ?? '-' }}</td>
                        <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $trx->no_hp ?? '-' }}</td>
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

    @if(!$transaksiTerbaru->count())
        <div class="empty-box">
            <i class="fa-solid fa-receipt"></i>
            <strong>Belum Ada Transaksi</strong>
            <p>Transaksi yang dilakukan kasir akan muncul di sini.</p>
        </div>
    @endif

</div>

@endsection


@push('script')
<script>

/* CLOCK */
function updateClock(){
    const now = new Date();

    document.getElementById('clock').innerHTML =
        now.toLocaleTimeString('id-ID',{
            hour:'2-digit',
            minute:'2-digit',
            second:'2-digit'
        });
}

setInterval(updateClock,1000);
updateClock();


/* CALENDAR */
function generateCalendar(){

    const calendar = document.getElementById("calendar");
    const title = document.getElementById("calendar-title");

    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth();
    const today = now.getDate();

    const monthName = now.toLocaleString('id-ID',{month:'long'});
    title.innerHTML = monthName + " " + year;

    const firstDay = new Date(year,month,1).getDay();
    const days = new Date(year,month+1,0).getDate();

    const dayNames = ["M","S","S","R","K","J","S"];

    calendar.innerHTML = "";

    dayNames.forEach(d => {
        calendar.innerHTML += `<div class="day-name">${d}</div>`;
    });

    for(let i=0;i<firstDay;i++){
        calendar.innerHTML += `<div></div>`;
    }

    for(let d=1;d<=days;d++){
        if(d===today){
            calendar.innerHTML += `<div class="day today">${d}</div>`;
        }else{
            calendar.innerHTML += `<div class="day">${d}</div>`;
        }
    }
}

generateCalendar();


/* REALTIME LOG */
setInterval(function(){
    fetch("/admin/log/realtime")
        .then(res => res.text())
        .then(data => {
            document.getElementById("log-container").innerHTML = data;
        });
}, 5000);

</script>
@endpush