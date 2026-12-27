<?php

namespace App\Http\Controllers;

use App\Models\PersyaratanMagang;
use App\Models\PengajuanMagang;
use App\Models\PesertaMagang;
use App\Models\DokumenMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class MagangController extends Controller
{
    // Halaman informasi Magang
    public function index()
    {
        $persyaratanPengajuan = PersyaratanMagang::where('aktif', true)
            ->where('jenis_dokumen', 'pengajuan')
            ->orderBy('urutan')
            ->get();

        $persyaratanPeserta = PersyaratanMagang::where('aktif', true)
            ->where('jenis_dokumen', 'peserta')
            ->orderBy('urutan')
            ->get();

        return view('magang', compact(
            'persyaratanPengajuan',
            'persyaratanPeserta'
        ));
    }

    // Halaman formulir pengajuan Magang
    public function create()
    {
        $persyaratanPengajuan = PersyaratanMagang::where('aktif', true)
            ->where('jenis_dokumen', 'pengajuan')
            ->orderBy('urutan')
            ->get();

        $persyaratanPeserta = PersyaratanMagang::where('aktif', true)
            ->where('jenis_dokumen', 'peserta')
            ->orderBy('urutan')
            ->get();

        return view('pengajuan-magang', compact(
            'persyaratanPengajuan',
            'persyaratanPeserta'
        ));
    }

    // Penyimpanan pengajuan Magang
    public function store(Request $request)
{
    // Ambil persyaratan yang masih aktif
    $persyaratanPengajuan = PersyaratanMagang::where('aktif', true)
        ->where('jenis_dokumen', 'pengajuan')
        ->orderBy('urutan')
        ->get();

    $persyaratanPeserta = PersyaratanMagang::where('aktif', true)
        ->where('jenis_dokumen', 'peserta')
        ->orderBy('urutan')
        ->get();

    // Validasi dasar pengajuan
    $rules = [
        'jenis_pengajuan' => 'required|in:mandiri,kelompok',

        'nama_universitas' => 'required|string|max:255',
        'alamat_universitas' => 'required|string',

        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',

        'peserta' => 'required|array|min:1',

        'peserta.*.nama_lengkap' => 'required|string|max:255',
        'peserta.*.nim' => 'required|string|max:100|distinct',
        'peserta.*.fakultas' => 'required|string|max:255',
        'peserta.*.program_studi' => 'required|string|max:255',

        'peserta.*.tempat_lahir' => 'nullable|string|max:255',
        'peserta.*.tanggal_lahir' => 'nullable|date',
        'peserta.*.jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',

        'peserta.*.nomor_whatsapp' => 'required|string|max:20',
        'peserta.*.email' => 'required|email|max:255',
        'peserta.*.alamat' => 'required|string',
    ];

    // Validasi dokumen tingkat pengajuan
    foreach ($persyaratanPengajuan as $item) {
        $rules["dokumen_pengajuan.{$item->id}"] =
            'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
    }

    // Validasi dokumen setiap peserta
    foreach ($persyaratanPeserta as $item) {
        $rules["peserta.*.dokumen.{$item->id}"] =
            'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
    }

    $messages = [
        'jenis_pengajuan.required' => 'Jenis pengajuan wajib dipilih.',

        'nama_universitas.required' => 'Nama universitas wajib diisi.',
        'alamat_universitas.required' => 'Alamat universitas wajib diisi.',

        'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
        'tanggal_selesai.after_or_equal' =>
            'Tanggal selesai tidak boleh sebelum tanggal mulai.',

        'peserta.required' => 'Data peserta wajib diisi.',
        'peserta.min' => 'Minimal harus ada satu peserta.',

        'peserta.*.nama_lengkap.required' => 'Nama peserta wajib diisi.',
        'peserta.*.nim.required' => 'NIM peserta wajib diisi.',
        'peserta.*.nim.distinct' => 'NIM setiap peserta tidak boleh sama.',
        'peserta.*.fakultas.required' => 'Fakultas wajib diisi.',
        'peserta.*.program_studi.required' => 'Program studi wajib diisi.',
        'peserta.*.nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
        'peserta.*.email.required' => 'Email peserta wajib diisi.',
        'peserta.*.email.email' => 'Format email peserta tidak valid.',
        'peserta.*.alamat.required' => 'Alamat peserta wajib diisi.',

        'dokumen_pengajuan.*.required' =>
            'Dokumen persyaratan pengajuan wajib diunggah.',
        'dokumen_pengajuan.*.mimes' =>
            'Dokumen pengajuan harus berformat PDF, JPG, JPEG, atau PNG.',
        'dokumen_pengajuan.*.max' =>
            'Ukuran dokumen pengajuan maksimal 5 MB.',

        'peserta.*.dokumen.*.required' =>
            'Dokumen persyaratan setiap peserta wajib diunggah.',
        'peserta.*.dokumen.*.mimes' =>
            'Dokumen peserta harus berformat PDF, JPG, JPEG, atau PNG.',
        'peserta.*.dokumen.*.max' =>
            'Ukuran dokumen peserta maksimal 5 MB.',
    ];

    $validator = Validator::make($request->all(), $rules, $messages);

    // Validasi jumlah peserta berdasarkan jenis pengajuan
    $validator->after(function ($validator) use ($request) {
        $jumlahPeserta = count($request->input('peserta', []));

        if (
            $request->jenis_pengajuan === 'mandiri'
            && $jumlahPeserta !== 1
        ) {
            $validator->errors()->add(
                'peserta',
                'Pengajuan mandiri hanya diperbolehkan untuk satu peserta.'
            );
        }

        if (
            $request->jenis_pengajuan === 'kelompok'
            && $jumlahPeserta < 2
        ) {
            $validator->errors()->add(
                'peserta',
                'Pengajuan kelompok minimal terdiri dari dua peserta.'
            );
        }
    });

    $validated = $validator->validate();

    // Menampung file agar bisa dihapus jika transaksi gagal
    $uploadedFiles = [];

    try {
        $nomorPengajuan = 'MAG-' .
            now()->format('Ymd') . '-' .
            Str::upper(Str::random(6));

        $kodeAkses = strtoupper(Str::random(8));
        DB::transaction(function () use (
            $request,
            $validated,
            $persyaratanPengajuan,
            $persyaratanPeserta,
            $nomorPengajuan,
            $kodeAkses,
            &$uploadedFiles
        ) {

            // Simpan data pengajuan
            $pengajuan = PengajuanMagang::create([
                'nomor_pengajuan' => $nomorPengajuan,
                'kode_akses' => Hash::make($kodeAkses),
                'jenis_pengajuan' => $validated['jenis_pengajuan'],
                'nama_universitas' => $validated['nama_universitas'],
                'alamat_universitas' => $validated['alamat_universitas'],
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'status' => 'menunggu',
            ]);

            // Simpan dokumen tingkat pengajuan
            foreach ($persyaratanPengajuan as $item) {
                $file = $request->file(
                    "dokumen_pengajuan.{$item->id}"
                );

                if ($file) {
                    $path = $file->store(
                        'dokumen-magang/pengajuan',
                        'public'
                    );

                    $uploadedFiles[] = $path;

                    DokumenMagang::create([
                        'persyaratan_magang_id' => $item->id,
                        'pengajuan_magang_id' => $pengajuan->id,
                        'peserta_magang_id' => null,
                        'nama_file' => $file->getClientOriginalName(),
                        'path_file' => $path,
                        'status_verifikasi' => 'menunggu',
                    ]);
                }
            }

            // Simpan data peserta
            foreach ($validated['peserta'] as $index => $dataPeserta) {
                $peserta = PesertaMagang::create([
                    'pengajuan_magang_id' => $pengajuan->id,

                    'nama_lengkap' => $dataPeserta['nama_lengkap'],
                    'nim' => $dataPeserta['nim'],
                    'fakultas' => $dataPeserta['fakultas'],
                    'program_studi' => $dataPeserta['program_studi'],

                    'tempat_lahir' => $dataPeserta['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $dataPeserta['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $dataPeserta['jenis_kelamin'] ?? null,

                    'nomor_whatsapp' => $dataPeserta['nomor_whatsapp'],
                    'email' => $dataPeserta['email'],
                    'alamat' => $dataPeserta['alamat'],

                    // Peserta pertama otomatis menjadi Ketua Kelompok
                    'is_ketua' => (
                        $validated['jenis_pengajuan'] === 'kelompok'
                        && $index === 0
                    ),

                    'status' => 'aktif',
                ]);

                // Simpan dokumen milik masing-masing peserta
                foreach ($persyaratanPeserta as $item) {
                    $file = $request->file(
                        "peserta.{$index}.dokumen.{$item->id}"
                    );

                    if ($file) {
                        $path = $file->store(
                            'dokumen-magang/peserta',
                            'public'
                        );

                        $uploadedFiles[] = $path;

                        DokumenMagang::create([
                            'persyaratan_magang_id' => $item->id,
                            'pengajuan_magang_id' => $pengajuan->id,
                            'peserta_magang_id' => $peserta->id,
                            'nama_file' => $file->getClientOriginalName(),
                            'path_file' => $path,
                            'status_verifikasi' => 'menunggu',
                        ]);
                    }
                }
            }
        });

        return redirect()->route('pengajuan.konfirmasi')->with([
            'nomor_pengajuan' => $nomorPengajuan,
            'kode_akses' => $kodeAkses,
            'jenis_pengajuan' => 'Magang',
        ]);

    } catch (Throwable $e) {

        // Hapus file yang sudah terunggah jika penyimpanan gagal
        if (!empty($uploadedFiles)) {
            Storage::disk('public')->delete($uploadedFiles);
        }

        report($e);

        return back()
            ->withInput()
            ->with(
                'error',
                'Terjadi kesalahan saat menyimpan pengajuan. Silakan coba kembali.'
            );
    }
}
}
