<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raw_material_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('raw_material_id')
                ->constrained('raw_materials')
                ->restrictOnDelete();

            $table->string('batch_code', 100)->unique();

            $table->enum('source', [
                'opening_stock',
                'purchase',
                'adjustment',
            ])->default('purchase');

            $table->date('received_date')->nullable();

            $table->decimal('initial_quantity', 12, 2)
                ->default(0);

            $table->decimal('remaining_quantity', 12, 2)
                ->default(0);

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

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'raw_material_id',
                'expiry_date',
            ]);

            $table->index([
                'expiry_tracking_type',
                'expiry_date',
            ]);
        });

        // Memindahkan stok lama ke batch pembuka.
        // Jumlah stok bahan baku tidak diubah.
        $rawMaterials = DB::table('raw_materials')
            ->where('stock', '>', 0)
            ->get();

        foreach ($rawMaterials as $material) {
            DB::table('raw_material_batches')->insert([
                'raw_material_id' => $material->id,
                'batch_code' => 'OPEN-' . $material->code,
                'source' => 'opening_stock',
                'received_date' => null,
                'initial_quantity' => $material->stock,
                'remaining_quantity' => $material->stock,
                'expiry_tracking_type' => 'unknown',
                'expiry_date' => null,
                'shelf_life_value' => null,
                'shelf_life_unit' => null,
                'notes' => 'Batch pembuka dari stok sebelum sistem batch diterapkan. Tanggal penerimaan dan kedaluwarsa belum diketahui.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('raw_material_batches');
    }
};
