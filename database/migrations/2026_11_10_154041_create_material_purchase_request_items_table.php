<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_purchase_request_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('material_purchase_request_id');
            $table->unsignedBigInteger('raw_material_id');

            $table->decimal('requested_quantity', 12, 2);
            $table->string('unit', 30);

            $table->timestamps();

            $table->foreign('material_purchase_request_id', 'mpr_items_request_fk')
                ->references('id')
                ->on('material_purchase_requests')
                ->cascadeOnDelete();

            $table->foreign('raw_material_id', 'mpr_items_material_fk')
                ->references('id')
                ->on('raw_materials')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_purchase_request_items');
    }
};
