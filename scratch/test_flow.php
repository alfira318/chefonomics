<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\BahanBaku;
use App\Models\PengajuanBahan;
use App\Models\User;
use App\Http\Controllers\MasterHargaController;
use App\Http\Controllers\ModerasiBahanController;
use Illuminate\Http\Request;

echo "--- START FLOW TEST ---" . PHP_EOL;

// 1. Initial State: PengajuanBahan must be 0
echo "Pengajuan awal: " . PengajuanBahan::count() . PHP_EOL;

// 2. Login as Siswa
$siswa = User::where('role', 'siswa')->first();
auth()->login($siswa);
echo "Siswa login: " . $siswa->name . PHP_EOL;

$bahan = BahanBaku::first();
echo "Bahan target: " . $bahan->nama_bahan . " (Harga saat ini: " . $bahan->harga_beli . ")" . PHP_EOL;

// 3. Siswa submits price change: 18000
$masterController = app(MasterHargaController::class);
$reqPerubahan = new Request([
    'harga_diajukan' => 18000,
    'catatan_siswa' => 'Harga di pasar naik minggu ini',
]);
$resPerubahan = $masterController->ajukanPerubahanHarga($reqPerubahan, $bahan);
echo "Pengajuan perubahan harga dibuat. Pengajuan total: " . PengajuanBahan::count() . PHP_EOL;

$pengajuan = PengajuanBahan::latest()->first();
echo "Status pengajuan: " . $pengajuan->status . " (Harga diajukan: " . $pengajuan->harga_diajukan . ")" . PHP_EOL;

// 4. Guru checks Moderasi page
$guru = User::where('role', 'guru')->first();
auth()->login($guru);
echo "Guru login: " . $guru->name . PHP_EOL;

$pendingCount = PengajuanBahan::where('status', 'menunggu')->count();
echo "Pending moderasi untuk Guru: " . $pendingCount . PHP_EOL;

// 5. Guru Approves
$moderasiController = app(ModerasiBahanController::class);
$reqApprove = new Request([
    'catatan_guru' => 'Disetujui berdasarkan survei pasar.',
]);
$moderasiController->approve($reqApprove, $pengajuan);

$pengajuan->refresh();
$bahan->refresh();
echo "Setelah approve -> Status pengajuan: " . $pengajuan->status . PHP_EOL;
echo "Setelah approve -> Harga bahan baku: " . $bahan->harga_beli . PHP_EOL;

// 6. Reset test data for clean state
$pengajuan->delete();
$bahan->harga_beli = $pengajuan->harga_lama;
$bahan->save();
echo "Test data dibersihkan kembali ke kosongan. Count sekarang: " . PengajuanBahan::count() . PHP_EOL;

echo "--- FLOW TEST COMPLETED SUCCESSFULLY ---" . PHP_EOL;
