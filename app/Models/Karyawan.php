<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'nomor_karyawan',
        'nama_lengkap',
        'lokasi_penempatan_id',
    ];

    public function lokasiPenempatan(): BelongsTo
    {
        return $this->belongsTo(
            LokasiPenempatan::class,
            'lokasi_penempatan_id'
        );
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'karyawan_id');
    }
}
