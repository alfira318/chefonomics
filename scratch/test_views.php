<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use App\Models\User;

// 1. Test as Guru (User ID 4 or admin)
$guru = User::where('role', 'guru')->first() ?? User::where('role', 'admin')->first();
auth()->login($guru);
echo "Logged in as: " . auth()->user()->name . " (" . auth()->user()->role . ")" . PHP_EOL;

// Test PanduanHargaController@index
$panduanController = app(\App\Http\Controllers\PanduanHargaController::class);
$panduanResponse = $panduanController->index(new Request());
echo "PanduanHargaController OK. View rendered: " . strlen($panduanResponse->render()) . " bytes" . PHP_EOL;

// Test ModerasiBahanController@index
$moderasiController = app(\App\Http\Controllers\ModerasiBahanController::class);
$moderasiResponse = $moderasiController->index(new Request());
echo "ModerasiBahanController OK. View rendered: " . strlen($moderasiResponse->render()) . " bytes" . PHP_EOL;

// 2. Test as Siswa (User ID 2)
$siswa = User::where('role', 'siswa')->first();
auth()->login($siswa);
echo "Logged in as: " . auth()->user()->name . " (" . auth()->user()->role . ")" . PHP_EOL;

// Test MasterHargaController@index
$masterHargaController = app(\App\Http\Controllers\MasterHargaController::class);
$masterResponse = $masterHargaController->index(new Request());
echo "MasterHargaController OK. View rendered: " . strlen($masterResponse->render()) . " bytes" . PHP_EOL;

$panduanResponseSiswa = $panduanController->index(new Request());
echo "PanduanHargaController (Siswa) OK. View rendered: " . strlen($panduanResponseSiswa->render()) . " bytes" . PHP_EOL;

echo "ALL TESTS PASSED!" . PHP_EOL;
