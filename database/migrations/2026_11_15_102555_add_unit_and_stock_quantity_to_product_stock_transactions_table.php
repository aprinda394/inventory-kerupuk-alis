<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan satuan distribusi dan jumlah konversi stok.
     */
    public function up(): void
    {
        Schema::table('product_stock_transactions', function (Blueprint $table) {
            $table->string('unit', 10)
                ->default('Kg')
                ->after('quantity');

            $table->decimal('stock_quantity', 12, 2)
                ->default(0)
                ->after('unit');
        });

        // Data transaksi lama dianggap menggunakan satuan Kg.
        DB::table('product_stock_transactions')->update([
            'unit' => 'Kg',
        ]);

        // Jumlah stok transaksi lama tetap sama dengan quantity.
        DB::statement('
            UPDATE product_stock_transactions
            SET stock_quantity = quantity
        ');
    }

    /**
     * Mengembalikan struktur tabel seperti semula.
     */
    public function down(): void
    {
        Schema::table('product_stock_transactions', function (Blueprint $table) {
            $table->dropColumn([
                'unit',
                'stock_quantity',
            ]);
        });
    }
};
