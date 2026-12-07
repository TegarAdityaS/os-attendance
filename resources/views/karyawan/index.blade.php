
@extends('layouts.app')

@section('title', 'Data Karyawan - OS Attendance')
@section('page-title', 'Data Karyawan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Data Karyawan</h4>
    <p class="text-secondary mb-0">
        Daftar karyawan outsourcing berdasarkan lokasi penempatan.
    </p>
</div>

<div class="card content-card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Karyawan</h5>

            <span class="badge bg-primary">
                Total: {{ $karyawan->count() }} Karyawan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nomor Karyawan</th>
                        <th>Nama Lengkap</th>
                        <th>Lokasi Penempatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($karyawan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nomor_karyawan }}</td>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->lokasiPenempatan->nama_lokasi ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">
                                Belum ada data karyawan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
