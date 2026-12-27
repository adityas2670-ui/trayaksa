<?php

namespace App\Services;

use App\Models\PengajuanPkl;
use App\Models\PengajuanMagang;
use App\Models\PenempatanPkl;
use App\Models\PenempatanMagang;
use Carbon\Carbon;
use InvalidArgumentException;

class KapasitasPenempatanService
{
    /**
     * Menghitung jumlah maksimum peserta PKL + Magang
     * pada satu lokasi selama periode jadwal yang diajukan.
     */
    public function hitungKapasitasMaksimum(
        int $lokasiId,
        PengajuanPkl|PengajuanMagang $pengajuanDiubah,
        string $tanggalMulaiBaru,
        string $tanggalSelesaiBaru
    ): int {
        // Ambil penempatan PKL aktif dari pengajuan yang diterima.
        $penempatanPkl = PenempatanPkl::with('peserta.pengajuan')
            ->where('lokasi_penempatan_id', $lokasiId)
            ->where('status', 'aktif')
            ->whereHas('peserta.pengajuan', function ($query) {
                $query->where('status', 'diterima');
            })
            ->get();

        // Ambil penempatan Magang aktif dari pengajuan yang diterima
        // dan peserta yang keputusan penerimaannya juga diterima.
        $penempatanMagang = PenempatanMagang::with('peserta.pengajuan')
            ->where('lokasi_penempatan_id', $lokasiId)
            ->where('status', 'aktif')
            ->whereHas('peserta.pengajuan', function ($query) {
                $query->where('status', 'diterima');
            })
            ->whereHas('peserta', function ($query) {
                $query->where('status_penerimaan', 'diterima');
            })
            ->get();

        $batasMulai = Carbon::parse($tanggalMulaiBaru)->startOfDay();
        $batasSelesai = Carbon::parse($tanggalSelesaiBaru)->startOfDay();

        $peristiwa = [];

        $seluruhPenempatan = $penempatanPkl->concat($penempatanMagang);

        foreach ($seluruhPenempatan as $item) {
            $pengajuanPeserta = $item->peserta?->pengajuan;

            if (!$pengajuanPeserta) {
                continue;
            }

            // Pengajuan yang sedang diedit menggunakan jadwal baru.
            if (
                get_class($pengajuanPeserta) === get_class($pengajuanDiubah) &&
                $pengajuanPeserta->id === $pengajuanDiubah->id
            ) {
                $mulai = $batasMulai->copy();
                $selesai = $batasSelesai->copy();
            } else {
                // Pengajuan lain harus sudah mempunyai jadwal resmi.
                if (
                    !$pengajuanPeserta->tanggal_mulai_resmi ||
                    !$pengajuanPeserta->tanggal_selesai_resmi
                ) {
                    continue;
                }

                $mulai = Carbon::parse(
                    $pengajuanPeserta->tanggal_mulai_resmi
                )->startOfDay();

                $selesai = Carbon::parse(
                    $pengajuanPeserta->tanggal_selesai_resmi
                )->startOfDay();
            }

            // Batasi pemeriksaan pada periode yang sedang diajukan.
            if ($mulai->lt($batasMulai)) {
                $mulai = $batasMulai->copy();
            }

            if ($selesai->gt($batasSelesai)) {
                $selesai = $batasSelesai->copy();
            }

            // Tidak ada irisan periode.
            if ($mulai->gt($selesai)) {
                continue;
            }

            $peristiwa[] = [
                'tanggal' => $mulai->timestamp,
                'perubahan' => 1,
            ];

            // Tanggal selesai tetap dihitung sebagai hari aktif.
            $peristiwa[] = [
                'tanggal' => $selesai->copy()->addDay()->timestamp,
                'perubahan' => -1,
            ];
        }

        // Jika tanggal sama, proses pengurangan lebih dahulu.
        usort($peristiwa, function ($a, $b) {
            if ($a['tanggal'] === $b['tanggal']) {
                return $a['perubahan'] <=> $b['perubahan'];
            }

            return $a['tanggal'] <=> $b['tanggal'];
        });

        $jumlahBerjalan = 0;
        $maksimum = 0;

        foreach ($peristiwa as $item) {
            $jumlahBerjalan += $item['perubahan'];
            $maksimum = max($maksimum, $jumlahBerjalan);
        }

        return $maksimum;
    }

