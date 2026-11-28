<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;
use App\Models\KategoriBahan;
use App\Models\RiwayatHarga;

// 1. Delete dummy items added by MasterHargaSeeder (IDs 26 to 37)
$dummyIds = [26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37];
RiwayatHarga::whereIn('bahan_id', $dummyIds)->delete();
$deleted = BahanBaku::whereIn('id', $dummyIds)->delete();
echo "Deleted {$deleted} dummy bahan_baku items." . PHP_EOL;

// 2. Restore categories for IDs 1 to 25 to original MasterDataSeeder categories
$katBahanKering = KategoriBahan::firstOrCreate(['nama_kategori' => 'Bahan Kering & Tepung']);
$katPemanis = KategoriBahan::firstOrCreate(['nama_kategori' => 'Pemanis & Gula']);
$katDairy = KategoriBahan::firstOrCreate(['nama_kategori' => 'Dairy & Telur']);
$katDaging = KategoriBahan::firstOrCreate(['nama_kategori' => 'Daging & Unggas']);
$katSeafood = KategoriBahan::firstOrCreate(['nama_kategori' => 'Seafood & Ikan']);
$katSayuran = KategoriBahan::firstOrCreate(['nama_kategori' => 'Sayuran, Herba & Bumbu']);
$katMinyak = KategoriBahan::firstOrCreate(['nama_kategori' => 'Minyak & Bumbu Cair']);

// Re-map items
$mapping = [
    // Bahan Kering & Tepung
    1 => $katBahanKering->id,
    15 => $katBahanKering->id,
    17 => $katBahanKering->id,
    18 => $katBahanKering->id,

    // Pemanis & Gula
    2 => $katPemanis->id,
    19 => $katPemanis->id,

    // Dairy & Telur
    3 => $katDairy->id,
    4 => $katDairy->id,
    5 => $katDairy->id,
    16 => $katDairy->id,

    // Daging & Unggas
    7 => $katDaging->id,
    8 => $katDaging->id,
    21 => $katDaging->id,

    // Seafood & Ikan
    9 => $katSeafood->id,

    // Sayuran, Herba & Bumbu
    11 => $katSayuran->id,
    12 => $katSayuran->id,
    13 => $katSayuran->id,
    14 => $katSayuran->id,
    23 => $katSayuran->id,
    24 => $katSayuran->id,
    25 => $katSayuran->id,

    // Minyak & Bumbu Cair
    6 => $katMinyak->id,
    10 => $katMinyak->id,
    20 => $katMinyak->id,
    22 => $katMinyak->id,
];

foreach ($mapping as $bahanId => $katId) {
    BahanBaku::where('id', $bahanId)->update(['kategori_bahan_id' => $katId]);
}
echo "Re-mapped categories for original 25 items." . PHP_EOL;

// 3. Delete redundant categories created by MasterHargaSeeder if not used
$redundantCategories = ['Dairy & Keju', 'Sayur & Herbal', 'Bumbu & Rempah', 'Tepung & Pati', 'Minyak & Kondimen'];
foreach ($redundantCategories as $catName) {
    $cat = KategoriBahan::where('nama_kategori', $catName)->first();
    if ($cat && $cat->bahanBaku()->count() === 0) {
        $cat->delete();
        echo "Deleted redundant category: {$catName}" . PHP_EOL;
    }
}

// 4. List remaining bahan_baku
echo PHP_EOL . "Current remaining items in bahan_baku:" . PHP_EOL;
foreach (BahanBaku::with(['kategori', 'satuan'])->orderBy('id')->get() as $b) {
    echo "ID: {$b->id} | {$b->nama_bahan} | Kat: " . ($b->kategori->nama_kategori ?? '-') . " | Sat: " . ($b->satuan->simbol ?? '-') . " | Rp " . number_format($b->harga_beli, 0, ',', '.') . " | Status: {$b->status} | SKU: {$b->kode_sku}" . PHP_EOL;
}
