<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavoritResep extends Model
{
    use HasFactory;

    protected $table = 'favorit_resep';

    protected $fillable = [
        'user_id',
        'resep_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }
}