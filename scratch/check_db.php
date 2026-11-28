<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PengajuanBahan;
echo "PengajuanBahan count: " . PengajuanBahan::count() . PHP_EOL;
foreach(PengajuanBahan::take(10)->get() as $p) {
    echo $p->id . ' | ' . $p->nama_bahan . ' | ' . $p->status . ' | user: ' . $p->user_id . PHP_EOL;
}
