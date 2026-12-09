<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->foreignId('material_purchase_contact_id')
                ->nullable()
                ->after('user_id')
                ->constrained('material_purchase_contacts')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('production_plans', function (Blueprint $table) {
            $table->dropForeign([
                'material_purchase_contact_id',
            ]);

            $table->dropColumn('material_purchase_contact_id');
        });
    }
};
