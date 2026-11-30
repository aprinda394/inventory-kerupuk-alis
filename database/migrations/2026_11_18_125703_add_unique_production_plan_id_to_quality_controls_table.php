<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan tidak ada data QC ganda.
        $duplicateExists = DB::table('quality_controls')
            ->select('production_plan_id')
            ->groupBy('production_plan_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicateExists) {
            throw new \RuntimeException(
                'Ditemukan lebih dari satu data QC pada rencana produksi yang sama. '
                . 'Periksa data QC terlebih dahulu sebelum memasang unique index. '
                . 'Tidak ada data yang dihapus oleh migration ini.'
            );
        }

        Schema::table('quality_controls', function (Blueprint $table) {
            $table->unique(
                'production_plan_id',
                'quality_controls_production_plan_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('quality_controls', function (Blueprint $table) {
            $table->dropUnique(
                'quality_controls_production_plan_id_unique'
            );
        });
    }
};
