<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PesertaPkl extends Model
{
    protected $table = 'peserta_pkl';

    protected $fillable = [
        'pengajuan_pkl_id',
        'nama_lengkap',
        'nis',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'kelas',
        'jurusan',
        'nomor_whatsapp',
        'alamat',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPkl::class, 'pengajuan_pkl_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPkl::class, 'peserta_pkl_id');
    }

    public function penempatan(): HasMany
    {
        return $this->hasMany(PenempatanPkl::class, 'peserta_pkl_id');
    }

    public function penempatanAktif(): HasMany
    {
        return $this->hasMany(PenempatanPkl::class, 'peserta_pkl_id')
            ->where('status', 'aktif');
    }
}
