<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RiwayatTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $lapangans = Lapangan::orderBy('nama_arena', 'asc')->get();

        $query = Booking::with([
            'lapangan',
            'arena',
            'transaksi.kasir',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                  ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('lapangan_id')) {
            $query->where('lapangan_id', $request->lapangan_id);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_main', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_main', '<=', $request->tanggal_akhir);
        }

        $riwayats = $query->orderBy('created_at', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        return view('owner.riwayat.index', compact('riwayats', 'lapangans'));
    }

    public function cetakPdf(Request $request)
    {
        $query = Booking::with([
            'lapangan',
            'arena',
            'transaksi.kasir',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                  ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('lapangan_id')) {
            $query->where('lapangan_id', $request->lapangan_id);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_main', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_main', '<=', $request->tanggal_akhir);
        }

        $riwayats = $query->orderBy('tanggal_main', 'desc')
                          ->orderBy('jam_mulai', 'desc')
                          ->orderBy('kode_transaksi', 'desc')
                          ->get();

        $pdf = Pdf::loadView('owner.riwayat.pdf', compact('riwayats'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-transaksi-owner.pdf');
    }
}