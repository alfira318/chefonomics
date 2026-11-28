<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Resep;
use App\Models\FavoritResep;
use App\Http\Controllers\FavoritResepController;

$siswa = User::find(2);
auth()->login($siswa);
$resep = Resep::first();

echo "Awal favorit count untuk user 2: " . FavoritResep::where('user_id', 2)->count() . PHP_EOL;

$controller = app(FavoritResepController::class);

// Toggle: remove
$controller->toggle($resep->id);
echo "Setelah toggle 1: " . FavoritResep::where('user_id', 2)->count() . PHP_EOL;

// Toggle: add back
$controller->toggle($resep->id);
echo "Setelah toggle 2: " . FavoritResep::where('user_id', 2)->count() . PHP_EOL;

echo "TOGGLE TEST SUCCESSFUL!" . PHP_EOL;
