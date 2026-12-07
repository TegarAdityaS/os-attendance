<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapAbsensiController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/karyawan', [KaryawanController::class, 'index'])
    ->name('karyawan.index');

Route::get('/absensi/masuk', [AbsensiController::class, 'indexMasuk'])
    ->name('absensi.masuk');
Route::post('/absensi/masuk', [AbsensiController::class, 'simpanMasuk'])
    ->name('absensi.simpanMasuk');

Route::get('/absensi/pulang', [AbsensiController::class, 'indexPulang'])
    ->name('absensi.pulang');
Route::post('/absensi/pulang', [AbsensiController::class, 'simpanPulang'])
    ->name('absensi.simpanPulang');

Route::get('/rekap', [RekapAbsensiController::class, 'index'])
    ->name('rekap.index');
