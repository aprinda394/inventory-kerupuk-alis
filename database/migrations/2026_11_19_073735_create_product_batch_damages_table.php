<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batch_damages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('damage_code', 100)->unique();

            $table->decimal('quantity', 12, 2);

            $table->enum('reason', [
                'stale',
                'moldy',
                'damaged_packaging',
                'unfit_for_sale',
                'other',
            ]);

            $table->text('description')->nullable();

            $table->date('damage_date');

            $table->timestamps();

            $table->index(
                ['product_batch_id', 'damage_date'],
                'pbd_batch_date_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batch_damages');
    }
};
