<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lewati jika kolom sudah ada (mencegah error "Duplicate column name").
        if (Schema::hasColumn('material_purchase_requests', 'whatsapp_opened_at')) {
            return;
        }

        Schema::table('material_purchase_requests', function (Blueprint $table) {
            $table->timestamp('whatsapp_opened_at')
                ->nullable()
                ->after('whatsapp_sent_at');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('material_purchase_requests', 'whatsapp_opened_at')) {
            return;
        }

        Schema::table('material_purchase_requests', function (Blueprint $table) {
            $table->dropColumn('whatsapp_opened_at');
        });
    }
};