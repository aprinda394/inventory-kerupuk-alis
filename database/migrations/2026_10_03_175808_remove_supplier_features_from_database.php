<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel notifikasi terlebih dahulu karena dapat memiliki foreign key.
        Schema::dropIfExists('supplier_notifications');

        // Hapus kolom supplier_id beserta foreign key-nya dari bahan baku.
        if (Schema::hasColumn('raw_materials', 'supplier_id')) {
            Schema::table('raw_materials', function (Blueprint $table) {
                $table->dropConstrainedForeignId('supplier_id');
            });
        }

        // Hapus tabel supplier.
        Schema::dropIfExists('suppliers');
    }

    public function down(): void
    {
        // Struktur tabel supplier yang lama tidak dibuat ulang otomatis.
    }
};