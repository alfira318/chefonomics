<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailResep extends Model
{
    use HasFactory;

    protected $table = 'detail_resep';

    protected $fillable = [
        'resep_id',
        'bahan_id',
        'satuan_id',
        'takaran',
        'subtotal_biaya',
    ];

    protected $casts = [
        'takaran' => 'float',
        'subtotal_biaya' => 'float',
    ];

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    public function bahan()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }
}

