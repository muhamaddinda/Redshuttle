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
    /*
    |==========================================================
    | DASHBOARD (Data Lapangan)
    |==========================================================
    */
    public function dashboard(Request $request)
    {
        $table = (new Lapangan)->getTable();
        $query = Lapangan::query();

        // SEARCH
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $query->where(function ($q) use ($search, $table) {
                $hasNamaArena  = Schema::hasColumn($table, 'nama_arena');
                $hasNamaLapang = Schema::hasColumn($table, 'nama_lapang');

                if ($hasNamaArena) {
                    $q->whereRaw("LOWER(nama_arena) LIKE ?", ["%{$search}%"]);
                }

                if ($hasNamaLapang) {
                    $hasNamaArena
                        ? $q->orWhereRaw("LOWER(nama_lapang) LIKE ?", ["%{$search}%"])
                        : $q->whereRaw("LOWER(nama_lapang) LIKE ?", ["%{$search}%"]);
                }
            });
        }

        // FILTER STATUS
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $lapangans = $query->latest()->paginate(8)->withQueryString();

        return view('owner.dashboard', compact('lapangans'));
    }

    /*
    |==========================================================
    | RIWAYAT TRANSAKSI
    |==========================================================
    */
    public function riwayat(Request $request)
    {
        $query = Transaksi::with(['lapangan', 'user']);

        if ($request->filled('lapangan_id')) {
            $query->where('lapangan_id', $request->lapangan_id);
        }

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $table  = (new Transaksi)->getTable();

            $query->where(function ($q) use ($search, $table) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%');

                if (Schema::hasColumn($table, 'nama_pelanggan')) {
                    $q->orWhere('nama_pelanggan', 'like', '%' . $search . '%');
                }

                if (Schema::hasColumn($table, 'no_hp')) {
                    $q->orWhere('no_hp', 'like', '%' . $search . '%');
                }
            });
        }

        $riwayats = $query->orderBy('tanggal_transaksi', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        $lapangans = Lapangan::all();

        return view('owner.riwayat.index', compact('riwayats', 'lapangans'));
    }

    /*
    |==========================================================
    | KELOLA USER
    |==========================================================
    */
    public function users(Request $request)
    {
        $query = User::query();

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('role', 'like', '%' . $search . '%');
            });
        }

        // FILTER ROLE
        $query->when($request->filled('role'), function ($q) use ($request) {
            // Ada filter role spesifik dari dropdown
            $q->where('role', $request->role);
        }, function ($q) {
            // Default: exclude owner
            $q->whereIn('role', ['admin', 'kasir']);
        });

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('owner.users.index', compact('users'));
    }

    /*
    |==========================================================
    | LOG AKTIVITAS
    |==========================================================
    */
    public function log(Request $request)
{
    $query = LogAktivitas::with('user');

    // SEARCH aktivitas
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('aktivitas', 'like', '%' . $search . '%')
              ->orWhereHas('user', function ($u) use ($search) {
                  $u->where('name', 'like', '%' . $search . '%');
              });
        });
    }

    // FILTER TANGGAL
    if ($request->filled('tanggal_awal')) {
        $query->whereDate('waktu', '>=', $request->tanggal_awal);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('waktu', '<=', $request->tanggal_akhir);
    }

    // FILTER ROLE
    if ($request->filled('role') && $request->role !== 'all') {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('role', $request->role);
        });
    }

    $logs = $query->latest('waktu')
                  ->paginate(12)
                  ->withQueryString();

    return view('owner.log', compact('logs'));
}
    /*
    |==========================================================
    | PROFILE
    |==========================================================
    */
    public function profile()
    {
        $user = Auth::user();
        return view('owner.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'current_password' => ['nullable', 'required_with:password'],
            'password'         => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (!empty($validated['password'])) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        try {
            LogAktivitas::create([
                'user_id'   => $user->id,
                'aktivitas' => 'Owner memperbarui profil akun',
                'waktu'     => now(),
            ]);
        } catch (\Exception $e) {}

        return redirect()->route('owner.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}