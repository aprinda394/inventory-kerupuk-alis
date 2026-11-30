<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raw_material_batch_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_transaction_id')
                ->constrained('stock_transactions')
                ->restrictOnDelete();

            $table->foreignId('raw_material_batch_id')
                ->constrained('raw_material_batches')
                ->restrictOnDelete();

            $table->decimal('quantity', 12, 2);

            $table->timestamps();

            $table->index(
                ['stock_transaction_id', 'raw_material_batch_id'],
                'raw_material_batch_allocations_transaction_batch_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raw_material_batch_allocations');
    }
};
