@extends('layouts.admin')

@section('title','Kelola User')
@section('header','Kelola User')

@section('content')

{{-- FONT AWESOME (kalau layout belum ada) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<style>
.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* ALERT */
.alert{
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:14px;
}
.alert-success{
    background:#e8f5e9;
    color:#2e7d32;
}
.alert-error{
    background:#ffebee;
    color:#c62828;
}

/* TOP BAR */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:20px;
    flex-wrap:nowrap;
}

.filter-form{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:nowrap;
    margin:0;
    flex:1;
}

/* INPUT & SELECT */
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
    width:280px;
}

.filter-select{
    width:160px;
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
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
    font-weight:600;
    white-space:nowrap;
}

.btn-add{
    background:#c62828;
    color:white;
    flex-shrink:0;
}

.btn-add:hover{
    background:#b71c1c;
}

/* TABLE */
.table-wrap{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    color:#777;
    padding:12px 0;
    font-size:14px;
}

td{
    padding:14px 0;
    border-top:1px solid #eee;
    font-size:14px;
    vertical-align:middle;
}

/* STATUS */
.aktif{
    color:#2e7d32;
    font-weight:600;
}
.nonaktif{
    color:#c62828;
    font-weight:600;
}

/* ACTION BUTTONS */
.action-buttons{
    display:flex;
    align-items:center;
    gap:8px;
}

.btn-icon{
    background:#c62828;
    color:white;
    border:none;
    width:38px;
    height:38px;
    border-radius:8px;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
    transition:0.2s;
}

.btn-icon:hover{
    background:#b71c1c;
    transform:translateY(-1px);
}

.btn-delete{
    background:#757575;
}

.btn-delete:hover{
    background:#616161;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.4);
    justify-content:center;
    align-items:center;
    z-index:9999;
    padding:20px;
    box-sizing:border-box;
}

.modal-content{
    background:white;
    padding:25px;
    width:100%;
    max-width:600px;
    border-radius:10px;
    max-height:90vh;
    overflow-y:auto;
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.modal-title{
    font-size:18px;
    font-weight:700;
}

.close-btn{
    background:none;
    border:none;
    font-size:24px;
    cursor:pointer;
    color:#666;
}

.form-group{
    margin-bottom:15px;
}

.form-label{
    display:block;
    margin-bottom:6px;
    font-size:14px;
    color:#555;
    font-weight:600;
}

input, select{
    width:100%;
    padding:10px 12px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    box-sizing:border-box;
}

input:focus, select:focus{
    border-color:#c62828;
}

.btn-save{
    background:#c62828;
    color:white;
    border:none;
    padding:12px;
    width:100%;
    margin-top:10px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.btn-save:hover{
    background:#b71c1c;
}

.invalid-feedback{
    color:#c62828;
    font-size:13px;
    margin-top:4px;
}

.pagination-wrap{
    margin-top:20px;
}

/* ================= POPUP KONFIRMASI / ALERT ================= */
.popup-box{
    max-width:420px;
    text-align:center;
    border-radius:16px;
    padding:28px 24px;
}

.popup-icon{
    width:70px;
    height:70px;
    margin:0 auto 15px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
}

.popup-icon.warning{
    background:#fff3e0;
    color:#ef6c00;
}

.popup-icon.error{
    background:#ffebee;
    color:#c62828;
}

.popup-text{
    color:#666;
    font-size:14px;
    line-height:1.6;
    margin-bottom:20px;
}

.popup-actions{
    display:flex;
    gap:10px;
    justify-content:center;
    flex-wrap:wrap;
}

.btn-popup{
    border:none;
    padding:11px 18px;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    font-weight:600;
    min-width:110px;
}

.btn-cancel{
    background:#e0e0e0;
    color:#333;
}

.btn-cancel:hover{
    background:#d5d5d5;
}

.btn-confirm{
    background:#c62828;
    color:white;
}

.btn-confirm:hover{
    background:#b71c1c;
}

.btn-ok{
    background:#c62828;
    color:white;
}

.btn-ok:hover{
    background:#b71c1c;
}

/* RESPONSIVE */
@media (max-width: 1200px){
    .top-bar{
        flex-wrap:wrap;
    }

    .filter-form{
        flex-wrap:wrap;
    }

    .search{
        width:240px;
    }
}

@media (max-width: 768px){
    .top-bar{
        flex-direction:column;
        align-items:stretch;
    }

    .filter-form{
        flex-direction:column;
        align-items:stretch;
        width:100%;
    }

    .search,
    .filter-select,
    .btn-add{
        width:100%;
    }
}
</style>

<div class="card">

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="top-bar">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form" id="filterForm">
            <input 
                type="text" 
                name="search" 
                id="searchInput"
                class="search" 
                placeholder="Cari nama atau email kasir..."
                value="{{ request('search') }}"
            >

            <select name="status" class="filter-select" id="statusFilter">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </form>

        <button type="button" class="btn-add" onclick="openModal('modalTambah')">+ Tambah Kasir</button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ ucfirst($u->role) }}</td>
                    <td>
                        @if($u->status == 'aktif')
                            <span class="aktif">Aktif</span>
                        @else
                            <span class="nonaktif">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button type="button" class="btn-icon" onclick='openEdit(@json($u))' title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            <button 
                                type="button" 
                                class="btn-icon btn-delete" 
                                title="Hapus"
                                onclick="openDeleteModal('{{ route('admin.users.destroy', $u->id) }}', '{{ $u->name }}')"
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:20px; color:#888;">
                        Data kasir tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $users->appends(request()->query())->links() }}
    </div>

