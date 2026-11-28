<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;

echo "Status values in DB:" . PHP_EOL;
$counts = BahanBaku::select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))->groupBy('status')->get();
foreach ($counts as $c) {
    echo "- '{$c->status}': {$c->total}" . PHP_EOL;
}
