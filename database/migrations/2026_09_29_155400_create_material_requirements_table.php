<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_requirements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('production_plan_id')
                ->constrained('production_plans')
                ->cascadeOnDelete();

            $table->foreignId('raw_material_id')
                ->constrained('raw_materials')
                ->cascadeOnDelete();

            $table->decimal('required_quantity', 12, 2)
                ->comment('Jumlah bahan baku yang dibutuhkan');

            $table->decimal('available_stock', 12, 2)
                ->comment('Stok bahan baku saat kebutuhan dihitung');

            $table->decimal('shortage', 12, 2)
                ->default(0)
                ->comment('Kekurangan bahan baku');

            $table->enum('status', [
                'available',
                'shortage'
            ])->default('available');

            $table->timestamps();

            $table->unique([
                'production_plan_id',
                'raw_material_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_requirements');
    }
};