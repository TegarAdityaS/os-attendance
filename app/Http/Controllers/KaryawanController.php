<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\LokasiPenempatan;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::with('lokasiPenempatan')
            ->latest()
            ->get();

        return view('karyawan.index', compact('karyawan'));
    }
}
