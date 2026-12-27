
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PklController;
use App\Http\Controllers\AdminPklController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminLokasiPenempatanController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\AdminMagangController;
use App\Http\Controllers\PengajuanTrackingController;

// Beranda
Route::view('/', 'beranda')->name('beranda');

// Profil Trans Banyumas
Route::view('/profil-trans-banyumas', 'halaman', [
    'judul' => 'Profil Trans Banyumas'
])->name('profil');

// Informasi PKL
Route::get('/informasi-pkl', [PklController::class, 'index'])
    ->name('pkl');

// Formulir Pengajuan PKL
Route::get('/pengajuan-pkl', [PklController::class, 'create'])
    ->name('pkl.create');

Route::post('/pengajuan-pkl', [PklController::class, 'store'])
    ->name('pkl.store');

Route::get('/informasi-magang', [MagangController::class, 'index'])
    ->name('magang');
Route::get('/pengajuan-magang', [MagangController::class, 'create'])
    ->name('magang.create');
Route::post('/pengajuan-magang', [MagangController::class, 'store'])
    ->name('magang.store');

// Konfirmasi dan pelacakan pengajuan
Route::get('/pengajuan/konfirmasi', [
    PengajuanTrackingController::class,
    'konfirmasi'
])->name('pengajuan.konfirmasi');

Route::get('/cek-status-pengajuan', [
    PengajuanTrackingController::class,
    'index'
])->name('pengajuan.cek');

Route::post('/cek-status-pengajuan', [
    PengajuanTrackingController::class,
    'cekStatus'
])->name('pengajuan.cek.proses');

// Lingkungan Kerja dan Penempatan
Route::view('/lingkungan-kerja', 'lingkungan')
    ->name('lingkungan');

Route::view('/lingkungan-kerja/operasional-bus', 'operasional')
    ->name('lingkungan.operasional');

Route::view('/lingkungan-kerja/terminal-halte', 'halterm')
    ->name('lingkungan.halterm');

Route::view('/lingkungan-kerja/perkantoran', 'perkantoran')
    ->name('lingkungan.perkantoran');

Route::view('/lingkungan-kerja/pelayanan-pengguna', 'pelayanan')
    ->name('lingkungan.pelayanan');

// Prosedur Pengajuan
Route::view('/prosedur-pengajuan', 'prosedur')
    ->name('prosedur');



// Informasi dan Pendaftaran
Route::view('/informasi-dan-pendaftaran', 'pendaftaran')
    ->name('pendaftaran');

// Kontak Person
Route::view('/kontak-person', 'halaman', [
    'judul' => 'Kontak Person'
])->name('kontak');

// FAQ
Route::view('/faq', 'faq')
    ->name('faq');


// Autentikasi Admin
Route::get('/admin/login', [AdminAuthController::class, 'login'])
    ->name('login');

Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])
    ->name('login.authenticate');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Admin (wajib login)
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminPklController::class, 'index'])
            ->name('dashboard');

        // Daftar Pengajuan PKL
        Route::get('/pengajuan-pkl', [AdminPklController::class, 'daftarPengajuan'])
            ->name('pengajuan.pkl');

        // Daftar Pengajuan Magang
        Route::get('/pengajuan-magang', [AdminMagangController::class, 'daftarPengajuan'])
            ->name('pengajuan.magang');

        Route::get('/pengelolaan-magang', [AdminMagangController::class, 'pengelolaan'])
            ->name('pengelolaan.magang');
        // Detail Pengajuan Magang
        Route::get('/pengajuan-magang/{id}', [AdminMagangController::class, 'show'])
            ->name('pengajuan.magang.detail');
        // Detail pengelolaan magang
        Route::get('/pengelolaan-magang/{id}', [AdminMagangController::class, 'detailPengelolaan'])
        ->name('pengelolaan.magang.detail');

        // Update jadwal resmi Magang
        Route::put('/pengelolaan-magang/{id}/jadwal', [AdminMagangController::class, 'updateJadwal'])
            ->name('pengelolaan.magang.jadwal.update');

        // Update penempatan peserta Magang
        Route::post('/pengelolaan-magang/peserta/{peserta}/penempatan', [AdminMagangController::class, 'updatePenempatan'])
            ->name('pengelolaan.magang.penempatan.update');

        Route::put(
            '/pengajuan-magang/peserta/{peserta}/status', [AdminMagangController::class, 'updateStatusPeserta']
        )->name('pengajuan.magang.peserta.status.update');

        // Update Verifikasi Pengajuan Magang
        Route::put('/pengajuan-magang/{id}', [AdminMagangController::class, 'update'])
            ->name('pengajuan.magang.update');

        // Pengelolaan PKL
        Route::get('/pengelolaan-pkl', [AdminPklController::class, 'pengelolaan'])
        ->name('pengelolaan.pkl');
        // Detail Pengelolaan PKL
        Route::get('/pengelolaan-pkl/{id}', [AdminPklController::class, 'detailPengelolaan'])
            ->name('pengelolaan.pkl.detail');
        Route::put('/pengelolaan-pkl/{id}/jadwal', [AdminPklController::class, 'updateJadwal'])
            ->name('pengelolaan.pkl.jadwal.update');

        // Update Penempatan Peserta PKL
        Route::post('/pengelolaan-pkl/peserta/{peserta}/penempatan', [AdminPklController::class, 'updatePenempatan'])
            ->name('pengelolaan.pkl.penempatan.update');

        // Kalender
        Route::get('/kalender', [AdminPklController::class, 'kalender'])
        ->name('kalender');

        // Detail Pengajuan PKL
        Route::get('/pengajuan/{id}', [AdminPklController::class, 'show'])
            ->name('pengajuan.show');

        // Update Status Pengajuan PKL
        Route::put('/pengajuan/{id}', [AdminPklController::class, 'update'])
            ->name('pengajuan.update');

        // Data Master - Lokasi Penempatan
        Route::get('/lokasi-penempatan', [AdminLokasiPenempatanController::class, 'index'])
            ->name('lokasi-penempatan');

        Route::post('/lokasi-penempatan', [AdminLokasiPenempatanController::class, 'store'])
            ->name('lokasi-penempatan.store');

        Route::put('/lokasi-penempatan/{id}', [AdminLokasiPenempatanController::class, 'update'])
            ->name('lokasi-penempatan.update');

    });

