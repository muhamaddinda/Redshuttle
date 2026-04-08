<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Lapangan::query();

        /*
        ==================================================
        SEARCH
        ==================================================
        FIX:
        - Blade kamu pakai nama_arena
        - Tapi untuk aman, kalau database lama masih pakai nama_lapang,
          kita cek dulu kolom yang tersedia.
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $hasNamaArena  = Schema::hasColumn('lapangan', 'nama_arena');
                $hasNamaLapang = Schema::hasColumn('lapangan', 'nama_lapang');

                if ($hasNamaArena) {
                    $q->where('nama_arena', 'like', '%' . $search . '%');
                }

                if ($hasNamaLapang) {
                    if ($hasNamaArena) {
                        $q->orWhere('nama_lapang', 'like', '%' . $search . '%');
                    } else {
                        $q->where('nama_lapang', 'like', '%' . $search . '%');
                    }
                }
            });
        }

        /*
        ==================================================
        SORT SESUAI ABJAD
        ==================================================
        support:
        - az = A-Z
        - za = Z-A
        default = az
        */
        $sort = $request->get('sort', 'az');

        $hasNamaArena  = Schema::hasColumn('lapangan', 'nama_arena');
        $hasNamaLapang = Schema::hasColumn('lapangan', 'nama_lapang');

        if ($hasNamaArena) {
            if ($sort === 'za') {
                $query->orderBy('nama_arena', 'desc');
            } else {
                $query->orderBy('nama_arena', 'asc');
            }
        } elseif ($hasNamaLapang) {
            if ($sort === 'za') {
                $query->orderBy('nama_lapang', 'desc');
            } else {
                $query->orderBy('nama_lapang', 'asc');
            }
        } else {
            /*
            fallback kalau dua-duanya gak ada
            */
            $query->latest();
        }

        $lapangans = $query->paginate(8)->withQueryString();

        return view('owner.dashboard', compact('lapangans'));
    }

    public function riwayat(Request $request)
    {
        /*
        ==================================================
        RELASI
        ==================================================
        - Tetap pakai 'lapangan' & 'user' agar kompatibel
          dengan code lama karena di model Transaksi sudah
          kita buat alias relasinya.
        */
        $query = Transaksi::with(['lapangan', 'user']);

        /*
        ==================================================
        FILTER LAPANGAN
        ==================================================
        - Tetap dipertahankan
        - Dibikin lebih aman kalau kolom lapangan_id memang ada
        */
        if ($request->filled('lapangan_id')) {
            if (Schema::hasColumn('transaksis', 'lapangan_id')) {
                $query->where('lapangan_id', $request->lapangan_id);
            } elseif (Schema::hasColumn('transaksi', 'lapangan_id')) {
                $query->where('lapangan_id', $request->lapangan_id);
            }
        }

        /*
        ==================================================
        FILTER TANGGAL
        ==================================================
        FIX:
        - dari tanggal_main -> tanggal_transaksi
        */
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_akhir);
        }

        /*
        ==================================================
        SEARCH
        ==================================================
        - kode_transaksi aman
        - kalau ada nama_pelanggan / no_hp di tabel, ikut dicari
        - kalau gak ada, gak bikin error
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%');

                if (Schema::hasColumn('transaksis', 'nama_pelanggan') || Schema::hasColumn('transaksi', 'nama_pelanggan')) {
                    $q->orWhere('nama_pelanggan', 'like', '%' . $search . '%');
                }

                if (Schema::hasColumn('transaksis', 'no_hp') || Schema::hasColumn('transaksi', 'no_hp')) {
                    $q->orWhere('no_hp', 'like', '%' . $search . '%');
                }
            });
        }

        /*
        ==================================================
        ORDER DATA
        ==================================================
        Lebih aman pakai tanggal_transaksi
        */
        $riwayats = $query->orderBy('tanggal_transaksi', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        $lapangans = Lapangan::all();

        /*
        ==================================================
        FIX PATH VIEW
        ==================================================
        File kamu ada di:
        resources/views/owner/riwayat/index.blade.php
        */
        return view('owner.riwayat.index', compact('riwayats', 'lapangans'));
    }

    public function users(Request $request)
    {
        $query = User::query();

        /*
        ==================================================
        SEARCH USER
        ==================================================
        - cari berdasarkan nama, email, role
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('role', 'like', '%' . $search . '%');
            });
        }

        /*
        ==================================================
        FILTER ROLE
        ==================================================
        - support admin / kasir / owner
        */
        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        /*
        ==================================================
        SORT USER
        ==================================================
        support:
        - terbaru
        - terlama
        - az
        - za
        */
        $sort = $request->get('sort', 'terbaru');

        if ($sort === 'terlama') {
            $query->oldest();
        } elseif ($sort === 'az') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'za') {
            $query->orderBy('name', 'desc');
        } else {
            $query->latest();
        }

        $users = $query->paginate(10)->withQueryString();

        /*
        ==================================================
        VIEW OWNER USERS
        ==================================================
        File harus ada di:
        resources/views/owner/users/index.blade.php
        */
        return view('owner.users.index', compact('users'));
    }

    public function log(Request $request)
    {
        $query = LogAktivitas::with('user');

        /*
        ==================================================
        SEARCH LOG
        ==================================================
        */
        if ($request->filled('search')) {
            $query->where('aktivitas', 'like', '%' . $request->search . '%');
        }

        /*
        ==================================================
        FILTER TANGGAL
        ==================================================
        */
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('waktu', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('waktu', '<=', $request->tanggal_akhir);
        }

        /*
        ==================================================
        FILTER ROLE USER
        ==================================================
        */
        if ($request->filled('role') && $request->role != 'all') {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        /*
        ==================================================
        SORT LOG BERDASARKAN WAKTU TERBARU
        ==================================================
        */
        $logs = $query->latest('waktu')->paginate(12)->withQueryString();

        return view('owner.log', compact('logs'));
    }

    /*
    ==================================================
    PROFILE OWNER
    ==================================================
    - Halaman profile owner
    */
    public function profile()
    {
        $user = Auth::user();

        return view('owner.profile', compact('user'));
    }

    /*
    ==================================================
    UPDATE PROFILE OWNER
    ==================================================
    - Bisa update nama, email, password
    - Password opsional (kalau kosong, tidak diubah)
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
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'current_password' => ['nullable', 'required_with:password'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan user lain.',
            'current_password.required_with' => 'Password lama wajib diisi jika ingin mengganti password.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        /*
        ==================================================
        CEK PASSWORD LAMA JIKA USER MAU GANTI PASSWORD
        ==================================================
        */
        if (!empty($validated['password'])) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                    ->withInput();
            }

            $user->password = Hash::make($validated['password']);
        }

        /*
        ==================================================
        UPDATE NAMA & EMAIL
        ==================================================
        */
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        /*
        ==================================================
        LOG AKTIVITAS (AMAN JIKA TABEL ADA)
        ==================================================
        */
        try {
            LogAktivitas::create([
                'user_id'   => $user->id,
                'aktivitas' => 'Owner memperbarui profil akun',
                'waktu'     => now(),
            ]);
        } catch (\Exception $e) {
            // biarkan lanjut walau log gagal, supaya profile tetap keupdate
        }

        return redirect()
            ->route('owner.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}