<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Satuan;

class ResepCalculator
{
    /**
     * Dapatkan faktor konversi dari satuan input ke satuan dasar bahan.
     * Mengembalikan multiplier: takaran_dasar = takaran_input * faktor
     */
    public static function getConversionFactor(string $fromSymbol, string $baseSymbol): float
    {
        $from = strtolower(trim($fromSymbol));
        $base = strtolower(trim($baseSymbol));

        if ($from === $base) {
            return 1.0;
        }

        // Bobot (Massa)
        $weightUnits = [
            'kg'   => 1000.0,
            'gram' => 1.0,
            'gr'   => 1.0,
            'g'    => 1.0,
            'sdm'  => 15.0,  // estimasi 1 sdm = 15 gram bahan padat umum
            'sdt'  => 5.0,   // estimasi 1 sdt = 5 gram
        ];

        // Volume (Cair)
        $volumeUnits = [
            'liter' => 1000.0,
            'l'     => 1000.0,
            'ml'    => 1.0,
            'cc'    => 1.0,
            'sdm'   => 15.0,  // 1 sdm = 15 ml
            'sdt'   => 5.0,   // 1 sdt = 5 ml
        ];

        // Unit hitungan (Pieces / Butir)
        $countUnits = [
            'pcs'   => 1.0,
            'buah'  => 1.0,
            'butir' => 1.0,
            'btr'   => 1.0,
            'lembar'=> 1.0,
            'biji'  => 1.0,
        ];

        // Cek grup bobot
        if (isset($weightUnits[$from]) && isset($weightUnits[$base])) {
            return $weightUnits[$from] / $weightUnits[$base];
        }

        // Cek grup volume
        if (isset($volumeUnits[$from]) && isset($volumeUnits[$base])) {
            return $volumeUnits[$from] / $volumeUnits[$base];
        }

        // Cek grup hitungan
        if (isset($countUnits[$from]) && isset($countUnits[$base])) {
            return 1.0;
        }

        // Default 1:1 jika tidak ada konversi khusus
        return 1.0;
    }

    /**
     * Hitung subtotal harga suatu bahan berdasarkan takaran dan satuan yang dipilih.
     */
    public static function calculateSubtotal(BahanBaku $bahan, float $takaran, ?Satuan $selectedSatuan = null): float
    {
        if ($takaran <= 0) {
            return 0.0;
        }

        $baseHarga = (float) $bahan->harga_beli;
        $baseKuantitas = (float) ($bahan->kuantitas_beli > 0 ? $bahan->kuantitas_beli : 1.0);
        $hargaPerUnitDasar = $baseHarga / $baseKuantitas;

        $baseSymbol = $bahan->satuan ? ($bahan->satuan->simbol ?: $bahan->satuan->nama_satuan) : 'satuan';
        $selectedSymbol = $selectedSatuan ? ($selectedSatuan->simbol ?: $selectedSatuan->nama_satuan) : $baseSymbol;

        $factor = self::getConversionFactor($selectedSymbol, $baseSymbol);
        $takaranDalamSatuanDasar = $takaran * $factor;

        return round($takaranDalamSatuanDasar * $hargaPerUnitDasar, 2);
    }
}

