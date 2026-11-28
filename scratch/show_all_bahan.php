<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;

echo "All items in bahan_baku:" . PHP_EOL;
foreach (BahanBaku::with(['kategori', 'satuan'])->orderBy('id')->get() as $b) {
    echo "ID: {$b->id} | {$b->nama_bahan} | Kat: " . ($b->kategori->nama_kategori ?? 'null') . " | Sat: " . ($b->satuan->simbol ?? 'null') . " | Rp {$b->harga_beli} | Status: {$b->status} | SKU: {$b->kode_sku}" . PHP_EOL;
}
