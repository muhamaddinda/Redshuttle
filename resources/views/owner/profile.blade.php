@extends('layouts.owner')

@section('title', 'Profile Owner')
@section('header', 'Profile Owner')

@section('content')

<style>
    .profile-card{
        background:white;
        padding:25px;
        border-radius:15px;
        height:calc(100vh - 120px);
        overflow:auto;
        box-shadow:0 2px 10px rgba(0,0,0,0.06);
    }

    .profile-card::-webkit-scrollbar{
        width:8px;
    }

    .profile-card::-webkit-scrollbar-thumb{
        background:#d0d0d0;
        border-radius:10px;
    }

    .profile-grid{
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap:24px;
    }

    .box{
        background:#fafafa;
        border:1px solid #eee;
        border-radius:16px;
        padding:22px;
    }

    .box-title{
        font-size:20px;
        font-weight:700;
        color:#c62828;
        margin-bottom:18px;
        display:flex;
        align-items:center;
        gap:10px;
    }

    .form-group{
        margin-bottom:16px;
    }

    .form-group label{
        display:block;
        margin-bottom:8px;
        font-weight:600;
        color:#444;
        font-size:14px;
    }

    .form-control{
        width:100%;
        height:46px;
        border:1px solid #ddd;
        border-radius:12px;
        padding:0 14px;
        font-size:15px;
        outline:none;
        transition:.2s;
        background:white;
    }

    .form-control:focus{
        border-color:#c62828;
        box-shadow:0 0 0 3px rgba(198,40,40,0.08);
    }

    .helper-text{
        font-size:13px;
        color:#777;
        margin-top:6px;
        line-height:1.5;
    }

    .error-text{
        color:#d32f2f;
        font-size:13px;
        margin-top:6px;
        font-weight:500;
    }

    .alert-success{
        background:#e8f5e9;
        color:#2e7d32;
        border:1px solid #c8e6c9;
        padding:14px 16px;
        border-radius:12px;
        margin-bottom:18px;
        font-weight:600;
    }

    .alert-danger{
        background:#ffebee;
        color:#c62828;
        border:1px solid #ffcdd2;
        padding:14px 16px;
        border-radius:12px;
        margin-bottom:18px;
    }

    .alert-danger ul{
        margin:0;
        padding-left:18px;
    }

    .info-list{
        display:flex;
        flex-direction:column;
        gap:14px;
    }

    .info-item{
        background:white;
        border:1px solid #eee;
        border-radius:12px;
        padding:14px 16px;
    }

    .info-label{
        font-size:13px;
        color:#888;
        margin-bottom:5px;
    }

    .info-value{
        font-size:15px;
        font-weight:600;
        color:#333;
        word-break:break-word;
    }

    .role-badge{
        display:inline-block;
        padding:7px 14px;
        border-radius:999px;
        background:#c62828;
        color:white;
        font-size:13px;
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:.5px;
    }

    .btn-save{
        background:#c62828;
        color:white;
        border:none;
        border-radius:12px;
        padding:12px 22px;
        cursor:pointer;
        font-weight:700;
        font-size:15px;
        transition:.2s;
        margin-top:6px;
    }

    .btn-save:hover{
        background:#b71c1c;
    }

    .section-divider{
        height:1px;
        background:#ececec;
        margin:18px 0;
    }

    @media (max-width: 992px){
        .profile-grid{
            grid-template-columns: 1fr;
        }

        .profile-card{
            height:auto;
        }
    }
</style>

<div class="profile-card">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR GLOBAL --}}
    @if($errors->any())
        <div class="alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-grid">

        {{-- KOLOM KIRI: INFO PROFILE --}}
        <div class="box">
            <div class="box-title">
                <i class="fa-solid fa-circle-user"></i>
                Informasi Akun
            </div>

            <div class="info-list">
                <div class="info-item">
                    <div class="info-label">Nama Saat Ini</div>
                    <div class="info-value">{{ $user->name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Email Saat Ini</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Role</div>
                    <div class="info-value">
                        <span class="role-badge">{{ $user->role }}</span>
                    </div>
                </div>

                @if(isset($user->status))
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">{{ ucfirst($user->status) }}</div>
                </div>
                @endif
            </div>

            <div class="section-divider"></div>

            <div class="helper-text">
                <strong>Catatan:</strong><br>
                Pada halaman ini owner hanya bisa mengubah <strong>nama</strong>,
                <strong>email</strong>, dan <strong>password</strong>.
                Data role dan status tidak dapat diubah dari halaman profile.
            </div>
        </div>

        {{-- KOLOM KANAN: FORM EDIT --}}
        <div class="box">
            <div class="box-title">
                <i class="fa-solid fa-user-gear"></i>
                Edit Profile
            </div>

            <form action="{{ route('owner.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- NAMA --}}
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama"
                        required
                    >
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Masukkan email"
                        required
                    >
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="section-divider"></div>

                {{-- PASSWORD LAMA --}}
                <div class="form-group">
                    <label for="current_password">Password Lama <small>(isi jika ingin ganti password)</small></label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="form-control"
                        placeholder="Masukkan password lama"
                    >
                    @error('current_password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PASSWORD BARU --}}
                <div class="form-group">
                    <label for="password">Password Baru <small>(opsional)</small></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password baru"
                    >
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru"
                    >
                </div>

                <div class="helper-text">
                    Kosongkan bagian password jika hanya ingin mengubah nama atau email.
                </div>

                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </form>
        </div>

    </div>
</div>
@endsection