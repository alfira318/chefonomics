<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanBahan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_bahan';

    protected $fillable = [
        'user_id',
        'guru_id',
        'bahan_baku_id',
        'jenis_pengajuan',
        'nama_bahan',
        'kode_sku',
        'kategori_bahan_id',
        'satuan_id',
        'kuantitas',
        'harga_lama',
        'harga_diajukan',
        'catatan_siswa',
        'status',
        'alasan_penolakan',
        'catatan_guru',
        'diproses_pada',
    ];

    protected $casts = [
        'kuantitas' => 'float',
        'harga_lama' => 'float',
        'harga_diajukan' => 'float',
        'diproses_pada' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahan_baku_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBahan::class, 'kategori_bahan_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    /**
     * Label Status yang rapi
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'perlu_klarifikasi' => 'Perlu Klarifikasi',
            default => 'Menunggu',
        };
    }

    /**
     * Label Jenis Pengajuan
     */
    public function getJenisLabelAttribute(): string
    {
        return $this->jenis_pengajuan === 'perubahan_harga' ? 'Perubahan Harga' : 'Bahan Baku Baru';
    }

    /**
     * Waktu Pengajuan Terformat (misal: "Hari ini, 09.14" atau "Kemarin, 11.03")
     */
    public function getWaktuPengajuanFormattedAttribute(): string
    {
        if (!$this->created_at) return '-';

        $created = $this->created_at;
        if ($created->isToday()) {
            return 'Hari ini, ' . $created->format('H.i');
        } elseif ($created->isYesterday()) {
            return 'Kemarin, ' . $created->format('H.i');
        }
        return $created->locale('id')->translatedFormat('d M Y, H.i');
    }

    /**
     * Format kuantitas + satuan (e.g. "500 gram" atau "1 kg")
     */
    public function getKuantitasFormattedAttribute(): string
    {
        $qty = $this->kuantitas;
        $formattedQty = ($qty == (int) $qty) ? number_format($qty, 0, ',', '.') : number_format($qty, 1, ',', '.');
        $simbol = $this->satuan ? $this->satuan->simbol : '';
        return trim("{$formattedQty} {$simbol}");
    }
}
