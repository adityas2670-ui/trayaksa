<?php

namespace App\Http\Controllers;

use App\Models\PengajuanMagang;
use App\Models\PesertaMagang;
use App\Models\LokasiPenempatan;
use App\Models\PenempatanMagang;
use App\Models\PenempatanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\KapasitasPenempatanService;


class AdminMagangController extends Controller
{
    public function daftarPengajuan(Request $request)
    {
        $query = PengajuanMagang::with('peserta');

        // Ringkasan seluruh pengajuan Magang
        $ringkasan = [
            'total' => PengajuanMagang::count(),

            'menunggu' => PengajuanMagang::where('status', 'menunggu')->count(),

            'diterima' => PengajuanMagang::where('status', 'diterima')->count(),

            'ditolak' => PengajuanMagang::where('status', 'ditolak')->count(),
        ];

        // Pencarian nomor pengajuan, universitas, atau peserta
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_universitas', 'like', "%{$search}%")
                    ->orWhereHas('peserta', function ($peserta) use ($search) {
                        $peserta->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%")
                            ->orWhere('program_studi', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status pengajuan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter jenis pengajuan
        if ($request->filled('jenis_pengajuan')) {
            $query->where('jenis_pengajuan', $request->jenis_pengajuan);
        }

        $pengajuan = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengajuan-magang', compact(
            'pengajuan',
            'ringkasan'
        ));
    }

    public function show($id)
    {
        $pengajuan = PengajuanMagang::with([
            'peserta',
            'dokumen.persyaratan'
        ])->findOrFail($id);

        return view('admin.detail-pengajuan-magang', compact('pengajuan'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diterima,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Status pengajuan wajib dipilih.',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $pengajuan = PengajuanMagang::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pengajuan hanya dapat diterima jika minimal satu
            // peserta sudah berstatus diterima.
            if ($validated['status'] === 'diterima') {
                $adaPesertaDiterima = PesertaMagang::where(
                    'pengajuan_magang_id',
                    $pengajuan->id
                )
                    ->where('status_penerimaan', 'diterima')
                    ->exists();

                if (!$adaPesertaDiterima) {
                    throw ValidationException::withMessages([
                        'status' =>
                            'Pengajuan belum dapat diterima karena belum ada peserta yang berstatus diterima.',
                    ]);
                }
            }

            // Pengajuan tidak dapat diturunkan statusnya jika masih
            // memiliki peserta dengan penempatan aktif.
            if ($validated['status'] !== 'diterima') {
                $adaPenempatanAktif = PenempatanMagang::where('status', 'aktif')
                    ->whereHas('peserta', function ($query) use ($pengajuan) {
                        $query->where('pengajuan_magang_id', $pengajuan->id);
                    })
                    ->exists();

                if ($adaPenempatanAktif) {
                    throw ValidationException::withMessages([
                        'status' =>
                            'Status pengajuan tidak dapat diubah karena masih terdapat peserta dengan penempatan aktif. Selesaikan atau lepaskan penempatan terlebih dahulu.',
                    ]);
                }
            }

            $pengajuan->update([
                'status' => $validated['status'],
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.pengajuan.magang.detail', $id)
            ->with('success', 'Status pengajuan Magang berhasil diperbarui.');
    }

    public function pengelolaan(Request $request)
    {
        // Mengambil seluruh pengajuan Magang yang sudah diterima
        $semuaPengajuan = PengajuanMagang::withCount([
            'peserta' => function ($query) {
                $query->where('status_penerimaan', 'diterima');
            },
        ])
            ->where('status', 'diterima')
            ->get();

        // Ringkasan status pelaksanaan Magang
        $ringkasan = [
            'total_diterima' => $semuaPengajuan->count(),

            'belum_dijadwalkan' => $semuaPengajuan
                ->where('status_pelaksanaan', 'belum_dijadwalkan')
                ->count(),

            'belum_mulai' => $semuaPengajuan
                ->where('status_pelaksanaan', 'belum_mulai')
                ->count(),

            'berlangsung' => $semuaPengajuan
                ->where('status_pelaksanaan', 'berlangsung')
                ->count(),

            'selesai' => $semuaPengajuan
                ->where('status_pelaksanaan', 'selesai')
                ->count(),
        ];

        // Mengambil data pengajuan beserta peserta dan lokasi penempatan aktif
        $query = PengajuanMagang::with([
            'peserta' => function ($query) {
                $query->where('status_penerimaan', 'diterima')
                    ->with('penempatanAktif.lokasi');
            },
        ])
            ->withCount([
                'peserta' => function ($query) {
                    $query->where('status_penerimaan', 'diterima');
                },
            ])
            ->where('status', 'diterima');

        // Pencarian nomor pengajuan, universitas, atau nama peserta
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_universitas', 'like', "%{$search}%")
                    ->orWhereHas('peserta', function ($peserta) use ($search) {
                        $peserta->where('status_penerimaan', 'diterima')
                            ->where(function ($q) use ($search) {
                                $q->where('nama_lengkap', 'like', "%{$search}%")
                                    ->orWhere('nim', 'like', "%{$search}%")
                                    ->orWhere('program_studi', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $pengajuan = $query->get();

        // Urutan status pelaksanaan
        $urutanStatus = [
            'berlangsung' => 1,
            'belum_mulai' => 2,
            'belum_dijadwalkan' => 3,
            'selesai' => 4,
        ];

        $pengajuan = $pengajuan->sortBy(function ($item) use ($urutanStatus) {
            return $urutanStatus[$item->status_pelaksanaan] ?? 5;
        })->values();

        // Filter status pelaksanaan
        $filterStatus = $request->status;

        if ($filterStatus && array_key_exists($filterStatus, $urutanStatus)) {
            $pengajuan = $pengajuan->filter(function ($item) use ($filterStatus) {
                return $item->status_pelaksanaan === $filterStatus;
            })->values();
        }

        return view('admin.pengelolaan-magang', compact(
            'pengajuan',
            'ringkasan',
            'filterStatus'
        ));
    }

    public function detailPengelolaan($id)
    {
        $pengajuan = PengajuanMagang::with([
            'peserta' => function ($query) {
                $query->where('status_penerimaan', 'diterima')
                    ->with([
                        'penempatanAktif.lokasi',
                        'penempatan.lokasi',
                    ]);
            },
        ])->findOrFail($id);

        abort_unless($pengajuan->status === 'diterima', 404);

        $lokasi = LokasiPenempatan::where('status', 'aktif')
            ->orderBy('nama_lokasi')
            ->get();

        return view('admin.detail-pengelolaan-magang', compact(
            'pengajuan',
            'lokasi'
        ));
    }

    public function updateJadwal(
    Request $request,
    $id,
    KapasitasPenempatanService $kapasitasService
) {
    $validated = $request->validate([
        'tanggal_mulai_resmi' => 'required|date',
        'tanggal_selesai_resmi' => 'required|date|after_or_equal:tanggal_mulai_resmi',
    ], [
        'tanggal_mulai_resmi.required' => 'Tanggal mulai wajib diisi.',
        'tanggal_selesai_resmi.required' => 'Tanggal selesai wajib diisi.',
        'tanggal_selesai_resmi.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
    ]);

    DB::transaction(function () use ($id, $validated, $kapasitasService) {

        $pengajuan = PengajuanMagang::whereKey($id)
            ->where('status', 'diterima')
            ->lockForUpdate()
            ->firstOrFail();

        // Ambil lokasi aktif peserta Magang pada pengajuan ini.
        $lokasiIds = PenempatanMagang::where('status', 'aktif')
            ->whereHas('peserta', function ($query) use ($pengajuan) {
                $query->where('pengajuan_magang_id', $pengajuan->id);
            })
            ->distinct()
            ->orderBy('lokasi_penempatan_id')
            ->pluck('lokasi_penempatan_id');

        if ($lokasiIds->isNotEmpty()) {

            // Kunci lokasi untuk mencegah pemeriksaan kapasitas
            // berlangsung bersamaan dengan proses penempatan.
            $lokasi = LokasiPenempatan::whereIn('id', $lokasiIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($lokasi as $lokasiItem) {

                $kapasitasMaksimum = $kapasitasService
                    ->hitungKapasitasMaksimum(
                        $lokasiItem->id,
                        $pengajuan,
                        $validated['tanggal_mulai_resmi'],
                        $validated['tanggal_selesai_resmi']
                    );

                if ($kapasitasMaksimum > $lokasiItem->kapasitas) {
                    throw ValidationException::withMessages([
                        'tanggal_mulai_resmi' =>
                            "Jadwal tidak dapat disimpan. Lokasi {$lokasiItem->nama_lokasi} membutuhkan kapasitas maksimum {$kapasitasMaksimum} peserta, sedangkan kapasitas lokasi hanya {$lokasiItem->kapasitas} peserta.",
                    ]);
                }
            }
        }

        $pengajuan->update([
            'tanggal_mulai_resmi' => $validated['tanggal_mulai_resmi'],
            'tanggal_selesai_resmi' => $validated['tanggal_selesai_resmi'],
        ]);
    });

    return redirect()
        ->route('admin.pengelolaan.magang.detail', $id)
        ->with('success', 'Jadwal resmi Magang berhasil diperbarui.');
}


    public function updatePenempatan(
    Request $request,
    $pesertaId,
    KapasitasPenempatanService $kapasitasService
) {
    $validated = $request->validate([
        'lokasi_penempatan_id' => [
            'required',
            'integer',
            'exists:lokasi_penempatan,id',
        ],
    ], [
        'lokasi_penempatan_id.required' => 'Silakan pilih lokasi penempatan.',
        'lokasi_penempatan_id.exists' => 'Lokasi penempatan tidak ditemukan.',
    ]);

    $hasil = DB::transaction(function () use (
        $pesertaId,
        $validated,
        $kapasitasService
    ) {

        $peserta = PesertaMagang::with('pengajuan')
            ->lockForUpdate()
            ->findOrFail($pesertaId);

        $pengajuan = $peserta->pengajuan;

        if (!$pengajuan || $pengajuan->status !== 'diterima') {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    'Peserta tidak berasal dari pengajuan Magang yang diterima.',
            ]);
        }

        if ($peserta->status_penerimaan !== 'diterima') {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    'Peserta harus berstatus diterima sebelum dapat ditempatkan.',
            ]);
        }

        if (
            !$pengajuan->tanggal_mulai_resmi ||
            !$pengajuan->tanggal_selesai_resmi
        ) {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    'Tentukan jadwal resmi Magang terlebih dahulu sebelum menempatkan peserta.',
            ]);
        }

        $lokasi = LokasiPenempatan::whereKey(
            $validated['lokasi_penempatan_id']
        )
            ->lockForUpdate()
            ->firstOrFail();

        if ($lokasi->status !== 'aktif') {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' => 'Lokasi tersebut sedang tidak aktif.',
            ]);
        }

        $penempatanLama = PenempatanMagang::where(
            'peserta_magang_id',
            $peserta->id
        )
            ->where('status', 'aktif')
            ->first();

        if (
            $penempatanLama &&
            $penempatanLama->lokasi_penempatan_id == $lokasi->id
        ) {
            return [
                'pengajuan_id' => $pengajuan->id,
                'pesan' => 'Peserta sudah ditempatkan di lokasi tersebut.',
            ];
        }

        // Hitung gabungan peserta PKL dan Magang
        // yang jadwalnya beririsan di lokasi tujuan.
        $jumlahPeserta = $kapasitasService->hitungJumlahTerpakai(
            $lokasi->id,
            $pengajuan->tanggal_mulai_resmi->toDateString(),
            $pengajuan->tanggal_selesai_resmi->toDateString(),
            'magang',
            $peserta->id
        );

        if ($jumlahPeserta >= $lokasi->kapasitas) {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    "Kapasitas lokasi {$lokasi->nama_lokasi} sudah penuh untuk periode Magang tersebut. Kapasitas: {$lokasi->kapasitas} peserta.",
            ]);
        }

        PenempatanMagang::where('peserta_magang_id', $peserta->id)
            ->where('status', 'aktif')
            ->update([
                'status' => 'dipindahkan',
                'updated_at' => now(),
            ]);

        PenempatanMagang::create([
            'peserta_magang_id' => $peserta->id,
            'lokasi_penempatan_id' => $lokasi->id,
            'status' => 'aktif',
        ]);

        return [
            'pengajuan_id' => $pengajuan->id,
            'pesan' => $penempatanLama
                ? 'Peserta berhasil dipindahkan ke lokasi baru.'
                : 'Peserta berhasil ditempatkan.',
        ];
    });

    return redirect()
        ->route('admin.pengelolaan.magang.detail', $hasil['pengajuan_id'])
        ->with('success', $hasil['pesan']);
}


    public function updateStatusPeserta(Request $request, $pesertaId)
    {
        $validated = $request->validate([
            'status_penerimaan' => 'required|in:menunggu,diterima,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ], [
            'status_penerimaan.required' => 'Status penerimaan wajib dipilih.',
            'status_penerimaan.in' => 'Status penerimaan tidak valid.',
            'catatan_admin.max' => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $pengajuanMagangId = DB::transaction(function () use (
            $pesertaId,
            $validated
        ) {
            // Ambil ID pengajuan peserta terlebih dahulu.
            $dataPeserta = PesertaMagang::findOrFail($pesertaId);

            // Kunci pengajuan induk agar perubahan status pengajuan
            // dan keputusan peserta tidak saling bertabrakan.
            $pengajuan = PengajuanMagang::whereKey(
                $dataPeserta->pengajuan_magang_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Kunci data peserta.
            $peserta = PesertaMagang::whereKey($pesertaId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peserta->pengajuan_magang_id != $pengajuan->id) {
                abort(404);
            }

            // Peserta yang masih memiliki penempatan aktif tidak dapat
            // diubah menjadi menunggu atau ditolak.
            if (
                $validated['status_penerimaan'] !== 'diterima'
                && $peserta->penempatanAktif()->exists()
            ) {
                throw ValidationException::withMessages([
                    'status_penerimaan' =>
                        'Peserta masih memiliki penempatan aktif. Lepaskan atau pindahkan penempatannya terlebih dahulu.',
                ]);
            }

            $peserta->update([
                'status_penerimaan' => $validated['status_penerimaan'],
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ]);

            return $pengajuan->id;
        });

        return redirect()
            ->route('admin.pengajuan.magang.detail', $pengajuanMagangId)
            ->with('success', 'Keputusan penerimaan peserta berhasil diperbarui.');
    }


}
