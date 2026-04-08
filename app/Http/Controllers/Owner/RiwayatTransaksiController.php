<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RiwayatTransaksiController extends Controller
{
    /**
     * ==========================================
     * HALAMAN RIWAYAT TRANSAKSI OWNER
     * ==========================================
     */
    public function index(Request $request)
    {
        /*
        ==========================================
        AMBIL DATA LAPANGAN UNTUK FILTER
        ==========================================
        */
        $lapangans = Lapangan::orderBy('nama_arena', 'asc')->get();

        /*
        ==========================================
        QUERY UTAMA
        - pakai Booking agar data lengkap seperti admin
        - join relasi ke lapangan + transaksi + kasir
        ==========================================
        */
        $query = Booking::with([
            'lapangan',
            'arena',
            'transaksi.kasir',
        ]);

        /*
        ==========================================
        FILTER SEARCH
        Cari:
        - kode_transaksi
        - nama_pelanggan
        - no_hp
        ==========================================
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                  ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        /*
        ==========================================
        FILTER ARENA / LAPANGAN
        ==========================================
        */
        if ($request->filled('lapangan_id')) {
            $query->where('lapangan_id', $request->lapangan_id);
        }

        /*
        ==========================================
        FILTER TANGGAL
        - pakai tanggal_main karena sumber data booking
        ==========================================
        */
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_main', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_main', '<=', $request->tanggal_akhir);
        }

        /*
        ==========================================
        ORDER DATA TERBARU
        ==========================================
        */
        $riwayats = $query->orderBy('created_at', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        /*
        ==========================================
        RETURN VIEW
        ==========================================
        */
        return view('owner.riwayat.index', compact('riwayats', 'lapangans'));
    }

    /**
     * ==========================================
     * CETAK PDF RIWAYAT TRANSAKSI OWNER
     * ==========================================
     */
    public function cetakPdf(Request $request)
    {
        $query = Booking::with([
            'lapangan',
            'arena',
            'transaksi.kasir',
        ]);

        /*
        ==========================================
        FILTER SEARCH
        ==========================================
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                  ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        /*
        ==========================================
        FILTER ARENA
        ==========================================
        */
        if ($request->filled('lapangan_id')) {
            $query->where('lapangan_id', $request->lapangan_id);
        }

        /*
        ==========================================
        FILTER TANGGAL
        ==========================================
        */
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_main', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_main', '<=', $request->tanggal_akhir);
        }

        /*
        ==========================================
        AMBIL DATA
        ==========================================
        */
        $riwayats = $query->orderBy('tanggal_main', 'desc')
                          ->orderBy('jam_mulai', 'desc')
                          ->orderBy('kode_transaksi', 'desc')
                          ->get();

        /*
        ==========================================
        PDF
        ==========================================
        */
        $pdf = Pdf::loadView('owner.riwayat.pdf', compact('riwayats'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-transaksi-owner.pdf');
    }
}