<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Transaksi;
use App\Models\Lapangan;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class KasirDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        if (!$userId) {
            abort(403);
        }

        /*
        ===============================
        LOG LOGIN KASIR
        ===============================
        */
        $sudahLogin = LogAktivitas::where('user_id', $userId)
            ->whereDate('waktu', today())
            ->where('aktivitas', 'Kasir login ke sistem')
            ->exists();

        if (!$sudahLogin) {
            LogAktivitas::create([
                'user_id'   => $userId,
                'aktivitas' => 'Kasir login ke sistem',
                'waktu'     => now()
            ]);
        }

        /*
        ===============================
        LOG AKTIVITAS (FILTER KASIR)
        ===============================
        */
        $logs = LogAktivitas::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'kasir');
            })
            ->orderBy('waktu', 'desc')
            ->limit(10)
            ->get();

        /*
        ===============================
        TRANSAKSI TERBARU (1 DATA PALING BARU)
        ===============================
        */
        $transaksis = Booking::with(['lapangan', 'transaksi.kasir'])
            ->orderBy('created_at', 'desc')
            ->limit(1)
            ->get()
            ->map(function ($booking) {
                $booking->total_final = $booking->total
                    ?? optional($booking->transaksi)->grand_total
                    ?? 0;

                return $booking;
            });

        /*
        ===============================
        DATA LAPANG
        ===============================
        */
        $lapangans = Lapangan::latest()->get();

        /*
        ===============================
        DATA TAMBAHAN
        ===============================
        */
        $today = Carbon::now()->translatedFormat('l, d F Y');
        $time  = Carbon::now()->format('H:i');

        /*
        ===============================
        RETURN
        ===============================
        */
        return view('kasir.dashboard', [
            'logs'       => $logs,
            'transaksis' => $transaksis,
            'lapangans'  => $lapangans,
            'today'      => $today,
            'time'       => $time
        ]);
    }
}