<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PersyaratanMagang;

class PersyaratanMagangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_persyaratan' => 'Surat Permohonan Magang',
                'keterangan' => 'Surat resmi dari universitas yang ditujukan kepada Trans Banyumas.',
                'jenis_dokumen' => 'pengajuan',
                'aktif' => true,
                'urutan' => 1,
            ],
            [
                'nama_persyaratan' => 'Curriculum Vitae (CV)',
                'keterangan' => 'CV terbaru yang wajib diunggah oleh setiap peserta magang.',
                'jenis_dokumen' => 'peserta',
                'aktif' => true,
                'urutan' => 1,
            ],
        ];

        foreach ($data as $item) {
            PersyaratanMagang::updateOrCreate(
                [
                    'nama_persyaratan' => $item['nama_persyaratan'],
                ],
                $item
            );
        }
    }
}
