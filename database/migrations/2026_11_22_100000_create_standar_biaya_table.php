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
        Schema::create('standar_biaya', function (Blueprint $table) {
            $table->id();
            $table->string('komponen');
            $table->string('kategori'); // Bahan Baku, Overhead, dll.
            $table->string('satuan');
            $table->decimal('standar_biaya', 15, 2);
            $table->string('keterangan')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standar_biaya');
    }
};
