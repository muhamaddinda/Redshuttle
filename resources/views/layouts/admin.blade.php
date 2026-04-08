<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title','Admin')</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* GLOBAL */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

html, body {
    width: 100%;
    height: 100%;
    overflow: hidden; /* disable scroll */
}

body{
    display:flex;
    background:#efefef;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    height:100vh;
    background:#c62828;
    color:white;
    display:flex;
    flex-direction:column;
    padding:20px;
    position: fixed; /* fixed sidebar */
    top: 0;
    left: 0;
    z-index: 1000;
}

/* BAGIAN ATAS SIDEBAR */
.sidebar-top{
    display:flex;
    flex-direction:column;
    flex:1;
}

/* LOGO */
.logo img{
    width:220px;
    display:block;
}

/* MENU */
.menu{
    display:flex;
    flex-direction:column;
    gap:8px;
    margin-top:20px;
}

.menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 18px;
    text-decoration:none;
    color:white;
    border-radius:30px;
    transition:.25s;
    font-weight:500;
}

.menu a:hover{
    background:rgba(255,255,255,0.3);
    border-radius:30px 0 0 30px;
    margin-right:-20px;
    padding-left:22px;
}

.menu a.active{
    background:white;
    color:#c62828;
    border-radius:30px 0 0 30px;
    margin-right:-20px;
    padding-left:22px;
    font-weight:600;
}

/* SIDEBAR BANNER */
.sidebar-banner{
    margin-top:16px; /* lebih rapet ke bawah */
}

.sidebar-banner img{
    width:100%;
    display:block;
}

/* BAGIAN BAWAH SIDEBAR */
.sidebar-bottom{
    margin-top:12px; /* jarak dikit aja dari banner ke logout */
}

/* LOGOUT */

.logout-btn{
    border:1px solid white;
    padding:12px;
    border-radius:10px;
    background:transparent;
    color:white;
    cursor:pointer;
    font-weight:600;
    width:100%;
    margin-top:0;
    transition:0.25s;
}

.logout-btn:hover{
    background:rgba(255,255,255,0.12);
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.logout-btn:disabled{
    opacity:0.8;
    cursor:not-allowed;
}

/* CONTENT */

.content{
    flex:1;
    padding:35px;
    margin-left:250px; /* supaya ga nabrak sidebar fixed */
    height: 100vh; /* full tinggi */
    overflow-y: auto; /* scroll vertical untuk content */
}

/* HEADER */

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:15px;
}

.header h2{
    color:#c62828;
}

.welcome{
    color:#c62828;
    font-weight:bold;
    text-align:right;
    line-height:1.5;
}

/* CARD */

.card{
    background:white;
    padding:25px;
    border-radius:15px;
}

/* =========================
   LOGOUT ALERT / MODAL CUSTOM
========================= */

.logout-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:9999;
    opacity:0;
    visibility:hidden;
    transition:0.25s ease;
    padding:20px;
}

.logout-modal.show{
    opacity:1;
    visibility:visible;
}

.logout-modal-box{
    width:100%;
    max-width:420px;
    background:#fff;
    border-radius:18px;
    padding:28px 24px;
    box-shadow:0 20px 50px rgba(0,0,0,0.18);
    transform:translateY(12px) scale(0.98);
    transition:0.25s ease;
}

.logout-modal.show .logout-modal-box{
    transform:translateY(0) scale(1);
}

.logout-icon{
    width:64px;
    height:64px;
    border-radius:50%;
    background:rgba(198,40,40,0.12);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 16px auto;
}

.logout-icon i{
    font-size:28px;
    color:#c62828;
}

.logout-title{
    text-align:center;
    font-size:22px;
    font-weight:700;
    color:#222;
    margin-bottom:10px;
}

.logout-text{
    text-align:center;
    font-size:14px;
    line-height:1.7;
    color:#555;
    margin-bottom:22px;
}

.logout-actions{
    display:flex;
    gap:12px;
    justify-content:center;
}

.modal-btn{
    border:none;
    padding:12px 20px;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.25s;
    min-width:120px;
}

.modal-cancel{
    background:#f3f3f3;
    color:#333;
}

.modal-cancel:hover{
    background:#e7e7e7;
}

.modal-confirm{
    background:#c62828;
    color:white;
    box-shadow:0 6px 14px rgba(198,40,40,0.22);
}

.modal-confirm:hover{
    background:#b71c1c;
    transform:translateY(-1px);
}

