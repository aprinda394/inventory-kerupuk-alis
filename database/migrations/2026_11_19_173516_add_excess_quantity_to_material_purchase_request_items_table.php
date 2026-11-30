<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom jumlah kelebihan penerimaan.
     */
    public function up(): void
    {
        Schema::table('material_purchase_request_items', function (Blueprint $table) {
            $table->decimal('excess_quantity', 12, 2)
                ->default(0)
                ->after('shortage_quantity');
        });
    }

    /**
     * Hapus kolom jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::table('material_purchase_request_items', function (Blueprint $table) {
            $table->dropColumn('excess_quantity');
        });
    }
};
