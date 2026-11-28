<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterHargaController;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

$controller = new MasterHargaController();
for ($page = 1; $page <= 5; $page++) {
    $req = Request::create("/master-harga?page={$page}", 'GET');
    $app->instance('request', $req);
    Paginator::currentPageResolver(function () use ($page) {
        return $page;
    });
    $res = $controller->index($req)->getData();
    echo "=== PAGE {$page} (showing {$res['bahanList']->count()} items) ===" . PHP_EOL;
    foreach ($res['bahanList'] as $item) {
        echo "- ID {$item->id}: {$item->nama_bahan} ({$item->kategori->nama_kategori}) | {$item->satuan->simbol} | Rp " . number_format($item->harga_beli, 0, ',', '.') . PHP_EOL;
    }
}
