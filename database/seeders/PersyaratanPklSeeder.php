<?php

namespace Database\Seeders;

use App\Models\PersyaratanPkl;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersyaratanPklSeeder extends Seeder
{
    public function run(): void
    {
        $persyaratan = [
            [
                'nama_persyaratan' => 'Surat Pengantar PKL',
                'deskripsi' => 'Surat resmi permohonan atau pengantar PKL dari sekolah.',
                'target' => 'pengajuan',
                'format_file' => ['pdf'],
                'maksimal_ukuran_kb' => 2048,
                'wajib' => true,
                'aktif' => true,
                'urutan' => 1,
            ],
            [
                'nama_persyaratan' => 'Kartu Pelajar',
                'deskripsi' => 'Salinan kartu pelajar yang masih berlaku milik setiap peserta PKL.',
                'target' => 'peserta',
                'format_file' => ['pdf', 'jpg', 'jpeg', 'png'],
                'maksimal_ukuran_kb' => 2048,
                'wajib' => true,
                'aktif' => true,
                'urutan' => 2,
            ],
        ];

        foreach ($persyaratan as $item) {
            PersyaratanPkl::updateOrCreate(
                ['nama_persyaratan' => $item['nama_persyaratan']],
                $item
            );
        }
    }
}
