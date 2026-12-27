<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersyaratanPkl extends Model
{
    protected $table = 'persyaratan_pkl';

    protected $fillable = [
        'nama_persyaratan',
        'deskripsi',
        'target',
        'format_file',
        'maksimal_ukuran_kb',
        'wajib',
        'aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'format_file' => 'array',
            'wajib' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPkl::class);
    }
}
