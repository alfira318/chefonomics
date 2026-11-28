<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $table = 'productions';

    protected $fillable = [
        'user_id',
        'resep_id',
        'production_date',
        'quantity',
        'notes',
    ];

    protected $casts = [
        'production_date' => 'date',
        'quantity'        => 'integer',
    ];

    /**
     * Relasi ke siswa yang memproduksi.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke resep masakan yang digunakan.
     */
    public function resep()
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    /**
     * Relasi ke penyaluran/distribusi (dikelola oleh Guru pada tahap berikutnya).
     */
    public function distributions()
    {
        return $this->hasMany(ProductionDistribution::class, 'production_id');
    }

    /**
     * Relasi ke pengeluaran produksi (dikelola oleh Guru pada tahap berikutnya).
     */
    public function expenses()
    {
        return $this->hasMany(ProductionExpense::class, 'production_id');
    }

    /**
     * Total kuantitas yang sudah didistribusikan dari catatan produksi ini.
     */
    public function getDistributedQuantityAttribute(): int
    {
        if (array_key_exists('distributions_sum_quantity', $this->attributes)) {
            return (int) ($this->attributes['distributions_sum_quantity'] ?? 0);
        }

        return (int) $this->distributions()->sum('quantity');
    }

    /**
     * Sisa stok produksi yang masih tersedia untuk didistribusikan.
     */
    public function getRemainingQuantityAttribute(): int
    {
        return max(0, (int) $this->quantity - $this->distributed_quantity);
    }
}
