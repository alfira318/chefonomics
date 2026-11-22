<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriResep extends Model
{
    use HasFactory;

    protected $table = 'kategori_resep';

    protected $fillable = [
        'nama_kategori',
    ];

    public function reseps()
    {
        return $this->hasMany(Resep::class, 'kategori_resep_id');
    }
}

