<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
// HAPUS INI karena bikin error kalau tabel Spatie belum ada
// use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    // HAPUS HasRoles, sisakan yang dipakai project sekarang
    use HasApiTokens, Notifiable;

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts bawaan Laravel (AMAN & bagus ditambahkan)
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /* ================= RELASI ================= */

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_user');
    }

    public function logs()
    {
        return $this->hasMany(LogAktivitas::class, 'user_id');
    }

    /* ================= HELPER ================= */

    // cek status aktif
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    // redirect dashboard sesuai role
    public function redirectDashboard()
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'kasir' => route('kasir.dashboard'),
            'owner' => route('owner.dashboard'),
            default => '/dashboard',
        };
    }
}