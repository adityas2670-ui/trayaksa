<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenMagang extends Model
{
    protected $table = 'dokumen_magang';

    protected $fillable = [
        'persyaratan_magang_id',
        'pengajuan_magang_id',
        'peserta_magang_id',
        'nama_file',
        'path_file',
        'status_verifikasi',
        'catatan_admin',
    ];

    public function persyaratan(): BelongsTo
    {
        return $this->belongsTo(PersyaratanMagang::class, 'persyaratan_magang_id');
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanMagang::class, 'pengajuan_magang_id');
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(PesertaMagang::class, 'peserta_magang_id');
    }
}
