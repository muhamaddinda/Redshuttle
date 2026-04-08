@extends('layouts.admin')

@section('title','Kelola Arena')
@section('header','Kelola Arena')

@section('content')

<style>
/* CARD */
.card{
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* ALERT */
.alert{
    background:#e8f5e9;
    color:#2e7d32;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:18px;
    font-size:14px;
    font-weight:500;
}

.alert-error{
    background:#ffebee;
    color:#c62828;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:18px;
    font-size:14px;
    font-weight:500;
}

/* TOP BAR */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:15px;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.filter-form{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

/* SEARCH + FILTER */
.search,
.filter-select{
    height:42px;
    padding:0 14px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    font-size:14px;
    background:#fff;
}

.search{
    width:260px;
}

.filter-select{
    width:180px;
}

.search:focus,
.filter-select:focus{
    border-color:#c62828;
}

/* BUTTON */
.btn-add{
    border:none;
    height:42px;
    padding:0 18px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    font-size:14px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    white-space:nowrap;
}

.btn-add{
    background:#c62828;
    color:white;
}

.btn-add:hover{
    background:#b71c1c;
}

/* TABLE */
.table-wrap{
    overflow-x:auto;
}

.table-arena{
    width:100%;
    border-collapse:collapse;
    min-width:850px;
}

.table-arena th{
    text-align:left;
    color:#777;
    padding:14px 10px;
    font-size:14px;
    border-bottom:1px solid #eee;
}

.table-arena td{
    padding:15px 10px;
    border-top:1px solid #eee;
    font-size:14px;
    vertical-align:middle;
}

/* BADGE */
.badge{
    display:inline-block;
    background:#f3f3f3;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    border:none;
    cursor:pointer;
}

.badge:hover{
    background:#e9e9e9;
}

/* STATUS */
.status{
    display:inline-block;
    padding:6px 12px;
    border-radius:20px;
    font-weight:600;
    font-size:13px;
}

.aktif{
    color:#2e7d32;
    background:#e8f5e9;
}

.nonaktif{
    color:#c62828;
    background:#ffebee;
}

/* BUTTON ICON */
.btn-icon{
    background:#c62828;
    color:white;
    border:none;
    width:36px;
    height:36px;
    border-radius:50%;
    cursor:pointer;
    margin-right:6px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}

.btn-icon:hover{
    background:#b71c1c;
}

/* EMPTY */
.empty-row{
    text-align:center;
    color:#888;
    padding:25px 10px !important;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    justify-content:center;
    align-items:center;
    z-index:1000;
    padding:20px;
}

.modal-content{
    background:white;
    width:100%;
    max-width:850px;
    padding:35px;
    border-radius:10px;
    position:relative;
    max-height:90vh;
    overflow-y:auto;
}

.modal-title{
    text-align:center;
    color:#c62828;
    font-size:28px;
    margin-bottom:5px;
    font-weight:700;
}

.modal-sub{
    text-align:center;
    color:#c62828;
    font-size:14px;
    margin-bottom:25px;
}

/* FORM */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
}

.form-left,
.form-right{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.form-left label,
.form-right label{
    font-weight:600;
    color:#555;
    font-size:14px;
    margin-bottom:-10px;
}

.form-input,
.form-select,
.form-textarea{
    width:100%;
    border:none;
    border-bottom:2px solid #ddd;
    padding:10px 8px;
    font-size:15px;
    outline:none;
    background:#fff;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus{
    border-bottom-color:#c62828;
}

.form-textarea{
    resize:none;
    height:90px;
}

.btn-simpan{
    margin-top:10px;
    background:#c62828;
    color:white;
    border:none;
    padding:12px;
    width:140px;
    font-size:16px;
    cursor:pointer;
    border-radius:8px;
    font-weight:600;
}

.btn-simpan:hover{
    background:#b71c1c;
}

.close-modal{
    position:absolute;
    top:15px;
    right:20px;
    background:none;
    border:none;
    font-size:22px;
    color:#c62828;
    cursor:pointer;
}

/* DETAIL MODAL */
.detail-modal{
    max-width:900px;
}

.detail-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:start;
    margin-top:20px;
}

.detail-image img{
    width:100%;
    max-height:350px;
    object-fit:cover;
    border-radius:8px;
    background:#f5f5f5;
}

.detail-info h2{
    font-size:26px;
    margin-bottom:15px;
    line-height:1.4;
}

.detail-info .harga{
    color:#c62828;
    font-weight:bold;
}

.include-title{
    font-weight:600;
    margin-bottom:10px;
    color:#555;
}

.detail-info ul{
    padding-left:18px;
    line-height:1.8;
    color:#444;
}

/* PAGINATION */
.pagination-wrap{
    margin-top:20px;
}

/* DELETE CONFIRM MODAL */
.confirm-modal-content{
    background:white;
    width:100%;
    max-width:430px;
    padding:30px 25px;
    border-radius:14px;
    position:relative;
    text-align:center;
    box-shadow:0 8px 30px rgba(0,0,0,0.15);
}

.confirm-icon{
    width:70px;
    height:70px;
    border-radius:50%;
    background:#ffebee;
    color:#c62828;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    margin:0 auto 18px;
}

.confirm-title{
    font-size:22px;
    font-weight:700;
    color:#333;
    margin-bottom:8px;
}

.confirm-text{
    font-size:14px;
    color:#666;
    line-height:1.6;
    margin-bottom:22px;
}

.confirm-actions{
    display:flex;
    gap:12px;
    justify-content:center;
    flex-wrap:wrap;
}

.btn-cancel,
.btn-delete{
    border:none;
    min-width:120px;
    height:42px;
    padding:0 18px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    font-size:14px;
}

.btn-cancel{
    background:#e0e0e0;
    color:#333;
}

.btn-cancel:hover{
    background:#d5d5d5;
}

.btn-delete{
    background:#c62828;
    color:#fff;
}

.btn-delete:hover{
    background:#b71c1c;
}

/* RESPONSIVE */
@media (max-width: 992px){
    .form-grid,
    .detail-grid{
        grid-template-columns:1fr;
        gap:20px;
    }
}

@media (max-width: 768px){
    .top-bar{
        flex-direction:column;
        align-items:stretch;
    }

    .filter-form{
        width:100%;
        flex-direction:column;
        align-items:stretch;
    }

    .search,
    .filter-select,
    .btn-add{
        width:100%;
    }

    .modal-content{
        padding:20px;
    }

    .modal-title{
        font-size:22px;
    }

    .confirm-actions{
        flex-direction:column;
    }

    .btn-cancel,
    .btn-delete{
        width:100%;
    }
}
</style>

@if(session('success'))
<div class="alert">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert-error">
    <ul style="margin:0; padding-left:18px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">

    <div class="top-bar">

        {{-- FILTER FORM (AUTO FILTER TANPA BUTTON FILTER & RESET) --}}
        <form action="{{ route('admin.lapang.index') }}" method="GET" class="filter-form" id="filterForm">
            <input 
                type="text" 
                name="search" 
                id="searchInput"
                placeholder="Cari nama lapangan" 
                class="search"
                value="{{ request('search') }}"
            >

            <select name="status" class="filter-select" id="statusFilter">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Tersedia</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Perbaikan</option>
            </select>
        </form>

        {{-- BUTTON TAMBAH --}}
        <button class="btn-add" onclick="openModal('modalTambah')">
            <i class="fa fa-plus"></i> Tambah Lapangan
        </button>

    </div>

    <div class="table-wrap">
        <table class="table-arena">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Arena</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lapangans as $arena)
                <tr>
                    <td>{{ $lapangans->firstItem() + $loop->index }}</td>

                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            @if($arena->foto)
                                <img 
                                    src="{{ asset('storage/'.$arena->foto) }}" 
                                    width="45" 
                                    height="45"
                                    style="border-radius:8px;object-fit:cover;"
                                    alt="Foto Arena"
                                >
                            @else
                                <div style="width:45px;height:45px;background:#f1f1f1;border-radius:8px;"></div>
                            @endif

                            <span>{{ $arena->nama_arena }}</span>
                        </div>
                    </td>

                    <td>
                        <span class="badge">
                            Rp {{ number_format($arena->harga_per_jam,0,',','.') }}
                        </span>
                    </td>

                    <td>
                        <button type="button" class="badge" onclick='openDetail(@json($arena))'>
                            Include..
                        </button>
                    </td>

                    <td>
                        @if($arena->status == 'aktif')
                            <span class="status aktif">Tersedia</span>
                        @else
                            <span class="status nonaktif">Perbaikan</span>
                        @endif
                    </td>

                    <td>
                        <button type="button" class="btn-icon" onclick='openEdit(@json($arena))'>
                            <i class="fa fa-pen"></i>
                        </button>

                        <button type="button" class="btn-icon" onclick='openDetail(@json($arena))'>
                            <i class="fa fa-eye"></i>
                        </button>

                        <button type="button" class="btn-icon" onclick="confirmDelete({{ $arena->id }}, '{{ addslashes($arena->nama_arena) }}')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-row">
                        Belum ada data arena
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $lapangans->withQueryString()->links() }}
    </div>

