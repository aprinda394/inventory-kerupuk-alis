<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membersihkan tabel parsial dari migrasi yang gagal sebelumnya.
        // Tabel ini baru dibuat untuk fitur kerusakan dan belum digunakan.
        Schema::dropIfExists('raw_material_batch_damages');

        Schema::create('raw_material_batch_damages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('raw_material_batch_id')
                ->constrained('raw_material_batches')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('damage_code', 100)->unique();

            $table->decimal('quantity', 12, 2);

            $table->enum('reason', [
                'rotten',
                'contaminated',
                'wet',
                'clumped',
                'poor_quality',
                'other',
            ]);

            $table->text('description')->nullable();

            $table->date('damage_date');

            $table->timestamps();

            // Nama index dibuat pendek agar sesuai batas MySQL.
            $table->index(
                ['raw_material_batch_id', 'damage_date'],
                'rmbd_batch_date_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raw_material_batch_damages');
    }
};
