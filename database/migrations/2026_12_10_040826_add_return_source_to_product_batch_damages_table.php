<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_batch_damages', function (Blueprint $table) {
            $table->string('source', 30)
                ->default('manual')
                ->after('damage_code');

            $table->foreignId('returned_from_transaction_id')
                ->nullable()
                ->after('source')
                ->constrained('product_stock_transactions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_batch_damages', function (Blueprint $table) {
            $table->dropForeign(['returned_from_transaction_id']);
            $table->dropColumn([
                'source',
                'returned_from_transaction_id',
            ]);
        });
    }
};
