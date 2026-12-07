
@extends('layouts.app')

@section('title', 'Dashboard - OS Attendance')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Selamat Datang!</h4>
    <p class="text-secondary mb-0">
        Berikut ringkasan kehadiran karyawan hari ini.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card content-card h-100">
            <div class="card-body">
                <div class="text-secondary mb-2">
                    Total Karyawan
                </div>
                <h2 class="fw-bold">{{ $jumlahKaryawan }}</h2>
                <i class="bi bi-people text-primary fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card content-card h-100">
            <div class="card-body">
                <div class="text-secondary mb-2">
                    Total Site
                </div>
                <h2 class="fw-bold">{{ $jumlahLokasi }}</h2>
                <i class="bi bi-geo-alt text-success fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card content-card h-100">
            <div class="card-body">
                <div class="text-secondary mb-2">
                    Sudah Absen Masuk
                </div>
                <h2 class="fw-bold">{{ $jumlahHadir }}</h2>
                <i class="bi bi-check-circle text-success fs-3"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card content-card h-100">
            <div class="card-body">
                <div class="text-secondary mb-2">
                    Belum Absen
                </div>
                <h2 class="fw-bold">{{ $jumlahBelumAbsen }}</h2>
                <i class="bi bi-clock text-warning fs-3"></i>
            </div>
        </div>
    </div>

</div>

<div class="card content-card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Informasi Aplikasi</h5>

        <p class="text-secondary">
            OS Attendance merupakan aplikasi pencatatan kehadiran
            karyawan outsourcing berdasarkan lokasi penempatan.
        </p>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('karyawan.index') }}"
               class="btn btn-primary">
                <i class="bi bi-people me-1"></i>
                Lihat Karyawan
            </a>

            <a href="{{ route('absensi.masuk') }}"
               class="btn btn-success">
                <i class="bi bi-box-arrow-in-right me-1"></i>
                Absen Masuk
            </a>
        </div>
    </div>
</div>

<div class="card content-card mt-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">
                Aktivitas Absensi Terbaru
            </h5>

            <a href="{{ route('rekap.index') }}"
               class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nama Karyawan</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($absensiTerbaru as $item)
                        <tr>
                            <td>
                                {{ $item->karyawan->nama_lengkap ?? '-' }}
                            </td>

                            <td>
                                {{ $item->karyawan->lokasiPenempatan->nama_lokasi ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $item->jam_masuk ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jam_pulang ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="text-center text-secondary py-4">
                                Belum ada aktivitas absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

<div class="card content-card mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Status Kehadiran Hari Ini
        </h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Karyawan</th>
                        <th>Lokasi</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($statusKaryawan as $index => $item)
                        @php
                            $absensiHariIni = $item->absensi->first();
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $item->nama_lengkap }}</td>

                            <td>
                                {{ $item->lokasiPenempatan->nama_lokasi ?? '-' }}
                            </td>

                            <td>
                                {{ $absensiHariIni->jam_masuk ?? '-' }}
                            </td>

                            <td>
                                {{ $absensiHariIni->jam_pulang ?? '-' }}
                            </td>

                            <td>
                                @if (!$absensiHariIni || !$absensiHariIni->jam_masuk)
                                    <span class="badge bg-warning text-dark">
                                        Belum Absen
                                    </span>
                                @elseif (!$absensiHariIni->jam_pulang)
                                    <span class="badge bg-primary">
                                        Sedang Bekerja
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
