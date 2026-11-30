<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom untuk pembatalan transaksi.
     */
    public function up(): void
    {
        Schema::table('product_stock_transactions', function (Blueprint $table) {
            $table->boolean('is_cancelled')
                ->default(false)
                ->after('transaction_date');

            $table->text('cancellation_reason')
                ->nullable()
                ->after('is_cancelled');

            $table->timestamp('cancelled_at')
                ->nullable()
                ->after('cancellation_reason');

            $table->foreignId('cancelled_by')
                ->nullable()
                ->after('cancelled_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Menghapus kolom pembatalan.
     */
    public function down(): void
    {
        Schema::table('product_stock_transactions', function (Blueprint $table) {
            $table->dropForeign(['cancelled_by']);

            $table->dropColumn([
                'is_cancelled',
                'cancellation_reason',
                'cancelled_at',
                'cancelled_by',
            ]);
        });
    }
};