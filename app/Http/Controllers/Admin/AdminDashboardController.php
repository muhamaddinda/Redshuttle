<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\Booking;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        /*
        ===============================
        LOG LOGIN ADMIN
        ===============================
        */
        if ($userId) {
            $today = Carbon::today();

            $sudahLoginHariIni = LogAktivitas::where('user_id', $userId)
                ->whereDate('waktu', $today)
                ->where('aktivitas', 'Admin login ke sistem')
                ->exists();

            if (!$sudahLoginHariIni) {
                LogAktivitas::create([
                    'user_id'   => $userId,
                    'aktivitas' => 'Admin login ke sistem',
                    'waktu'     => now()
                ]);
            }
        }

        /*
        ===============================
        LOG AKTIVITAS (FILTER ADMIN)
        ===============================
        */
        $logs = LogAktivitas::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'admin');
            })
            ->orderBy('waktu', 'desc')
            ->limit(15)
            ->get();

        /*
        ===============================
        TRANSAKSI TERBARU
        ===============================
        - Ambil dari BOOKING karena view dashboard pakai:
          $trx->lapangan
          $trx->transaksi->kasir
        - Hanya 1 data terbaru
        */
        $transaksiTerbaru = Booking::with([
                'lapangan',
                'transaksi.kasir'
            ])
            ->orderBy('created_at', 'desc')
            ->limit(1)
            ->get()
            ->map(function ($booking) {
                // Tambahkan field total_final TANPA merusak relasi asli
                $booking->total_final = $booking->total
                    ?? optional($booking->transaksi)->grand_total
                    ?? 0;

                return $booking;
            });

        /*
        ===============================
        STATISTIK
        ===============================
        */
        $totalUser      = User::count();
        $totalLapangan  = Lapangan::count();
        $totalTransaksi = Transaksi::count();

        $transaksiHariIni = Transaksi::whereDate('tanggal_transaksi', today())->count();

        $pendapatanHariIni = Transaksi::whereDate('tanggal_transaksi', today())
            ->sum('grand_total');

        /*
        ===============================
        RETURN
        ===============================
        */
        return view('admin.dashboard', compact(
            'totalUser',
            'totalLapangan',
            'totalTransaksi',
            'transaksiHariIni',
            'pendapatanHariIni',
            'logs',
            'transaksiTerbaru'
        ));
    }

    /*
    ===============================
    HALAMAN PROFILE ADMIN
    ===============================
    */
    public function profile()
    {
        $user = Auth::user();

        return view('admin.profile', compact('user'));
    }

    /*
    ===============================
    UPDATE PROFILE ADMIN
    - hanya bisa ubah:
      1. name
      2. email
      3. password
    ===============================
    */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id, 'id'),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan user lain.',

            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Update hanya field yang diizinkan
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Kalau password diisi, update password
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        /*
        ===============================
        LOG AKTIVITAS ADMIN
        ===============================
        */
        LogAktivitas::create([
            'user_id'   => $user->id,
            'aktivitas' => 'Admin memperbarui profil akun',
            'waktu'     => now(),
        ]);

        return redirect()
            ->route('admin.profile')
            ->with('success', 'Profile berhasil diperbarui.');
    }

    /*
    ===============================
    REALTIME LOG (FILTER ADMIN)
    ===============================
    */
    public function realtimeLog()
    {
        $logs = LogAktivitas::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'admin');
            })
            ->orderBy('waktu', 'desc')
            ->limit(15)
            ->get();

        return view('admin.partials.log', compact('logs'));
    }
}