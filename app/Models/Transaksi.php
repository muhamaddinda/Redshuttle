<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $primaryKey = 'kode_transaksi';

    public $incrementing = false; // karena primary key string
    protected $keyType = 'string';

    protected $fillable = [
        'kode_transaksi',
        'id_user',
        'tanggal_transaksi',
        'grand_total',
        'uang_bayar',
        'uang_kembali',
    ];

    /**
     * Cast data biar lebih aman & rapi
     */
    protected $casts = [
        'tanggal_transaksi' => 'datetime',
        'grand_total'       => 'integer',
        'uang_bayar'        => 'integer',
        'uang_kembali'      => 'integer',
    ];

    /*
    ===============================
    RELASI
    ===============================
    */

    /**
     * Satu transaksi bisa punya banyak booking
     */
    public function booking()
    {
        return $this->hasMany(Booking::class, 'kode_transaksi', 'kode_transaksi');
    }

    /**
     * Relasi ke lapangan / arena
     * Tetap dipertahankan biar code lama aman
     */
    public function arena()
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id', 'id');
    }

    /**
     * Alias relasi biar code lama tetap jalan
     */
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id', 'id');
    }

    /**
     * Relasi ke user (kasir)
     */
    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    /**
     * Alias relasi biar code lama tetap jalan
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}