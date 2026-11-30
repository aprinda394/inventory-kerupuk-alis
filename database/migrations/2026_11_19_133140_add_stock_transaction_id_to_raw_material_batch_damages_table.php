<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('raw_material_batch_damages', function (Blueprint $table) {
            $table->foreignId('stock_transaction_id')
                ->nullable()
                ->after('user_id')
                ->constrained('stock_transactions')
                ->restrictOnDelete();

            $table->unique(
                'stock_transaction_id',
                'raw_material_batch_damages_stock_transaction_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('raw_material_batch_damages', function (Blueprint $table) {
            $table->dropUnique(
                'raw_material_batch_damages_stock_transaction_unique'
            );

            $table->dropConstrainedForeignId('stock_transaction_id');
        });
    }
};
