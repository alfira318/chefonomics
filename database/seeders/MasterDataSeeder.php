<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\KategoriBahan;
use App\Models\KategoriResep;
use App\Models\Satuan;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Satuan
        $satuans = [
            ['nama_satuan' => 'Kilogram', 'simbol' => 'kg'],
            ['nama_satuan' => 'Gram', 'simbol' => 'gram'],
            ['nama_satuan' => 'Liter', 'simbol' => 'liter'],
            ['nama_satuan' => 'Mililiter', 'simbol' => 'ml'],
            ['nama_satuan' => 'Pieces / Buah', 'simbol' => 'pcs'],
            ['nama_satuan' => 'Butir', 'simbol' => 'butir'],
            ['nama_satuan' => 'Sendok Makan', 'simbol' => 'sdm'],
            ['nama_satuan' => 'Sendok Teh', 'simbol' => 'sdt'],
            ['nama_satuan' => 'Lembar', 'simbol' => 'lembar'],
            ['nama_satuan' => 'Siung', 'simbol' => 'siung'],
        ];

        $satuanModels = [];
        foreach ($satuans as $item) {
            $satuanModels[$item['simbol']] = Satuan::firstOrCreate(
                ['simbol' => $item['simbol']],
                ['nama_satuan' => $item['nama_satuan']]
            );
        }

        // 2. Kategori Resep
        $kategoriResep = [
            'Main Course',
            'Appetizer',
            'Dessert',
            'Pastry',
            'Bakery',
            'Beverage',
        ];

        foreach ($kategoriResep as $nama) {
            KategoriResep::firstOrCreate(['nama_kategori' => $nama]);
        }

        // 3. Kategori Bahan
        $kategoriBahan = [
            'Bahan Kering & Tepung',
            'Pemanis & Gula',
            'Dairy & Telur',
            'Daging & Unggas',
            'Seafood & Ikan',
            'Sayuran, Herba & Bumbu',
            'Minyak & Bumbu Cair',
        ];

        $kategoriBahanModels = [];
        foreach ($kategoriBahan as $nama) {
            $kategoriBahanModels[$nama] = KategoriBahan::firstOrCreate(['nama_kategori' => $nama]);
        }

        // Ambil admin user sebagai pembuat data master acuan jika ada
        $admin = User::first();
        $adminId = $admin ? $admin->id : null;

        // 4. Bahan Baku (Daftar bahan baku acuan dapur standar & harga pasar)
        $bahanList = [
            [
                'nama_bahan' => 'Tepung Terigu Protein Sedang',
                'kategori' => 'Bahan Kering & Tepung',
                'satuan' => 'kg',
                'harga_beli' => 15000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Gula Pasir Kristal',
                'kategori' => 'Pemanis & Gula',
                'satuan' => 'kg',
                'harga_beli' => 18000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Mentega / Unsalted Butter',
                'kategori' => 'Dairy & Telur',
                'satuan' => 'kg',
                'harga_beli' => 45000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Susu Segar (Fresh Milk)',
                'kategori' => 'Dairy & Telur',
                'satuan' => 'liter',
                'harga_beli' => 20000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Telur Ayam Broiler',
                'kategori' => 'Dairy & Telur',
                'satuan' => 'butir',
                'harga_beli' => 2500,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Minyak Goreng Sawit',
                'kategori' => 'Minyak & Bumbu Cair',
                'satuan' => 'liter',
                'harga_beli' => 17500,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Daging Sapi Shortplate',
                'kategori' => 'Daging & Unggas',
                'satuan' => 'kg',
                'harga_beli' => 135000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Daging Ayam Fillet Dada',
                'kategori' => 'Daging & Unggas',
                'satuan' => 'kg',
                'harga_beli' => 48000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Fresh Atlantic Salmon Fillet',
                'kategori' => 'Seafood & Ikan',
                'satuan' => 'kg',
                'harga_beli' => 280000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Santan Kelapa Kental',
                'kategori' => 'Minyak & Bumbu Cair',
                'satuan' => 'liter',
                'harga_beli' => 24000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Garam Dapur Halus',
                'kategori' => 'Sayuran, Herba & Bumbu',
                'satuan' => 'kg',
                'harga_beli' => 8000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Merica Bubuk Putih',
                'kategori' => 'Sayuran, Herba & Bumbu',
                'satuan' => 'gram',
                'harga_beli' => 15000,
                'kuantitas_beli' => 100, // Rp 15.000 per 100 gram = Rp 150/gram
            ],
            [
                'nama_bahan' => 'Bawang Merah Kupas',
                'kategori' => 'Sayuran, Herba & Bumbu',
                'satuan' => 'kg',
                'harga_beli' => 35000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Bawang Putih Kating',
                'kategori' => 'Sayuran, Herba & Bumbu',
                'satuan' => 'kg',
                'harga_beli' => 38000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Cokelat Bubuk Pure Cocoa',
                'kategori' => 'Bahan Kering & Tepung',
                'satuan' => 'kg',
                'harga_beli' => 65000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Keju Cheddar Olahan',
                'kategori' => 'Dairy & Telur',
                'satuan' => 'kg',
                'harga_beli' => 70000,
                'kuantitas_beli' => 1,
            ],
            [
                'nama_bahan' => 'Ragi Instan (Yeast)',
                'kategori' => 'Bahan Kering & Tepung',
                'satuan' => 'gram',
                'harga_beli' => 6000,
                'kuantitas_beli' => 11, // sachet 11 gram
            ],
            [
                'nama_bahan' => 'Baking Powder Double Acting',
                'kategori' => 'Bahan Kering & Tepung',
                'satuan' => 'gram',
                'harga_beli' => 12000,
                'kuantitas_beli' => 100,
            ],
            [
                'nama_bahan' => 'Vanila Bubuk Ekstrak',
                'kategori' => 'Pemanis & Gula',
                'satuan' => 'gram',
                'harga_beli' => 10000,
                'kuantitas_beli' => 50,
            ],
            [
                'nama_bahan' => 'Kecap Manis Premium',
                'kategori' => 'Minyak & Bumbu Cair',
                'satuan' => 'liter',
                'harga_beli' => 26000,
                'kuantitas_beli' => 1,
            ],
        ];

        foreach ($bahanList as $b) {
            $katId = $kategoriBahanModels[$b['kategori']]->id;
            $satId = $satuanModels[$b['satuan']]->id;

            BahanBaku::firstOrCreate(
                ['nama_bahan' => $b['nama_bahan']],
                [
                    'user_id' => $adminId,
                    'kategori_bahan_id' => $katId,
                    'satuan_id' => $satId,
                    'harga_beli' => $b['harga_beli'],
                    'kuantitas_beli' => $b['kuantitas_beli'],
                    'status' => 'approved',
                ]
            );
        }
    }
}

