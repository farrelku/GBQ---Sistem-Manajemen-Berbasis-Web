<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'idLaporan';

    public $timestamps = false;

    protected $fillable = [
        'idAdmin',
        'jenis',
        'tanggalDibuat',
    ];

    protected $casts = [
        'tanggalDibuat' => 'datetime',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'idAdmin',
            'idAdmin'
        );
    }
}