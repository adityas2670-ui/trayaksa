<?php

namespace App\Http\Controllers;

use App\Models\LokasiPenempatan;
use App\Models\PenempatanPkl;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminLokasiPenempatanController extends Controller
{
    public function index()
    {
        // Jumlah peserta yang sedang menjalani PKL hari ini
        $lokasi = LokasiPenempatan::withCount([
            'penempatanAktif as jumlah_peserta' => function ($query) {
                $query->whereHas('peserta.pengajuan', function ($pengajuan) {
                    $pengajuan->where('status', 'diterima')
                        ->whereNotNull('tanggal_mulai_resmi')
                        ->whereNotNull('tanggal_selesai_resmi')
                        ->whereDate('tanggal_mulai_resmi', '<=', today())
                        ->whereDate('tanggal_selesai_resmi', '>=', today());
                });
            }
        ])
            ->latest()
            ->get();

        return view('admin.lokasi-penempatan', compact('lokasi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kapasitas' => 'required|integer|min:1',
        ], [
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka.',
            'kapasitas.min' => 'Kapasitas minimal 1 peserta.',
        ]);

        LokasiPenempatan::create($validated);

        return redirect()
            ->route('admin.lokasi-penempatan')
            ->with('success', 'Lokasi penempatan berhasil ditambahkan.');
    }


public function update(Request $request, $id)
{
    $validated = $request->validate([
        'nama_lokasi' => 'required|string|max:255',
        'keterangan' => 'nullable|string',
        'kapasitas' => 'required|integer|min:1',
        'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
    ], [
        'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
        'kapasitas.required' => 'Kapasitas wajib diisi.',
        'kapasitas.integer' => 'Kapasitas harus berupa angka.',
        'kapasitas.min' => 'Kapasitas minimal 1 peserta.',
        'status.required' => 'Status lokasi wajib dipilih.',
    ]);

    DB::transaction(function () use ($id, $validated) {

        $lokasi = LokasiPenempatan::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        // Ambil penempatan aktif dengan jadwal lengkap
        // yang belum berakhir untuk validasi kapasitas.
        $penempatan = PenempatanPkl::with('peserta.pengajuan')
            ->where('lokasi_penempatan_id', $lokasi->id)
            ->where('status', 'aktif')
            ->whereHas('peserta.pengajuan', function ($query) {
                $query->where('status', 'diterima')
                    ->whereNotNull('tanggal_mulai_resmi')
                    ->whereNotNull('tanggal_selesai_resmi')
                    ->whereDate('tanggal_selesai_resmi', '>=', today());
            })
            ->get();

        // Periksa peserta yang masih menggunakan lokasi,
        // termasuk peserta yang belum memiliki jadwal resmi.
        $pesertaMasihMenggunakan = PenempatanPkl::with('peserta.pengajuan')
            ->where('lokasi_penempatan_id', $lokasi->id)
            ->where('status', 'aktif')
            ->whereHas('peserta.pengajuan', function ($query) {
                $query->where('status', 'diterima')
                    ->where(function ($jadwal) {
                        $jadwal->whereNull('tanggal_mulai_resmi')
                            ->orWhereNull('tanggal_selesai_resmi')
                            ->orWhereDate('tanggal_selesai_resmi', '>=', today());
                    });
            })
            ->get();

        // Kelompokkan peserta berdasarkan status pelaksanaan.
        if ($validated['status'] === 'nonaktif' && $pesertaMasihMenggunakan->isNotEmpty()) {

            $belumDijadwalkan = 0;
            $belumMulai = 0;
            $sedangBerlangsung = 0;

            foreach ($pesertaMasihMenggunakan as $item) {
                $pengajuan = $item->peserta?->pengajuan;

                if (!$pengajuan) {
                    continue;
                }

                if (
                    !$pengajuan->tanggal_mulai_resmi ||
                    !$pengajuan->tanggal_selesai_resmi
                ) {
                    $belumDijadwalkan++;
                    continue;
                }

                $tanggalMulai = Carbon::parse($pengajuan->tanggal_mulai_resmi);

                if ($tanggalMulai->startOfDay()->gt(today())) {
                    $belumMulai++;
                } else {
                    $sedangBerlangsung++;
                }
            }

            $rincian = [];

            if ($belumDijadwalkan > 0) {
                $rincian[] = "{$belumDijadwalkan} peserta belum dijadwalkan";
            }

            if ($belumMulai > 0) {
                $rincian[] = "{$belumMulai} peserta belum mulai";
            }

            if ($sedangBerlangsung > 0) {
                $rincian[] = "{$sedangBerlangsung} peserta sedang berlangsung";
            }

            $pesan = 'Lokasi ' . $lokasi->nama_lokasi
                . ' belum dapat dinonaktifkan karena masih digunakan oleh '
                . implode(', ', $rincian)
                . '. Pindahkan peserta ke lokasi lain terlebih dahulu.';

            throw ValidationException::withMessages([
                'status' => $pesan,
            ]);
        }

        // Hitung kebutuhan kapasitas maksimum pada periode yang bertumpang tindih.
        $kapasitasTerpakai = $this->maxKapasitasTerpakai($penempatan);

        if ((int) $validated['kapasitas'] < $kapasitasTerpakai) {
            throw ValidationException::withMessages([
                'kapasitas' => "Kapasitas tidak boleh lebih kecil dari kebutuhan maksimum {$kapasitasTerpakai} peserta pada periode PKL yang bertumpang tindih.",
            ]);
        }

        $lokasi->update($validated);
    });

    return redirect()
        ->route('admin.lokasi-penempatan')
        ->with('success', 'Data lokasi penempatan berhasil diperbarui.');
}


    /**
     * Menghitung jumlah peserta maksimum yang menempati lokasi
     * pada waktu yang bersamaan.
     */
    private function maxKapasitasTerpakai($penempatan): int
    {
        $peristiwa = [];

        foreach ($penempatan as $item) {
            $pengajuan = $item->peserta?->pengajuan;

            if (
                !$pengajuan ||
                !$pengajuan->tanggal_mulai_resmi ||
                !$pengajuan->tanggal_selesai_resmi
            ) {
                continue;
            }

            $mulai = Carbon::parse($pengajuan->tanggal_mulai_resmi)
                ->startOfDay();

            $selesai = Carbon::parse($pengajuan->tanggal_selesai_resmi)
                ->startOfDay()
                ->addDay();

            // +1 saat mulai, -1 setelah tanggal selesai.
            $peristiwa[] = [
                'tanggal' => $mulai->timestamp,
                'perubahan' => 1,
            ];

            $peristiwa[] = [
                'tanggal' => $selesai->timestamp,
                'perubahan' => -1,
            ];
        }

        // Jika tanggal sama, proses pengurangan sebelum penambahan.
        usort($peristiwa, function ($a, $b) {
            if ($a['tanggal'] === $b['tanggal']) {
                return $a['perubahan'] <=> $b['perubahan'];
            }

            return $a['tanggal'] <=> $b['tanggal'];
        });

        $jumlahBerjalan = 0;
        $maksimum = 0;

        foreach ($peristiwa as $peristiwaTanggal) {
            $jumlahBerjalan += $peristiwaTanggal['perubahan'];
            $maksimum = max($maksimum, $jumlahBerjalan);
        }

        return $maksimum;
    }
}
