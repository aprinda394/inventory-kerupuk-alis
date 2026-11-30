<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
            ])
                ->nullable()
                ->after('shelf_life_value');
        });
    }

    public function down(): void
    {
        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropColumn([
                'expiry_tracking_type',
                'shelf_life_value',
                'shelf_life_unit',
            ]);
        });
    }
};
