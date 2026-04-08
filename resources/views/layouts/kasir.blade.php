<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title','Kasir')</title>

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

html, body{
    width:100%;
    height:100%;
    overflow:hidden; /* FIXED BIAR TIDAK SCROLL */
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
    flex-shrink:0;
    overflow:hidden;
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
    max-width:100%;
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

/* HOVER */
.menu a:hover{
    background:rgba(255,255,255,0.3);
    border-radius:30px 0 0 30px;
    margin-right:-20px;
    padding-left:22px;
}

/* ACTIVE */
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
    margin-top:16px; /* lebih rapet */
}

.sidebar-banner img{
    width:100%;
    display:block;
}

/* BAGIAN BAWAH SIDEBAR */
.sidebar-bottom{
    margin-top:12px; /* deket ke banner */
}

/* LOGOUT */
.logout-btn{
    border:1px solid white;
    padding:12px;
    border-radius:10px;
    background:transparent;
    color:white;
    cursor:pointer;
    margin-top:0;
    width:100%;
    font-weight:600;
    transition:.25s;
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
    height:100vh;
    padding:35px;
    overflow:hidden; /* BIAR HALAMAN UTAMA TIDAK SCROLL */
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    gap:15px;
    flex-wrap:wrap;
}

.header h2{
    color:#c62828;
}

.welcome{
    color:#c62828;
    font-weight:bold;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:15px;
    height:calc(100vh - 120px); /* SESUAI TINGGI LAYAR */
    overflow:auto; /* KONTEN DALAM CARD BOLEH SCROLL JIKA PANJANG */
}

/* OPTIONAL: rapihin scrollbar dalam card */
.card::-webkit-scrollbar{
    width:8px;
}
.card::-webkit-scrollbar-thumb{
    background:#d0d0d0;
    border-radius:10px;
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
    .content{
        padding:20px;
    }

    .header{
        flex-direction:column;
        gap:8px;
        align-items:flex-start;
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
            <img src="/images/redshuttle-logo.png">
        </div>

        <div class="menu">

            <a href="{{ route('kasir.dashboard') }}"
            class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-table-cells-large"></i>
                Dashboard
            </a>

            <a href="{{ route('kasir.transaksi') }}"
            class="{{ request()->routeIs('kasir.transaksi') ? 'active' : '' }}">
                <i class="fa-solid fa-plus"></i>
                Tambah Transaksi
            </a>

            <a href="{{ route('kasir.riwayat') }}"
            class="{{ request()->routeIs('kasir.riwayat') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i>
                Riwayat Transaksi
            </a>

        </div>

        <!-- BANNER SEPERTI ADMIN -->
        <div class="sidebar-banner">
            <img src="/images/sidebar-banner.png">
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
            Welcome back, {{ auth()->user()->name ?? 'User' }}
        </div>
    </div>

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
            Apakah Anda yakin ingin keluar dari sesi kasir?<br>
            Pastikan seluruh transaksi telah tersimpan sebelum melanjutkan.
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

{{-- 🔥 INI YANG PALING PENTING (BIAR CALENDAR HIDUP) --}}
@stack('script')

<script>
    const logoutForm = document.getElementById('logoutForm');
    const openLogoutModal = document.getElementById('openLogoutModal');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    // Buka modal logout
    openLogoutModal.addEventListener('click', function () {
        logoutModal.classList.add('show');
    });

    // Tutup modal saat klik batal
    cancelLogout.addEventListener('click', function () {
        logoutModal.classList.remove('show');
    });

    // Klik area gelap untuk tutup modal
    logoutModal.addEventListener('click', function (e) {
        if (e.target === logoutModal) {
            logoutModal.classList.remove('show');
        }
    });

    // Tekan ESC untuk tutup modal
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            logoutModal.classList.remove('show');
        }
    });

    // Konfirmasi logout
    confirmLogout.addEventListener('click', function () {
        confirmLogout.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging out...';
        confirmLogout.disabled = true;
        openLogoutModal.disabled = true;
        logoutForm.submit();
    });
</script>

</body>
</html>