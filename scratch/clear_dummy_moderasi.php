<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PengajuanBahan;
use Illuminate\Support\Facades\DB;

DB::statement('SET FOREIGN_KEY_CHECKS=0;');
PengajuanBahan::truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

echo "PengajuanBahan truncated. Current count: " . PengajuanBahan::count() . PHP_EOL;
