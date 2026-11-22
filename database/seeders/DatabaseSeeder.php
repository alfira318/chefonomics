<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Manggil AdminSeeder & MasterDataSeeder
        $this->call([
            AdminSeeder::class,
            MasterDataSeeder::class,
        ]);
    }
}