<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Field yang diizinkan untuk diisi secara massal (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'password',
        'role',
    ];

    /**
     * Field yang disembunyikan saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast tipe data.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: Guru bisa memberikan banyak penilaian
     */
    public function penilaianDiberikan()
    {
        return $this->hasMany(PenilaianResep::class, 'guru_id');
    }

    /**
     * Relasi: User bisa memfavoritkan banyak resep
     */
    public function favoritResep()
    {
        return $this->hasMany(FavoritResep::class, 'user_id');
    }

    /**
     * Relasi: User memiliki banyak resep yang dibuat
     */
    public function reseps()
    {
        return $this->hasMany(Resep::class, 'user_id');
    }
}