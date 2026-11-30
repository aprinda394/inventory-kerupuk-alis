<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('production_plan_id')
                ->nullable()
                ->unique()
                ->constrained('production_plans')
                ->restrictOnDelete();

            $table->string('batch_code')->unique();

            $table->enum('source', [
                'opening_stock',
                'production',
            ])->default('production');

            $table->date('production_date')->nullable();

            $table->date('expiry_date')->nullable();

            $table->decimal('initial_quantity', 12, 2);

            $table->decimal('remaining_quantity', 12, 2);

            $table->enum('status', [
                'available',
                'empty',
            ])->default('available');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['product_id', 'expiry_date'],
                'pb_product_expiry_idx'
            );
        });

        // Memindahkan stok produk lama ke batch pembukaan.
        // Nilai stok produk tidak diubah.
        DB::table('products')
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->each(function ($product) {
                DB::table('product_batches')->insert([
                    'product_id' => $product->id,
                    'production_plan_id' => null,
                    'batch_code' => 'OPEN-' . $product->code,
                    'source' => 'opening_stock',
                    'production_date' => null,
                    'expiry_date' => null,
                    'initial_quantity' => $product->stock,
                    'remaining_quantity' => $product->stock,
                    'status' => 'available',
                    'notes' => 'Batch pembukaan dari stok produk sebelum fitur batch diterapkan.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
