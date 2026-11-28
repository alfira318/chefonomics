<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;

$items = BahanBaku::orderBy('updated_at', 'desc')->take(10)->get();
foreach ($items as $b) {
    echo "ID: {$b->id} | [{$b->kode_sku}] {$b->nama_bahan} | Kat: {$b->kategori_bahan_id} | Sat: {$b->satuan_id} | Rp {$b->harga_beli} | Updated: {$b->updated_at} | Status: {$b->status}" . PHP_EOL;
}
