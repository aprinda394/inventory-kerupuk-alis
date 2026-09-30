<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50)
                ->unique()
                ->comment('Kode bahan baku');

            $table->string('name', 150)
                ->comment('Nama bahan baku');

            $table->string('unit', 30)
                ->comment('Satuan bahan baku');

            $table->decimal('stock', 12, 2)
                ->default(0)
                ->comment('Jumlah stok saat ini');

            $table->decimal('minimum_stock', 12, 2)
                ->default(0)
                ->comment('Batas minimum stok');

            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_materials');
    }
};