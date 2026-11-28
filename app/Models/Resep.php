<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $table = 'resep';

    protected $fillable = [
        'user_id',
        'kategori_resep_id',
        'judul_resep',
        'porsi',
        'foto',
        'deskripsi',
        'total_biaya',
        'biaya_per_porsi',
        'harga_jual',
    ];

    protected $casts = [
        'porsi' => 'integer',
        'total_biaya' => 'float',
        'biaya_per_porsi' => 'float',
        'harga_jual' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriResep::class, 'kategori_resep_id');
    }

    public function detailResep()
    {
        return $this->hasMany(DetailResep::class, 'resep_id');
    }

    public function instruksi()
    {
        return $this->hasMany(InstruksiResep::class, 'resep_id')->orderBy('nomor_langkah', 'asc');
    }

    public function favorits()
    {
        return $this->hasMany(FavoritResep::class, 'resep_id');
    }

    public function penilaians()
    {
        return $this->hasMany(PenilaianResep::class, 'resep_id');
    }

    public function productions()
    {
        return $this->hasMany(Production::class, 'resep_id');
    }

    public function isFavoritedBy($userId): bool
    {
        if (!$userId) return false;
        return $this->favorits()->where('user_id', $userId)->exists();
    }

    /**
     * URL Foto masakan yang aman dan kompatibel
     */
    public function getFotoUrlAttribute(): string
    {
        if (!$this->foto) {
            return asset('images/foto.jpeg');
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        if (file_exists(public_path($this->foto))) {
            return asset($this->foto);
        }

        if (file_exists(public_path('storage/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }

        return asset($this->foto);
    }
}

