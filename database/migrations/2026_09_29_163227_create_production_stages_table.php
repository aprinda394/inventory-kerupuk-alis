<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_stages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('production_plan_id')
                ->constrained('production_plans')
                ->cascadeOnDelete();

            $table->enum('stage', [
                'adonan',
                'pencetakan',
                'penjemuran',
                'penggorengan',
                'pengemasan',
            ]);

            $table->enum('status', [
                'not_started',
                'in_progress',
                'completed',
            ])->default('not_started');

            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique([
                'production_plan_id',
                'stage'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_stages');
    }
};