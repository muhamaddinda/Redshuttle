<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LogAktivitas;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Throwable;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%")
                      ->orWhere('role', 'like', "%{$request->search}%");
                });
            })
            ->when($request->role, function ($q) use ($request) {
                // Filter role spesifik dari dropdown
                $q->where('role', $request->role);
            }, function ($q) {
                // Default: tampilkan admin & kasir saja (exclude owner)
                $q->whereIn('role', ['admin', 'kasir']);
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.users.index', [
            'users'  => $users,
            'search' => $request->search,
            'role'   => $request->role,
            'status' => $request->status,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,kasir,owner',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => strtolower(trim($request->role)),
                'status'   => strtolower(trim($request->status)),
            ]);

            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id'   => auth()->id(),
                    'aktivitas' => 'Owner menambahkan user: ' . $user->name . ' (' . $user->role . ')',
                    'waktu'     => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('owner.users.index')
                ->with('success', 'User berhasil ditambahkan');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()->route('owner.users.index')
                ->with('error', 'Gagal menambahkan user');
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,kasir,owner',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        try {
            DB::beginTransaction();

            $oldName = $user->name;
            $oldRole = $user->role;

            $data = [
                'name'   => $request->name,
                'email'  => $request->email,
                'role'   => strtolower(trim($request->role)),
                'status' => strtolower(trim($request->status)),
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id'   => auth()->id(),
                    'aktivitas' => 'Owner mengupdate user: ' . $oldName . ' (' . $oldRole . ' -> ' . $user->role . ')',
                    'waktu'     => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('owner.users.index')
                ->with('success', 'User berhasil diupdate');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()->route('owner.users.index')
                ->with('error', 'Gagal mengupdate user');
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Tidak boleh hapus akun sendiri
        if (auth()->id() == $user->id) {
            return redirect()->route('owner.users.index')
                ->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        // Tidak boleh hapus user dengan role owner
        if (strtolower($user->role) === 'owner') {
            return redirect()->route('owner.users.index')
                ->with('error', 'User owner tidak dapat dihapus');
        }

        // Cek apakah user punya transaksi
        $punyaTransaksi = Transaksi::where('id_user', $user->id)->exists();

        if ($punyaTransaksi) {
            return redirect()->route('owner.users.index')
                ->with('error', 'User tidak dapat dihapus karena memiliki transaksi');
        }

        try {
            DB::beginTransaction();

            $namaUser = $user->name;
            $roleUser = $user->role;

            if (method_exists($user, 'syncRoles')) {
                try {
                    $user->syncRoles([]);
                } catch (Throwable $e) {
                    // abaikan
                }
            }

            if (method_exists($user, 'logs')) {
                $user->logs()->delete();
            }

            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id'   => auth()->id(),
                    'aktivitas' => 'Owner menghapus user: ' . $namaUser . ' (' . $roleUser . ')',
                    'waktu'     => now(),
                ]);
            }

            $user->delete();

            DB::commit();

            return redirect()->route('owner.users.index')
                ->with('success', 'User berhasil dihapus');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()->route('owner.users.index')
                ->with('error', 'Gagal menghapus user');
        }
    }
}