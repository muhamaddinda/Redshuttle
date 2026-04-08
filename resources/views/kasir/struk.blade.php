<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembayaran</title>
<style>
body{
    font-family: Arial, sans-serif;
    width: 320px;
    margin: 20px auto;
    color: #222;
}
.center{text-align:center;}
.line{
    border-top:1px dashed #000;
    margin:10px 0;
}
.row{
    display:flex;
    justify-content:space-between;
    margin:6px 0;
    font-size:14px;
}
.title{
    font-size:18px;
    font-weight:bold;
    margin-bottom:5px;
}
.small{
    font-size:12px;
    color:#555;
}
</style>
</head>
<body onload="window.print()">

<div class="center">
    <div class="title">RED SHUTTLE</div>
    <div>STRUK PEMBAYARAN</div>
    <div class="small">{{ now()->format('d-m-Y H:i:s') }}</div>
</div>

<div class="line"></div>

<div class="row">
    <span>Kode</span>
    <span>{{ $trx->kode_transaksi ?? '-' }}</span>
</div>

<div class="row">
    <span>Kasir</span>
    <span>{{ optional($trx->kasir)->name ?? auth()->user()->name ?? '-' }}</span>
</div>

<div class="row">
    <span>Nama</span>
    <span>{{ $booking->nama_pelanggan ?? '-' }}</span>
</div>

<div class="row">
    <span>No HP</span>
    <span>{{ $booking->no_hp ?? '-' }}</span>
</div>

<div class="row">
    <span>Arena</span>
    <span>{{ optional($booking?->lapangan)->nama_arena ?? '-' }}</span>
</div>

<div class="row">
    <span>Tgl Main</span>
    <span>
        {{ $booking && $booking->tanggal_main ? \Carbon\Carbon::parse($booking->tanggal_main)->format('d-m-Y') : '-' }}
    </span>
</div>

<div class="row">
    <span>Jam</span>
    <span>{{ $booking->jam_mulai ?? '-' }} - {{ $booking->jam_selesai ?? '-' }}</span>
</div>

<div class="line"></div>

<div class="row">
    <span>Total</span>
    <span>Rp {{ number_format($booking->total ?? $trx->grand_total ?? 0,0,',','.') }}</span>
</div>

<div class="row">
    <span>Bayar</span>
    <span>Rp {{ number_format($trx->uang_bayar ?? 0,0,',','.') }}</span>
</div>

<div class="row">
    <span>Kembali</span>
    <span>Rp {{ number_format($trx->uang_kembali ?? 0,0,',','.') }}</span>
</div>

<div class="line"></div>

<div class="center small">
    Terima kasih telah melakukan pembayaran
</div>

</body>
</html>