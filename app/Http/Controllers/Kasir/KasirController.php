<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\Booking;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirController extends Controller
{
    /* ================= DAFTAR LAPANGAN & TRANSAKSI TERBARU ================= */
    public function lapang()
    {
        $lapangans = Lapangan::latest()->get();
        $transaksis = $this->getLatestBookingTransaksi();
        return view('kasir.transaksi', compact('lapangans', 'transaksis'));
    }

    /* ================= JADWAL LAPANGAN ================= */
    public function jadwal(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $filter = $request->get('filter', 'tanggal');
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $now = now();

        $query = Booking::where('lapangan_id', $id);

        if ($filter !== 'all') {
            $query->whereDate('tanggal_main', $tanggal);
        }

        $bookings = $query
            ->orderBy('tanggal_main', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get()
            ->map(function ($b) use ($now) {
                $today = $now->toDateString();

                $bookingDate = $b->tanggal_main instanceof \Carbon\Carbon
                    ? $b->tanggal_main->format('Y-m-d')
                    : \Carbon\Carbon::parse($b->tanggal_main)->format('Y-m-d');

                if ($bookingDate > $today) {
                    $b->status = 'menunggu';
                } elseif ($bookingDate < $today) {
                    $b->status = 'selesai';
                } else {
                    $mulai = \Carbon\Carbon::parse($bookingDate . ' ' . $b->jam_mulai);
                    $selesai = \Carbon\Carbon::parse($bookingDate . ' ' . $b->jam_selesai);

                    if ($now->gte($selesai)) {
                        $b->status = 'selesai';
                    } elseif ($now->gte($mulai) && $now->lt($selesai)) {
                        $b->status = 'bermain';
                    } else {
                        $b->status = 'menunggu';
                    }
                }

                return $b;
            });

        /*
        ============================================================
        DATA BOOKING SEMUA TANGGAL UNTUK KEPERLUAN DISABLE SLOT MODAL
        ============================================================
        Supaya saat tanggal di modal diganti, jam terbooking tetap bisa ketandai
        */
        $allBookingsForLapangan = Booking::where('lapangan_id', $id)
            ->orderBy('tanggal_main', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $bookingsByDate = [];
        foreach ($allBookingsForLapangan as $b) {
            $tgl = $b->tanggal_main instanceof \Carbon\Carbon
                ? $b->tanggal_main->format('Y-m-d')
                : \Carbon\Carbon::parse($b->tanggal_main)->format('Y-m-d');

            if (!isset($bookingsByDate[$tgl])) {
                $bookingsByDate[$tgl] = [];
            }

            $bookingsByDate[$tgl][] = [
                'jam_mulai' => substr($b->jam_mulai, 0, 5),
                'jam_selesai' => substr($b->jam_selesai, 0, 5),
            ];
        }

        /*
        ============================================================
        JAM TERPAKAI UNTUK TANGGAL AKTIF (BIAR VIEW TETAP COMPATIBLE)
        ============================================================
        Dipertahankan walau sekarang view udah pakai jam custom
        */
        $jamTerpakai = [];
        $bookingsTanggalAktif = $allBookingsForLapangan->filter(function ($b) use ($tanggal) {
            $tgl = $b->tanggal_main instanceof \Carbon\Carbon
                ? $b->tanggal_main->format('Y-m-d')
                : \Carbon\Carbon::parse($b->tanggal_main)->format('Y-m-d');

            return $tgl === $tanggal;
        });

        foreach ($bookingsTanggalAktif as $b) {
            $start = Carbon::createFromFormat('H:i:s', strlen($b->jam_mulai) === 5 ? $b->jam_mulai . ':00' : $b->jam_mulai);
            $end = Carbon::createFromFormat('H:i:s', strlen($b->jam_selesai) === 5 ? $b->jam_selesai . ':00' : $b->jam_selesai);

            $cursor = $start->copy()->startOfHour();

            while ($cursor->lt($end)) {
                $jamTerpakai[] = $cursor->format('H:00');
                $cursor->addHour();
            }
        }

        $jamTerpakai = array_values(array_unique($jamTerpakai));

        return view('kasir.jadwal', compact(
            'lapangan',
            'bookings',
            'tanggal',
            'filter',
            'jamTerpakai',
            'bookingsByDate'
        ));
    }

    /* ================= TRANSAKSI ================= */
    public function create()
    {
        $lapangans = Lapangan::latest()->get();
        $transaksis = $this->getLatestBookingTransaksi();
        return view('kasir.transaksi', compact('lapangans', 'transaksis'));
    }

    public function store(Request $request)
    {
        $trx = Transaksi::create($request->all());

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aktivitas' => 'Kasir membuat transaksi manual #' . ($trx->kode_transaksi ?? $trx->id),
            'waktu'     => now()
        ]);

        return redirect()->route('kasir.struk', $trx->id);
    }

    /* ================= STRUK ================= */
    public function struk($kode)
    {
        $trx = Transaksi::where('kode_transaksi', $kode)->firstOrFail();
        $booking = Booking::with('lapangan')->where('kode_transaksi', $kode)->first();
        return view('kasir.struk', compact('trx', 'booking'));
    }

    /* ================= RIWAYAT ================= */
    public function riwayat()
    {
        $now = now();

        $transaksi = Booking::with(['lapangan', 'transaksi.kasir'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($booking) use ($now) {
                $booking->total_final = $booking->total ?? optional($booking->transaksi)->grand_total ?? 0;

                // hitung status realtime
                $today = $now->toDateString();
                $bookingDate = $booking->tanggal_main ? $booking->tanggal_main->format('Y-m-d') : null;

                if ($bookingDate && $bookingDate > $today) {
                    $booking->status_realtime = 'menunggu';
                } elseif ($bookingDate && $bookingDate < $today) {
                    $booking->status_realtime = 'selesai';
                } else {
                    $mulai = \Carbon\Carbon::parse($bookingDate . ' ' . $booking->jam_mulai);
                    $selesai = \Carbon\Carbon::parse($bookingDate . ' ' . $booking->jam_selesai);

                    if ($now->gte($selesai)) {
                        $booking->status_realtime = 'selesai';
                    } elseif ($now->gte($mulai) && $now->lt($selesai)) {
                        $booking->status_realtime = 'bermain';
                    } else {
                        $booking->status_realtime = 'menunggu';
                    }
                }

                $booking->can_edit = $booking->status_realtime === 'menunggu';

                $durasiMenit = (strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai)) / 60;
                $booking->durasi_jam = max(1, $durasiMenit / 60);

                return $booking;
            });

        return view('kasir.riwayat', compact('transaksi'));
    }

    /* ================= UPDATE JADWAL BOOKING ================= */
    public function updateBookingJadwal(Request $request, $id)
    {
        $request->validate([
            'tanggal_main' => 'required|date',
            'jam_mulai'    => 'required|date_format:H:i',
        ]);

        $booking = Booking::with(['lapangan', 'transaksi'])->findOrFail($id);
        $now = now();
        $today = $now->toDateString();
        $bookingDate = $booking->tanggal_main ? $booking->tanggal_main->format('Y-m-d') : null;

        // hitung status realtime
        if ($bookingDate && $bookingDate > $today) {
            $statusRealtime = 'menunggu';
        } elseif ($bookingDate && $bookingDate < $today) {
            $statusRealtime = 'selesai';
        } else {
            $mulai = \Carbon\Carbon::parse($bookingDate . ' ' . $booking->jam_mulai);
            $selesai = \Carbon\Carbon::parse($bookingDate . ' ' . $booking->jam_selesai);

            if ($now->gte($selesai)) {
                $statusRealtime = 'selesai';
            } elseif ($now->gte($mulai) && $now->lt($selesai)) {
                $statusRealtime = 'bermain';
            } else {
                $statusRealtime = 'menunggu';
            }
        }

        if ($statusRealtime !== 'menunggu') {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Booking tidak bisa diedit karena sudah bermain / selesai.');
        }

        if ($request->tanggal_main < $today) {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Tanggal booking tidak boleh tanggal yang sudah lewat.');
        }

        if ($request->tanggal_main == $today && $request->jam_mulai <= $now->format('H:i')) {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Jam mulai tidak boleh jam yang sudah lewat.');
        }

        $durasiDetik = strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai);
        if ($durasiDetik <= 0) {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Data booking lama tidak valid.');
        }

        $jamMulaiBaru = $request->jam_mulai;
        $jamSelesaiBaru = date('H:i', strtotime($jamMulaiBaru) + $durasiDetik);

        // validasi operasional 07:00 - 23:00
        if ($jamMulaiBaru < '07:00' || $jamMulaiBaru > '22:59') {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Jam mulai hanya boleh antara 07:00 - 22:59.');
        }

        if ($jamSelesaiBaru > '23:00') {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Jam selesai melebihi batas operasional (maksimal 23:00).');
        }

        $bentrok = Booking::where('lapangan_id', $booking->lapangan_id)
            ->where('tanggal_main', $request->tanggal_main)
            ->where('id', '!=', $booking->id)
            ->where(function ($q) use ($jamMulaiBaru, $jamSelesaiBaru) {
                $q->where('jam_mulai', '<', $jamSelesaiBaru)
                  ->where('jam_selesai', '>', $jamMulaiBaru);
            })
            ->exists();

        if ($bentrok) {
            return redirect()->route('kasir.riwayat')
                ->with('error', 'Jadwal bentrok. Pilih tanggal / jam lain yang masih kosong.');
        }

        DB::beginTransaction();

        try {
            $tanggalLama = $booking->tanggal_main->format('d-m-Y');
            $jamLama     = substr($booking->jam_mulai, 0, 5) . ' - ' . substr($booking->jam_selesai, 0, 5);

            $booking->update([
                'tanggal_main' => $request->tanggal_main,
                'jam_mulai'    => $jamMulaiBaru,
                'jam_selesai'  => $jamSelesaiBaru,
            ]);

            LogAktivitas::create([
                'user_id'   => Auth::id(),
                'aktivitas' => 'Kasir mengubah jadwal booking ' . $booking->kode_transaksi .
                    ' | Arena: ' . (optional($booking->lapangan)->nama_arena ?? '-') .
                    ' | Dari: ' . $tanggalLama . ' (' . $jamLama . ')' .
                    ' | Menjadi: ' . Carbon::parse($request->tanggal_main)->format('d-m-Y') .
                    ' (' . $jamMulaiBaru . ' - ' . $jamSelesaiBaru . ')',
                'waktu'     => now()
            ]);

            DB::commit();

            return redirect()->route('kasir.riwayat')
                ->with('success', 'Jadwal booking berhasil diubah. Harga tetap, arena tetap.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->route('kasir.riwayat')
                ->with('error', 'Gagal mengubah jadwal booking: ' . $e->getMessage());
        }
    }

    /* ================= BOOKING BARU ================= */
    public function bookingStore(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp'          => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'lapangan_id'    => 'required|exists:lapangans,id',
            'tanggal_main'   => 'required|date',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i',
            'bayar'          => 'required|numeric|min:0'
        ]);

        $lapangan = Lapangan::findOrFail($request->lapangan_id);
        $now = now();

        if ($request->tanggal_main < $now->toDateString()) {
            return response()->json(['success' => false, 'msg' => 'Tanggal booking sudah lewat.']);
        }

        if ($request->tanggal_main == $now->toDateString() && $request->jam_mulai <= $now->format('H:i')) {
            return response()->json(['success' => false, 'msg' => 'Jam mulai sudah lewat.']);
        }

        // validasi jam operasional
        if ($request->jam_mulai < '07:00' || $request->jam_mulai > '22:59') {
            return response()->json(['success' => false, 'msg' => 'Jam mulai hanya boleh antara 07:00 sampai 22:59.']);
        }

        if ($request->jam_selesai <= $request->jam_mulai) {
            return response()->json(['success' => false, 'msg' => 'Jam selesai harus lebih besar dari jam mulai.']);
        }

        if ($request->jam_selesai > '23:00') {
            return response()->json(['success' => false, 'msg' => 'Jam selesai melebihi batas operasional (maksimal 23:00).']);
        }

        $durasiMenit = (strtotime($request->jam_selesai) - strtotime($request->jam_mulai)) / 60;
        if ($durasiMenit <= 0) {
            return response()->json(['success' => false, 'msg' => 'Jam selesai harus lebih besar dari jam mulai.']);
        }

        // maksimal 10 jam
        if ($durasiMenit > 600) {
            return response()->json(['success' => false, 'msg' => 'Durasi maksimal 10 jam.']);
        }

        $bentrok = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal_main', $request->tanggal_main)
            ->where(function ($q) use ($request) {
                $q->where('jam_mulai', '<', $request->jam_selesai)
                  ->where('jam_selesai', '>', $request->jam_mulai);
            })
            ->exists();

        if ($bentrok) {
            return response()->json(['success' => false, 'msg' => 'Jam tersebut sudah dibooking. Silakan pilih jam lain.']);
        }

        /*
        ============================================================
        HARGA PROPORSIONAL BERDASARKAN MENIT
        ============================================================
        - kalau 1 jam penuh = harga_per_jam
        - kalau ada menit custom, tetap aman dihitung proporsional
        - tapi view lu sekarang durasinya memang pilihannya 1-10 jam
        - ini sengaja dibikin fleksibel biar gak error kalau nanti ada edit custom
        */
        $total = (int) round(($lapangan->harga_per_jam / 60) * $durasiMenit);

        if ($request->bayar < $total) {
            return response()->json(['success' => false, 'msg' => 'Uang bayar kurang dari total transaksi.']);
        }

        $kembalian = $request->bayar - $total;
        $kode = 'TRX' . date('YmdHis') . rand(100, 999);

        DB::beginTransaction();

        try {
            $booking = Booking::create([
                'kode_transaksi'  => $kode,
                'lapangan_id'     => $request->lapangan_id,
                'nama_pelanggan'  => $request->nama_pelanggan,
                'no_hp'           => $request->no_hp,
                'tanggal_main'    => $request->tanggal_main,
                'jam_mulai'       => $request->jam_mulai,
                'jam_selesai'     => $request->jam_selesai,
                'total'           => $total,
                'status'          => 'menunggu'
            ]);

            $trx = Transaksi::create([
                'kode_transaksi'     => $kode,
                'id_user'            => Auth::id(),
                'tanggal_transaksi'  => now()->toDateString(),
                'grand_total'        => $total,
                'uang_bayar'         => $request->bayar,
                'uang_kembali'       => $kembalian
            ]);

            LogAktivitas::create([
                'user_id'   => Auth::id(),
                'aktivitas' => 'Kasir membuat booking ' . $lapangan->nama_arena . ' untuk ' . $request->nama_pelanggan . ' (' . $request->jam_mulai . ' - ' . $request->jam_selesai . ')',
                'waktu'     => now()
            ]);

            LogAktivitas::create([
                'user_id'   => Auth::id(),
                'aktivitas' => 'Kasir mencatat transaksi #' . $kode . ' total Rp ' . number_format($total, 0, ',', '.'),
                'waktu'     => now()
            ]);

            DB::commit();

            return response()->json([
                'success'    => true,
                'kode'       => $trx->kode_transaksi,
                'booking_id' => $booking->id ?? null,
                'msg'        => 'Pembayaran berhasil, booking tersimpan.',
                'total'      => $total,
                'bayar'      => $request->bayar,
                'kembalian'  => $kembalian
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'msg' => 'Gagal menyimpan transaksi: ' . $e->getMessage()]);
        }
    }

    /* ================= HELPER PRIVATE ================= */
    private function getLatestBookingTransaksi()
    {
        return Booking::with(['lapangan', 'transaksi'])
            ->orderBy('tanggal_main', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->limit(1)
            ->get()
            ->map(function ($booking) {
                $booking->total_final = $booking->total ?? optional($booking->transaksi)->grand_total ?? 0;
                return $booking;
            });
    }
}