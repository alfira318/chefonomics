<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PengajuanBahan;
use Carbon\Carbon;

$menunggu = PengajuanBahan::where('status', 'menunggu')->count();
$menungguToday = PengajuanBahan::where('status', 'menunggu')->whereDate('created_at', Carbon::today())->count();
$disetujuiMingguIni = PengajuanBahan::where('status', 'disetujui')->whereBetween('diproses_pada', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
$perluKlarifikasi = PengajuanBahan::where('status', 'perlu_klarifikasi')->count();
$ditolakMingguIni = PengajuanBahan::where('status', 'ditolak')->whereBetween('diproses_pada', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();

echo "Stats:" . PHP_EOL;
echo "- Perlu Ditinjau: {$menunggu} (Today: {$menungguToday})" . PHP_EOL;
echo "- Disetujui Minggu Ini: {$disetujuiMingguIni}" . PHP_EOL;
echo "- Perlu Klarifikasi: {$perluKlarifikasi}" . PHP_EOL;
echo "- Ditolak Minggu Ini: {$ditolakMingguIni}" . PHP_EOL;

echo PHP_EOL . "Top 4 Submissions:" . PHP_EOL;
$top4 = PengajuanBahan::with(['user', 'kategori', 'satuan'])->orderBy('created_at', 'desc')->take(4)->get();
foreach ($top4 as $p) {
    echo "ID: {$p->id} | {$p->nama_bahan} | User: {$p->user->name} ({$p->user->username}) | Qty: {$p->kuantitas_formatted} | Harga: Rp " . number_format($p->harga_diajukan, 0, ',', '.') . " | Status: {$p->status_label} | Time: {$p->waktu_pengajuan_formatted}" . PHP_EOL;
}
