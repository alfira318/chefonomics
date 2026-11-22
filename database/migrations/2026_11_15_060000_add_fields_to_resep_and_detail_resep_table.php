<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resep', function (Blueprint $table) {
            if (!Schema::hasColumn('resep', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('foto');
            }
        });

        Schema::table('detail_resep', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_resep', 'satuan_id')) {
                $table->foreignId('satuan_id')->nullable()->after('bahan_id')->constrained('satuan')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_resep', function (Blueprint $table) {
            if (Schema::hasColumn('detail_resep', 'satuan_id')) {
                $table->dropForeign(['satuan_id']);
                $table->dropColumn('satuan_id');
            }
        });

        Schema::table('resep', function (Blueprint $table) {
            if (Schema::hasColumn('resep', 'deskripsi')) {
                $table->dropColumn('deskripsi');
            }
        });
    }
};

