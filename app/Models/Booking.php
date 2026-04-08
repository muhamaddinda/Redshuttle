<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'kode_transaksi',
        'lapangan_id',
        'nama_pelanggan',
        'no_hp',
        'tanggal_main',
        'jam_mulai',
        'jam_selesai',
        'total',
        'status',
    ];

    protected $casts = [
        'tanggal_main' => 'date',
        'total'        => 'integer',
    ];

    /**
     * Relasi ke lapangan
     */
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id', 'id');
    }

    /**
     * Alias relasi biar blade lama yang pakai arena tetap aman
     */
    public function arena()
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id', 'id');
    }

    /**
     * Relasi ke transaksi
     * Aman walau kode_transaksi string
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'kode_transaksi', 'kode_transaksi');
    }

    /**
     * Helper nama kasir lewat transaksi
     */
    public function getKasirNameAttribute()
    {
        return $this->transaksi?->user?->name
            ?? $this->transaksi?->kasir?->name
            ?? '-';
    }
}