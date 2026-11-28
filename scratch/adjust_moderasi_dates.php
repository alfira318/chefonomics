<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PengajuanBahan;
use Carbon\Carbon;

// Ensure items 1, 2, 3, 4 have the latest timestamps
PengajuanBahan::where('id', 1)->update(['created_at' => Carbon::today()->setHour(9)->setMinute(14)]);
PengajuanBahan::where('id', 2)->update(['created_at' => Carbon::today()->setHour(8)->setMinute(42)]);
PengajuanBahan::where('id', 3)->update(['created_at' => Carbon::yesterday()->setHour(15)->setMinute(26)]);
PengajuanBahan::where('id', 4)->update(['created_at' => Carbon::yesterday()->setHour(11)->setMinute(3)]);

// Other pending items should be earlier
$others = PengajuanBahan::whereNotIn('id', [1, 2, 3, 4])->where('status', 'menunggu')->get();
$h = 7;
foreach ($others as $idx => $o) {
    if ($idx < 4) {
        $o->created_at = Carbon::today()->setHour(7)->setMinute(10 + $idx);
    } else {
        $o->created_at = Carbon::now()->subDays(rand(2, 4))->setHour(10)->setMinute(10);
    }
    $o->save();
}

$top4 = PengajuanBahan::with(['user', 'kategori', 'satuan'])->orderBy('created_at', 'desc')->take(4)->get();
echo "Top 4 ordered by created_at desc:" . PHP_EOL;
foreach ($top4 as $p) {
    echo "ID: {$p->id} | {$p->nama_bahan} | User: {$p->user->name} ({$p->user->username}) | Qty: {$p->kuantitas_formatted} | Harga: Rp " . number_format($p->harga_diajukan, 0, ',', '.') . " | Status: {$p->status_label} | Time: {$p->waktu_pengajuan_formatted}" . PHP_EOL;
}
