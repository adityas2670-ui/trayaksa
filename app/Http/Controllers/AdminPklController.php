<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPkl;
use App\Models\PengajuanMagang;
use App\Models\PesertaMagang;
use App\Models\LokasiPenempatan;
use App\Models\PesertaPkl;
use App\Models\PenempatanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Models\PenempatanMagang;
use App\Services\KapasitasPenempatanService;

class AdminPklController extends Controller
{


    public function index(Request $request)
    {
        $tahun = (int) $request->input('tahun', now()->year);

        // Validasi tahun
        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        // ==============================
        // RINGKASAN AKTIVITAS
        // ==============================

        $totalPengajuan = PengajuanPkl::count()
            + PengajuanMagang::count();

        $tanggalHariIni = today();

        // Kegiatan PKL yang sedang berlangsung
        $kegiatanPklBerlangsung = PengajuanPkl::where('status', 'diterima')
            ->whereNotNull('tanggal_mulai_resmi')
            ->whereNotNull('tanggal_selesai_resmi')
            ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
            ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni)
            ->count();

        // Kegiatan Magang yang sedang berlangsung
        $kegiatanMagangBerlangsung = PengajuanMagang::where('status', 'diterima')
            ->whereNotNull('tanggal_mulai_resmi')
            ->whereNotNull('tanggal_selesai_resmi')
            ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
            ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni)
            ->count();

        $kegiatanBerlangsung = $kegiatanPklBerlangsung
            + $kegiatanMagangBerlangsung;

        // Peserta PKL yang sedang aktif
        $pesertaPklAktif = PesertaPkl::whereHas('pengajuan', function ($query) use ($tanggalHariIni) {
            $query->where('status', 'diterima')
                ->whereNotNull('tanggal_mulai_resmi')
                ->whereNotNull('tanggal_selesai_resmi')
                ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
                ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni);
        })->count();

        // Peserta Magang yang sedang aktif
        $pesertaMagangAktif = PesertaMagang::whereHas('pengajuan', function ($query) use ($tanggalHariIni) {
            $query->where('status', 'diterima')
                ->whereNotNull('tanggal_mulai_resmi')
                ->whereNotNull('tanggal_selesai_resmi')
                ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
                ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni);
        })->count();

        $pesertaAktif = $pesertaPklAktif + $pesertaMagangAktif;


        // ==============================
        // GRAFIK PERKEMBANGAN PENGAJUAN
        // ==============================

        $dataPengajuanPkl = PengajuanPkl::selectRaw(
            'MONTH(created_at) as bulan, COUNT(*) as jumlah'
        )
            ->whereYear('created_at', $tahun)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('jumlah', 'bulan');

        $dataPengajuanMagang = PengajuanMagang::selectRaw(
            'MONTH(created_at) as bulan, COUNT(*) as jumlah'
        )
            ->whereYear('created_at', $tahun)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('jumlah', 'bulan');

        $grafikPengajuan = collect(range(1, 12))->map(function ($bulan) use (
            $dataPengajuanPkl,
            $dataPengajuanMagang
        ) {
            return [
                'bulan' => $bulan,
                'pkl' => $dataPengajuanPkl[$bulan] ?? 0,
                'magang' => $dataPengajuanMagang[$bulan] ?? 0,
            ];
        });



    // ==============================
    // PENGINGAT ADMIN
    // ==============================

    // Pengajuan belum diverifikasi
    $pengingatMenungguPkl = PengajuanPkl::where('status', 'menunggu')->count();

    $pengingatMenungguMagang = PengajuanMagang::where('status', 'menunggu')->count();


    // Pengajuan diterima tetapi belum dijadwalkan
    $pengingatBelumDijadwalkanPkl = PengajuanPkl::where('status', 'diterima')
        ->where(function ($query) {
            $query->whereNull('tanggal_mulai_resmi')
                ->orWhereNull('tanggal_selesai_resmi');
        })->count();

    $pengingatBelumDijadwalkanMagang = PengajuanMagang::where('status', 'diterima')
        ->where(function ($query) {
            $query->whereNull('tanggal_mulai_resmi')
                ->orWhereNull('tanggal_selesai_resmi');
        })->count();


    // Jadwal mulai dalam 7 hari ke depan
    $pengingatSegeraMulaiPkl = PengajuanPkl::where('status', 'diterima')
        ->whereNotNull('tanggal_mulai_resmi')
        ->whereNotNull('tanggal_selesai_resmi')
        ->whereDate('tanggal_mulai_resmi', '>', $tanggalHariIni)
        ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni->copy()->addDays(7))
        ->count();

    $pengingatSegeraMulaiMagang = PengajuanMagang::where('status', 'diterima')
        ->whereNotNull('tanggal_mulai_resmi')
        ->whereNotNull('tanggal_selesai_resmi')
        ->whereDate('tanggal_mulai_resmi', '>', $tanggalHariIni)
        ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni->copy()->addDays(7))
        ->count();


    // Jadwal selesai dalam 7 hari ke depan
    $pengingatSegeraSelesaiPkl = PengajuanPkl::where('status', 'diterima')
        ->whereNotNull('tanggal_mulai_resmi')
        ->whereNotNull('tanggal_selesai_resmi')
        ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
        ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni)
        ->whereDate('tanggal_selesai_resmi', '<=', $tanggalHariIni->copy()->addDays(7))
        ->count();

    $pengingatSegeraSelesaiMagang = PengajuanMagang::where('status', 'diterima')
        ->whereNotNull('tanggal_mulai_resmi')
        ->whereNotNull('tanggal_selesai_resmi')
        ->whereDate('tanggal_mulai_resmi', '<=', $tanggalHariIni)
        ->whereDate('tanggal_selesai_resmi', '>=', $tanggalHariIni)
        ->whereDate('tanggal_selesai_resmi', '<=', $tanggalHariIni->copy()->addDays(7))
        ->count();



        return view('admin.dashboard', compact(
    'tahun',
    'totalPengajuan',
    'pesertaAktif',
    'kegiatanBerlangsung',
    'grafikPengajuan',

    'pengingatMenungguPkl',
    'pengingatMenungguMagang',

    'pengingatBelumDijadwalkanPkl',
    'pengingatBelumDijadwalkanMagang',

    'pengingatSegeraMulaiPkl',
    'pengingatSegeraMulaiMagang',

    'pengingatSegeraSelesaiPkl',
    'pengingatSegeraSelesaiMagang'
));
    }



