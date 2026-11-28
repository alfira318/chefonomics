<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Http\Controllers\FavoritResepController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;

// 1. Test as Siswa (User 2 - has 1 favorite)
$siswa = User::find(2);
auth()->login($siswa);
echo "Logged in as: " . auth()->user()->name . PHP_EOL;

$favoritController = app(FavoritResepController::class);
$favResponse = $favoritController->index(new Request());
echo "FavoritResepController@index (with items) OK. Render size: " . strlen($favResponse->render()) . " bytes" . PHP_EOL;

$dashboardController = app(DashboardController::class);
$dashResponse = $dashboardController->index(new Request());
echo "DashboardController@index OK. Render size: " . strlen($dashResponse->render()) . " bytes" . PHP_EOL;

// 2. Test as Guru (User 4 - has 0 favorites)
$guru = User::where('role', 'guru')->first() ?? User::where('role', 'admin')->first();
auth()->login($guru);
echo "Logged in as: " . auth()->user()->name . PHP_EOL;

$favResponseGuru = $favoritController->index(new Request());
echo "FavoritResepController@index (empty state) OK. Render size: " . strlen($favResponseGuru->render()) . " bytes" . PHP_EOL;

echo "FAVORIT FEATURE TESTS PASSED!" . PHP_EOL;
