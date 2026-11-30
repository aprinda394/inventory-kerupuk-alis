<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_purchase_requests', function (Blueprint $table) {
            $table->foreignId('material_purchase_contact_id')
                ->nullable()
                ->constrained('material_purchase_contacts')
                ->nullOnDelete();

            $table->string('contact_name', 100)->nullable();
            $table->string('whatsapp_number', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('material_purchase_requests', function (Blueprint $table) {
            $table->dropForeign(['material_purchase_contact_id']);

            $table->dropColumn([
                'material_purchase_contact_id',
                'contact_name',
                'whatsapp_number',
            ]);
        });
    }
};