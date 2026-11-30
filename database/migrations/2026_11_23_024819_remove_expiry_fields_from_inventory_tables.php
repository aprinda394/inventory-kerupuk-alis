<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexExists(string $table, string $index): bool
    {
        $indexes = DB::select("SHOW INDEX FROM `{$table}`");

        foreach ($indexes as $item) {
            if ($item->Key_name === $index) {
                return true;
            }
        }

        return false;
    }

    public function up(): void
    {
        // Hapus pengaturan kedaluwarsa bahan baku.
        $columns = [];

        foreach ([
            'expiry_tracking_type',
            'shelf_life_value',
            'shelf_life_unit',
        ] as $column) {
            if (Schema::hasColumn('raw_materials', $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {
            Schema::table('raw_materials', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }

        // Pastikan foreign key bahan baku memiliki indeks pengganti.
        if (!$this->indexExists('raw_material_batches', 'rmb_raw_material_id_idx')) {
            Schema::table('raw_material_batches', function (Blueprint $table) {
                $table->index('raw_material_id', 'rmb_raw_material_id_idx');
            });
        }

        // Hapus indeks lama batch bahan baku jika masih ada.
        foreach ([
            'raw_material_batches_raw_material_id_expiry_date_index',
            'raw_material_batches_expiry_tracking_type_expiry_date_index',
        ] as $index) {
            if ($this->indexExists('raw_material_batches', $index)) {
                Schema::table('raw_material_batches', function (Blueprint $table) use ($index) {
                    $table->dropIndex($index);
                });
            }
        }

        // Hapus kolom kedaluwarsa batch bahan baku.
        $columns = [];

        foreach ([
            'expiry_tracking_type',
            'expiry_date',
            'shelf_life_value',
            'shelf_life_unit',
        ] as $column) {
            if (Schema::hasColumn('raw_material_batches', $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {
            Schema::table('raw_material_batches', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }

        // Hapus pengaturan masa simpan produk.
        $columns = [];

        foreach ([
            'shelf_life_value',
            'shelf_life_unit',
        ] as $column) {
            if (Schema::hasColumn('products', $column)) {
                $columns[] = $column;
            }
        }

        if (!empty($columns)) {
            Schema::table('products', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }

        // Pastikan foreign key produk memiliki indeks pengganti.
        if (!$this->indexExists('product_batches', 'pb_product_id_idx')) {
            Schema::table('product_batches', function (Blueprint $table) {
                $table->index('product_id', 'pb_product_id_idx');
            });
        }

        // Hapus indeks lama batch produk jika masih ada.
        if ($this->indexExists('product_batches', 'pb_product_expiry_idx')) {
            Schema::table('product_batches', function (Blueprint $table) {
                $table->dropIndex('pb_product_expiry_idx');
            });
        }

        // Hapus tanggal kedaluwarsa batch produk.
        if (Schema::hasColumn('product_batches', 'expiry_date')) {
            Schema::table('product_batches', function (Blueprint $table) {
                $table->dropColumn('expiry_date');
            });
        }
    }

    public function down(): void
    {
        // Pulihkan pengaturan masa simpan bahan baku.
        Schema::table('raw_materials', function (Blueprint $table) {
            $table->enum('expiry_tracking_type', [
                'unknown',
                'explicit',
                'estimated',
                'none',
            ])->default('unknown')->after('minimum_stock');

            $table->unsignedInteger('shelf_life_value')
                ->nullable()
                ->after('expiry_tracking_type');

            $table->enum('shelf_life_unit', [
                'days',
                'months',
            ])->nullable()->after('shelf_life_value');
        });

        // Pulihkan kolom kedaluwarsa batch bahan baku.
        Schema::table('raw_material_batches', function (Blueprint $table) {
            $table->enum('expiry_tracking_type', [
                'unknown',
                'explicit',
                'estimated',
                'none',
            ])->default('unknown');

            $table->date('expiry_date')->nullable();
            $table->unsignedInteger('shelf_life_value')->nullable();

            $table->enum('shelf_life_unit', [
                'days',
                'months',
            ])->nullable();
        });

        // Pulihkan indeks lama sebelum melepas indeks pengganti.
        Schema::table('raw_material_batches', function (Blueprint $table) {
            $table->index([
                'raw_material_id',
                'expiry_date',
            ]);

            $table->index([
                'expiry_tracking_type',
                'expiry_date',
            ]);

            $table->dropIndex('rmb_raw_material_id_idx');
        });

        // Pulihkan pengaturan masa simpan produk.
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('shelf_life_value')
                ->nullable()
                ->after('stock');

            $table->enum('shelf_life_unit', [
                'days',
                'months',
            ])->nullable()->after('shelf_life_value');
        });

        // Pulihkan tanggal kedaluwarsa batch produk.
        Schema::table('product_batches', function (Blueprint $table) {
            $table->date('expiry_date')->nullable();

            $table->index(
                ['product_id', 'expiry_date'],
                'pb_product_expiry_idx'
            );

            $table->dropIndex('pb_product_id_idx');
        });
    }
};
