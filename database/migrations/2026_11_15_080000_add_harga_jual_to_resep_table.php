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
            if (!Schema::hasColumn('resep', 'harga_jual')) {
                $table->decimal('harga_jual', 12, 2)->nullable()->default(0)->after('biaya_per_porsi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resep', function (Blueprint $table) {
            if (Schema::hasColumn('resep', 'harga_jual')) {
                $table->dropColumn('harga_jual');
            }
        });
    }
};

