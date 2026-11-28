<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "productions: " . (Schema::hasTable('productions') ? 'YES' : 'NO') . PHP_EOL;
echo "production_distributions: " . (Schema::hasTable('production_distributions') ? 'YES' : 'NO') . PHP_EOL;
echo "production_expenses: " . (Schema::hasTable('production_expenses') ? 'YES' : 'NO') . PHP_EOL;
