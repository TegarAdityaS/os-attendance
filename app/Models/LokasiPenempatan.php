<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiPenempatan extends Model
{
    protected $table = 'lokasi_penempatan';

    protected $fillable = [
        'nama_lokasi',
    ];

    public function karyawan(): HasMany
    {
        return $this->hasMany(Karyawan::class, 'lokasi_penempatan_id');
    }
}
