<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterHargaController;
use Illuminate\Http\Request;

$controller = new MasterHargaController();

// Test 1: Category filter 'Sayuran, Herba & Bumbu'
$req1 = Request::create('/master-harga?kategori=Sayuran%2C+Herba+%26+Bumbu', 'GET');
$res1 = $controller->index($req1)->getData();
echo "Filter 'Sayuran, Herba & Bumbu' total: " . $res1['bahanList']->total() . PHP_EOL;

// Test 2: Category filter 'Bahan Kering & Tepung'
$req2 = Request::create('/master-harga?kategori=Bahan+Kering+%26+Tepung', 'GET');
$res2 = $controller->index($req2)->getData();
echo "Filter 'Bahan Kering & Tepung' total: " . $res2['bahanList']->total() . PHP_EOL;

// Test 3: Search 'Daging'
$req3 = Request::create('/master-harga?search=Daging', 'GET');
$res3 = $controller->index($req3)->getData();
echo "Search 'Daging' total: " . $res3['bahanList']->total() . PHP_EOL;
foreach ($res3['bahanList'] as $item) {
    echo " - ID {$item->id}: {$item->nama_bahan} (Rp " . number_format($item->harga_beli, 0, ',', '.') . ")" . PHP_EOL;
}
