<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiPenempatan extends Model
{
    protected $table = 'lokasi_penempatan';

    protected $fillable = [
        'nama_lokasi',
        'keterangan',
        'kapasitas',
        'status',
    ];

    public function penempatan(): HasMany
    {
        return $this->hasMany(PenempatanPkl::class, 'lokasi_penempatan_id');
    }

    public function penempatanAktif(): HasMany
    {
        return $this->hasMany(PenempatanPkl::class, 'lokasi_penempatan_id')
            ->where('status', 'aktif');
    }

    public function penempatanMagang(): HasMany
    {
        return $this->hasMany(
            PenempatanMagang::class,
            'lokasi_penempatan_id'
        );
    }

    public function penempatanMagangAktif(): HasMany
    {
        return $this->hasMany(
            PenempatanMagang::class,
            'lokasi_penempatan_id'
        )->where('status', 'aktif');
    }
}
