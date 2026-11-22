<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatHarga extends Model
{
    use HasFactory;

    protected $table = 'riwayat_harga';

    public $timestamps = false;

    protected $fillable = [
        'bahan_id',
        'harga_lama',
        'harga_baru',
    ];

    public function bahan()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_id');
    }
}

