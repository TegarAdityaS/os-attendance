
@extends('layouts.app')

@section('title', 'Absen Pulang - OS Attendance')
@section('page-title', 'Absen Pulang')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Absensi Pulang</h4>
    <p class="text-secondary mb-0">
        Pilih karyawan untuk mencatat waktu pulang.
    </p>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">

        <div class="card content-card">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <i class="bi bi-box-arrow-right text-primary"
                       style="font-size: 48px;"></i>

                    <h5 class="fw-bold mt-2">Form Absen Pulang</h5>

                    <p class="text-secondary">
                        Silakan pilih nama karyawan.
                    </p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('absensi.simpanPulang') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Karyawan
                        </label>

                        <select name="karyawan_id"
                                class="form-select"
                                required>

                            <option value="">
                                -- Pilih Karyawan --
                            </option>

                            @foreach ($karyawan as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('karyawan_id') == $item->id ? 'selected' : '' }}>

                                    {{ $item->nomor_karyawan }}
                                    - {{ $item->nama_lengkap }}
                                    ({{ $item->lokasiPenempatan->nama_lokasi ?? '-' }})

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Jam pulang akan dicatat otomatis ketika
                        absensi diproses. Karyawan harus sudah
                        melakukan absen masuk terlebih dahulu.
                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        <i class="bi bi-check-circle me-1"></i>
                        Absen Pulang

                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
