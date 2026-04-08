<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ================= ADMIN =================
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\LapanganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RiwayatTransaksiController;

// ================= KASIR =================
use App\Http\Controllers\Kasir\KasirDashboardController;
use App\Http\Controllers\Kasir\KasirController;

// ================= OWNER =================
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Owner\RiwayatTransaksiController as OwnerRiwayatController;
use App\Http\Controllers\Owner\UserController as OwnerUserController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

/* ================= HOME ================= */
Route::get('/', function () {
    return view('auth.login');
});

/* ================= LOGIN ================= */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

/* ================= DASHBOARD REDIRECT ================= */
Route::middleware('auth')->get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'kasir' => redirect()->route('kasir.dashboard'),
        'owner' => redirect()->route('owner.dashboard'),
        default => abort(403),
    };
})->name('dashboard');

/* ================= ADMIN ================= */
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // ================= PROFILE ADMIN =================
        // route names:
        // - admin.profile
        // - admin.profile.update
        Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');

        // Realtime log admin
        Route::get('/log/realtime', [AdminDashboardController::class, 'realtimeLog'])->name('log.realtime');

        // CRUD Lapangan
        Route::resource('lapang', LapanganController::class);

        // CRUD User
        Route::resource('users', UserController::class);

        // ================= RIWAYAT TRANSAKSI ADMIN =================
        Route::get('/riwayat', [RiwayatTransaksiController::class, 'index'])->name('riwayat.index');
        Route::get('/riwayat/pdf', [RiwayatTransaksiController::class, 'exportPdf'])->name('riwayat.pdf');
        Route::put('/riwayat/{id}', [RiwayatTransaksiController::class, 'update'])
            ->whereNumber('id')
            ->name('riwayat.update');
    });

/* ================= KASIR ================= */
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        // Dashboard kasir
        Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');

        // Halaman lapangan
        Route::get('/lapang', [KasirController::class, 'lapang'])->name('lapang');

        // Jadwal lapangan
        Route::get('/jadwal/{id}', [KasirController::class, 'jadwal'])
            ->whereNumber('id')
            ->name('jadwal');

        // Form transaksi
        Route::get('/transaksi', [KasirController::class, 'create'])->name('transaksi');

        // Simpan transaksi
        Route::post('/transaksi', [KasirController::class, 'store'])->name('store');

        // Simpan booking manual
        Route::post('/booking-store', [KasirController::class, 'bookingStore'])->name('booking.store');

        // Riwayat transaksi kasir
        Route::get('/riwayat', [KasirController::class, 'riwayat'])->name('riwayat');

        // Update booking di riwayat kasir
        Route::put('/riwayat/{id}/update', [KasirController::class, 'updateBookingJadwal'])->name('riwayat.update');

        // Cetak struk kasir
        Route::get('/struk/{kode}', [KasirController::class, 'struk'])->name('struk');

        // Realtime log kasir
        Route::get('/log/realtime', function () {
            $logs = \App\Models\LogAktivitas::with('user')
                ->whereHas('user', function ($q) {
                    $q->where('role', 'kasir');
                })
                ->orderBy('waktu', 'desc')
                ->limit(7)
                ->get();

            return view('kasir.partials.log', compact('logs'));
        })->name('log.realtime');
    });

/* ================= OWNER ================= */
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');

        // ================= PROFILE OWNER =================
        // route names:
        // - owner.profile
        // - owner.profile.update
        Route::get('/profile', [OwnerController::class, 'profile'])->name('profile');
        Route::put('/profile', [OwnerController::class, 'updateProfile'])->name('profile.update');

        // Riwayat transaksi owner
        Route::get('/riwayat', [OwnerRiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('/riwayat/pdf', [OwnerRiwayatController::class, 'cetakPdf'])->name('riwayat.pdf');

        // Log user
        Route::get('/log', [OwnerController::class, 'log'])->name('log');

        /*
        ==================================================
        KELOLA USER OWNER (LENGKAP)
        ==================================================
        route names:
        - owner.users.index
        - owner.users.store
        - owner.users.update
        - owner.users.destroy
        */
        Route::get('/users', [OwnerUserController::class, 'index'])->name('users.index');
        Route::post('/users', [OwnerUserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [OwnerUserController::class, 'update'])
            ->whereNumber('id')
            ->name('users.update');
        Route::delete('/users/{id}', [OwnerUserController::class, 'destroy'])
            ->whereNumber('id')
            ->name('users.destroy');
    });

/* ================= LOGOUT ================= */
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');