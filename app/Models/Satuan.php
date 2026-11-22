<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    use HasFactory;

    protected $table = 'satuan';

    protected $fillable = [
        'nama_satuan',
        'simbol',
    ];

    public function bahanBaku()
    {
        return $this->hasMany(BahanBaku::class, 'satuan_id');
    }

    public function detailReseps()
    {
        return $this->hasMany(DetailResep::class, 'satuan_id');
    }
}