public function daftarPengajuan(Request $request)
{
    $query = PengajuanPkl::with('peserta');

    // Ringkasan seluruh pengajuan PKL
    $ringkasan = [
    'total' => PengajuanPkl::count(),

    'menunggu' => PengajuanPkl::where('status', 'menunggu')->count(),

    'diterima' => PengajuanPkl::where('status', 'diterima')->count(),

    'ditolak' => PengajuanPkl::where('status', 'ditolak')->count(),
];

    // Pencarian pengajuan
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nomor_pengajuan', 'like', "%{$search}%")
                ->orWhere('nama_pengaju', 'like', "%{$search}%")
                ->orWhere('nama_sekolah', 'like', "%{$search}%")
                ->orWhereHas('peserta', function ($peserta) use ($search) {
                    $peserta->where('nama_lengkap', 'like', "%{$search}%");
                });
        });
    }

    // Filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter jenis pendaftar
    if ($request->filled('jenis_pengaju')) {
        $query->where('jenis_pengaju', $request->jenis_pengaju);
    }

    $pengajuan = $query->latest()->paginate(10)->withQueryString();

    return view('admin.pengajuan-pkl', compact(
    'pengajuan',
    'ringkasan'
    ));
}

    public function show($id)
    {
        $pengajuan = PengajuanPkl::with([
            'peserta',
            'dokumen.persyaratan'
        ])->findOrFail($id);

        return view('admin.detail-pengajuan', compact('pengajuan'));
    }


public function update(Request $request, $id)
{
    $pengajuan = PengajuanPkl::findOrFail($id);

    $validated = $request->validate([
        'status' => 'required|in:menunggu,diterima,ditolak',
        'catatan_admin' => 'nullable|string',
    ], [
        'status.required' => 'Status pengajuan wajib dipilih.',
    ]);

    $pengajuan->status = $validated['status'];

    $pengajuan->catatan_admin =
        $validated['catatan_admin'] ?? null;

    $pengajuan->save();

    return redirect()
        ->route('admin.pengajuan.show', $pengajuan->id)
        ->with('success', 'Status pengajuan berhasil diperbarui.');
}


