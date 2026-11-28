<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarBiaya extends Model
{
    use HasFactory;

    protected $table = 'standar_biaya';

    protected $fillable = [
        'komponen',
        'kategori',
        'satuan',
        'standar_biaya',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'standar_biaya' => 'float',
    ];

    public function getStandarBiayaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->standar_biaya, 0, ',', '.');
    }
}
