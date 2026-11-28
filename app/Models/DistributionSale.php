<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionSale extends Model
{
    use HasFactory;

    protected $table = 'distribution_sales';

    protected $fillable = [
        'distribution_id',
        'teacher_id',
        'sale_date',
        'quantity_sold',
        'quantity_unsold',
        'actual_unit_price',
        'expected_amount',
        'total_received',
        'notes',
    ];

    protected $casts = [
        'sale_date'         => 'date',
        'quantity_sold'     => 'integer',
        'quantity_unsold'   => 'integer',
        'actual_unit_price' => 'float',
        'expected_amount'   => 'float',
        'total_received'    => 'float',
    ];

    public function distribution()
    {
        return $this->belongsTo(ProductionDistribution::class, 'distribution_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function income()
    {
        return $this->hasOne(ProductionIncome::class, 'distribution_sale_id');
    }
}