public function pengelolaan(Request $request)
{
    // Data seluruh pengajuan yang diterima untuk statistik
    $semuaPengajuan = PengajuanPkl::withCount('peserta')
        ->where('status', 'diterima')
        ->get();

    // Statistik keseluruhan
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

    // Query daftar pengajuan
    $query = PengajuanPkl::with([
        'peserta.penempatanAktif.lokasi',
    ])->withCount('peserta')
        ->where('status', 'diterima');

    // Pencarian nomor pengajuan, sekolah, atau peserta
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nomor_pengajuan', 'like', "%{$search}%")
                ->orWhere('nama_sekolah', 'like', "%{$search}%")
                ->orWhereHas('peserta', function ($peserta) use ($search) {
                    $peserta->where('nama_lengkap', 'like', "%{$search}%");
                });
        });
    }

        // Filter khusus dari pengingat dashboard
    $filterPengingat = $request->input('pengingat');

    if ($filterPengingat === 'segera_mulai') {
        $query->whereNotNull('tanggal_mulai_resmi')
            ->whereNotNull('tanggal_selesai_resmi')
            ->whereDate('tanggal_mulai_resmi', '>', today())
            ->whereDate('tanggal_mulai_resmi', '<=', today()->copy()->addDays(7));
    }

    if ($filterPengingat === 'segera_selesai') {
        $query->whereNotNull('tanggal_mulai_resmi')
            ->whereNotNull('tanggal_selesai_resmi')
            ->whereDate('tanggal_mulai_resmi', '<=', today())
            ->whereDate('tanggal_selesai_resmi', '>=', today())
            ->whereDate('tanggal_selesai_resmi', '<=', today()->copy()->addDays(7));
    }

    $pengajuan = $query->get();

    // Urutan prioritas pelaksanaan
    $urutan = [
        'berlangsung' => 1,
        'belum_mulai' => 2,
        'belum_dijadwalkan' => 3,
        'selesai' => 4,
    ];

    $pengajuan = $pengajuan->sortBy(function ($item) use ($urutan) {
        return [
            $urutan[$item->status_pelaksanaan] ?? 5,
            $item->tanggal_mulai_resmi?->timestamp ?? PHP_INT_MAX,
        ];
    });

    // Filter status pelaksanaan
    $statusValid = [
        'belum_dijadwalkan',
        'belum_mulai',
        'berlangsung',
        'selesai',
    ];

    $filterStatus = $request->input('status');

    if (in_array($filterStatus, $statusValid, true)) {
        $pengajuan = $pengajuan->filter(function ($item) use ($filterStatus) {
            return $item->status_pelaksanaan === $filterStatus;
        });
    }

    $pengajuan = $pengajuan->values();

    return view('admin.pengelolaan-pkl', compact(
    'pengajuan',
    'ringkasan',
    'filterStatus'
    ));
}

public function detailPengelolaan($id)
{
    $pengajuan = PengajuanPkl::with([
        'peserta.penempatanAktif.lokasi',
        'peserta.penempatan.lokasi',
    ])
        ->where('status', 'diterima')
        ->findOrFail($id);

    $lokasi = LokasiPenempatan::where('status', 'aktif')
        ->orderBy('nama_lokasi')
        ->get();

    return view('admin.detail-pengelolaan-pkl', compact(
        'pengajuan',
        'lokasi'
    ));
}