</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="modal">
    <div class="modal-content">

        <button class="close-modal" onclick="closeModal('modalTambah')">
            <i class="fa fa-times"></i>
        </button>

        <h2 class="modal-title">Tambah Data Arena</h2>
        <p class="modal-sub">Silahkan Masukan Data Arena Dengan Benar!</p>

        <form action="{{ route('admin.lapang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                <div class="form-left">
                    <label>Nama Arena</label>
                    <input type="text" name="nama_arena" class="form-input" placeholder="Masukan Nama Arena" required>

                    <label>Harga / Jam</label>
                    <input type="number" name="harga_per_jam" class="form-input" placeholder="Masukan Harga per-jam" required>

                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>

                <div class="form-right">
                    <label>Status</label>
                    <select name="status" class="form-select" required>
                        <option value="">Pilih Status</option>
                        <option value="aktif">Tersedia</option>
                        <option value="nonaktif">Perbaikan</option>
                    </select>

                    <label>Foto Arena</label>
                    <input type="file" name="foto" class="form-input">

                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea" placeholder="Silahkan Masukan Deskripsi"></textarea>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal">
    <div class="modal-content">

        <button class="close-modal" onclick="closeModal('modalEdit')">
            <i class="fa fa-times"></i>
        </button>

        <h2 class="modal-title">Edit Data Arena</h2>
        <p class="modal-sub">Silahkan Masukan Data Arena Dengan Benar!</p>

        <form id="formEdit" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-left">
                    <label>Nama Arena</label>
                    <input type="text" id="edit_nama" name="nama_arena" class="form-input" required>

                    <label>Harga / Jam</label>
                    <input type="number" id="edit_harga" name="harga_per_jam" class="form-input" required>

                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>

                <div class="form-right">
                    <label>Status</label>
                    <select id="edit_status" name="status" class="form-select" required>
                        <option value="aktif">Tersedia</option>
                        <option value="nonaktif">Perbaikan</option>
                    </select>

                    <label>Foto Arena</label>
                    <input type="file" name="foto" class="form-input">

                    <label>Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" class="form-textarea"></textarea>
                </div>

            </div>
        </form>

    </div>
