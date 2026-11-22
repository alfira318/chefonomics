<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\InstruksiResep;
use App\Models\KategoriResep;
use App\Models\Resep;
use App\Models\Satuan;
use App\Models\User;
use App\Services\ResepCalculator;
use Illuminate\Database\Seeder;

class SampleResepSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        $kategoriMain = KategoriResep::where('nama_kategori', 'Main Course')->first();
        $kg = Satuan::where('simbol', 'kg')->first();
        $gram = Satuan::where('simbol', 'gram')->first();
        $liter = Satuan::where('simbol', 'liter')->first();
        $ml = Satuan::where('simbol', 'ml')->first();

        // 1. Resep: Beef Rendang Sous-Vide
        $daging = BahanBaku::where('nama_bahan', 'like', '%Daging Sapi%')->first();
        $santan = BahanBaku::where('nama_bahan', 'like', '%Santan Kelapa%')->first();
        $bawangM = BahanBaku::where('nama_bahan', 'like', '%Bawang Merah%')->first();
        $bawangP = BahanBaku::where('nama_bahan', 'like', '%Bawang Putih%')->first();

        if ($daging && $santan && $bawangM && $bawangP && !Resep::where('judul_resep', 'Beef Rendang Sous-Vide')->exists()) {
            $items = [
                ['bahan' => $daging, 'takaran' => 1000, 'satuan' => $gram], // 1 kg = 135.000
                ['bahan' => $santan, 'takaran' => 500, 'satuan' => $ml],     // 500 ml = 12.000
                ['bahan' => $bawangM, 'takaran' => 100, 'satuan' => $gram],  // 100 gr = 3.500
                ['bahan' => $bawangP, 'takaran' => 50, 'satuan' => $gram],   // 50 gr = 1.900
            ];

            $totalBiaya = 0;
            foreach ($items as $item) {
                $totalBiaya += ResepCalculator::calculateSubtotal($item['bahan'], $item['takaran'], $item['satuan']);
            }

            $porsi = 6;
            $biayaPerPorsi = round($totalBiaya / $porsi, 2);

            $resep1 = Resep::create([
                'user_id' => $user->id,
                'kategori_resep_id' => $kategoriMain ? $kategoriMain->id : 1,
                'judul_resep' => 'Beef Rendang Sous-Vide',
                'porsi' => $porsi,
                'foto' => 'https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?q=80&w=800&auto=format&fit=crop',
                'deskripsi' => 'Shortplate cut 72 jam marinasi rempah-rempah Minang dan santan kelapa murni menghasilkan tekstur lembut luar biasa.',
                'total_biaya' => $totalBiaya,
                'biaya_per_porsi' => $biayaPerPorsi,
            ]);

            foreach ($items as $item) {
                DetailResep::create([
                    'resep_id' => $resep1->id,
                    'bahan_id' => $item['bahan']->id,
                    'satuan_id' => $item['satuan']->id,
                    'takaran' => $item['takaran'],
                    'subtotal_biaya' => ResepCalculator::calculateSubtotal($item['bahan'], $item['takaran'], $item['satuan']),
                ]);
            }

            $langkah1 = [
                'Haluskan bumbu bawang merah, bawang putih, dan rempah rendang hingga halus merata.',
                'Lumuri daging sapi shortplate dengan bumbu halus kemudian kemas kedalam kantong vacuum sealed.',
                'Masak dalam water bath sous-vide pada suhu 56 derajat Celcius selama 24 jam.',
                'Panaskan santan kelapa kental di atas wajan hingga mengeluarkan minyak aromatik kecokelatan.',
                'Keluarkan daging dari kantong sous-vide dan satukan dengan minyak rendang gurih hingga terkaramelisasi sempurna.'
            ];

            foreach ($langkah1 as $idx => $desc) {
                InstruksiResep::create([
                    'resep_id' => $resep1->id,
                    'nomor_langkah' => $idx + 1,
                    'deskripsi' => $desc,
                ]);
            }
        }

        // 2. Resep: Pan-Seared Salmon Dill
        $salmon = BahanBaku::where('nama_bahan', 'like', '%Salmon%')->first();
        $butter = BahanBaku::where('nama_bahan', 'like', '%Mentega%')->first();
        $garam = BahanBaku::where('nama_bahan', 'like', '%Garam%')->first();

        if ($salmon && $butter && $garam && !Resep::where('judul_resep', 'Pan-Seared Salmon Dill')->exists()) {
            $items2 = [
                ['bahan' => $salmon, 'takaran' => 600, 'satuan' => $gram], // 600g @280k/kg = 168.000
                ['bahan' => $butter, 'takaran' => 50, 'satuan' => $gram],  // 50g @45k/kg = 2.250
                ['bahan' => $garam, 'takaran' => 10, 'satuan' => $gram],   // 10g @8k/kg = 80
            ];

            $totalBiaya2 = 0;
            foreach ($items2 as $item) {
                $totalBiaya2 += ResepCalculator::calculateSubtotal($item['bahan'], $item['takaran'], $item['satuan']);
            }

            $porsi2 = 4;
            $biayaPerPorsi2 = round($totalBiaya2 / $porsi2, 2);

            $resep2 = Resep::create([
                'user_id' => $user->id,
                'kategori_resep_id' => $kategoriMain ? $kategoriMain->id : 1,
                'judul_resep' => 'Pan-Seared Salmon Dill',
                'porsi' => $porsi2,
                'foto' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?q=80&w=800&auto=format&fit=crop',
                'deskripsi' => 'Fresh Atlantic salmon fillet renyah dengan baluran herb butter aromatik dan sentuhan garam laut.',
                'total_biaya' => $totalBiaya2,
                'biaya_per_porsi' => $biayaPerPorsi2,
            ]);

            foreach ($items2 as $item) {
                DetailResep::create([
                    'resep_id' => $resep2->id,
                    'bahan_id' => $item['bahan']->id,
                    'satuan_id' => $item['satuan']->id,
                    'takaran' => $item['takaran'],
                    'subtotal_biaya' => ResepCalculator::calculateSubtotal($item['bahan'], $item['takaran'], $item['satuan']),
                ]);
            }

            $langkah2 = [
                'Keringkan permukaan kulit salmon dengan tissue dapur hingga benar-benar kering agar kulit crispy.',
                'Taburkan garam dapur halus merata di kedua sisi fillet salmon.',
                'Panaskan pan dengan api sedang-tinggi, letakkan salmon dengan posisi kulit menghadap ke bawah selama 4 menit.',
                'Balik salmon, masukkan mentega, dan siramkan lelehan mentega (basting) ke atas salmon selama 2 menit.',
                'Angkat dan sajikan segera di atas piring saji dengan hiasan lemon dan dill segar.'
            ];

            foreach ($langkah2 as $idx => $desc) {
                InstruksiResep::create([
                    'resep_id' => $resep2->id,
                    'nomor_langkah' => $idx + 1,
                    'deskripsi' => $desc,
                ]);
            }
        }
    }
}

