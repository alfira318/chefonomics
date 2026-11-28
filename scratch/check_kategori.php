<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\KategoriBahan;

echo "All KategoriBahan in DB:" . PHP_EOL;
foreach (KategoriBahan::withCount('bahanBaku')->get() as $k) {
    echo "ID: {$k->id} | {$k->nama_kategori} (Count bahan_baku: {$k->bahan_baku_count})" . PHP_EOL;
}
