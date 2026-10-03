<?php

namespace App\Http\Controllers;

use App\Models\ProductionStage;
use App\Models\ProductionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionStageController extends Controller
{
    public function update(
        Request $request,
        ProductionStage $productionStage
    ) {
        $validated = $request->validate([
            'status' => 'required|in:not_started,in_progress,completed',
            'notes' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Status tahap wajib dipilih.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $productionPlan = $productionStage->productionPlan;

        // Cegah perubahan tahapan jika hasil produksi sudah diselesaikan.
        if ($productionPlan->status === 'completed') {
            return redirect()
                ->route(
                    'production-plans.show',
                    $productionStage->production_plan_id
                )
                ->with(
                    'error',
                    'Tahapan tidak dapat diubah karena produksi sudah diselesaikan.'
                );
        }

        DB::transaction(function () use (
            $productionStage,
            $validated
        ) {
            $status = $validated['status'];

            $data = [
                'status' => $status,
                'notes' => $validated['notes'] ?? null,
            ];

            if ($status === 'not_started') {
                $data['start_time'] = null;
                $data['end_time'] = null;
            }

            if ($status === 'in_progress') {
                if (!$productionStage->start_time) {
                    $data['start_time'] = now();
                }

                $data['end_time'] = null;
            }

            if ($status === 'completed') {
                if (!$productionStage->start_time) {
                    $data['start_time'] = now();
                }

                $data['end_time'] = now();
            }

            $productionStage->update($data);

            $this->updateProductionPlanStatus(
                $productionStage->productionPlan
            );
        });

        return redirect()
            ->route(
                'production-plans.show',
                $productionStage->production_plan_id
            )
            ->with(
                'success',
                'Tahapan produksi berhasil diperbarui.'
            );
    }

    private function updateProductionPlanStatus(
        ProductionPlan $productionPlan
    ) {
        $stages = $productionPlan->productionStages()->get();

        if ($stages->isEmpty()) {
            return;
        }

        $completed = $stages
            ->where('status', 'completed')
            ->count();

        $inProgress = $stages
            ->where('status', 'in_progress')
            ->count();

        // Semua tahapan selesai, tetapi hasil aktual belum dicatat.
        if ($completed === $stages->count()) {
            $productionPlan->update([
                'status' => 'monitoring_completed',
            ]);

            return;
        }

        if ($inProgress > 0 || $completed > 0) {
            $productionPlan->update([
                'status' => 'in_progress',
            ]);

            return;
        }

        $productionPlan->update([
            'status' => 'planned',
        ]);
    }
}