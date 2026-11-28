<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;

$butter = BahanBaku::where('nama_bahan', 'LIKE', '%Butter Elle%')->first();
if ($butter) {
    echo "Found butter: [{$butter->kode_sku}] {$butter->nama_bahan} | updated_at: {$butter->updated_at}" . PHP_EOL;
} else {
    echo "Butter not found" . PHP_EOL;
}
