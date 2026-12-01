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
        Schema::dropIfExists('penilaian_resep');
        Schema::dropIfExists('penilaian_reseps');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('penilaian_resep', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resep_id')->constrained('resep')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->integer('nilai');
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'revisi', 'acc'])->default('pending');
            $table->timestamps();
        });
    }
};
