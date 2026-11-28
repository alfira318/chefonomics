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
        Schema::create('pengajuan_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('bahan_baku_id')->nullable()->constrained('bahan_baku')->cascadeOnDelete();
            $table->string('jenis_pengajuan', 50); // 'perubahan_harga' atau 'bahan_baru'
            $table->string('nama_bahan');
            $table->string('kode_sku', 50)->nullable();
            $table->foreignId('kategori_bahan_id')->constrained('kategori_bahan')->cascadeOnDelete();
            $table->foreignId('satuan_id')->constrained('satuan')->cascadeOnDelete();
            $table->decimal('kuantitas', 10, 2)->default(1);
            $table->decimal('harga_lama', 12, 2)->nullable();
            $table->decimal('harga_diajukan', 12, 2);
            $table->text('catatan_siswa')->nullable();
            $table->string('status', 50)->default('menunggu'); // 'menunggu', 'disetujui', 'ditolak', 'perlu_klarifikasi'
            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan_guru')->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_bahan');
    }
};
