<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->string('unit', 20)->nullable()->after('required_quantity');
        });

        // Isi satuan untuk data kebutuhan produksi yang sudah ada.
        $requirements = DB::table('material_requirements')
            ->join(
                'raw_materials',
                'material_requirements.raw_material_id',
                '=',
                'raw_materials.id'
            )
            ->select(
                'material_requirements.id',
                'raw_materials.unit'
            )
            ->get();

        foreach ($requirements as $requirement) {
            DB::table('material_requirements')
                ->where('id', $requirement->id)
                ->update(['unit' => $requirement->unit]);
        }
    }

    public function down(): void
    {
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->dropColumn('unit');
        });
    }
};
