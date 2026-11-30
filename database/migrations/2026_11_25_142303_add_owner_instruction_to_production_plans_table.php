<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->text('owner_instruction')
                ->nullable()
                ->after('target_quantity')
                ->comment('Instruksi tambahan dari Owner untuk proses produksi');
        });
    }

    public function down(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->dropColumn('owner_instruction');
        });
    }
};
