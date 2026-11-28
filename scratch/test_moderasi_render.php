<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\ModerasiBahanController;
use Illuminate\Http\Request;

try {
    $controller = new ModerasiBahanController();
    $request = Request::create('/admin/moderasi', 'GET');
    $response = $controller->index($request);
    $html = $response->render();
    echo "RENDER_SUCCESS: " . strlen($html) . " bytes\n";
    if (strpos($html, 'Moderasi Bahan Baku') !== false) {
        echo "TITLE_FOUND\n";
    }
    if (strpos($html, 'Keju Mascarpone') !== false) {
        echo "ITEM_FOUND: Keju Mascarpone\n";
    }
    if (strpos($html, 'Setujui Terpilih') !== false) {
        echo "BULK_APPROVE_BUTTON_FOUND\n";
    }
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}
