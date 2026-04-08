<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    /* =================================================
        INDEX (LIST DATA + FILTER)
    ================================================= */
    public function index(Request $request)
    {
        $query = Lapangan::query();

        // 🔍 Search nama arena
        if ($request->filled('search')) {
            $query->where('nama_arena', 'like', '%' . $request->search . '%');
        }

        // 🔽 Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 📄 Pagination
        $lapangans = $query->latest()->paginate(10)->withQueryString();

        return view('admin.lapang.index', compact('lapangans'));
    }


    /* =================================================
        STORE (TAMBAH DATA)
    ================================================= */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_arena'     => 'required|string|max:255',
            'harga_per_jam'  => 'required|numeric',
            'status'         => 'required|in:aktif,nonaktif',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 📸 Upload foto
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('arena', 'public');
        }

        $lapangan = Lapangan::create($data);

        // 📝 Log aktivitas
        if (class_exists(LogAktivitas::class)) {
            LogAktivitas::create([
                'user_id'   => Auth::id(),
                'aktivitas' => 'Menambahkan arena: ' . $lapangan->nama_arena,
                'waktu'     => now()
            ]);
        }

        return back()->with('success', 'Arena berhasil ditambahkan');
    }


    /* =================================================
        UPDATE
    ================================================= */
    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $data = $request->validate([
            'nama_arena'     => 'required|string|max:255',
            'harga_per_jam'  => 'required|numeric',
            'status'         => 'required|in:aktif,nonaktif',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 📸 Update foto
        if ($request->hasFile('foto')) {

            // hapus lama
            if ($lapangan->foto && Storage::disk('public')->exists($lapangan->foto)) {
                Storage::disk('public')->delete($lapangan->foto);
            }

            $data['foto'] = $request->file('foto')->store('arena', 'public');
        }

        $oldName = $lapangan->nama_arena;

        $lapangan->update($data);

        // 📝 Log aktivitas
        if (class_exists(LogAktivitas::class)) {
            LogAktivitas::create([
                'user_id'   => Auth::id(),
                'aktivitas' => 'Mengupdate arena: ' . $oldName,
                'waktu'     => now()
            ]);
        }

        return back()->with('success', 'Arena berhasil diupdate');
    }


    /* =================================================
        DELETE
    ================================================= */
        public function destroy($id)
        {
            $lapangan = Lapangan::findOrFail($id);
            $nama = $lapangan->nama_arena;

            if ($lapangan->booking()->exists()) {
                $lapangan->delete();
                return back()->with('success', 'Arena berhasil diarsipkan karena sudah mempunyai data transaksi');

                if (class_exists(LogAktivitas::class)) {
                    LogAktivitas::create([
                        'user_id'   => Auth::id(),
                        'aktivitas' => 'Mengarsipkan arena: ' . $nama,
                        'waktu'     => now()
                    ]);
                }
            } else {
                if ($lapangan->foto && Storage::disk('public')->exists($lapangan->foto)) {
                    Storage::disk('public')->delete($lapangan->foto);
                }

                $lapangan->forceDelete();
                return back()->with('success', 'Arena berhasil dihapus');

                if (class_exists(LogAktivitas::class)) {
                    LogAktivitas::create([
                        'user_id'   => Auth::id(),
                        'aktivitas' => 'Menghapus arena: ' . $nama,
                        'waktu'     => now()
                    ]);
                }
            }

        }
}