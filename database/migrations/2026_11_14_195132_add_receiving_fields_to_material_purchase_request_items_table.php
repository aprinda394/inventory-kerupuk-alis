<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_purchase_request_items', function (Blueprint $table) {
            $table->decimal('received_quantity', 12, 2)
                ->nullable()
                ->after('requested_quantity');

            $table->decimal('shortage_quantity', 12, 2)
                ->nullable()
                ->after('received_quantity');

            $table->text('receiving_notes')
                ->nullable()
                ->after('shortage_quantity');
        });
    }

    public function down(): void
    {
        Schema::table('material_purchase_request_items', function (Blueprint $table) {
            $table->dropColumn([
                'received_quantity',
                'shortage_quantity',
                'receiving_notes',
            ]);
        });
    }
};
