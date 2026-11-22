<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstruksiResep extends Model
{
    use HasFactory;

    protected $table = 'instruksi_resep';

    protected $fillable = [
        'resep_id',
        'nomor_langkah',
        'judul_langkah',
        'deskripsi',
    ];

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }
}

