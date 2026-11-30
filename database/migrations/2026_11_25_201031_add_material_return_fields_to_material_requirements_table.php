<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->decimal('returned_quantity', 12, 2)
                ->default(0)
                ->after('required_quantity')
                ->comment('Jumlah bahan baku yang dikembalikan ke persediaan');

            $table->timestamp('return_recorded_at')
                ->nullable()
                ->after('returned_quantity')
                ->comment('Waktu pencatatan pengembalian bahan baku');

            $table->foreignId('return_stock_transaction_id')
                ->nullable()
                ->after('return_recorded_at')
                ->constrained('stock_transactions')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->dropForeign(['return_stock_transaction_id']);

            $table->dropColumn([
                'returned_quantity',
                'return_recorded_at',
                'return_stock_transaction_id',
            ]);
        });
    }
};
