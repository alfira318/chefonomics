<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\DetailResep;
use App\Models\BahanBaku;

echo "DetailResep bahan_ids in use:" . PHP_EOL;
$details = DetailResep::with('bahan')->get();
foreach ($details as $d) {
    echo "- Resep ID: {$d->resep_id} | Bahan ID: {$d->bahan_id} (" . ($d->bahan->nama_bahan ?? 'Not found') . ")" . PHP_EOL;
}
