<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan pengisian data kelebihan penerimaan.
     */
    public function up(): void
    {
        DB::table('material_purchase_request_items')
            ->update([
                'excess_quantity' => DB::raw(
                    'GREATEST(
                        COALESCE(received_quantity, 0) -
                        COALESCE(requested_quantity, 0),
                        0
                    )'
                ),
            ]);
    }

    /**
     * Data hasil backfill tidak dikembalikan ke nol
     * agar riwayat penerimaan tetap terjaga.
     */
    public function down(): void
    {
        //
    }
};