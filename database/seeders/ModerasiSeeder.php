<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\KategoriBahan;
use App\Models\PengajuanBahan;
use App\Models\Satuan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModerasiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan Akun Guru Tersedia (Chef Rani Prameswari seperti di Figma)
        $guru = User::firstOrCreate(
            ['username' => 'guru'],
            [
                'name' => 'Chef Rani Prameswari',
                'email' => 'guru@chefonomics.id',
                'phone' => '081234567890',
                'password' => Hash::make('guru123'),
                'role' => 'guru',
            ]
        );

        // 2. Akun Siswa Pengaju (Sesuai Figma)
        $siswaData = [
            ['name' => 'Raffi Danendra', 'username' => '2024-CUL-019', 'email' => 'raffi@siswa.id', 'role' => 'siswa'],
            ['name' => 'Bayu Wicaksono', 'username' => '2023-CUL-140', 'email' => 'bayu@siswa.id', 'role' => 'siswa'],
            ['name' => 'Nadia Syahrini', 'username' => '2024-CUL-055', 'email' => 'nadia@siswa.id', 'role' => 'siswa'],
            ['name' => 'Kevin Ardiansyah', 'username' => '2024-CUL-089', 'email' => 'kevin@siswa.id', 'role' => 'siswa'],
            ['name' => 'Alfira Ramadhani', 'username' => '2024-CUL-012', 'email' => 'alfira@siswa.id', 'role' => 'siswa'],
        ];

        $siswaModels = [];
        foreach ($siswaData as $sd) {
            $siswaModels[$sd['name']] = User::firstOrCreate(
                ['username' => $sd['username']],
                [
                    'name' => $sd['name'],
                    'email' => $sd['email'],
                    'password' => Hash::make('siswa123'),
                    'role' => 'siswa',
                ]
            );
        }

        // Ambil kategori & satuan
        $dairy = KategoriBahan::where('nama_kategori', 'like', '%Dairy%')->first() ?? KategoriBahan::first();
        $minyak = KategoriBahan::where('nama_kategori', 'like', '%Minyak%')->first() ?? KategoriBahan::first();
        $pemanis = KategoriBahan::where('nama_kategori', 'like', '%Pemanis%')->first() ?? KategoriBahan::first();
        $tepung = KategoriBahan::where('nama_kategori', 'like', '%Kering%')->first() ?? KategoriBahan::first();
        $daging = KategoriBahan::where('nama_kategori', 'like', '%Daging%')->first() ?? KategoriBahan::first();

        $gram = Satuan::where('simbol', 'gram')->first() ?? Satuan::first();
        $ml = Satuan::where('simbol', 'ml')->first() ?? Satuan::first();
        $kg = Satuan::where('simbol', 'kg')->first() ?? Satuan::first();
        $liter = Satuan::where('simbol', 'liter')->first() ?? Satuan::first();

        // Kosongkan pengajuan_bahan sebelumnya agar sinkron dengan statistik Figma
        PengajuanBahan::truncate();

        // 3. Empat Baris Utama Tepat Seperti di Figma
        $figmaRows = [
            [
                'nama_bahan' => 'Keju Mascarpone Tatua 500g',
                'user' => $siswaModels['Raffi Danendra'],
                'kategori' => $dairy,
                'satuan' => $gram,
                'kuantitas' => 500,
                'harga_diajukan' => 85000,
                'harga_lama' => null,
                'jenis_pengajuan' => 'bahan_baru',
                'status' => 'menunggu',
                'catatan_siswa' => 'Dairy & Pastry • Import. Dibutuhkan untuk praktikum dessert Tiramisu klasik Italia.',
                'created_at' => Carbon::today()->setHour(9)->setMinute(14),
            ],
            [
                'nama_bahan' => 'Truffle Oil White Tartufi 100ml',
                'user' => $siswaModels['Bayu Wicaksono'],
                'kategori' => $minyak,
                'satuan' => $ml,
                'kuantitas' => 100,
                'harga_diajukan' => 195000,
                'harga_lama' => null,
                'jenis_pengajuan' => 'bahan_baru',
                'status' => 'menunggu',
                'catatan_siswa' => 'Gourmet Infusion • Aroma Baku. Minyak aroma truffle premium untuk finishing steak dan pasta.',
                'created_at' => Carbon::today()->setHour(8)->setMinute(42),
            ],
            [
                'nama_bahan' => 'Madu Hutan Sumbawa Organik',
                'user' => $siswaModels['Nadia Syahrini'],
                'kategori' => $pemanis,
                'satuan' => $gram,
                'kuantitas' => 650,
                'harga_diajukan' => 110000,
                'harga_lama' => null,
                'jenis_pengajuan' => 'bahan_baru',
                'status' => 'perlu_klarifikasi',
                'catatan_siswa' => 'Pemanis Alami • Nusantara. Madu murni hutan Sumbawa tanpa pengawet.',
                'catatan_guru' => 'Tolong lampirkan bukti invoice/struk pembelian atau link distributor resmi untuk memastikan harga pasar.',
                'created_at' => Carbon::yesterday()->setHour(15)->setMinute(26),
            ],
            [
                'nama_bahan' => 'Cokelat Bubuk Valrhona 100% Cocoa',
                'user' => $siswaModels['Kevin Ardiansyah'],
                'kategori' => $tepung,
                'satuan' => $gram,
                'kuantitas' => 1000,
                'harga_diajukan' => 320000,
                'harga_lama' => null,
                'jenis_pengajuan' => 'bahan_baru',
                'status' => 'menunggu',
                'catatan_siswa' => 'Dutch-Processed • Pabrikan. Cokelat murni kualitas pastry profesional untuk ujian kompetensi.',
                'created_at' => Carbon::yesterday()->setHour(11)->setMinute(3),
            ],
        ];

        foreach ($figmaRows as $r) {
            PengajuanBahan::create([
                'user_id' => $r['user']->id,
                'nama_bahan' => $r['nama_bahan'],
                'kode_sku' => BahanBaku::generateSku($r['kategori']->nama_kategori),
                'kategori_bahan_id' => $r['kategori']->id,
                'satuan_id' => $r['satuan']->id,
                'kuantitas' => $r['kuantitas'],
                'harga_diajukan' => $r['harga_diajukan'],
                'harga_lama' => $r['harga_lama'],
                'jenis_pengajuan' => $r['jenis_pengajuan'],
                'status' => $r['status'],
                'catatan_siswa' => $r['catatan_siswa'],
                'catatan_guru' => $r['catatan_guru'] ?? null,
                'created_at' => $r['created_at'],
                'updated_at' => $r['created_at'],
            ]);
        }

        // 4. Pengajuan Menunggu lainnya (Total Perlu Ditinjau = 14, dengan 6 diajukan hari ini)
        // Kita sudah punya 3 yang statusnya 'menunggu' (2 hari ini, 1 kemarin). Tambahkan 11 lagi (4 hari ini, 7 hari sebelumnya).
        $tambahanMenunggu = [
            ['nama' => 'Vanilla Bean Madagaskar Grade A', 'kat' => $pemanis, 'sat' => $gram, 'qty' => 50, 'harga' => 180000, 'today' => true, 'user' => $siswaModels['Raffi Danendra']],
            ['nama' => 'Heavy Cream Elle & Vire 35.1%', 'kat' => $dairy, 'sat' => $liter, 'qty' => 1, 'harga' => 95000, 'today' => true, 'user' => $siswaModels['Bayu Wicaksono']],
            ['nama' => 'Daging Wagyu Meltique Sirloin', 'kat' => $daging, 'sat' => $kg, 'qty' => 1, 'harga' => 240000, 'today' => true, 'user' => $siswaModels['Kevin Ardiansyah']],
            ['nama' => 'Matcha Powder Uji Ceremonial', 'kat' => $tepung, 'sat' => $gram, 'qty' => 100, 'harga' => 165000, 'today' => true, 'user' => $siswaModels['Nadia Syahrini']],
            ['nama' => 'Baking Soda Arm & Hammer', 'kat' => $tepung, 'sat' => $gram, 'qty' => 454, 'harga' => 42000, 'today' => false, 'user' => $siswaModels['Alfira Ramadhani']],
            ['nama' => 'Pistachio Paste Pure 100%', 'kat' => $tepung, 'sat' => $gram, 'qty' => 250, 'harga' => 145000, 'today' => false, 'user' => $siswaModels['Raffi Danendra']],
            ['nama' => 'Cuka Balsamik Modena IGP 250ml', 'kat' => $minyak, 'sat' => $ml, 'qty' => 250, 'harga' => 89000, 'today' => false, 'user' => $siswaModels['Bayu Wicaksono']],
            ['nama' => 'Daging Bebek Peking Utuh Bersih', 'kat' => $daging, 'sat' => $kg, 'qty' => 2, 'harga' => 135000, 'today' => false, 'user' => $siswaModels['Kevin Ardiansyah']],
            ['nama' => 'Garam Himalaya Pink Kasar', 'kat' => $minyak, 'sat' => $gram, 'qty' => 500, 'harga' => 28000, 'today' => false, 'user' => $siswaModels['Nadia Syahrini']],
            ['nama' => 'Gelatin Bubuk Halal Bloom 200', 'kat' => $tepung, 'sat' => $gram, 'qty' => 100, 'harga' => 38000, 'today' => false, 'user' => $siswaModels['Alfira Ramadhani']],
            ['nama' => 'Almond Slice Panggang Natural', 'kat' => $tepung, 'sat' => $gram, 'qty' => 500, 'harga' => 88000, 'today' => false, 'user' => $siswaModels['Raffi Danendra']],
        ];

        foreach ($tambahanMenunggu as $idx => $item) {
            $time = $item['today']
                ? Carbon::today()->setHour(7 + $idx)->setMinute(15)
                : Carbon::now()->subDays(rand(2, 5))->setHour(10)->setMinute(20);

            // Variasikan ada yang perubahan harga dari bahan baku yang ada
            $existingBahan = ($idx % 3 === 0) ? BahanBaku::inRandomOrder()->first() : null;

            PengajuanBahan::create([
                'user_id' => $item['user']->id,
                'bahan_baku_id' => $existingBahan?->id,
                'nama_bahan' => $existingBahan ? $existingBahan->nama_bahan : $item['nama'],
                'kode_sku' => $existingBahan ? $existingBahan->kode_sku : BahanBaku::generateSku($item['kat']->nama_kategori),
                'kategori_bahan_id' => $existingBahan ? $existingBahan->kategori_bahan_id : $item['kat']->id,
                'satuan_id' => $existingBahan ? $existingBahan->satuan_id : $item['sat']->id,
                'kuantitas' => $item['qty'],
                'harga_lama' => $existingBahan ? $existingBahan->harga_beli : null,
                'harga_diajukan' => $existingBahan ? $existingBahan->harga_beli + 5000 : $item['harga'],
                'jenis_pengajuan' => $existingBahan ? 'perubahan_harga' : 'bahan_baru',
                'status' => 'menunggu',
                'catatan_siswa' => $existingBahan ? 'Penyesuaian kenaikan harga pasar supplier resmi.' : 'Pengajuan bahan baru untuk praktik.',
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }

        // 5. Tambahan Perlu Klarifikasi (Total = 5)
        // Kita sudah punya 1 (Madu Hutan Sumbawa), buat 4 lagi
        for ($i = 1; $i <= 4; $i++) {
            $siswa = $siswaModels['Alfira Ramadhani'];
            $time = Carbon::now()->subDays(rand(1, 3));
            PengajuanBahan::create([
                'user_id' => $siswa->id,
                'nama_bahan' => 'Bahan Praktik Khusus Siswa #' . $i,
                'kode_sku' => 'ING-GEN-' . rand(100, 999),
                'kategori_bahan_id' => $dairy->id,
                'satuan_id' => $gram->id,
                'kuantitas' => 250,
                'harga_diajukan' => 45000 + ($i * 10000),
                'jenis_pengajuan' => 'bahan_baru',
                'status' => 'perlu_klarifikasi',
                'catatan_siswa' => 'Memohon konfirmasi apakah bahan ini diizinkan untuk penilaian akhir.',
                'catatan_guru' => 'Mohon sertakan sertifikasi halal dan merek kemasan yang tersedia di supermarket lokal.',
                'guru_id' => $guru->id,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }

        // 6. Pengajuan Disetujui Minggu Ini (Total = 42)
        for ($i = 1; $i <= 42; $i++) {
            $userRand = array_values($siswaModels)[$i % count($siswaModels)];
            $dayOffset = $i % 6; // dalam 6 hari terakhir (minggu ini)
            $time = Carbon::now()->startOfWeek()->addDays($dayOffset)->addHours(rand(1, 10));
            PengajuanBahan::create([
                'user_id' => $userRand->id,
                'nama_bahan' => 'Bahan Baku Disetujui #' . $i,
                'kode_sku' => 'ING-APP-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'kategori_bahan_id' => $dairy->id,
                'satuan_id' => $kg->id,
                'kuantitas' => 1,
                'harga_diajukan' => 25000 + ($i * 1000),
                'jenis_pengajuan' => ($i % 2 === 0) ? 'perubahan_harga' : 'bahan_baru',
                'status' => 'disetujui',
                'guru_id' => $guru->id,
                'catatan_guru' => 'Disetujui. Harga sesuai acuan pasar laboratorium.',
                'diproses_pada' => $time,
                'created_at' => $time->copy()->subHours(2),
                'updated_at' => $time,
            ]);
        }

        // 7. Pengajuan Ditolak Minggu Ini (Total = 6)
        $alasanList = [
            'Harga yang diajukan melebihi batas wajar anggaran laboratorium.',
            'Spesifikasi bahan tidak sesuai standar kurikulum kuliner.',
            'Bahan serupa sudah tersedia di Master Harga Global.',
            'Tidak melampirkan invoice/bukti pembelian yang valid.',
            'Bahan tidak higienis atau belum memiliki izin edar resmi.',
            'Kuantitas pembelian tidak efisien untuk porsi praktikum.',
        ];

        for ($i = 0; $i < 6; $i++) {
            $userRand = array_values($siswaModels)[$i % count($siswaModels)];
            $time = Carbon::now()->startOfWeek()->addDays($i)->addHours(rand(1, 8));
            PengajuanBahan::create([
                'user_id' => $userRand->id,
                'nama_bahan' => 'Bahan Baku Ditolak #' . ($i + 1),
                'kode_sku' => 'ING-REJ-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'kategori_bahan_id' => $minyak->id,
                'satuan_id' => $liter->id,
                'kuantitas' => 1,
                'harga_diajukan' => 180000 + ($i * 15000),
                'jenis_pengajuan' => 'bahan_baru',
                'status' => 'ditolak',
                'guru_id' => $guru->id,
                'alasan_penolakan' => $alasanList[$i],
                'diproses_pada' => $time,
                'created_at' => $time->copy()->subHours(4),
                'updated_at' => $time,
            ]);
        }
    }
}
