<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\ProductionStage;
use App\Models\MaterialRequirement;
use App\Models\RawMaterial;
use App\Models\StockTransaction;
use App\Models\ProductStockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        $monitoringCompleted = ProductionPlan::where('status', 'monitoring_completed')->count();
        $completed = ProductionPlan::where('status', 'completed')->count();

        return view('production-plans.index', compact(
            'productionPlans',
            'search',
            'status',
            'totalPlans',
            'planned',
            'inProgress',
            'monitoringCompleted',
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
            'status' => 'required|in:planned,in_progress',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'production_code.required' => 'Kode produksi wajib diisi.',
            'production_code.unique' => 'Kode produksi sudah digunakan.',
            'target_quantity.required' => 'Target produksi wajib diisi.',
            'target_quantity.min' => 'Target produksi minimal 0,01.',
            'production_date.required' => 'Tanggal produksi wajib diisi.',
            'status.required' => 'Status produksi wajib dipilih.',
            'status.in' => 'Status awal produksi harus direncanakan atau sedang berjalan.',
        ]);

        DB::transaction(function () use ($validated) {
            $validated['user_id'] = Auth::id();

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
            ->with('success', 'Perencanaan produksi berhasil ditambahkan.');
    }

    public function show(ProductionPlan $productionPlan)
    {
        $productionPlan->load([
            'product',
            'materialRequirements.rawMaterial',
            'productionStages',
        ]);

        /*
         * Membuat tahapan untuk data produksi lama
         * yang belum memiliki data tahapan.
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

    public function edit(ProductionPlan $productionPlan)
    {
        if (
            $productionPlan->isMaterialStockDeducted() ||
            $productionPlan->isProductStockAdded() ||
            $productionPlan->status === 'completed'
        ) {
            return redirect()
                ->route('production-plans.show', $productionPlan)
                ->with('error', 'Produksi yang sudah diselesaikan tidak dapat diedit.');
        }

        $products = Product::orderBy('name')->get();

        return view('production-plans.edit', compact(
            'productionPlan',
            'products'
        ));
    }

    public function update(Request $request, ProductionPlan $productionPlan)
    {
        if (
            $productionPlan->isMaterialStockDeducted() ||
            $productionPlan->isProductStockAdded() ||
            $productionPlan->status === 'completed'
        ) {
            return redirect()
                ->route('production-plans.show', $productionPlan)
                ->with('error', 'Produksi yang sudah diselesaikan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'production_code' => 'required|string|max:50|unique:production_plans,production_code,' . $productionPlan->id,
            'target_quantity' => 'required|numeric|min:0.01',
            'production_date' => 'required|date',
            'status' => 'required|in:planned,in_progress,cancelled',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'production_code.required' => 'Kode produksi wajib diisi.',
            'production_code.unique' => 'Kode produksi sudah digunakan.',
            'target_quantity.required' => 'Target produksi wajib diisi.',
            'target_quantity.min' => 'Target produksi minimal 0,01.',
            'production_date.required' => 'Tanggal produksi wajib diisi.',
            'status.required' => 'Status produksi wajib dipilih.',
            'status.in' => 'Status produksi tidak valid.',
        ]);

        $productionPlan->update($validated);

        return redirect()
            ->route('production-plans.index')
            ->with('success', 'Perencanaan produksi berhasil diperbarui.');
    }

    /**
     * Menyelesaikan produksi:
     * 1. Memastikan semua tahapan selesai.
     * 2. Memastikan kebutuhan bahan baku tersedia.
     * 3. Mengurangi stok bahan baku.
     * 4. Mencatat transaksi bahan baku keluar.
     * 5. Menambah stok produk jadi berdasarkan hasil aktual.
     * 6. Mencatat transaksi produk masuk.
     *
     * Semua proses dilakukan dalam satu database transaction.
     */
    public function complete(Request $request, ProductionPlan $productionPlan)
    {
        $validated = $request->validate([
            'result_quantity' => 'required|numeric|min:0.01',
        ], [
            'result_quantity.required' => 'Jumlah hasil produksi wajib diisi.',
            'result_quantity.numeric' => 'Jumlah hasil produksi harus berupa angka.',
            'result_quantity.min' => 'Jumlah hasil produksi minimal 0,01.',
        ]);

        DB::transaction(function () use ($productionPlan, $validated) {
            /*
             * Kunci rencana produksi agar tidak diproses
             * secara bersamaan oleh dua permintaan.
             */
            $plan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Penanda transaksi stok digunakan untuk mencegah
             * proses pengurangan atau penambahan stok berulang.
             */
            if (
                $plan->material_stock_deducted_at !== null ||
                $plan->product_stock_added_at !== null
            ) {
                throw ValidationException::withMessages([
                    'result_quantity' => 'Transaksi stok produksi ini sudah pernah diproses atau perlu diperiksa oleh administrator.',
                ]);
            }

            /*
             * Pastikan seluruh tahapan produksi sudah selesai.
             */
            $totalStages = ProductionStage::where(
                'production_plan_id',
                $plan->id
            )->count();

            $unfinishedStages = ProductionStage::where(
                'production_plan_id',
                $plan->id
            )
                ->where('status', '!=', 'completed')
                ->count();

            if ($totalStages === 0 || $unfinishedStages > 0) {
                throw ValidationException::withMessages([
                    'result_quantity' => 'Selesaikan seluruh tahapan produksi terlebih dahulu.',
                ]);
            }

            /*
             * Ambil kebutuhan bahan baku dan kunci datanya.
             */
            $requirements = MaterialRequirement::where(
                'production_plan_id',
                $plan->id
            )
                ->orderBy('raw_material_id')
                ->lockForUpdate()
                ->get();

            if ($requirements->isEmpty()) {
                throw ValidationException::withMessages([
                    'result_quantity' => 'Tambahkan kebutuhan bahan baku sebelum menyelesaikan produksi.',
                ]);
            }

            /*
             * Kurangi stok bahan baku dan buat transaksi keluar.
             */
            foreach ($requirements as $requirement) {
                $rawMaterial = RawMaterial::whereKey(
                    $requirement->raw_material_id
                )
                    ->lockForUpdate()
                    ->first();

                if (!$rawMaterial) {
                    throw ValidationException::withMessages([
                        'result_quantity' => 'Salah satu bahan baku tidak ditemukan.',
                    ]);
                }

                $requiredQuantity = (float) $requirement->required_quantity;
                $currentStock = (float) $rawMaterial->stock;

                if ($currentStock < $requiredQuantity) {
                    throw ValidationException::withMessages([
                        'result_quantity' =>
                            'Stok bahan baku "' . $rawMaterial->name .
                            '" tidak mencukupi. Stok tersedia: ' .
                            $currentStock . ', kebutuhan: ' . $requiredQuantity . '.',
                    ]);
                }

                $rawMaterial->stock = round(
                    $currentStock - $requiredQuantity,
                    2
                );

                $rawMaterial->save();

                StockTransaction::create([
                    'raw_material_id' => $rawMaterial->id,
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $requiredQuantity,
                    'description' => 'Pemakaian bahan baku produksi ' . $plan->production_code,
                    'transaction_date' => now()->toDateString(),
                ]);
            }

            /*
             * Tambahkan hasil produksi ke stok produk jadi.
             */
            $product = Product::whereKey($plan->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $resultQuantity = (float) $validated['result_quantity'];

            $product->stock = round(
                (float) $product->stock + $resultQuantity,
                2
            );

            $product->save();

            /*
             * Catat transaksi produk jadi masuk.
             */
            ProductStockTransaction::create([
                'product_id' => $product->id,
                'production_plan_id' => $plan->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $resultQuantity,
                'description' => 'Hasil produksi ' . $plan->production_code,
                'transaction_date' => now()->toDateString(),
            ]);

            /*
             * Tandai rencana produksi sebagai selesai
             * dan simpan waktu pemrosesan stok.
             */
            $plan->result_quantity = $resultQuantity;
            $plan->status = 'completed';
            $plan->material_stock_deducted_at = now();
            $plan->product_stock_added_at = now();
            $plan->save();
        });

        return redirect()
            ->route('production-plans.show', $productionPlan)
            ->with('success', 'Produksi berhasil diselesaikan. Stok bahan baku dan produk telah diperbarui.');
    }

    public function destroy(ProductionPlan $productionPlan)
    {
        if (
            $productionPlan->isMaterialStockDeducted() ||
            $productionPlan->isProductStockAdded() ||
            $productionPlan->status === 'completed'
        ) {
            return redirect()
                ->route('production-plans.index')
                ->with('error', 'Produksi yang sudah diselesaikan tidak dapat dihapus karena memiliki riwayat perubahan stok.');
        }

        $productionPlan->delete();

        return redirect()
            ->route('production-plans.index')
            ->with('success', 'Perencanaan produksi berhasil dihapus.');
    }
}