.modal-confirm:disabled{
    opacity:0.85;
    cursor:not-allowed;
    transform:none;
}

/* Responsive */
@media (max-width: 768px){
    .sidebar{
        position: relative;
        width: 100%;
        height: auto;
    }

    body{
        flex-direction: column;
    }

    .content{
        padding:20px;
        margin-left:0;
        height: auto;
    }

    .header{
        flex-direction:column;
        align-items:flex-start;
        gap:8px;
    }

    .welcome{
        text-align:left;
    }

    .logout-actions{
        flex-direction:column;
    }

    .modal-btn{
        width:100%;
    }
}

</style>

@stack('style')

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-top">

        <div class="logo">
            <img src="/images/redshuttle-logo.png" alt="Logo">
        </div>

        <div class="menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-table-cells-large"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.lapang.index') }}"
               class="{{ request()->routeIs('admin.lapang.*') ? 'active' : '' }}">
                <i class="fa-solid fa-plus"></i>
                Kelola Arena
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i>
                Kelola User
            </a>

            <a href="{{ route('admin.riwayat.index') }}"
               class="{{ request()->routeIs('admin.riwayat.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i>
                Riwayat Transaksi
            </a>

            {{-- PROFILE ADMIN --}}
            <a href="{{ route('admin.profile') }}"
               class="{{ request()->routeIs('admin.profile') || request()->routeIs('admin.profile.update') ? 'active' : '' }}">
                <i class="fa-solid fa-id-badge"></i>
                Profile
            </a>

        </div>

        <div class="sidebar-banner">
            <img src="/images/sidebar-banner.png" alt="Sidebar Banner">
        </div>

    </div>

    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <button type="button" class="logout-btn" id="openLogoutModal">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>

</div>

<!-- CONTENT -->
<div class="content">

    <div class="header">
        <h2>@yield('header')</h2>

        <div class="welcome">
            Welcome back, {{ auth()->user()->name }} <br>
            <small style="font-weight:500;">
                {{ ucfirst(auth()->user()->role) }}
            </small>
        </div>
    </div>

    @if(session('success'))
        <div style="
            margin-bottom:18px;
            background:#e8f5e9;
            color:#2e7d32;
            border:1px solid #c8e6c9;
            padding:14px 16px;
            border-radius:12px;
            font-weight:600;
        ">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="
            margin-bottom:18px;
            background:#ffebee;
            color:#c62828;
            border:1px solid #ffcdd2;
            padding:14px 16px;
            border-radius:12px;
            font-weight:600;
        ">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</div>

<!-- LOGOUT MODAL / ALERT -->
<div class="logout-modal" id="logoutModal">
    <div class="logout-modal-box">
        <div class="logout-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <div class="logout-title">
            Konfirmasi Logout
        </div>

        <div class="logout-text">
            Apakah Anda yakin ingin keluar dari sesi admin?<br>
            Pastikan seluruh pekerjaan telah disimpan sebelum melanjutkan.
        </div>

        <div class="logout-actions">
            <button type="button" class="modal-btn modal-cancel" id="cancelLogout">
                Batal
            </button>

            <button type="button" class="modal-btn modal-confirm" id="confirmLogout">
                Ya, Logout
            </button>
        </div>
    </div>
</div>

@stack('script')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const logoutForm = document.getElementById('logoutForm');
    const openLogoutModal = document.getElementById('openLogoutModal');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    // Safety check biar aman di semua halaman
    if (!logoutForm || !openLogoutModal || !logoutModal || !cancelLogout || !confirmLogout) {
        return;
    }

    // Buka modal logout
    openLogoutModal.addEventListener('click', function () {
        logoutModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    });

    // Tutup modal saat klik batal
    cancelLogout.addEventListener('click', function () {
        logoutModal.classList.remove('show');
        document.body.style.overflow = '';
    });

    // Klik area gelap untuk tutup modal
    logoutModal.addEventListener('click', function (e) {
        if (e.target === logoutModal) {
            logoutModal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    // Tekan ESC untuk tutup modal
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && logoutModal.classList.contains('show')) {
            logoutModal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    // Konfirmasi logout
    confirmLogout.addEventListener('click', function () {
        confirmLogout.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging out...';
        confirmLogout.disabled = true;
        openLogoutModal.disabled = true;

        logoutForm.submit();
    });
});
</script>

</body>
</html>