<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;

$items = BahanBaku::whereBetween('id', [21, 25])->get();
foreach ($items as $item) {
    echo "ID: {$item->id} | {$item->nama_bahan} | created_at: {$item->created_at} | user_id: {$item->user_id}" . PHP_EOL;
}
