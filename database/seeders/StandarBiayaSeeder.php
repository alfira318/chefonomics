<?php

namespace Database\Seeders;

use App\Models\StandarBiaya;
use Illuminate\Database\Seeder;

class StandarBiayaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'komponen' => 'Tepung terigu protein sedang',
                'kategori' => 'Bahan Baku',
                'satuan' => 'kg',
                'standar_biaya' => 14500,
                'keterangan' => 'Harga acuan pasar lokal',
                'status' => 'aktif',
            ],
            [
                'komponen' => 'Gas dan listrik dapur',
                'kategori' => 'Overhead',
                'satuan' => 'batch',
                'standar_biaya' => 18000,
                'keterangan' => 'Alokasi standar per produksi',
                'status' => 'aktif',
            ],
            [
                'komponen' => 'Penyusutan peralatan',
                'kategori' => 'Overhead',
                'satuan' => 'resep',
                'standar_biaya' => 7500,
                'keterangan' => 'Acuan pemakaian reguler',
                'status' => 'aktif',
            ],
            [
                'komponen' => 'Minyak goreng kelapa sawit',
                'kategori' => 'Bahan Baku',
                'satuan' => 'liter',
                'standar_biaya' => 16500,
                'keterangan' => 'Standar acuan pasar tradisional',
                'status' => 'aktif',
            ],
            [
                'komponen' => 'Gula pasir kristal putih',
                'kategori' => 'Bahan Baku',
                'satuan' => 'kg',
                'standar_biaya' => 17000,
                'keterangan' => 'Acuan harga acuan bahan kering',
                'status' => 'aktif',
            ],
        ];

        StandarBiaya::truncate();

        foreach ($data as $item) {
            StandarBiaya::create($item);
        }
    }
}
