<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengajuanMagang extends Model
{
    protected $table = 'pengajuan_magang';

    protected $fillable = [
        'nomor_pengajuan',
        'kode_akses',
        'jenis_pengajuan',
        'nama_universitas',
        'alamat_universitas',
        'tanggal_mulai',
        'tanggal_selesai',
        'tanggal_mulai_resmi',
        'tanggal_selesai_resmi',
        'status',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'tanggal_mulai_resmi' => 'date',
            'tanggal_selesai_resmi' => 'date',
        ];
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(PesertaMagang::class, 'pengajuan_magang_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenMagang::class, 'pengajuan_magang_id');
    }

    public function getStatusPelaksanaanAttribute(): string
{
    if ($this->status !== 'diterima') {
        return 'belum_diterima';
    }

    if (!$this->tanggal_mulai_resmi || !$this->tanggal_selesai_resmi) {
        return 'belum_dijadwalkan';
    }

    $hariIni = now()->startOfDay();

    $mulai = $this->tanggal_mulai_resmi->copy()->startOfDay();
    $selesai = $this->tanggal_selesai_resmi->copy()->startOfDay();

    if ($hariIni->lt($mulai)) {
        return 'belum_mulai';
    }

    if ($hariIni->gt($selesai)) {
        return 'selesai';
    }

    return 'berlangsung';
}

}
