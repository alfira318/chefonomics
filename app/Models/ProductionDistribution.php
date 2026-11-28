<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionDistribution extends Model
{
    use HasFactory;

    protected $table = 'production_distributions';

    protected $fillable = [
        'production_id',
        'teacher_id',
        'destination_id',
        'destination',
        'customer_name',
        'quantity',
        'quantity_sold',
        'quantity_returned',
        'unit_price',
        'actual_unit_price',
        'total_received',
        'distributed_at',
        'notes',
        'status',
    ];

    protected $casts = [
        'quantity'          => 'integer',
        'quantity_sold'     => 'integer',
        'quantity_returned' => 'integer',
        'unit_price'        => 'float',
        'actual_unit_price' => 'float',
        'total_received'    => 'float',
        'distributed_at'    => 'datetime',
    ];

    public function production()
    {
        return $this->belongsTo(Production::class, 'production_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function destinationMaster()
    {
        return $this->belongsTo(DistributionDestination::class, 'destination_id');
    }

    public function sales()
    {
        return $this->hasMany(DistributionSale::class, 'distribution_id')->orderByDesc('sale_date')->orderByDesc('id');
    }

    public function incomes()
    {
        return $this->hasMany(ProductionIncome::class, 'distribution_id');
    }

    /**
     * Sisa stok di distribusi ini yang belum dicatat penjualannya atau pengembaliannya.
     */
    public function getRemainingToSettleAttribute(): int
    {
        return max(0, (int) $this->quantity - ((int) $this->quantity_sold + (int) $this->quantity_returned));
    }

    /**
     * Label status yang informatif dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'sold_out'       => 'Terjual Habis',
            'partially_sold' => 'Terjual Sebagian',
            'returned'       => 'Retur / Tidak Terjual',
            default          => 'Didistribusikan',
        };
    }

    /**
     * Hitung ulang total terjual, retur, total uang diterima, dan status dari tabel distribution_sales.
     */
    public function refreshSaleAggregates(): void
    {
        $sales = $this->sales()->get();
        $totalSold     = (int) $sales->sum('quantity_sold');
        $totalReturned = (int) $sales->sum('quantity_unsold');
        $totalReceived = (float) $sales->sum('total_received');
        $latestSale    = $sales->first();

        $totalAccounted = $totalSold + $totalReturned;

        if ($totalAccounted === 0) {
            $status = 'distributed';
        } elseif ($totalSold === (int) $this->quantity && $totalReturned === 0) {
            $status = 'sold_out';
        } elseif ($totalSold === 0 && $totalReturned > 0 && $totalAccounted >= (int) $this->quantity) {
            $status = 'returned';
        } elseif ($totalSold === 0 && $totalReturned > 0) {
            $status = 'returned';
        } else {
            $status = 'partially_sold';
        }

        $this->update([
            'quantity_sold'     => $totalSold,
            'quantity_returned' => $totalReturned,
            'total_received'    => $totalReceived,
            'actual_unit_price' => $latestSale ? $latestSale->actual_unit_price : null,
            'status'            => $status,
        ]);
    }
}
