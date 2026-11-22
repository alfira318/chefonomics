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
        Schema::table('instruksi_resep', function (Blueprint $table) {
            if (!Schema::hasColumn('instruksi_resep', 'judul_langkah')) {
                $table->string('judul_langkah')->nullable()->after('nomor_langkah');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instruksi_resep', function (Blueprint $table) {
            if (Schema::hasColumn('instruksi_resep', 'judul_langkah')) {
                $table->dropColumn('judul_langkah');
            }
        });
    }
};

