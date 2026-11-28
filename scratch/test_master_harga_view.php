<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterHargaController;
use Illuminate\Http\Request;

try {
    $request = Request::create('/master-harga', 'GET');
    $controller = new MasterHargaController();
    $response = $controller->index($request);
    
    echo "Controller index executed successfully!" . PHP_EOL;
    echo "View Name: " . $response->name() . PHP_EOL;
    $data = $response->getData();
    echo "Total Bahan: " . $data['totalBahan'] . PHP_EOL;
    echo "Total Aktif: " . $data['totalAktif'] . " (" . $data['persenAktif'] . "%)" . PHP_EOL;
    echo "Perlu Ditinjau: " . $data['perluDitinjau'] . PHP_EOL;
    echo "Paginated Count on page 1: " . $data['bahanList']->count() . PHP_EOL;

    // Render HTML
    $html = $response->render();
    echo "Rendered HTML length: " . strlen($html) . " bytes." . PHP_EOL;
    
    // Check if key Figma texts are present
    $checks = [
        'Master Harga Global',
        'DAFTAR HARGA RESMI • KHUSUS SISWA',
        'Butter Elle & Vire Unsalted',
        'ING-DAI-006',
        'Anchor Heavy Whipping Cream',
        'Beef Striploin AUS Chilled MB2+',
        'Parmigiano Reggiano DOP 24M',
        'Tabel Harga Bahan',
        'Sinkronisasi Lab',
        'modalTambah',
        'modalEdit',
    ];
    
    foreach ($checks as $c) {
        if (strpos($html, $c) !== false) {
            echo " [OK] Found '$c'" . PHP_EOL;
        } else {
            echo " [FAIL] Missing '$c'" . PHP_EOL;
        }
    }
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}
