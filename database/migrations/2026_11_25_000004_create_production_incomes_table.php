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
        if (!Schema::hasTable('production_incomes')) {
            Schema::create('production_incomes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('production_id')->nullable()->constrained('productions')->nullOnDelete();
                $table->foreignId('distribution_id')->nullable()->constrained('production_distributions')->nullOnDelete();
                $table->foreignId('distribution_sale_id')->nullable()->unique()->constrained('distribution_sales')->cascadeOnDelete();
                $table->date('transaction_date');
                $table->string('category', 100);
                $table->string('description', 255);
                $table->decimal('amount', 12, 2);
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
        Schema::dropIfExists('production_incomes');
    }
};
