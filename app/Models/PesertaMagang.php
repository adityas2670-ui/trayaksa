<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PesertaMagang extends Model
{
    protected $table = 'peserta_magang';

    protected $fillable = [
        'pengajuan_magang_id',
        'nama_lengkap',
        'nim',
        'fakultas',
        'program_studi',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nomor_whatsapp',
        'email',
        'alamat',
        'is_ketua',
        'status',
        'status_penerimaan',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'is_ketua' => 'boolean',
        ];
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanMagang::class, 'pengajuan_magang_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenMagang::class, 'peserta_magang_id');
    }

    public function penempatan(): HasMany
    {
        return $this->hasMany(
            PenempatanMagang::class,
            'peserta_magang_id'
        );
    }

    public function penempatanAktif(): HasMany
    {
        return $this->hasMany(
            PenempatanMagang::class,
            'peserta_magang_id'
        )->where('status', 'aktif');
    }
}
