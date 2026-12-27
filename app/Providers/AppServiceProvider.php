<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\PengajuanPkl;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {

            // Pengajuan belum diverifikasi
            $menunggu = PengajuanPkl::where('status', 'menunggu')
                ->count();

            // Jadwal belum ditentukan
            $belumDijadwalkan = PengajuanPkl::where('status', 'diterima')
                ->where(function ($query) {
                    $query->whereNull('tanggal_mulai_resmi')
                        ->orWhereNull('tanggal_selesai_resmi');
                })
                ->count();

            // Segera memulai dalam 7 hari
            $segeraMulai = PengajuanPkl::where('status', 'diterima')
                ->whereNotNull('tanggal_mulai_resmi')
                ->whereNotNull('tanggal_selesai_resmi')
                ->whereDate('tanggal_mulai_resmi', '>', today())
                ->whereDate('tanggal_mulai_resmi', '<=', today()->copy()->addDays(7))
                ->count();

            // Segera selesai dalam 7 hari
            $segeraSelesai = PengajuanPkl::where('status', 'diterima')
                ->whereNotNull('tanggal_mulai_resmi')
                ->whereNotNull('tanggal_selesai_resmi')
                ->whereDate('tanggal_mulai_resmi', '<=', today())
                ->whereDate('tanggal_selesai_resmi', '>=', today())
                ->whereDate('tanggal_selesai_resmi', '<=', today()->copy()->addDays(7))
                ->count();

            /// Akumulasi jumlah kategori pengingat yang memiliki isi
            $jumlahNotifikasiAdmin =
                ($menunggu > 0 ? 1 : 0) +
                ($belumDijadwalkan > 0 ? 1 : 0) +
                ($segeraMulai > 0 ? 1 : 0) +
                ($segeraSelesai > 0 ? 1 : 0);

            $view->with('jumlahNotifikasiAdmin', $jumlahNotifikasiAdmin);
        });
    }
}
