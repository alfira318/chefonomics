<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bahan_baku', function (Blueprint $table) {
            if (!Schema::hasColumn('bahan_baku', 'kode_sku')) {
                $table->string('kode_sku', 50)->nullable()->after('nama_bahan');
            }
            if (!Schema::hasColumn('bahan_baku', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->after('created_at');
            }
        });

        // Ubah tipe kolom status menjadi VARCHAR agar fleksibel untuk 'aktif' dan 'perlu_ditinjau'
        try {
            DB::statement("ALTER TABLE bahan_baku MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'aktif'");
            // Migrasikan data lama jika ada
            DB::statement("UPDATE bahan_baku SET status = 'aktif' WHERE status = 'approved'");
            DB::statement("UPDATE bahan_baku SET status = 'perlu_ditinjau' WHERE status = 'pending'");
        } catch (\Throwable $e) {
            // Jika statement di atas tidak didukung, biarkan
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bahan_baku', function (Blueprint $table) {
            if (Schema::hasColumn('bahan_baku', 'kode_sku')) {
                $table->dropColumn('kode_sku');
            }
            if (Schema::hasColumn('bahan_baku', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
