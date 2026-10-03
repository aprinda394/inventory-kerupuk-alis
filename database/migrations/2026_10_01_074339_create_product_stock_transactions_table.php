<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel transaksi stok produk jadi.
     */
    public function up(): void
    {
        Schema::create('product_stock_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('production_plan_id')
                ->nullable()
                ->constrained('production_plans')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('type', [
                'in',
                'out',
            ]);

            $table->decimal('quantity', 12, 2);

            $table->text('description')->nullable();

            $table->date('transaction_date');

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_stock_transactions');
    }
};