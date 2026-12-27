<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPkl;
use App\Models\PengajuanMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PengajuanTrackingController extends Controller
{
    // Menampilkan konfirmasi setelah pengajuan berhasil dikirim
    public function konfirmasi()
    {
        if (
            !session()->has('nomor_pengajuan') ||
            !session()->has('kode_akses') ||
            !session()->has('jenis_pengajuan')
        ) {
            return redirect()
                ->route('pengajuan.cek')
                ->with('error', 'Halaman konfirmasi sudah tidak tersedia. Silakan cek status menggunakan nomor pengajuan dan kode akses.');
        }

        return view('pengajuan.konfirmasi');
    }

    // Menampilkan formulir cek status
    public function index()
    {
        return view('pengajuan.cek-status');
    }

    // Memeriksa nomor pengajuan dan kode akses
    public function cekStatus(Request $request)
    {
        $validated = $request->validate([
            'nomor_pengajuan' => 'required|string|max:100',
            'kode_akses' => 'required|string|max:50',
        ], [
            'nomor_pengajuan.required' => 'Nomor pengajuan wajib diisi.',
            'kode_akses.required' => 'Kode akses wajib diisi.',
        ]);

        $pengajuan = PengajuanPkl::where(
            'nomor_pengajuan',
            $validated['nomor_pengajuan']
        )->first();

        $jenisPengajuan = 'PKL';

        if (!$pengajuan) {
            $pengajuan = PengajuanMagang::where(
                'nomor_pengajuan',
                $validated['nomor_pengajuan']
            )->first();

            $jenisPengajuan = 'Magang';
        }

        // Validasi kode akses
        if (
            !$pengajuan ||
            !$pengajuan->kode_akses ||
            !Hash::check($validated['kode_akses'], $pengajuan->kode_akses)
        ) {
            return back()
                ->withInput($request->only('nomor_pengajuan'))
                ->with('error', 'Nomor pengajuan atau kode akses tidak sesuai.');
        }

        // Mengambil informasi tambahan khusus pengajuan Magang
        if ($jenisPengajuan === 'Magang') {
            $pengajuan->load([
                'peserta.penempatanAktif.lokasi',
                'peserta.penempatan.lokasi',
            ]);
        }

        return view('pengajuan.hasil-status', compact(
            'pengajuan',
            'jenisPengajuan'
        ));
    }
}
