<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersyaratanMagang extends Model
{
    protected $table = 'persyaratan_magang';

    protected $fillable = [
        'nama_persyaratan',
        'keterangan',
        'jenis_dokumen',
        'aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenMagang::class, 'persyaratan_magang_id');
    }
}
