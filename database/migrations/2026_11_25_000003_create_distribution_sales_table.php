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
        if (!Schema::hasTable('distribution_sales')) {
            Schema::create('distribution_sales', function (Blueprint $table) {
                $table->id();
                $table->foreignId('distribution_id')->constrained('production_distributions')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->date('sale_date');
                $table->integer('quantity_sold')->default(0);
                $table->integer('quantity_unsold')->default(0);
                $table->decimal('actual_unit_price', 12, 2)->default(0);
                $table->decimal('expected_amount', 12, 2)->default(0);
                $table->decimal('total_received', 12, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribution_sales');
    }
};
