<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_purchase_requests', function (Blueprint $table) {
            $table->foreignId('received_by')
                ->nullable()
                ->after('reviewed_by')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('material_purchase_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('received_by');
        });
    }
};
