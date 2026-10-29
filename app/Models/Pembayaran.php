<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'idPembayaran';

    public $timestamps = false;

    protected $fillable = [
        'idTagihan',
        'tanggal',
        'jumlah',
        'status',
        'transactionId',
        'paymentUrl',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah' => 'decimal:2',
    ];

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(
            Tagihan::class,
            'idTagihan',
            'idTagihan'
        );
    }
}