<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lapangan extends Model
{
    use SoftDeletes;
    
    // nama tabel sebenarnya
    protected $table = 'lapangans';

    // primary key custom

    // karena bukan "id"
    public $incrementing = true;

    protected $keyType = 'int';

    // kolom yang boleh diisi

    protected $fillable = [
        'nama_arena',
        'deskripsi',
        'foto',
        'harga_per_jam',
        'status'
    ];

    /**
     * Relasi: satu lapangan punya banyak booking
     */
    public function booking()
    {
        return $this->hasMany(Booking::class, 'lapangan_id');
    }
}