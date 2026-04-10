@extends('layouts.kasir')

@section('title','Riwayat Transaksi')
@section('header','Riwayat Transaksi')

@push('style')
<style>
/* ================== STYLING ================== */
.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:15px;
    flex-wrap:wrap;
}

.search-box{
    padding:10px 14px;
    border:1px solid #ddd;
    border-radius:10px;
    width:280px;
}

.table-wrap{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1200px;
}

th{
    text-align:left;
    padding:12px 10px;
    color:#777;
    font-size:13px;
    border-bottom:2px solid #eee;
}

td{
    padding:14px 10px;
    border-bottom:1px solid #f1f1f1;
    font-size:14px;
}

tr:hover{
    background:#fafafa;
}

.action-wrap{
    display:flex;
    gap:8px;
    align-items:center;
}

.btn-struk{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:38px;
    height:38px;
    border-radius:10px;
    background:linear-gradient(135deg,#e53935,#b71c1c);
    color:#fff;
    border:none;
    cursor:pointer;
    box-shadow:0 3px 8px rgba(198,40,40,0.3);
    text-decoration:none;
}

.btn-struk:hover{
    transform:scale(1.05);
}

.btn-edit{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:38px;
    height:38px;
    border-radius:10px;
    background:linear-gradient(135deg,#ff9800,#ef6c00);
    color:#fff;
    border:none;
    cursor:pointer;
    box-shadow:0 3px 8px rgba(239,108,0,0.25);
    transition:0.2s;
}

.btn-edit:hover{
    transform:scale(1.05);
}

.btn-disabled{
    opacity:.45;
    cursor:not-allowed;
    pointer-events:none;
}

.badge-null{
    color:#999;
}

.alert{
    padding:12px 16px;
    border-radius:12px;
    margin-bottom:18px;
    font-size:14px;
}

.alert-success{
    background:#e8f5e9;
    color:#2e7d32;
    border:1px solid #c8e6c9;
}

.alert-error{
    background:#ffebee;
    color:#c62828;
    border:1px solid #ffcdd2;
}

.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    z-index:9999;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.modal.show{
    display:flex;
}

.modal-box{
    width:100%;
    max-width:520px;
    background:#fff;
    border-radius:18px;
    padding:24px;
    box-shadow:0 10px 35px rgba(0,0,0,.18);
}

.modal-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:18px;
    color:#222;
}

.form-group{
    margin-bottom:14px;
}

.form-group label{
    display:block;
    margin-bottom:7px;
    font-size:13px;
    color:#666;
    font-weight:600;
}

.form-control{
    width:100%;
    padding:12px 14px;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    font-size:14px;
}

.form-control:focus{
    border-color:#d32f2f;
}

.info-box{
    background:#fafafa;
    border:1px solid #eee;
    border-radius:12px;
    padding:12px 14px;
    margin-bottom:14px;
    font-size:13px;
    color:#555;
    line-height:1.6;
}

.modal-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:18px;
}

.btn-cancel{
    padding:10px 16px;
    border:none;
    border-radius:10px;
    background:#eee;
    cursor:pointer;
    font-weight:600;
}

.btn-save{
    padding:10px 16px;
    border:none;
    border-radius:10px;
    background:#c62828;
    color:#fff;
    cursor:pointer;
    font-weight:600;
}

.btn-save:hover{
    background:#b71c1c;
}

.text-muted{
    color:#999;
    font-size:12px;
}
</style>
@endpush

@section('content')

<div class="card">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="top-bar">
        <input type="text" id="searchRiwayat" class="search-box" placeholder="Cari riwayat transaksi...">
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Arena</th>
                    <th>Pelanggan</th>
                    <th>No HP</th>
                    <th>Tgl Transaksi</th>
                    <th>Tgl Main</th>
                    <th>Jam</th>
                    <th>Total</th>
                    <th>Kasir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksi as $item)
                @php
                    $arenaName = $item->lapangan->nama_arena
                        ?? $item->lapangan->nama_lapangan
                        ?? $item->lapangan->nama
                        ?? '-';
                @endphp
                <tr class="riwayat-row">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_transaksi ?? '-' }}</td>
                    <td>{{ $arenaName }}</td>
                    <td>{{ $item->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $item->no_hp ?? '-' }}</td>
                    <td>{{ optional($item->transaksi)->tanggal_transaksi?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $item->tanggal_main?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $item->jam_mulai ?? '-' }} - {{ $item->jam_selesai ?? '-' }}</td>
                    <td>Rp {{ number_format($item->total_final ?? 0,0,',','.') }}</td>
                    <td>{{ optional(optional($item->transaksi)->kasir)->name ?? '-' }}</td>
                    <td style="text-transform:capitalize;">{{ $item->status_realtime ?? '-' }}</td>
                    <td>
                        <div class="action-wrap">
                            @if(optional($item->transaksi)->kode_transaksi)
                                <button
                                    type="button"
                                    onclick="printStruk('{{ route('kasir.struk', ['kode' => $item->transaksi->kode_transaksi]) }}')"
                                    class="btn-struk"
                                    title="Cetak Struk">
                                    <i class="fa-solid fa-print"></i>
                                </button>
                            @else
                                <span class="badge-null">-</span>
                            @endif

                            @if($item->can_edit)
                                <button
                                    type="button"
                                    class="btn-edit"
                                    title="Edit Jadwal"
                                    onclick="openEditModal(
                                        '{{ $item->id }}',
                                        '{{ $item->kode_transaksi }}',
                                        '{{ optional($item->lapangan)->nama_arena ?? optional($item->lapangan)->nama_lapangan ?? optional($item->lapangan)->nama ?? '-' }}',
                                        '{{ $item->tanggal_main?->format('Y-m-d') ?? '' }}',
                                        '{{ $item->jam_mulai }}',
                                        '{{ $item->jam_selesai }}',
                                        '{{ $item->durasi_jam }}'
                                    )">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                            @else
                                <button type="button" class="btn-edit btn-disabled" title="Hanya booking menunggu yang bisa diedit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" style="text-align:center; padding:30px;">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<iframe id="printFrame" style="display:none;"></iframe>

