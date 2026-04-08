<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Owner')</title>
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
            color:#222;
        }

        a{
            text-decoration:none;
        }

        /* ================= SIDEBAR ================= */
        .sidebar{
            width:250px;
            height:100vh;
            background:#c62828;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            padding:20px;
            flex-shrink:0;
            overflow:hidden;
        }

        .logo{
            margin-bottom:20px;
        }

        .logo img{
            width:220px;
            max-width:100%;
        }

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
        .sidebar-banner img{
            width:100%;
            margin-top:20px;
        }

        /* LOGOUT */
        .logout-btn{
            width:100%;
            border:1px solid white;
            padding:12px;
            border-radius:10px;
            background:transparent;
            color:white;
            cursor:pointer;
            font-weight:600;
            transition:.25s;
            margin-top:20px;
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

        /* ================= CONTENT ================= */
        .content{
            flex:1;
            height:100vh;
            padding:35px;
            overflow:hidden; /* HALAMAN LUAR TIDAK SCROLL */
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
            text-align:right;
            line-height:1.5;
        }

        /* CARD */
        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            height:calc(100vh - 120px); /* SESUAI TINGGI LAYAR */
            overflow:auto; /* JIKA KONTEN PANJANG, YANG SCROLL HANYA DALAM CARD */
        }

        .card::-webkit-scrollbar{
            width:8px;
        }

        .card::-webkit-scrollbar-thumb{
            background:#d0d0d0;
            border-radius:10px;
        }

        /* TOOLBAR / TABLE / PAGINATION YANG SUDAH BENAR TETAP DIPERTAHANKAN */
        .toolbar{
            display:flex;
            gap:14px;
            flex-wrap:wrap;
            margin-bottom:18px;
        }

        .tool-box{
            background:#f2f2f2;
            border-radius:12px;
            padding:12px 16px;
            display:flex;
            align-items:center;
            gap:12px;
            min-width:180px;
            height:44px;
        }

        .tool-box i{
            color:#c63d12;
        }

        .tool-box input,
        .tool-box select{
            border:none;
            outline:none;
            background:transparent;
            width:100%;
            font-size:15px;
            color:#555;
        }

        .btn-red{
            background:#b9251d;
            color:white;
            border:none;
            border-radius:10px;
            padding:12px 22px;
            cursor:pointer;
            font-weight:600;
            height:44px;
        }

        .btn-red:hover{
            opacity:.92;
        }

        .table-wrap{
            width:100%;
            overflow-x:auto;
        }

        .pagination-wrap{
            margin-top:20px;
            display:flex;
            justify-content:center;
        }

        .pagination{
            display:flex;
            gap:8px;
            list-style:none;
            padding:0;
        }

        .pagination li a,
        .pagination li span{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:36px;
            height:36px;
            border-radius:8px;
            border:1px solid #ddd;
            background:#fff;
            color:#444;
            font-size:14px;
            padding:0 10px;
        }

        .pagination li.active span{
            background:#b9251d;
            color:#fff;
            border-color:#b9251d;
        }

        /* MOBILE TOPBAR & OVERLAY TETAP ADA, TAPI DISEMBUNYIKAN */
        .overlay{
            display:none;
        }

        .mobile-topbar{
            display:none;
        }

        .menu-toggle{
            display:none;
        }

        /* =========================
           LOGOUT ALERT / MODAL CUSTOM (DISAMAKAN DENGAN ADMIN)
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

        /* RESPONSIVE DIMATIKAN AGAR FIXED SEPERTI PERMINTAAN */
    </style>

    @stack('style')
</head>
<body>

<div class="overlay" id="overlay"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

    <div>
        <div class="logo">
            <img src="/images/redshuttle-logo.png" alt="Logo">
        </div>

        <div class="menu">
            <a href="{{ route('owner.dashboard') }}"
               class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-table-cells-large"></i>
                Data Lapang
            </a>

            <a href="{{ route('owner.riwayat.index') }}"
               class="{{ request()->routeIs('owner.riwayat.index') || request()->routeIs('owner.riwayat.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i>
                Riwayat Transaksi
            </a>
            
            <a href="{{ route('owner.users.index') }}"
               class="{{ request()->routeIs('owner.users.index') || request()->routeIs('owner.users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                Kelola User
            </a>

            <a href="{{ route('owner.log') }}"
               class="{{ request()->routeIs('owner.log') ? 'active' : '' }}">
                <i class="fa-solid fa-user-clock"></i>
                Log User
            </a>

            <a href="{{ route('owner.profile') }}"
               class="{{ request()->routeIs('owner.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i>
                Profile
            </a>
        </div>

        <!-- BANNER SEPERTI ADMIN -->
        <div class="sidebar-banner">
            <img src="/images/sidebar-banner.png" alt="Banner">
        </div>
    </div>

    <div>
        <!-- FORM LOGOUT (TETAP ADA, TIDAK DIHAPUS) -->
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

    {{-- tetap dipertahankan walau disembunyikan --}}
    <div class="mobile-topbar">
        <button class="menu-toggle" id="menuToggle">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="mobile-title">Owner Panel</div>
    </div>

    <div class="header">
        <h2>@yield('header', 'Owner Panel')</h2>

        <div class="welcome">
            Welcome back, {{ auth()->user()->name }} <br>
            <small style="font-weight:500;">
                {{ ucfirst(auth()->user()->role) }}
            </small>
        </div>
    </div>

    @yield('content')

</div>

<!-- ================= LOGOUT MODAL (DISAMAKAN DENGAN ADMIN) ================= -->
<div class="logout-modal" id="logoutModal">
    <div class="logout-modal-box">
        <div class="logout-icon">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>

        <div class="logout-title">
            Konfirmasi Logout
        </div>

        <div class="logout-text">
            Apakah Anda yakin ingin keluar dari sesi owner?<br>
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

<script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    if (menuToggle && sidebar && overlay) {
        menuToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    // ================= LOGOUT MODAL (SAMA KAYAK ADMIN) =================
    const logoutForm = document.getElementById('logoutForm');
    const openLogoutModal = document.getElementById('openLogoutModal');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    // Buka modal logout
    if (openLogoutModal) {
        openLogoutModal.addEventListener('click', function () {
            logoutModal.classList.add('show');
        });
    }

    // Tutup modal saat klik batal
    if (cancelLogout) {
        cancelLogout.addEventListener('click', function () {
            logoutModal.classList.remove('show');
        });
    }

    // Klik area gelap untuk tutup modal
    if (logoutModal) {
        logoutModal.addEventListener('click', function (e) {
            if (e.target === logoutModal) {
                logoutModal.classList.remove('show');
            }
        });
    }

    // Tekan ESC untuk tutup modal
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && logoutModal) {
            logoutModal.classList.remove('show');
        }
    });

    // Konfirmasi logout
    if (confirmLogout) {
        confirmLogout.addEventListener('click', function () {
            confirmLogout.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging out...';
            confirmLogout.disabled = true;

            if (openLogoutModal) {
                openLogoutModal.disabled = true;
            }

            logoutForm.submit();
        });
    }
</script>

@stack('script')
</body>
</html>