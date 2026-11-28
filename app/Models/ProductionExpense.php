<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionExpense extends Model
{
    use HasFactory;

    protected $table = 'production_expenses';

    protected $fillable = [
        'production_id',
        'teacher_id',
        'category',
        'expense_name',
        'amount',
        'expense_date',
        'notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount'       => 'float',
    ];

    public function production()
    {
        return $this->belongsTo(Production::class, 'production_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
