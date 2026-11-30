<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghapus kolom pengembalian bahan baku.
     */
    public function up(): void
    {
        if (!Schema::hasTable('material_requirements')) {
            return;
        }

        if (Schema::hasColumn(
            'material_requirements',
            'return_stock_transaction_id'
        )) {
            Schema::table('material_requirements', function (Blueprint $table) {
                $table->dropForeign(['return_stock_transaction_id']);
            });
        }

        Schema::table('material_requirements', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('material_requirements', 'returned_quantity')) {
                $columns[] = 'returned_quantity';
            }

            if (Schema::hasColumn('material_requirements', 'return_recorded_at')) {
                $columns[] = 'return_recorded_at';
            }

            if (Schema::hasColumn('material_requirements', 'return_stock_transaction_id')) {
                $columns[] = 'return_stock_transaction_id';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }

    /**
     * Mengembalikan kolom jika migration di-rollback.
     */
    public function down(): void
    {
        if (!Schema::hasTable('material_requirements')) {
            return;
        }

        Schema::table('material_requirements', function (Blueprint $table) {
            if (!Schema::hasColumn('material_requirements', 'returned_quantity')) {
                $table->decimal('returned_quantity', 12, 2)
                    ->default(0)
                    ->after('required_quantity');
            }

            if (!Schema::hasColumn('material_requirements', 'return_recorded_at')) {
                $table->timestamp('return_recorded_at')
                    ->nullable()
                    ->after('returned_quantity');
            }

            if (!Schema::hasColumn('material_requirements', 'return_stock_transaction_id')) {
                $table->foreignId('return_stock_transaction_id')
                    ->nullable()
                    ->after('return_recorded_at')
                    ->constrained('stock_transactions')
                    ->restrictOnDelete();
            }
        });
    }
};
