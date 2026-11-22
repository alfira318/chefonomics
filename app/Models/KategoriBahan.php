<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBahan extends Model
{
    use HasFactory;

    protected $table = 'kategori_bahan';

    protected $fillable = [
        'nama_kategori',
    ];

    public function bahanBaku()
    {
        return $this->hasMany(BahanBaku::class, 'kategori_bahan_id');
    }
}

