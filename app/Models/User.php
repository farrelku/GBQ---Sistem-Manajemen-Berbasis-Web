<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\Passwords\CanResetPassword;

class User extends Authenticatable
{
    use Notifiable, HasFactory, CanResetPassword;

    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function mahasiswa()
    {
        return $this->hasOne(
            Mahasiswa::class,
            'id_user',
            'id'
        );
    }

    public function guru()
    {
        return $this->hasOne(
            Guru::class,
            'id_user',
            'id'
        );
    }

    public function admin()
    {
        return $this->hasOne(
            Admin::class,
            'id_user',
            'id'
        );
    }
}