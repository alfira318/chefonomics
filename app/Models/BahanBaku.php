<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'kategori_bahan_id',
        'satuan_id',
        'nama_bahan',
        'kode_sku',
        'harga_beli',
        'kuantitas_beli',
        'status',
    ];

    protected $casts = [
        'harga_beli' => 'float',
        'kuantitas_beli' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBahan::class, 'kategori_bahan_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailResep()
    {
        return $this->hasMany(DetailResep::class, 'bahan_id');
    }

    public function riwayatHarga()
    {
        return $this->hasMany(RiwayatHarga::class, 'bahan_id')->orderBy('updated_at', 'desc');
    }

    public function pengajuanBahan()
    {
        return $this->hasMany(PengajuanBahan::class, 'bahan_baku_id')->orderBy('created_at', 'desc');
    }

    /**
     * Hitung harga per 1 unit satuan dasar bahan
     */
    public function getHargaSatuanDasarAttribute(): float
    {
        if ($this->kuantitas_beli > 0) {
            return (float) ($this->harga_beli / $this->kuantitas_beli);
        }
        return (float) $this->harga_beli;
    }

    /**
     * Dapatkan label status terstandar
     */
    public function getStatusLabelAttribute(): string
    {
        $status = strtolower($this->status ?? 'aktif');
        if (in_array($status, ['aktif', 'approved'])) {
            return 'Aktif';
        }
        return 'Perlu Tinjau';
    }

    /**
     * Dapatkan tanggal diperbarui yang aman dan terformat
     */
    public function getTanggalDiperbaruiFormattedAttribute(): string
    {
        $date = $this->updated_at ?: $this->created_at;
        if (!$date) {
            return '-';
        }
        return $date->locale('id')->translatedFormat('d M Y');
    }

    /**
     * Helper generate SKU otomatis jika kosong
     */
    public static function generateSku(?string $kategoriNama, int $id = 0): string
    {
        $prefix = 'ING-';
        $kat = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $kategoriNama ?? 'GEN'), 0, 3));
        $number = str_pad((string) ($id > 0 ? $id : rand(10, 999)), 3, '0', STR_PAD_LEFT);
        return $prefix . $kat . '-' . $number;
    }
}
