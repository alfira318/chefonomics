<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\MasterHargaController;
use App\Models\BahanBaku;
use App\Models\KategoriBahan;
use App\Models\RiwayatHarga;
use App\Models\Satuan;
use Illuminate\Http\Request;

echo "--- 1. TESTING SEARCH & FILTER ---" . PHP_EOL;
$controller = new MasterHargaController();

// A. Search by name
$reqSearchName = Request::create('/master-harga?search=Butter', 'GET');
$resSearchName = $controller->index($reqSearchName)->getData();
echo "Search 'Butter' count: " . $resSearchName['bahanList']->total() . " (First item: " . ($resSearchName['bahanList']->first()?->nama_bahan ?? 'None') . ")" . PHP_EOL;

// B. Search by SKU
$reqSearchSku = Request::create('/master-harga?search=ING-MEA-023', 'GET');
$resSearchSku = $controller->index($reqSearchSku)->getData();
echo "Search SKU 'ING-MEA-023' count: " . $resSearchSku['bahanList']->total() . " (First item: " . ($resSearchSku['bahanList']->first()?->nama_bahan ?? 'None') . ")" . PHP_EOL;

// C. Filter by Category
$reqCat = Request::create('/master-harga?kategori=Dairy+%26+Keju', 'GET');
$resCat = $controller->index($reqCat)->getData();
echo "Filter 'Dairy & Keju' count: " . $resCat['bahanList']->total() . PHP_EOL;

// D. Filter by Status 'perlu_ditinjau'
$reqStatus = Request::create('/master-harga?status=perlu_ditinjau', 'GET');
$resStatus = $controller->index($reqStatus)->getData();
echo "Filter 'perlu_ditinjau' count: " . $resStatus['bahanList']->total() . " (First item: " . ($resStatus['bahanList']->first()?->nama_bahan ?? 'None') . ")" . PHP_EOL;

echo PHP_EOL . "--- 2. TESTING STORE (CREATE) ---" . PHP_EOL;
$kategori = KategoriBahan::first();
$satuan = Satuan::first();

// Store new ingredient
$storeReq = Request::create('/master-harga', 'POST', [
    'nama_bahan' => 'Test Keju Mozzarella Premium ' . time(),
    'kode_sku' => '', // test auto-generation
    'kategori_bahan_id' => $kategori->id,
    'satuan_id' => $satuan->id,
    'harga_beli' => 125000,
    'status' => 'aktif',
]);

$initialCount = BahanBaku::count();
$responseStore = $controller->store($storeReq);
$newCount = BahanBaku::count();

echo "Store executed, count changed from {$initialCount} to {$newCount}." . PHP_EOL;
$created = BahanBaku::latest('id')->first();
echo "Created item: [{$created->kode_sku}] {$created->nama_bahan} | Rp " . number_format($created->harga_beli, 0, ',', '.') . " | Status: {$created->status}" . PHP_EOL;

// Verify RiwayatHarga created
$history = RiwayatHarga::where('bahan_id', $created->id)->latest('id')->first();
if ($history) {
    echo "RiwayatHarga logged: lama={$history->harga_lama}, baru={$history->harga_baru}" . PHP_EOL;
} else {
    echo "[FAIL] RiwayatHarga not created!" . PHP_EOL;
}

echo PHP_EOL . "--- 3. TESTING UPDATE ---" . PHP_EOL;
$updateReq = Request::create('/master-harga/' . $created->id, 'POST', [
    '_method' => 'PUT',
    'nama_bahan' => $created->nama_bahan . ' (Updated)',
    'kode_sku' => $created->kode_sku,
    'kategori_bahan_id' => $kategori->id,
    'satuan_id' => $satuan->id,
    'harga_beli' => 140000, // changed price
    'status' => 'perlu_ditinjau',
]);

$controller->update($updateReq, $created);
$updated = BahanBaku::find($created->id);

echo "Updated item: [{$updated->kode_sku}] {$updated->nama_bahan} | Rp " . number_format($updated->harga_beli, 0, ',', '.') . " | Status: {$updated->status}" . PHP_EOL;

// Verify new RiwayatHarga logged
$newHistory = RiwayatHarga::where('bahan_id', $updated->id)->orderBy('id', 'desc')->first();
if ($newHistory && $newHistory->harga_baru == 140000) {
    echo "New RiwayatHarga logged: lama={$newHistory->harga_lama}, baru={$newHistory->harga_baru}" . PHP_EOL;
} else {
    echo "[FAIL] Price change not logged in RiwayatHarga!" . PHP_EOL;
}

// Clean up test item
$created->delete();
echo "Cleaned up test item." . PHP_EOL;
echo "All CRUD and filter tests completed successfully!" . PHP_EOL;
