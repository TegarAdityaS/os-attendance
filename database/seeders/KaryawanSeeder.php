<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        Karyawan::insert([
            [
                'nomor_karyawan' => 'KRY001',
                'nama_lengkap' => 'Andi Saputra',
                'lokasi_penempatan_id' => 1,
            ],
            [
                'nomor_karyawan' => 'KRY002',
                'nama_lengkap' => 'Budi Santoso',
                'lokasi_penempatan_id' => 1,
            ],
            [
                'nomor_karyawan' => 'KRY003',
                'nama_lengkap' => 'Citra Amelia',
                'lokasi_penempatan_id' => 1,
            ],
            [
                'nomor_karyawan' => 'KRY004',
                'nama_lengkap' => 'Deni Pratama',
                'lokasi_penempatan_id' => 2,
            ],
            [
                'nomor_karyawan' => 'KRY005',
                'nama_lengkap' => 'Eka Putri',
                'lokasi_penempatan_id' => 2,
            ],
        ]);
    }
}
