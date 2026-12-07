<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function indexMasuk()
    {
        $karyawan = Karyawan::with('lokasiPenempatan')->get();

        return view('absensi.masuk', compact('karyawan'));
    }

    public function indexPulang()
    {
        $karyawan = Karyawan::with('lokasiPenempatan')->get();

        return view('absensi.pulang', compact('karyawan'));
    }

    public function simpanMasuk(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
        ], [
            'karyawan_id.required' => 'Silakan pilih karyawan terlebih dahulu.',
            'karyawan_id.exists' => 'Data karyawan tidak ditemukan.',
        ]);

        $tanggal = today();

        $absensi = Absensi::where('karyawan_id', $request->karyawan_id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($absensi && $absensi->jam_masuk !== null) {
            return redirect()
                ->back()
                ->with('error', 'Karyawan tersebut sudah melakukan absen masuk hari ini.');
        }

        if ($absensi) {
            $absensi->update([
                'jam_masuk' => now()->format('H:i:s'),
            ]);
        } else {
            Absensi::create([
                'karyawan_id' => $request->karyawan_id,
                'tanggal' => $tanggal,
                'jam_masuk' => now()->format('H:i:s'),
            ]);
        }

        return redirect()
            ->route('absensi.masuk')
            ->with('success', 'Absen masuk berhasil disimpan.');
    }

    public function simpanPulang(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
        ], [
            'karyawan_id.required' => 'Silakan pilih karyawan terlebih dahulu.',
            'karyawan_id.exists' => 'Data karyawan tidak ditemukan.',
        ]);

        $absensi = Absensi::where('karyawan_id', $request->karyawan_id)
            ->whereDate('tanggal', today())
            ->first();

        if (!$absensi || $absensi->jam_masuk === null) {
            return redirect()
                ->back()
                ->with('error', 'Karyawan belum melakukan absen masuk hari ini.');
        }

        if ($absensi->jam_pulang !== null) {
            return redirect()
                ->back()
                ->with('error', 'Karyawan sudah melakukan absen pulang hari ini.');
        }

        $absensi->update([
            'jam_pulang' => now()->format('H:i:s'),
        ]);

        return redirect()
            ->route('absensi.pulang')
            ->with('success', 'Absen pulang berhasil disimpan.');
    }

}
