<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KebijakanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\RfidController;
use App\Http\Controllers\SistemController;
use Illuminate\Support\Facades\Route;

// Dashboard Utama SMK Absensi
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Presensi Harian (Siswa & Guru Multi-Lokasi)
Route::get('/siswa', [PresensiController::class, 'siswa'])->name('presensi.siswa');
Route::get('/guru', [PresensiController::class, 'guru'])->name('presensi.guru');
Route::get('/mapel', [PresensiController::class, 'mapel'])->name('presensi.mapel');
Route::get('/mapel/{code}', [PresensiController::class, 'mapelShow'])->name('presensi.mapel.show');
Route::get('/mapel/{code}/pertemuan/{meeting}', [PresensiController::class, 'mapelMeeting'])->name('presensi.mapel.meeting');

// Perangkat Gate & Kartu RFID
Route::prefix('rfid')->name('rfid.')->group(function () {
    Route::get('/gate', [RfidController::class, 'gate'])->name('gate');
    Route::get('/kartu', [RfidController::class, 'kartu'])->name('kartu');
});

// Perizinan & Aturan Kehadiran
Route::get('/perizinan', [KebijakanController::class, 'izin'])->name('izin.index');
Route::get('/aturan', [KebijakanController::class, 'aturan'])->name('aturan.index');
Route::get('/notifikasi-wali', [KebijakanController::class, 'notifikasi'])->name('notifikasi.index');

// Audit, Integrasi API & Pengaturan
Route::get('/audit', [SistemController::class, 'audit'])->name('audit.index');
Route::get('/integrasi', [SistemController::class, 'integrasi'])->name('integrasi.index');
Route::get('/pengaturan', [SistemController::class, 'pengaturan'])->name('pengaturan.index');