public function updateJadwal(Request $request, $id)
{
    $validated = $request->validate([
        'tanggal_mulai_resmi' => 'required|date',
        'tanggal_selesai_resmi' => 'required|date|after_or_equal:tanggal_mulai_resmi',
    ], [
        'tanggal_mulai_resmi.required' => 'Tanggal mulai wajib diisi.',
        'tanggal_selesai_resmi.required' => 'Tanggal selesai wajib diisi.',
        'tanggal_selesai_resmi.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
    ]);

    DB::transaction(function () use ($id, $validated) {

        $pengajuan = PengajuanPkl::whereKey($id)
            ->where('status', 'diterima')
            ->lockForUpdate()
            ->firstOrFail();

        // Ambil semua lokasi aktif peserta pada pengajuan ini.
        $lokasiIds = PenempatanPkl::where('status', 'aktif')
            ->whereHas('peserta', function ($query) use ($pengajuan) {
                $query->where('pengajuan_pkl_id', $pengajuan->id);
            })
            ->distinct()
            ->orderBy('lokasi_penempatan_id')
            ->pluck('lokasi_penempatan_id');

        if ($lokasiIds->isNotEmpty()) {

            // Kunci semua lokasi agar proses penempatan lain
            // tidak dapat mengubah kapasitas secara bersamaan.
            $lokasi = LokasiPenempatan::whereIn('id', $lokasiIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $kapasitasService = app(KapasitasPenempatanService::class);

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
        ->route('admin.pengelolaan.pkl.detail', $id)
        ->with('success', 'Jadwal resmi PKL berhasil diperbarui.');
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

        $peserta = PesertaPkl::with('pengajuan')
            ->lockForUpdate()
            ->findOrFail($pesertaId);

        $pengajuan = $peserta->pengajuan;

        if (!$pengajuan || $pengajuan->status !== 'diterima') {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    'Peserta tidak berasal dari pengajuan PKL yang diterima.',
            ]);
        }

        if (
            !$pengajuan->tanggal_mulai_resmi ||
            !$pengajuan->tanggal_selesai_resmi
        ) {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    'Tentukan jadwal resmi PKL terlebih dahulu sebelum menempatkan peserta.',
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

        $penempatanLama = PenempatanPkl::where('peserta_pkl_id', $peserta->id)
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
            'pkl',
            $peserta->id
        );

        if ($jumlahPeserta >= $lokasi->kapasitas) {
            throw ValidationException::withMessages([
                'lokasi_penempatan_id' =>
                    "Kapasitas lokasi {$lokasi->nama_lokasi} sudah penuh untuk periode PKL tersebut. Kapasitas: {$lokasi->kapasitas} peserta.",
            ]);
        }

        PenempatanPkl::where('peserta_pkl_id', $peserta->id)
            ->where('status', 'aktif')
            ->update([
                'status' => 'dipindahkan',
                'updated_at' => now(),
            ]);

        PenempatanPkl::create([
            'peserta_pkl_id' => $peserta->id,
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
        ->route('admin.pengelolaan.pkl.detail', $hasil['pengajuan_id'])
        ->with('success', $hasil['pesan']);
}



public function kalender(Request $request)
{
    $bulan = (int) $request->input('bulan', now()->month);
    $tahun = (int) $request->input('tahun', now()->year);

    // Validasi bulan dan tahun
    if ($bulan < 1 || $bulan > 12) {
        $bulan = now()->month;
    }

    if ($tahun < 2020 || $tahun > 2100) {
        $tahun = now()->year;
    }

    // Rentang bulan yang dipilih
    $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

    // Rentang tanggal untuk tampilan kalender
    $awalKalender = $tanggalAwal->copy()->startOfWeek(Carbon::MONDAY);
    $akhirKalender = $tanggalAkhir->copy()->endOfWeek(Carbon::SUNDAY);

    // Ambil jadwal PKL
    $jadwalPkl = PengajuanPkl::withCount('peserta')
        ->where('status', 'diterima')
        ->whereNotNull('tanggal_mulai_resmi')
        ->whereNotNull('tanggal_selesai_resmi')
        ->whereDate('tanggal_mulai_resmi', '<=', $tanggalAkhir)
        ->whereDate('tanggal_selesai_resmi', '>=', $tanggalAwal)
        ->get()
        ->each(function ($item) {
            $item->jenis_program = 'PKL';
        });

    // Ambil jadwal Magang
    $jadwalMagang = PengajuanMagang::withCount('peserta')
        ->where('status', 'diterima')
        ->whereNotNull('tanggal_mulai_resmi')
        ->whereNotNull('tanggal_selesai_resmi')
        ->whereDate('tanggal_mulai_resmi', '<=', $tanggalAkhir)
        ->whereDate('tanggal_selesai_resmi', '>=', $tanggalAwal)
        ->get()
        ->each(function ($item) {
            $item->jenis_program = 'Magang';
        });

    // Gabungkan jadwal PKL dan Magang
    $jadwal = $jadwalPkl
        ->concat($jadwalMagang)
        ->sortBy(function ($item) {
            return $item->tanggal_mulai_resmi->timestamp;
        })
        ->values();

    // Ringkasan agenda bulan terpilih
    $ringkasanKalender = [
        'total_jadwal' => $jadwal->count(),

        'total_peserta' => $jadwal->sum('peserta_count'),

        'sedang_berlangsung' => $jadwal
            ->filter(function ($item) {
                return $item->status_pelaksanaan === 'berlangsung';
            })
            ->count(),

        'total_pkl' => $jadwal
            ->where('jenis_program', 'PKL')
            ->count(),

        'total_magang' => $jadwal
            ->where('jenis_program', 'Magang')
            ->count(),
    ];

    // Membuat daftar tanggal kalender
    $hariKalender = collect();

    for (
        $tanggal = $awalKalender->copy();
        $tanggal->lte($akhirKalender);
        $tanggal->addDay()
    ) {
        $hariKalender->push($tanggal->copy());
    }

    // Navigasi bulan
    $bulanSebelumnya = $tanggalAwal->copy()->subMonth();
    $bulanBerikutnya = $tanggalAwal->copy()->addMonth();

    return view('admin.kalender', compact(
        'jadwal',
        'hariKalender',
        'tanggalAwal',
        'tanggalAkhir',
        'bulan',
        'tahun',
        'bulanSebelumnya',
        'bulanBerikutnya',
        'ringkasanKalender'
    ));
}


}
