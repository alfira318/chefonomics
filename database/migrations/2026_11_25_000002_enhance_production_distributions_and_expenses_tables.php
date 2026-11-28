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
        // 1. Tambah kolom pendukung pada tabel production_distributions
        Schema::table('production_distributions', function (Blueprint $table) {
            if (!Schema::hasColumn('production_distributions', 'destination_id')) {
                $table->foreignId('destination_id')
                    ->nullable()
                    ->after('teacher_id')
                    ->constrained('distribution_destinations')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('production_distributions', 'customer_name')) {
                $table->string('customer_name', 150)->nullable()->after('destination');
            }
            if (!Schema::hasColumn('production_distributions', 'quantity_returned')) {
                $table->integer('quantity_returned')->default(0)->after('quantity_sold');
            }
            if (!Schema::hasColumn('production_distributions', 'actual_unit_price')) {
                $table->decimal('actual_unit_price', 12, 2)->nullable()->after('unit_price');
            }
            if (!Schema::hasColumn('production_distributions', 'total_received')) {
                $table->decimal('total_received', 12, 2)->default(0)->after('actual_unit_price');
            }
            if (!Schema::hasColumn('production_distributions', 'status')) {
                $table->string('status', 30)->default('distributed')->after('notes');
            }
        });

        // 2. Tambah kolom kategori & jadikan production_id nullable pada production_expenses
        Schema::table('production_expenses', function (Blueprint $table) {
            $table->dropForeign(['production_id']);
        });

        Schema::table('production_expenses', function (Blueprint $table) {
            $table->unsignedBigInteger('production_id')->nullable()->change();
            $table->foreign('production_id')->references('id')->on('productions')->nullOnDelete();

            if (!Schema::hasColumn('production_expenses', 'category')) {
                $table->string('category', 100)->default('Biaya Produksi')->after('teacher_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('production_expenses', function (Blueprint $table) {
            if (Schema::hasColumn('production_expenses', 'category')) {
                $table->dropColumn('category');
            }
        });

        Schema::table('production_distributions', function (Blueprint $table) {
            if (Schema::hasColumn('production_distributions', 'destination_id')) {
                $table->dropForeign(['destination_id']);
                $table->dropColumn('destination_id');
            }
            foreach (['customer_name', 'quantity_returned', 'actual_unit_price', 'total_received', 'status'] as $col) {
                if (Schema::hasColumn('production_distributions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
