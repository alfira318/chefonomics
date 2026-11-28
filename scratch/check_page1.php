<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterHargaController;
use Illuminate\Http\Request;

$controller = new MasterHargaController();
$req = Request::create('/master-harga', 'GET');
$res = $controller->index($req)->getData();

echo "Total Bahan: " . $res['totalBahan'] . PHP_EOL;
echo "Total Aktif: " . $res['totalAktif'] . " (" . $res['persenAktif'] . "%)" . PHP_EOL;
echo "Perlu Ditinjau: " . $res['perluDitinjau'] . PHP_EOL;
echo "Items on Page 1:" . PHP_EOL;
foreach ($res['bahanList'] as $i => $item) {
    echo ($i + 1) . ". [ID: {$item->id}] {$item->nama_bahan} | Kat: " . ($item->kategori->nama_kategori ?? '-') . " | Sat: " . ($item->satuan->simbol ?? '-') . " | Rp " . number_format($item->harga_beli, 0, ',', '.') . " | Status: {$item->status}" . PHP_EOL;
}