</div>

<!-- MODAL DETAIL -->
<div id="modalDetail" class="modal">
    <div class="modal-content detail-modal">

        <button class="close-modal" onclick="closeModal('modalDetail')">
            <i class="fa fa-times"></i>
        </button>

        <h2 class="modal-title">Detail Data Arena</h2>

        <div class="detail-grid">

            <div class="detail-image">
                <img id="detail_foto" src="" alt="Foto Arena">
            </div>

            <div class="detail-info">
                <h2>
                    <span id="detail_nama"></span> |
                    <span class="harga" id="detail_harga"></span>
                </h2>

                <p class="include-title">Include:</p>

                <ul id="detail_deskripsi"></ul>
            </div>

        </div>

    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="modalDelete" class="modal">
    <div class="confirm-modal-content">
        <div class="confirm-icon">
            <i class="fa fa-trash"></i>
        </div>

        <h3 class="confirm-title">Konfirmasi Hapus</h3>
        <p class="confirm-text" id="deleteMessage">
            Apakah Anda yakin ingin menghapus data arena ini?
        </p>

        <div class="confirm-actions">
            <button type="button" class="btn-cancel" onclick="closeModal('modalDelete')">
                Batal
            </button>
            <button type="button" class="btn-delete" onclick="submitDelete()">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

