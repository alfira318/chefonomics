<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;
use App\Models\Resep;

echo "Total Resep: " . Resep::count() . PHP_EOL;
$sampleResep = Resep::with(['detailResep.bahan', 'detailResep.satuan'])->first();
if ($sampleResep) {
    echo "Sample Resep: {$sampleResep->judul_resep} | Total Biaya: Rp " . number_format($sampleResep->total_biaya, 0, ',', '.') . " | Porsi: {$sampleResep->porsi}" . PHP_EOL;
    foreach ($sampleResep->detailResep as $detail) {
        $nama = $detail->bahan->nama_bahan ?? 'Unknown';
        echo " - {$nama}: {$detail->takaran} " . ($detail->satuan->simbol ?? '') . " = Rp " . number_format($detail->subtotal_biaya ?? 0, 0, ',', '.') . PHP_EOL;
    }
}