    /**
     * Menghitung jumlah peserta lain yang sudah menempati lokasi
     * dan jadwalnya beririsan dengan jadwal peserta baru.
     *
     * Peserta yang sedang ditempatkan dikecualikan hanya dari
     * tabel sesuai jenis pesertanya.
     */
    public function hitungJumlahTerpakai(
        int $lokasiId,
        string $tanggalMulai,
        string $tanggalSelesai,
        string $jenisPeserta,
        int $pesertaId
    ): int {
        if (!in_array($jenisPeserta, ['pkl', 'magang'], true)) {
            throw new InvalidArgumentException(
                'Jenis peserta harus berupa pkl atau magang.'
            );
        }

        // Penempatan PKL.
        $queryPkl = PenempatanPkl::with('peserta.pengajuan')
            ->where('lokasi_penempatan_id', $lokasiId)
            ->where('status', 'aktif');

        // Kecualikan ID hanya jika peserta yang sedang diperiksa PKL.
        if ($jenisPeserta === 'pkl') {
            $queryPkl->where('peserta_pkl_id', '!=', $pesertaId);
        }

        $queryPkl->whereHas('peserta.pengajuan', function ($query) use (
            $tanggalMulai,
            $tanggalSelesai
        ) {
            $query->where('status', 'diterima')
                ->whereNotNull('tanggal_mulai_resmi')
                ->whereNotNull('tanggal_selesai_resmi')
                ->whereDate('tanggal_mulai_resmi', '<=', $tanggalSelesai)
                ->whereDate('tanggal_selesai_resmi', '>=', $tanggalMulai);
        });

        // Penempatan Magang.
        $queryMagang = PenempatanMagang::with('peserta.pengajuan')
            ->where('lokasi_penempatan_id', $lokasiId)
            ->where('status', 'aktif');

        // Kecualikan ID hanya jika peserta yang sedang diperiksa Magang.
        if ($jenisPeserta === 'magang') {
            $queryMagang->where('peserta_magang_id', '!=', $pesertaId);
        }

        $queryMagang
            ->whereHas('peserta', function ($query) {
                $query->where('status_penerimaan', 'diterima');
            })
            ->whereHas('peserta.pengajuan', function ($query) use (
                $tanggalMulai,
                $tanggalSelesai
            ) {
                $query->where('status', 'diterima')
                    ->whereNotNull('tanggal_mulai_resmi')
                    ->whereNotNull('tanggal_selesai_resmi')
                    ->whereDate('tanggal_mulai_resmi', '<=', $tanggalSelesai)
                    ->whereDate('tanggal_selesai_resmi', '>=', $tanggalMulai);
            });

        // Gabungkan seluruh penempatan PKL dan Magang.
        $seluruhPenempatan = $queryPkl->get()
            ->concat($queryMagang->get());

        $batasMulai = Carbon::parse($tanggalMulai)->startOfDay();
        $batasSelesai = Carbon::parse($tanggalSelesai)->startOfDay();

        $peristiwa = [];

        foreach ($seluruhPenempatan as $item) {
            $pengajuan = $item->peserta?->pengajuan;

            if (
                !$pengajuan ||
                !$pengajuan->tanggal_mulai_resmi ||
                !$pengajuan->tanggal_selesai_resmi
            ) {
                continue;
            }

            $mulai = Carbon::parse(
                $pengajuan->tanggal_mulai_resmi
            )->startOfDay();

            $selesai = Carbon::parse(
                $pengajuan->tanggal_selesai_resmi
            )->startOfDay();

            // Batasi periode perhitungan pada jadwal peserta yang diuji.
            if ($mulai->lt($batasMulai)) {
                $mulai = $batasMulai->copy();
            }

            if ($selesai->gt($batasSelesai)) {
                $selesai = $batasSelesai->copy();
            }

            if ($mulai->gt($selesai)) {
                continue;
            }

            $peristiwa[] = [
                'tanggal' => $mulai->timestamp,
                'perubahan' => 1,
            ];

            $peristiwa[] = [
                'tanggal' => $selesai->copy()->addDay()->timestamp,
                'perubahan' => -1,
            ];
        }

        // Pengurangan diproses sebelum penambahan pada tanggal sama.
        usort($peristiwa, function ($a, $b) {
            if ($a['tanggal'] === $b['tanggal']) {
                return $a['perubahan'] <=> $b['perubahan'];
            }

            return $a['tanggal'] <=> $b['tanggal'];
        });

        $jumlahBerjalan = 0;
        $maksimum = 0;

        foreach ($peristiwa as $item) {
            $jumlahBerjalan += $item['perubahan'];
            $maksimum = max($maksimum, $jumlahBerjalan);
        }

        return $maksimum;
    }
}
