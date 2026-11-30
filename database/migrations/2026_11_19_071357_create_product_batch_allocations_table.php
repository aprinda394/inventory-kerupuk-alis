<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batch_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_stock_transaction_id')
                ->constrained('product_stock_transactions')
                ->restrictOnDelete();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            $table->decimal('quantity', 12, 2);

            $table->timestamps();

            $table->index(
                ['product_stock_transaction_id', 'product_batch_id'],
                'pba_transaction_batch_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batch_allocations');
    }
};
