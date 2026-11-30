<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_purchase_contacts', function (Blueprint $table) {
            $table->string('contact_type', 30)
                ->default('bahan_baku')
                ->after('whatsapp_number');
        });
    }

    public function down(): void
    {
        Schema::table('material_purchase_contacts', function (Blueprint $table) {
            $table->dropColumn('contact_type');
        });
    }
};
