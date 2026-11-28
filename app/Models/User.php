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
     * Relasi Many-to-Many ke Resep yang difavoritkan
     */
    public function resepFavorit()
    {
        return $this->belongsToMany(Resep::class, 'favorit_resep', 'user_id', 'resep_id')->withTimestamps();
    }

    /**
     * Relasi: Pengajuan bahan yang diajukan oleh user (siswa)
     */
    public function pengajuanBahan()
    {
        return $this->hasMany(PengajuanBahan::class, 'user_id');
    }

    /**
     * Relasi: Pengajuan bahan yang dimoderasi oleh guru
     */
    public function pengajuanDimoderasi()
    {
        return $this->hasMany(PengajuanBahan::class, 'guru_id');
    }

    /**
     * Relasi: Catatan kegiatan produksi siswa
     */
    public function productions()
    {
        return $this->hasMany(Production::class, 'user_id');
    }

    /**
     * Cek apakah user memiliki role Administrator
     */
    public function isAdmin(): bool
    {
        return strtolower($this->role ?? '') === 'admin';
    }

    /**
     * Cek apakah user memiliki role Guru
     */
    public function isGuru(): bool
    {
        return strtolower($this->role ?? '') === 'guru';
    }

    /**
     * Cek apakah user memiliki role Siswa
     */
    public function isSiswa(): bool
    {
        return strtolower($this->role ?? '') === 'siswa';
    }

    /**
     * Helper cek apakah role adalah guru atau admin
     */
    public function isGuruOrAdmin(): bool
    {
        return in_array(strtolower($this->role ?? ''), ['guru', 'admin']);
    }
}
