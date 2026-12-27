<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPkl extends Model
{
    protected $table = 'dokumen_pkl';

    protected $fillable = [
        'persyaratan_pkl_id',
        'pengajuan_pkl_id',
        'peserta_pkl_id',
        'nama_file',
        'path_file',
        'status_verifikasi',
        'catatan_admin',
    ];

    public function persyaratan(): BelongsTo
    {
        return $this->belongsTo(PersyaratanPkl::class, 'persyaratan_pkl_id');
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPkl::class, 'pengajuan_pkl_id');
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(PesertaPkl::class, 'peserta_pkl_id');
    }
}
