<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenempatanPkl extends Model
{
    protected $table = 'penempatan_pkl';

    protected $fillable = [
        'peserta_pkl_id',
        'lokasi_penempatan_id',
        'status',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(PesertaPkl::class, 'peserta_pkl_id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(LokasiPenempatan::class, 'lokasi_penempatan_id');
    }
}
