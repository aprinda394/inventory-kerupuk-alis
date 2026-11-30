<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            /*
             * product_id dibuat nullable karena produk belum dibuat
             * ketika rencana produksi dibuat.
             *
             * Produk baru akan dibuat otomatis setelah produksi
             * berhasil diselesaikan.
             */
            $table->dropForeign(['product_id']);
        });

        Schema::table('production_plans', function (Blueprint $table) {
            $table->foreignId('product_id')
                ->nullable()
                ->change();

            $table->string('planned_product_name')
                ->nullable()
                ->after('product_id')
                ->comment('Nama produk yang direncanakan untuk diproduksi');

            $table->string('planned_product_unit', 50)
                ->nullable()
                ->after('planned_product_name')
                ->comment('Satuan produk yang direncanakan');
        });

        Schema::table('production_plans', function (Blueprint $table) {
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->dropForeign(['product_id']);

            $table->dropColumn([
                'planned_product_name',
                'planned_product_unit',
            ]);
        });

        Schema::table('production_plans', function (Blueprint $table) {
            $table->foreignId('product_id')
                ->nullable(false)
                ->change();
        });

        Schema::table('production_plans', function (Blueprint $table) {
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();
        });
    }
};