</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title">Tambah Kasir</div>
            <button type="button" class="close-btn" onclick="closeModal('modalTambah')">&times;</button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="name" placeholder="Masukkan nama" required value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            {{-- ADMIN DIPAKSA KASIR --}}
            <input type="hidden" name="role" value="kasir">

            <div class="form-group">
                <label class="form-label">Role</label>
                <input type="text" value="Kasir" readonly style="background:#f5f5f5;">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" required>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <button type="submit" class="btn-save">Simpan</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title">Edit Kasir</div>
            <button type="button" class="close-btn" onclick="closeModal('modalEdit')">&times;</button>
        </div>

        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" id="edit_name" name="name" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" id="edit_email" name="email" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password Baru (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
            </div>

            {{-- ADMIN DIPAKSA KASIR --}}
            <input type="hidden" name="role" value="kasir">

            <div class="form-group">
                <label class="form-label">Role</label>
                <input type="text" value="Kasir" readonly style="background:#f5f5f5;">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select id="edit_status" name="status" required>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <button type="submit" class="btn-save">Update</button>
        </form>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="modalDelete" class="modal">
    <div class="modal-content popup-box">
        <div class="popup-icon warning">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div class="modal-title" style="margin-bottom:10px;">Konfirmasi Hapus</div>
        <div class="popup-text" id="deleteText">
            Yakin ingin menghapus user ini?
        </div>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="popup-actions">
                <button type="button" class="btn-popup btn-cancel" onclick="closeModal('modalDelete')">Batal</button>
                <button type="submit" class="btn-popup btn-confirm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ERROR GAGAL HAPUS -->
<div id="modalError" class="modal">
    <div class="modal-content popup-box">
        <div class="popup-icon error">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>

        <div class="modal-title" style="margin-bottom:10px;">Gagal Menghapus</div>
        <div class="popup-text" id="errorMessage">
            {{ session('error') }}
        </div>

        <div class="popup-actions">
            <button type="button" class="btn-popup btn-ok" onclick="closeModal('modalError')">OK</button>
        </div>
    </div>
</div>

<script>
function openModal(id){
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id){
    document.getElementById(id).style.display = 'none';
}

function openEdit(data){
    openModal('modalEdit');

    document.getElementById('edit_name').value = data.name || '';
    document.getElementById('edit_email').value = data.email || '';
    document.getElementById('edit_status').value = (data.status || '').toLowerCase().trim();

    document.getElementById('formEdit').action = "{{ url('admin/users') }}/" + data.id;
}

/* ================= DELETE POPUP ================= */
function openDeleteModal(actionUrl, userName){
    document.getElementById('deleteForm').action = actionUrl;
    document.getElementById('deleteText').innerHTML =
        'Yakin ingin menghapus user <strong>' + userName + '</strong>?';
    openModal('modalDelete');
}

/* =========================
   AUTO FILTER TANPA TOMBOL
========================= */
const filterForm = document.getElementById('filterForm');
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');

let searchTimer;

// Auto submit saat ketik search
searchInput.addEventListener('input', function(){
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        filterForm.submit();
    }, 500);
});

// Auto submit saat pilih status
statusFilter.addEventListener('change', function(){
    filterForm.submit();
});

/* =========================
   CLOSE MODAL
========================= */
window.onclick = function(e){
    if(e.target.classList.contains('modal')){
        e.target.style.display = 'none';
    }
}

/* =========================
   BUKA MODAL OTOMATIS KALAU VALIDASI ERROR
========================= */
@if($errors->any() && old('name') && !old('_method'))
    openModal('modalTambah');
@endif

/* =========================
   BUKA POPUP ERROR JIKA ADA SESSION ERROR
========================= */
@if(session('error'))
    openModal('modalError');
@endif
</script>

@endsection