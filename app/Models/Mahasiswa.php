<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'idMahasiswa';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama',
        'nim',
        'alamat',
        'no_hp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(
            Absensi::class,
            'idMahasiswa',
            'idMahasiswa'
        );
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(
            Tagihan::class,
            'idMahasiswa',
            'idMahasiswa'
        );
    }
}