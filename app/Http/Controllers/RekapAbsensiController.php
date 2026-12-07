<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class RekapAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with('karyawan.lokasiPenempatan');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('lokasi_penempatan_id')) {
            $query->whereHas('karyawan', function ($q) use ($request) {
                $q->where(
                    'lokasi_penempatan_id',
                    $request->lokasi_penempatan_id
                );
            });
        }

        $absensi = $query->latest('tanggal')->get();

        $lokasi = \App\Models\LokasiPenempatan::all();

        return view('rekap.index', compact('absensi', 'lokasi'));
    }
}
