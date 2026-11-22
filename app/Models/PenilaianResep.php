<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianResep extends Model
{
    use HasFactory;

    protected $table = 'penilaian_resep';

    protected $fillable = [
        'resep_id',
        'guru_id',
        'nilai',
        'catatan',
        'status',
    ];

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
}