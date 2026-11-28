<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;
use Carbon\Carbon;

// List of exact Figma top items
$figmaNames = [
    'Butter Elle & Vire Unsalted',
    'Anchor Heavy Whipping Cream',
    'Beef Striploin AUS Chilled MB2+',
    'Parmigiano Reggiano DOP 24M',
    'Bawang Merah Brebes Super',
    'Tepung Terigu Protein Tinggi',
];

// Set all non-figma items to earlier dates
$otherItems = BahanBaku::whereNotIn('nama_bahan', $figmaNames)->get();
$day = 1;
foreach ($otherItems as $item) {
    $item->timestamps = false;
    $item->updated_at = Carbon::create(2026, 3, 1, 10, 0)->addHours($day * 4);
    $item->save();
    $day++;
}

echo "Updated " . count($otherItems) . " other items to March 2026." . PHP_EOL;

// Verify top 6 items by updated_at desc
$top6 = BahanBaku::orderBy('updated_at', 'desc')->take(6)->get();
echo "Top 6 items:" . PHP_EOL;
foreach ($top6 as $i => $item) {
    echo ($i + 1) . ". {$item->nama_bahan} ({$item->kode_sku}) - {$item->updated_at->format('d M Y')}" . PHP_EOL;
}
