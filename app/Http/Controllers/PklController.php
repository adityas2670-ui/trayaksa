<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPkl;
use App\Models\PesertaPkl;
use App\Models\DokumenPkl;
use App\Models\PersyaratanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PklController extends Controller
{
    // Menampilkan halaman informasi dan formulir PKL
    // Menampilkan halaman informasi PKL
    public function index()
    {
        $persyaratan = PersyaratanPkl::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        return view('pkl', compact('persyaratan'));
    }

    // Menampilkan halaman formulir pengajuan PKL
    public function create()
    {
        $persyaratan = PersyaratanPkl::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        return view('pengajuan-pkl', compact('persyaratan'));
    }

    // Memproses pengajuan PKL
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_pengaju' => 'required|in:sekolah,siswa',

            'nama_sekolah' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'alamat_sekolah' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',

            'nama_pengaju' => 'required_if:jenis_pengaju,sekolah|nullable|string|max:255',
            'hubungan_pengaju' => 'required_if:jenis_pengaju,sekolah|nullable|string|max:100',
            'whatsapp_pengaju' => 'required_if:jenis_pengaju,sekolah|nullable|string|max:20',

            'nama_guru_pembimbing' => 'required_if:jenis_pengaju,siswa|nullable|string|max:255',
            'whatsapp_guru_pembimbing' => 'required_if:jenis_pengaju,siswa|nullable|string|max:20',

            'peserta' => 'required|array|min:1',
            'peserta.*.nama_lengkap' => 'required|string|max:255',
            'peserta.*.nis' => 'nullable|string|max:50',
            'peserta.*.nisn' => 'nullable|string|max:50',
            'peserta.*.tempat_lahir' => 'nullable|string|max:100',
            'peserta.*.tanggal_lahir' => 'nullable|date',
            'peserta.*.jenis_kelamin' => 'nullable|string|max:20',
            'peserta.*.kelas' => 'nullable|string|max:50',
            'peserta.*.nomor_whatsapp' => 'nullable|string|max:20',
            'peserta.*.alamat' => 'nullable|string',

            'peserta.*.kartu_pelajar' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'surat_permohonan' => 'required|file|mimes:pdf|max:5120',

            'persetujuan' => 'accepted',
        ]);

        $nomorPengajuan = 'PKL-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        $kodeAkses = strtoupper(Str::random(8));

        DB::transaction(function () use ($request, $validated, $nomorPengajuan, $kodeAkses) {


            // Menyimpan data pengajuan
            $pengajuan = PengajuanPkl::create([
                'nomor_pengajuan' => $nomorPengajuan,
                'kode_akses' => Hash::make($kodeAkses),
                'jenis_pengaju' => $validated['jenis_pengaju'],
                'nama_sekolah' => $validated['nama_sekolah'],
                'jurusan' => $validated['jurusan'],
                'alamat_sekolah' => $validated['alamat_sekolah'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],

                'nama_pengaju' => $validated['nama_pengaju'] ?? null,
                'hubungan_pengaju' => $validated['hubungan_pengaju'] ?? null,
                'whatsapp_pengaju' => $validated['whatsapp_pengaju'] ?? null,

                'whatsapp_siswa' => $validated['jenis_pengaju'] === 'siswa'
                    ? ($validated['peserta'][0]['nomor_whatsapp'] ?? null)
                    : null,

                'nama_guru_pembimbing' => $validated['nama_guru_pembimbing'] ?? null,
                'whatsapp_guru_pembimbing' => $validated['whatsapp_guru_pembimbing'] ?? null,

                'status' => 'menunggu',
            ]);

            // Mengambil persyaratan surat pengantar
            $surat = PersyaratanPkl::where('nama_persyaratan', 'Surat Pengantar PKL')
                ->where('target', 'pengajuan')
                ->firstOrFail();

            // Menyimpan file surat pengantar
            $fileSurat = $request->file('surat_permohonan');

            $pathSurat = $fileSurat->store('dokumen-pkl', 'public');

            DokumenPkl::create([
                'persyaratan_pkl_id' => $surat->id,
                'pengajuan_pkl_id' => $pengajuan->id,
                'nama_file' => $fileSurat->getClientOriginalName(),
                'path_file' => $pathSurat,
                'status_verifikasi' => 'menunggu',
            ]);

            // Mengambil persyaratan kartu pelajar
            $persyaratanKartu = PersyaratanPkl::where('nama_persyaratan', 'Kartu Pelajar')
                ->where('target', 'peserta')
                ->firstOrFail();

            // Menyimpan setiap peserta dan kartu pelajarnya
            foreach ($validated['peserta'] as $index => $dataPeserta) {

                $peserta = PesertaPkl::create([
                    'pengajuan_pkl_id' => $pengajuan->id,
                    'nama_lengkap' => $dataPeserta['nama_lengkap'],
                    'nis' => $dataPeserta['nis'] ?? null,
                    'nisn' => $dataPeserta['nisn'] ?? null,
                    'tempat_lahir' => $dataPeserta['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $dataPeserta['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $dataPeserta['jenis_kelamin'] ?? null,
                    'kelas' => $dataPeserta['kelas'] ?? null,
                    'jurusan' => $validated['jurusan'],
                    'nomor_whatsapp' => $dataPeserta['nomor_whatsapp'] ?? null,
                    'alamat' => $dataPeserta['alamat'] ?? null,
                    'status' => 'aktif',
                ]);

                $fileKartu = $request->file("peserta.$index.kartu_pelajar");

                $pathKartu = $fileKartu->store('dokumen-pkl', 'public');

                DokumenPkl::create([
                    'persyaratan_pkl_id' => $persyaratanKartu->id,
                    'pengajuan_pkl_id' => $pengajuan->id,
                    'peserta_pkl_id' => $peserta->id,
                    'nama_file' => $fileKartu->getClientOriginalName(),
                    'path_file' => $pathKartu,
                    'status_verifikasi' => 'menunggu',
                ]);
            }
        });

        return redirect()->route('pengajuan.konfirmasi')->with([
            'nomor_pengajuan' => $nomorPengajuan,
            'kode_akses' => $kodeAkses,
            'jenis_pengajuan' => 'PKL',
        ]);
    }
}