<!-- MODAL EDIT JADWAL -->
<div class="modal" id="editModal">
    <div class="modal-box">
        <div class="modal-title">Edit Jadwal Booking</div>

        <div class="info-box">
            <div><strong>Kode Transaksi:</strong> <span id="infoKode">-</span></div>
            <div><strong>Arena:</strong> <span id="infoArena">-</span></div>
            <div><strong>Jam Lama:</strong> <span id="infoJamLama">-</span></div>
            <div><strong>Catatan:</strong> Yang bisa diubah hanya <b>tanggal</b> dan <b>jam mulai</b>. Durasi tetap, arena tetap, harga tetap.</div>
        </div>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Tanggal Main Baru</label>
                <input type="date" name="tanggal_main" id="editTanggal" class="form-control" required min="{{ now()->format('Y-m-d') }}">
            </div>

            <div class="form-group">
                <label>Jam Mulai Baru</label>
                <!-- FIX: step=60 biar bisa pilih menit bebas -->
                <input type="time" name="jam_mulai" id="editJamMulai" class="form-control" required step="60">
            </div>

            <div class="form-group">
                <label>Jam Selesai (Otomatis)</label>
                <input type="text" id="editJamSelesaiPreview" class="form-control" readonly>
                <div class="text-muted" id="durasiInfo">Durasi tetap</div>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('script')
<script>
function printStruk(url){
    let frame = document.getElementById('printFrame');
    frame.src = url;
    frame.onload = function(){
        frame.contentWindow.focus();
        frame.contentWindow.print();
    };
}

/* SEARCH */
document.getElementById('searchRiwayat').addEventListener('keyup', function(){
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('.riwayat-row');
    rows.forEach(row => row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none');
});

/* MODAL EDIT */
let currentDurasiJam = 1;

function openEditModal(id, kode, arena, tanggal, jamMulai, jamSelesai, durasiJam){
    currentDurasiJam = parseFloat(durasiJam || 1);

    document.getElementById('editModal').classList.add('show');

    // URL action tetap dipertahankan
    document.getElementById('editForm').action = "{{ url('kasir/riwayat') }}/" + id + "/update";

    document.getElementById('infoKode').innerText = kode || '-';
    document.getElementById('infoArena').innerText = arena || '-';
    document.getElementById('infoJamLama').innerText = (tanggal || '-') + ' | ' + (jamMulai || '-') + ' - ' + (jamSelesai || '-');

    document.getElementById('editTanggal').value = tanggal || '';
    document.getElementById('editJamMulai').value = formatTimeForInput(jamMulai || '');
    document.getElementById('durasiInfo').innerText = 'Durasi tetap: ' + currentDurasiJam + ' jam (harga tidak berubah)';

    updateJamSelesaiPreview();
}

function closeEditModal(){
    document.getElementById('editModal').classList.remove('show');
}

/* Biar aman kalau jam dari DB formatnya HH:mm:ss */
function formatTimeForInput(timeString){
    if(!timeString) return '';
    let parts = timeString.split(':');
    if(parts.length >= 2){
        return parts[0].padStart(2,'0') + ':' + parts[1].padStart(2,'0');
    }
    return timeString;
}

/* FIX: perhitungan jam selesai support menit custom + durasi desimal */
function updateJamSelesaiPreview(){
    let mulai = document.getElementById('editJamMulai').value;

    if(!mulai){
        document.getElementById('editJamSelesaiPreview').value = '-';
        return;
    }

    let parts = mulai.split(':');
    let jam = parseInt(parts[0] || 0);
    let menit = parseInt(parts[1] || 0);

    // total menit dari jam mulai
    let totalMenitMulai = (jam * 60) + menit;

    // durasi dalam menit (support 1.5 jam = 90 menit)
    let durasiMenit = Math.round(parseFloat(currentDurasiJam || 1) * 60);

    let totalMenitSelesai = totalMenitMulai + durasiMenit;

    // kalau lewat 24 jam
    if(totalMenitSelesai >= (24 * 60)){
        document.getElementById('editJamSelesaiPreview').value = 'Melebihi batas hari';
        return;
    }

    let jamSelesai = Math.floor(totalMenitSelesai / 60);
    let menitSelesai = totalMenitSelesai % 60;

    let hh = String(jamSelesai).padStart(2,'0');
    let mm = String(menitSelesai).padStart(2,'0');

    document.getElementById('editJamSelesaiPreview').value = hh + ':' + mm;
}

/* Trigger update saat user ubah jam */
document.getElementById('editJamMulai').addEventListener('input', updateJamSelesaiPreview);
document.getElementById('editJamMulai').addEventListener('change', updateJamSelesaiPreview);

/* Klik backdrop untuk tutup modal */
document.getElementById('editModal').addEventListener('click', function(e){
    if(e.target.id === 'editModal') closeEditModal();
});
</script>
@endpush