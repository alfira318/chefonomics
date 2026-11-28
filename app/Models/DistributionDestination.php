<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionDestination extends Model
{
    use HasFactory;

    protected $table = 'distribution_destinations';

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function distributions()
    {
        return $this->hasMany(ProductionDistribution::class, 'destination_id');
    }
}
