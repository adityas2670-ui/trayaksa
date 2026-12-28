<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\PengajuanPkl;
use App\Models\PengajuanMagang;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {

            $tanggalHariIni = today();
            $batasPengingat = $tanggalHariIni->copy()->addDays(7);

            // Pengajuan belum diverifikasi
            $menunggu =
                PengajuanPkl::where('status', 'menunggu')->exists()
                || PengajuanMagang::where('status', 'menunggu')->exists();

            // Jadwal belum ditentukan
            $belumDijadwalkan =
                PengajuanPkl::where('status', 'diterima')
                    ->where(function ($query) {
                        $query->whereNull('tanggal_mulai_resmi')
                            ->orWhereNull('tanggal_selesai_resmi');
                    })->exists()
                ||
                PengajuanMagang::where('status', 'diterima')
                    ->where(function ($query) {
                        $query->whereNull('tanggal_mulai_resmi')
                            ->orWhereNull('tanggal_selesai_resmi');
                    })->exists();

            // Peserta segera memulai dalam 7 hari
            $segeraMulai =
                PengajuanPkl::where('status', 'diterima')
                    ->whereNotNull('tanggal_mulai_resmi')
                    ->whereNotNull('tanggal_selesai_resmi')
                    ->whereDate('tanggal_mulai_resmi', '>', $tanggalHariIni)
                    ->whereDate('tanggal_mulai_resmi', '<=', $batasPengingat)
                    ->exists()
                ||
                PengajuanMagang::where('status', 'diterima')
                    ->whereNotNull('tanggal_mulai_resmi')
                    ->whereNotNull('tanggal_selesai_resmi')
                    ->whereDate('tanggal_mulai_resmi', '>', $tanggalHariIni)
                    ->whereDate('tanggal_mulai_resmi', '<=', $batasPengingat)
                    ->exists();

            // Peserta segera selesai dalam 7 hari
            $segeraSelesai =
                PengajuanPkl::where('status', 'diterima')
                    ->whereNotNull('tanggal_mulai_resmi')
                    ->whereNotNull('tanggal_selesai_resmi')
                    ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
                    ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni)
                    ->whereDate('tanggal_selesai_resmi', '<=', $batasPengingat)
                    ->exists()
                ||
                PengajuanMagang::where('status', 'diterima')
                    ->whereNotNull('tanggal_mulai_resmi')
                    ->whereNotNull('tanggal_selesai_resmi')
                    ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
                    ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni)
                    ->whereDate('tanggal_selesai_resmi', '<=', $batasPengingat)
                    ->exists();

            // Hitung kategori pengingat yang aktif
            $jumlahNotifikasiAdmin =
                (int) $menunggu +
                (int) $belumDijadwalkan +
                (int) $segeraMulai +
                (int) $segeraSelesai;

            $view->with('jumlahNotifikasiAdmin', $jumlahNotifikasiAdmin);
        });
    }
}
