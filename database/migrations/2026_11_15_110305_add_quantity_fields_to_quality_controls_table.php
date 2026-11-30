<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quality_controls', function (Blueprint $table) {
            $table->decimal('passed_quantity', 12, 2)
                ->nullable()
                ->after('status');

            $table->decimal('failed_quantity', 12, 2)
                ->nullable()
                ->after('passed_quantity');

            $table->enum('status', [
                'sesuai',
                'sebagian_sesuai',
                'tidak_sesuai',
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('quality_controls', function (Blueprint $table) {
            $table->dropColumn([
                'passed_quantity',
                'failed_quantity',
            ]);

            $table->enum('status', [
                'sesuai',
                'tidak_sesuai',
            ])->change();
        });
    }
};
