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
    'order_id',
    'customer_email',
    'tanggal',
    'jumlah',
    'status',
    'transactionId',
    'snapToken',
    'paymentGateway',
    'paymentMethod',
    'paidAt',
];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah' => 'decimal:2',
        'paidAt' => 'datetime',
        'expiredAt' => 'datetime',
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
