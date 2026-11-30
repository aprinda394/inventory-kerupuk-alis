<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus tabel khusus Monitoring Tahapan Produksi.
     */
    public function up(): void
    {
        Schema::dropIfExists('production_stages');
    }

    /**
     * Buat kembali tabel jika migration dibatalkan.
     */
    public function down(): void
    {
        // Tabel lama tidak dibuat ulang secara otomatis
        // karena data monitoring sebelumnya tidak disimpan kembali.
    }
};
