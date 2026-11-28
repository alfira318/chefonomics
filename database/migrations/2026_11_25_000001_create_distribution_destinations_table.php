<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('distribution_destinations')) {
            Schema::create('distribution_destinations', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('description', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $now = now();
            DB::table('distribution_destinations')->insert([
                [
                    'name'        => 'Kantin Sekolah',
                    'description' => 'Penjualan reguler melalui kantin sekolah',
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Kantin Guru',
                    'description' => 'Penjualan melalui kantin atau ruang guru',
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Cafe / Hotel',
                    'description' => 'Penyaluran produk ke mitra cafe atau hotel',
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Tamu / Pelanggan Umum',
                    'description' => 'Penjualan langsung ke tamu kunjungan atau pelanggan umum',
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Pesanan Khusus',
                    'description' => 'Pre-order, acara sekolah, atau pesanan katering khusus',
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribution_destinations');
    }
};
