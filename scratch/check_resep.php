<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Resep;
use App\Models\FavoritResep;

echo "Total resep: " . Resep::count() . PHP_EOL;
foreach(Resep::all() as $r) {
    echo $r->id . ' | ' . $r->judul_resep . ' | user: ' . $r->user_id . PHP_EOL;
}
echo "Total favorit: " . FavoritResep::count() . PHP_EOL;
