<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PengajuanBahan;
use Carbon\Carbon;

PengajuanBahan::where('id', 1)->update(['created_at' => Carbon::today()->setHour(9)->setMinute(14)]);
PengajuanBahan::where('id', 2)->update(['created_at' => Carbon::today()->setHour(8)->setMinute(42)]);
PengajuanBahan::where('id', 3)->update(['created_at' => Carbon::yesterday()->setHour(15)->setMinute(26)]);
PengajuanBahan::where('id', 4)->update(['created_at' => Carbon::yesterday()->setHour(11)->setMinute(3)]);

$otherPending = PengajuanBahan::whereNotIn('id', [1, 2, 3, 4])->where('status', 'menunggu')->get();
foreach ($otherPending as $i => $item) {
    $item->created_at = Carbon::now()->subDays(2 + $i);
    $item->save();
}

$top4 = PengajuanBahan::with(['user', 'kategori', 'satuan'])->orderBy('created_at', 'desc')->take(4)->get();
echo "Top 4 now:" . PHP_EOL;
foreach ($top4 as $p) {
    echo "ID: {$p->id} | {$p->nama_bahan} | User: {$p->user->name} | Status: {$p->status_label} | Time: {$p->waktu_pengajuan_formatted}" . PHP_EOL;
}
