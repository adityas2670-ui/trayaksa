<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenempatanMagang extends Model
{
    protected $table = 'penempatan_magang';

    protected $fillable = [
        'peserta_magang_id',
        'lokasi_penempatan_id',
        'status',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(
            PesertaMagang::class,
            'peserta_magang_id'
        );
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(
            LokasiPenempatan::class,
            'lokasi_penempatan_id'
        );
    }
}
