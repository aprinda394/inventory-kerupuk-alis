<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequirement;
use App\Models\ProductionPlan;
use App\Models\RawMaterial;
use Illuminate\Http\Request;

class MaterialRequirementController extends Controller
{
    public function create(ProductionPlan $productionPlan)
    {
        $productionPlan->load('product');

        $rawMaterials = RawMaterial::orderBy('name')->get();

        return view(
            'material-requirements.create',
            compact(
                'productionPlan',
                'rawMaterials'
            )
        );
    }

    public function store(
        Request $request,
        ProductionPlan $productionPlan
    ) {
        $validated = $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'required_quantity' => 'required|numeric|min:0.01',
        ], [
            'raw_material_id.required' => 'Bahan baku wajib dipilih.',
            'raw_material_id.exists' => 'Bahan baku tidak ditemukan.',
            'required_quantity.required' => 'Jumlah kebutuhan wajib diisi.',
            'required_quantity.min' => 'Jumlah kebutuhan minimal 0,01.',
        ]);

        $exists = MaterialRequirement::where(
            'production_plan_id',
            $productionPlan->id
        )
            ->where(
                'raw_material_id',
                $validated['raw_material_id']
            )
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'raw_material_id' =>
                        'Bahan baku tersebut sudah ditambahkan ke rencana produksi ini.'
                ]);
        }

        $rawMaterial = RawMaterial::findOrFail(
            $validated['raw_material_id']
        );

        $requiredQuantity = $validated['required_quantity'];

        $availableStock = $rawMaterial->stock;

        $shortage = max(
            0,
            $requiredQuantity - $availableStock
        );

        $status = $shortage > 0
            ? 'shortage'
            : 'available';

        MaterialRequirement::create([
            'production_plan_id' => $productionPlan->id,
            'raw_material_id' => $rawMaterial->id,
            'required_quantity' => $requiredQuantity,
            'available_stock' => $availableStock,
            'shortage' => $shortage,
            'status' => $status,
        ]);

        return redirect()
            ->route(
                'production-plans.show',
                $productionPlan
            )
            ->with(
                'success',
                'Kebutuhan bahan baku berhasil ditambahkan.'
            );
    }

    public function destroy(
        MaterialRequirement $materialRequirement
    ) {
        $productionPlanId =
            $materialRequirement->production_plan_id;

        $materialRequirement->delete();

        return redirect()
            ->route(
                'production-plans.show',
                $productionPlanId
            )
            ->with(
                'success',
                'Kebutuhan bahan baku berhasil dihapus.'
            );
    }
}