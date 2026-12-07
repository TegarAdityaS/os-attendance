
@extends('layouts.app')

@section('title', 'Riwayat Absensi - OS Attendance')
@section('page-title', 'Riwayat & Rekap Absensi')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Riwayat dan Rekap Absensi</h4>
    <p class="text-secondary mb-0">
        Lihat catatan kehadiran karyawan berdasarkan tanggal
        dan lokasi penempatan.
    </p>
</div>

<div class="card content-card mb-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Filter Absensi</h5>

        <form action="{{ route('rekap.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-12 col-md-5">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ request('tanggal') }}">
                </div>

                <div class="col-12 col-md-5">
                    <label class="form-label">
                        Lokasi Penempatan
                    </label>

                    <select name="lokasi_penempatan_id"
                            class="form-select">
                        <option value="">Semua Lokasi</option>

                        @foreach ($lokasi as $item)
                            <option value="{{ $item->id }}"
                                {{ request('lokasi_penempatan_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit"
                                class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Filter
                        </button>

                        <a href="{{ route('rekap.index') }}"
                        class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset
                        </a>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<div class="card content-card">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Data Riwayat Absensi</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Karyawan</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($absensi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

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
                            <td colspan="6"
                                class="text-center text-secondary py-4">
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="text-secondary small">
            Total data: {{ $absensi->count() }} absensi
        </div>

    </div>
</div>

@endsection
