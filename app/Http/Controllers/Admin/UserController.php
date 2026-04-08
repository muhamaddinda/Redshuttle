<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Throwable;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            // ADMIN HANYA BOLEH LIHAT KASIR
            ->where('role', 'kasir')

            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%");
                    // role gak perlu dicari lagi karena admin cuma lihat kasir
                });
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users'  => $users,
            'search' => $request->search,
            'status' => $request->status,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            // ADMIN CUMA BOLEH TAMBAH KASIR
            'role'     => 'required|in:kasir',
            'status'   => 'required|in:aktif,nonaktif',
        ], [
            'role.in' => 'Admin hanya dapat menambahkan user dengan role kasir.',
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                // Paksa role jadi kasir demi keamanan
                'role'     => 'kasir',
                'status'   => strtolower(trim($request->status)),
            ]);

            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id'   => auth()->id(),
                    'aktivitas' => 'Menambahkan user kasir: ' . $user->name,
                    'waktu'     => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User kasir berhasil ditambahkan');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()->route('admin.users.index')
                ->with('error', 'Gagal menambahkan user: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        // ADMIN HANYA BOLEH EDIT USER KASIR
        $user = User::where('role', 'kasir')->findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            // ADMIN CUMA BOLEH SET ROLE KASIR
            'role'     => 'required|in:kasir',
            'status'   => 'required|in:aktif,nonaktif',
        ], [
            'role.in' => 'Admin hanya dapat mengatur role kasir.',
        ]);

        try {
            DB::beginTransaction();

            $data = [
                'name'   => $request->name,
                'email'  => $request->email,
                // Paksa tetap kasir
                'role'   => 'kasir',
                'status' => strtolower(trim($request->status)),
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $oldName = $user->name;

            $user->update($data);

            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id'   => auth()->id(),
                    'aktivitas' => 'Mengupdate user kasir: ' . $oldName,
                    'waktu'     => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User kasir berhasil diupdate');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()->route('admin.users.index')
                ->with('error', 'Gagal mengupdate user: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // ADMIN HANYA BOLEH HAPUS KASIR
        $user = User::where('role', 'kasir')->findOrFail($id);

        // Tidak boleh hapus akun sendiri
        if (auth()->id() == $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        // ==============================
        // CEK APAKAH USER SUDAH PUNYA TRANSAKSI
        // ==============================
        $punyaTransaksi = DB::table('transaksi')
            ->where('id_user', $user->id)
            ->exists();

        if ($punyaTransaksi) {
            return redirect()->route('admin.users.index')
                ->with('error', 'User kasir tidak bisa dihapus karena sudah memiliki transaksi');
        }

        try {
            DB::beginTransaction();

            $namaUser = $user->name;

            // Jika suatu saat masih pakai Spatie, aman-kan detach role (opsional)
            if (method_exists($user, 'syncRoles')) {
                try {
                    $user->syncRoles([]);
                } catch (Throwable $e) {
                    // Abaikan jika tabel role memang tidak ada
                }
            }

            // Hapus log aktivitas milik user ini dulu (opsional tapi aman)
            if (method_exists($user, 'logs')) {
                $user->logs()->delete();
            }

            // Simpan log admin yang menghapus
            if (class_exists(LogAktivitas::class)) {
                LogAktivitas::create([
                    'user_id'   => auth()->id(),
                    'aktivitas' => 'Menghapus user kasir: ' . $namaUser,
                    'waktu'     => now(),
                ]);
            }

            $user->delete();

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User kasir berhasil dihapus');
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect()->route('admin.users.index')
                ->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }
}