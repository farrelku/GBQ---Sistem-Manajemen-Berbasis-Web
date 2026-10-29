<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'idGuru';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'mataPelajaran',
        'noTelepon',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'idGuru', 'idGuru');
    }
}