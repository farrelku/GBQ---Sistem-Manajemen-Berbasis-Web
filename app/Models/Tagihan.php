<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'idTagihan';

    public $timestamps = false;

    protected $fillable = [
        'idMahasiswa',
        'bulan',
        'tahun',
        'jumlah',
        'status',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(
            siswa::class,
            'idMahasiswa',
            'idMahasiswa'
        );
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'idTagihan',
            'idTagihan'
        );
    }
}