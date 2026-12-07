<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LokasiPenempatan;

class LokasiPenempatanSeeder extends Seeder
{
    public function run(): void
    {
        LokasiPenempatan::insert([
            ['nama_lokasi' => 'Kantor Pusat'],
            ['nama_lokasi' => 'Gudang Surabaya'],
        ]);
    }
}