<script>
// BASE URL RESOURCE LAPANGAN
// Pastikan route resource kamu memang mengarah ke /admin/lapang
const lapangBaseUrl = "{{ url('admin/lapang') }}";

let deleteId = null;

// ==================== MODAL UMUM ====================
function openModal(id){
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id){
    document.getElementById(id).style.display = 'none';
}

// ==================== EDIT ====================
function openEdit(data){
    openModal('modalEdit');

    document.getElementById('edit_nama').value = data.nama_arena ?? '';
    document.getElementById('edit_harga').value = data.harga_per_jam ?? '';
    document.getElementById('edit_status').value = data.status ?? 'aktif';
    document.getElementById('edit_deskripsi').value = data.deskripsi ?? '';

    // FIXED: action edit harus ke route update yang benar
    document.getElementById('formEdit').action = lapangBaseUrl + "/" + data.id;
}

// ==================== DETAIL ====================
function openDetail(data){
    openModal('modalDetail');

    document.getElementById('detail_nama').innerText = data.nama_arena ?? '';

    document.getElementById('detail_harga').innerText =
        "Rp " + Number(data.harga_per_jam ?? 0).toLocaleString('id-ID');

    let foto = document.getElementById('detail_foto');

    if(data.foto){
        foto.src = "{{ asset('storage') }}/" + data.foto;
    }else{
        foto.src = "https://via.placeholder.com/500x300?text=Tidak+Ada+Foto";
    }

    let html = "";
    let deskripsi = data.deskripsi ?? '';

    if(deskripsi.trim() !== ''){
        let desc = deskripsi.split("\n");

        desc.forEach(item => {
            if(item.trim() !== ''){
                html += "<li>" + item + "</li>";
            }
        });
    }

    if(html === ""){
        html = "<li>Tidak ada deskripsi</li>";
    }

    document.getElementById('detail_deskripsi').innerHTML = html;
}

// ==================== DELETE CUSTOM POPUP ====================
function confirmDelete(id, nama = ''){
    deleteId = id;

    let message = "Apakah Anda yakin ingin menghapus data arena ini?";

    if(nama && nama.trim() !== ''){
        message = `Apakah Anda yakin ingin menghapus data arena "${nama}"?`;
    }

    document.getElementById('deleteMessage').innerText = message;
    openModal('modalDelete');
}

function submitDelete(){
    if(!deleteId) return;

    let form = document.getElementById('deleteForm');

    // FIXED: action delete harus ke route destroy yang benar
    form.action = lapangBaseUrl + "/" + deleteId;
    form.submit();
}

// ==================== AUTO FILTER ====================
const filterForm = document.getElementById('filterForm');
const statusFilter = document.getElementById('statusFilter');
const searchInput = document.getElementById('searchInput');

if(statusFilter){
    statusFilter.addEventListener('change', function(){
        filterForm.submit();
    });
}

// Auto submit search setelah user berhenti ngetik 500ms
let searchTimer;
if(searchInput){
    searchInput.addEventListener('input', function(){
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            filterForm.submit();
        }, 500);
    });

    // Kalau enter langsung submit
    searchInput.addEventListener('keydown', function(e){
        if(e.key === 'Enter'){
            e.preventDefault();
            clearTimeout(searchTimer);
            filterForm.submit();
        }
    });
}

// ==================== CLOSE MODAL KLIK BACKDROP ====================
window.onclick = function(e){
    if(e.target.classList.contains('modal')){
        e.target.style.display = 'none';
    }
}
</script>

@endsection