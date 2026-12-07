<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\LokasiPenempatan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKaryawan = Karyawan::count();

        $jumlahLokasi = LokasiPenempatan::count();

        $jumlahHadir = Absensi::whereDate('tanggal', today())
            ->whereNotNull('jam_masuk')
            ->count();

        $jumlahBelumAbsen = $jumlahKaryawan - $jumlahHadir;

        $absensiTerbaru = Absensi::with('karyawan.lokasiPenempatan')
            ->latest('tanggal')
            ->latest('created_at')
            ->take(5)
            ->get();
            
        $statusKaryawan = Karyawan::with([
            'lokasiPenempatan',
            'absensi' => function ($query) {
                $query->whereDate('tanggal', today());
            }
        ])->get();

        return view('dashboard', compact(
            'jumlahKaryawan',
            'jumlahLokasi',
            'jumlahHadir',
            'jumlahBelumAbsen',
            'absensiTerbaru',
            'statusKaryawan'
        ));
    }
}
