<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\LogAktivitas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class RiwayatTransaksiController extends Controller
{
    /**
     * Tentukan nama kolom lapangan yang aman dipakai
     */
    private function getNamaLapanganColumn()
    {
        if (Schema::hasColumn('lapangan', 'nama_arena')) {
            return 'nama_arena';
        }

        if (Schema::hasColumn('lapangan', 'nama_lapangan')) {
            return 'nama_lapangan';
        }

        if (Schema::hasColumn('lapangan', 'nama')) {
            return 'nama';
        }

        return 'id'; // fallback biar gak error
    }

    /**
     * Ambil nama arena/lapangan yang aman
     */
    private function getNamaArena($lapangan)
    {
        if (!$lapangan) {
            return '-';
        }

        if (!empty($lapangan->nama_arena)) {
            return $lapangan->nama_arena;
        }

        if (!empty($lapangan->nama_lapangan)) {
            return $lapangan->nama_lapangan;
        }

        if (!empty($lapangan->nama)) {
            return $lapangan->nama;
        }

        return 'Arena';
    }

    /**
     * Base query riwayat transaksi
     */
    private function baseQuery()
    {
        return Booking::with([
            'lapangan' => function ($q) {
                $q->withTrashed();
            },
            'transaksi.user',
            'transaksi.kasir',
        ])->orderBy('created_at', 'desc');
    }

    /**
     * Terapkan filter untuk index & PDF
     */
    private function applyFilters($query, Request $request)
    {
        $arena = $request->get('arena', 'all');
        $tanggalDari = $request->get('tanggal_dari');
        $tanggalSampai = $request->get('tanggal_sampai');
        $search = trim((string) $request->get('search'));

        /**
         * FIX TANGGAL:
         * kalau user salah input (dari > sampai), swap otomatis
         */
        if ($tanggalDari && $tanggalSampai && $tanggalDari > $tanggalSampai) {
            [$tanggalDari, $tanggalSampai] = [$tanggalSampai, $tanggalDari];
        }

        /**
         * FILTER ARENA
         * NOTE: view pakai name="arena", jadi controller harus baca "arena"
         */
        if (!empty($arena) && $arena !== 'all') {
            $query->where('lapangan_id', $arena);
        }

        /**
         * FILTER TANGGAL TRANSAKSI DARI
         */
        if (!empty($tanggalDari)) {
            $query->whereHas('transaksi', function ($q) use ($tanggalDari) {
                $q->whereDate('tanggal_transaksi', '>=', $tanggalDari);
            });
        }

        /**
         * FILTER TANGGAL TRANSAKSI SAMPAI
         */
        if (!empty($tanggalSampai)) {
            $query->whereHas('transaksi', function ($q) use ($tanggalSampai) {
                $q->whereDate('tanggal_transaksi', '<=', $tanggalSampai);
            });
        }

        /**
         * SEARCH
         */
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('kode_transaksi', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhereHas('lapangan', function ($lap) use ($search) {
                        $lap->where(function ($sub) use ($search) {
                            if (Schema::hasColumn('lapangan', 'nama_arena')) {
                                $sub->orWhere('nama_arena', 'like', "%{$search}%");
                            }

                            if (Schema::hasColumn('lapangan', 'nama_lapangan')) {
                                $sub->orWhere('nama_lapangan', 'like', "%{$search}%");
                            }

                            if (Schema::hasColumn('lapangan', 'nama')) {
                                $sub->orWhere('nama', 'like', "%{$search}%");
                            }
                        });
                    })
                    ->orWhereHas('transaksi.user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('transaksi.kasir', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }

    /**
     * Riwayat transaksi admin
     */
    public function index(Request $request)
    {
        $query = $this->baseQuery();
        $query = $this->applyFilters($query, $request);

        $riwayat = $query->paginate(10)->withQueryString();

        /**
         * DATA DROPDOWN ARENA (AMAN)
         */
        $namaLapanganColumn = $this->getNamaLapanganColumn();
        $arenaList = Lapangan::orderBy($namaLapanganColumn, 'asc')->get();

        return view('admin.riwayat.index', compact('riwayat', 'arenaList'));
    }

    /**
     * Export PDF riwayat transaksi admin
     */
    public function exportPdf(Request $request)
    {
        $query = $this->baseQuery();
        $query = $this->applyFilters($query, $request);

        $riwayat = $query->get();

        /**
         * LOG AKTIVITAS ADMIN - CETAK PDF
         */
        if (class_exists(LogAktivitas::class)) {
            LogAktivitas::create([
                'user_id'    => Auth::id(),
                'aktivitas'  => 'Admin mencetak PDF riwayat transaksi',
                'waktu'      => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $pdf = Pdf::loadView('admin.riwayat.pdf', compact('riwayat'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('riwayat-transaksi-admin.pdf');
    }
}