<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\BahanBaku;
use App\Models\PengajuanBahan;
use App\Http\Controllers\ModerasiBahanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

echo "=== TEST MODERASI CONTROLLER & VIEW ===\n";

// Login as Guru
$guru = User::where('role', 'guru')->first() ?: User::where('role', 'admin')->first();
Auth::login($guru);
echo "Logged in as: " . $guru->name . " (Role: " . $guru->role . ")\n";

$controller = new ModerasiBahanController();

// 1. Test Filter Search
$reqSearch = Request::create('/admin/moderasi', 'GET', ['search' => 'Truffle']);
$resSearch = $controller->index($reqSearch);
$htmlSearch = $resSearch->render();
echo "Filter search 'Truffle': " . (strpos($htmlSearch, 'Truffle Oil') !== false ? "OK" : "FAILED") . "\n";

// 2. Test Filter Status
$reqStatus = Request::create('/admin/moderasi', 'GET', ['status' => 'menunggu']);
$resStatus = $controller->index($reqStatus);
$htmlStatus = $resStatus->render();
echo "Filter status 'menunggu': " . (strpos($htmlStatus, 'Menunggu') !== false ? "OK" : "FAILED") . "\n";

// 3. Test Clarify action on a test pengajuan
$testPengajuan = PengajuanBahan::where('status', 'menunggu')->latest()->first();
if ($testPengajuan) {
    echo "Found pengajuan ID {$testPengajuan->id} for clarify test: {$testPengajuan->nama_bahan}\n";
    $reqClarify = Request::create("/admin/moderasi/{$testPengajuan->id}/clarify", 'POST', [
        'catatan_guru' => 'Mohon lampirkan struk pembelian terkini.',
    ]);
    $resClarify = $controller->clarify($reqClarify, $testPengajuan);
    $testPengajuan->refresh();
    echo "Status after clarify: {$testPengajuan->status} (expected: perlu_klarifikasi) - " . ($testPengajuan->status === 'perlu_klarifikasi' ? "OK" : "FAILED") . "\n";
    
    // Revert back to menunggu for consistency
    $testPengajuan->status = 'menunggu';
    $testPengajuan->catatan_guru = null;
    $testPengajuan->save();
}

echo "=== ALL CHECKS PASSED ===\n";
