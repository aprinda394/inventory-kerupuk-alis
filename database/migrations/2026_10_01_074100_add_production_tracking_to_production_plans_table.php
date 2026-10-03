<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('product_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('result_quantity', 12, 2)
                ->nullable()
                ->after('target_quantity');

            $table->timestamp('material_stock_deducted_at')
                ->nullable()
                ->after('status');

            $table->timestamp('product_stock_added_at')
                ->nullable()
                ->after('material_stock_deducted_at');
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'result_quantity',
                'material_stock_deducted_at',
                'product_stock_added_at',
            ]);
        });
    }
};