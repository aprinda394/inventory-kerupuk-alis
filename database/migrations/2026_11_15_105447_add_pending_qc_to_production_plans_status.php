<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE production_plans
            MODIFY status ENUM(
                'planned',
                'in_progress',
                'pending_qc',
                'monitoring_completed',
                'completed',
                'cancelled'
            ) NOT NULL DEFAULT 'planned'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE production_plans
            MODIFY status ENUM(
                'planned',
                'in_progress',
                'monitoring_completed',
                'completed',
                'cancelled'
            ) NOT NULL DEFAULT 'planned'
        ");
    }
};
