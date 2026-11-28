<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionIncome extends Model
{
    use HasFactory;

    protected $table = 'production_incomes';

    protected $fillable = [
        'teacher_id',
        'production_id',
        'distribution_id',
        'distribution_sale_id',
        'transaction_date',
        'category',
        'description',
        'amount',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount'           => 'float',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function production()
    {
        return $this->belongsTo(Production::class, 'production_id');
    }

    public function distribution()
    {
        return $this->belongsTo(ProductionDistribution::class, 'distribution_id');
    }

    public function sale()
    {
        return $this->belongsTo(DistributionSale::class, 'distribution_sale_id');
    }
}
