<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionPlan;
use Illuminate\Http\Request;
use App\Models\ProductionStage;
use Illuminate\Support\Facades\DB;

class ProductionPlanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;

        $productionPlans = ProductionPlan::with('product')
            ->when($search, function ($query) use ($search) {
                $query->where('production_code', 'like', '%' . $search . '%')
                    ->orWhereHas('product', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('code', 'like', '%' . $search . '%');
                    });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('production_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalPlans = ProductionPlan::count();

        $planned = ProductionPlan::where('status', 'planned')->count();

        $inProgress = ProductionPlan::where('status', 'in_progress')->count();

        $completed = ProductionPlan::where('status', 'completed')->count();

        return view('production-plans.index', compact(
            'productionPlans',
            'search',
            'status',
            'totalPlans',
            'planned',
            'inProgress',
            'completed'
        ));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('production-plans.create', compact('products'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'production_code' => 'required|string|max:50|unique:production_plans,production_code',
        'target_quantity' => 'required|numeric|min:0.01',
        'production_date' => 'required|date',
        'status' => 'required|in:planned,in_progress,completed,cancelled',
    ], [
        'product_id.required' => 'Produk wajib dipilih.',
        'product_id.exists' => 'Produk tidak ditemukan.',
        'production_code.required' => 'Kode produksi wajib diisi.',
        'production_code.unique' => 'Kode produksi sudah digunakan.',
        'target_quantity.required' => 'Target produksi wajib diisi.',
        'target_quantity.min' => 'Target produksi minimal 0,01.',
        'production_date.required' => 'Tanggal produksi wajib diisi.',
        'status.required' => 'Status produksi wajib dipilih.',
    ]);

    DB::transaction(function () use ($validated) {

        $productionPlan = ProductionPlan::create($validated);

        $stages = [
            'adonan',
            'pencetakan',
            'penjemuran',
            'penggorengan',
            'pengemasan',
        ];

        foreach ($stages as $stage) {
            ProductionStage::create([
                'production_plan_id' => $productionPlan->id,
                'stage' => $stage,
                'status' => 'not_started',
            ]);
        }
    });

    return redirect()
        ->route('production-plans.index')
        ->with(
            'success',
            'Perencanaan produksi berhasil ditambahkan.'
        );
}

    public function show(ProductionPlan $productionPlan)
{
    $productionPlan->load([
        'product',
        'materialRequirements.rawMaterial',
        'productionStages',
    ]);

    /*
    |--------------------------------------------------------------------------
    | Untuk data produksi lama yang dibuat sebelum modul tahapan tersedia,
    | sistem akan membuat 5 tahapan secara otomatis.
    |--------------------------------------------------------------------------
    */

    if ($productionPlan->productionStages->count() === 0) {

        $stages = [
            'adonan',
            'pencetakan',
            'penjemuran',
            'penggorengan',
            'pengemasan',
        ];

        foreach ($stages as $stage) {
            ProductionStage::create([
                'production_plan_id' => $productionPlan->id,
                'stage' => $stage,
                'status' => 'not_started',
            ]);
        }

        $productionPlan->load('productionStages');
    }

    return view(
        'production-plans.show',
        compact('productionPlan')
    );
}

    public function update(
        Request $request,
        ProductionPlan $productionPlan
    ) {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'production_code' => 'required|string|max:50|unique:production_plans,production_code,' . $productionPlan->id,
            'target_quantity' => 'required|numeric|min:0.01',
            'production_date' => 'required|date',
            'status' => 'required|in:planned,in_progress,completed,cancelled',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'production_code.required' => 'Kode produksi wajib diisi.',
            'production_code.unique' => 'Kode produksi sudah digunakan.',
            'target_quantity.required' => 'Target produksi wajib diisi.',
            'target_quantity.min' => 'Target produksi minimal 0,01.',
            'production_date.required' => 'Tanggal produksi wajib diisi.',
            'status.required' => 'Status produksi wajib dipilih.',
        ]);

        $productionPlan->update($validated);

        return redirect()
            ->route('production-plans.index')
            ->with('success', 'Perencanaan produksi berhasil diperbarui.');
    }

    public function destroy(ProductionPlan $productionPlan)
    {
        $productionPlan->delete();

        return redirect()
            ->route('production-plans.index')
            ->with('success', 'Perencanaan produksi berhasil dihapus.');
    }
}