<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'kategori_bahan_id',
        'satuan_id',
        'nama_bahan',
        'harga_beli',
        'kuantitas_beli',
        'status',
    ];

    protected $casts = [
        'harga_beli' => 'float',
        'kuantitas_beli' => 'float',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBahan::class, 'kategori_bahan_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailResep()
    {
        return $this->hasMany(DetailResep::class, 'bahan_id');
    }

    /**
     * Hitung harga per 1 unit satuan dasar bahan
     */
    public function getHargaSatuanDasarAttribute(): float
    {
        if ($this->kuantitas_beli > 0) {
            return (float) ($this->harga_beli / $this->kuantitas_beli);
        }
        return (float) $this->harga_beli;
    }
}

