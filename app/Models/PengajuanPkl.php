<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PengajuanPkl extends Model
{
    protected $table = 'pengajuan_pkl';

    protected $fillable = [
        'nomor_pengajuan',
        'kode_akses',
        'jenis_pengaju',
        'nama_sekolah',
        'jurusan',
        'alamat_sekolah',
        'nama_pengaju',
        'hubungan_pengaju',
        'whatsapp_pengaju',
        'whatsapp_siswa',
        'nama_guru_pembimbing',
        'whatsapp_guru_pembimbing',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'catatan_admin',
        'tanggal_mulai_resmi',
        'tanggal_selesai_resmi',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_mulai_resmi' => 'date',
        'tanggal_selesai_resmi' => 'date',
    ];

    public function peserta(): HasMany
    {
        return $this->hasMany(
            PesertaPkl::class,
            'pengajuan_pkl_id'
        );
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(
            DokumenPkl::class,
            'pengajuan_pkl_id'
        );
    }

    public function getStatusPelaksanaanAttribute()
{
    if ($this->status !== 'diterima') {
        return 'belum_diterima';
    }

    if (
        !$this->tanggal_mulai_resmi ||
        !$this->tanggal_selesai_resmi
    ) {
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
