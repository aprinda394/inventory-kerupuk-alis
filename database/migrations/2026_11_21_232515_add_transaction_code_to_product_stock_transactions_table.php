<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kode otomatis pada transaksi stok produk jadi.
     */
    public function up(): void
    {
        // Lewati jika kolom sudah ada.
        if (Schema::hasColumn('product_stock_transactions', 'transaction_code')) {
            return;
        }

        Schema::table('product_stock_transactions', function (Blueprint $table) {
            $table->string('transaction_code', 50)
                ->nullable()
                ->unique()
                ->after('id');
        });
    }

    /**
     * Menghapus kolom kode transaksi.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('product_stock_transactions', 'transaction_code')) {
            return;
        }

        Schema::table('product_stock_transactions', function (Blueprint $table) {
            $table->dropUnique(['transaction_code']);
            $table->dropColumn('transaction_code');
        });
    }
};