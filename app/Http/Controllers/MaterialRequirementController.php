<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequirement;
use App\Models\ProductionPlan;
use App\Models\RawMaterial;
use App\Models\RawMaterialBatch;
use App\Models\RawMaterialBatchAllocation;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MaterialRequirementController extends Controller
{
    /**
     * Kebutuhan bahan hanya dapat dicatat sebelum pengeluaran stok.
     */
    private function canManageRequirements(ProductionPlan $productionPlan): bool
    {
        return in_array($productionPlan->status, [
            'planned',
            'in_progress',
        ], true)
            && $productionPlan->material_stock_deducted_at === null
            && $productionPlan->product_stock_added_at === null;
    }

    /**
     * Mengirim notifikasi aktivitas produksi kepada Owner.
     */
    private function notifyOwners(
        string $title,
        string $message,
        int $productionPlanId
    ): void {
        $owners = User::where('is_admin', false)->get();

        $url = route(
            'owner.production.show',
            $productionPlanId,
            false
        );

        foreach ($owners as $owner) {
            $owner->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'material_requirement_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'material_requirements',
                    'url' => $url,
                ],
            ]);
        }
    }

    /**
     * Menampilkan form pencatatan bahan baku yang dibawa petugas.
     */
    public function create(ProductionPlan $productionPlan)
    {
        if (!$this->canManageRequirements($productionPlan)) {
            return redirect()
                ->route('production-plans.show', $productionPlan)
                ->with(
                    'error',
                    'Bahan baku sudah dikeluarkan atau produksi sudah diproses. Pencatatan bahan tambahan tidak dapat dilakukan.'
                );
        }

        $productionPlan->load([
            'product',
            'materialRequirements',
        ]);

        $rawMaterials = RawMaterial::orderBy('name')->get();

        return view(
            'material-requirements.create',
            compact('productionPlan', 'rawMaterials')
        );
    }

    /**
     * Menyimpan bahan yang dibawa petugas sekaligus mengeluarkan stok.
     *
     * Pengeluaran dilakukan menggunakan FIFO.
     * Setiap pengeluaran menghasilkan transaksi stok keluar
     * dan alokasi batch yang dapat ditelusuri.
     */
    public function store(Request $request, ProductionPlan $productionPlan)
    {
        if (!$this->canManageRequirements($productionPlan)) {
            return redirect()
                ->route('production-plans.show', $productionPlan)
                ->with(
                    'error',
                    'Bahan baku produksi sudah diproses. Pengeluaran bahan tidak dapat dilakukan kembali.'
                );
        }

        $submittedMaterials = $request->input('materials', []);

        if (!is_array($submittedMaterials)) {
            throw ValidationException::withMessages([
                'materials' => 'Format data bahan baku tidak valid.',
            ]);
        }

        $materials = collect($submittedMaterials)
            ->filter(function ($item) {
                return is_array($item)
                    && isset($item['required_quantity'])
                    && trim((string) $item['required_quantity']) !== '';
            })
            ->values()
            ->all();

        if (empty($materials)) {
            throw ValidationException::withMessages([
                'materials' => 'Silakan isi minimal satu bahan baku yang dibawa petugas.',
            ]);
        }

        $validated = Validator::make(
            ['materials' => $materials],
            [
                'materials' => [
                    'required',
                    'array',
                    'min:1',
                ],
                'materials.*.raw_material_id' => [
                    'required',
                    'integer',
                    'exists:raw_materials,id',
                ],
                'materials.*.required_quantity' => [
                    'required',
                    'numeric',
                    'gt:0',
                    'decimal:0,2',
                    'max:9999999999.99',
                ],
            ],
            [
                'materials.required' => 'Data bahan baku wajib diisi.',
                'materials.min' => 'Minimal satu bahan baku harus ditambahkan.',
                'materials.*.raw_material_id.required' => 'Bahan baku wajib dipilih.',
                'materials.*.raw_material_id.exists' => 'Bahan baku tidak ditemukan.',
                'materials.*.required_quantity.required' => 'Jumlah bahan yang dibawa wajib diisi.',
                'materials.*.required_quantity.numeric' => 'Jumlah bahan harus berupa angka.',
                'materials.*.required_quantity.gt' => 'Jumlah bahan harus lebih dari 0.',
                'materials.*.required_quantity.decimal' => 'Jumlah bahan maksimal menggunakan dua angka desimal.',
                'materials.*.required_quantity.max' => 'Jumlah bahan terlalu besar.',
            ]
        )->validate();

        $materialIds = collect($validated['materials'])
            ->pluck('raw_material_id');

        if ($materialIds->count() !== $materialIds->unique()->count()) {
            throw ValidationException::withMessages([
                'materials' => 'Bahan baku yang sama tidak boleh dimasukkan lebih dari satu kali.',
            ]);
        }

        $result = DB::transaction(function () use (
            $validated,
            $productionPlan,
            $materialIds
        ) {
            /*
             * Kunci data produksi agar tidak terjadi pengeluaran ganda.
             */
            $lockedPlan = ProductionPlan::query()
                ->lockForUpdate()
                ->findOrFail($productionPlan->id);

            if (!$this->canManageRequirements($lockedPlan)) {
                throw ValidationException::withMessages([
                    'materials' => 'Bahan baku produksi sudah diproses atau sudah pernah dikeluarkan.',
                ]);
            }

            /*
             * Pastikan belum ada kebutuhan bahan yang tersimpan.
             */
            $existingRequirements = MaterialRequirement::query()
                ->where('production_plan_id', $lockedPlan->id)
                ->exists();

            if ($existingRequirements) {
                throw ValidationException::withMessages([
                    'materials' => 'Daftar bahan baku produksi sudah pernah dicatat. Pengeluaran ulang tidak diperbolehkan.',
                ]);
            }

            /*
             * Kunci seluruh bahan baku berdasarkan urutan ID
             * untuk mengurangi kemungkinan deadlock.
             */
            $rawMaterials = RawMaterial::query()
                ->whereIn('id', $materialIds->all())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            /*
             * Ambil batch FIFO untuk semua bahan yang diperlukan.
             */
            $batchesByMaterial = RawMaterialBatch::query()
                ->whereIn('raw_material_id', $materialIds->all())
                ->orderBy('raw_material_id')
                ->orderByRaw(
                    'CASE WHEN received_date IS NULL THEN 0 ELSE 1 END'
                )
                ->orderBy('received_date')
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->groupBy('raw_material_id');

            /*
             * Validasi seluruh stok terlebih dahulu.
             * Jika satu bahan tidak mencukupi, seluruh transaksi batal.
             */
            $preparedMaterials = [];

            foreach ($validated['materials'] as $materialData) {
                $rawMaterialId = (int) $materialData['raw_material_id'];

                $rawMaterial = $rawMaterials->get($rawMaterialId);

                if (!$rawMaterial) {
                    throw ValidationException::withMessages([
                        'materials' => 'Salah satu bahan baku tidak ditemukan.',
                    ]);
                }

                if (empty($rawMaterial->unit)) {
                    throw ValidationException::withMessages([
                        'materials' => 'Satuan bahan baku ' .
                            $rawMaterial->name .
                            ' belum ditentukan.',
                    ]);
                }

                $quantity = round(
                    (float) $materialData['required_quantity'],
                    2
                );

                $mainStock = round(
                    (float) $rawMaterial->stock,
                    2
                );

                $batches = $batchesByMaterial->get(
                    $rawMaterialId,
                    collect()
                );

                $batchStock = round(
                    (float) $batches->sum('remaining_quantity'),
                    2
                );

                if ($mainStock < $quantity) {
                    throw ValidationException::withMessages([
                        'materials' =>
                            'Stok bahan baku ' . $rawMaterial->name .
                            ' tidak mencukupi. Stok tersedia: ' .
                            number_format($mainStock, 2, ',', '.') .
                            ' ' . $rawMaterial->unit .
                            ', jumlah yang dibawa: ' .
                            number_format($quantity, 2, ',', '.') .
                            ' ' . $rawMaterial->unit . '.',
                    ]);
                }

                if ($batchStock < $quantity) {
                    throw ValidationException::withMessages([
                        'materials' =>
                            'Stok batch FIFO ' . $rawMaterial->name .
                            ' tidak mencukupi. Stok batch tersedia: ' .
                            number_format($batchStock, 2, ',', '.') .
                            ' ' . $rawMaterial->unit .
                            '. Periksa kesesuaian stok utama dan stok batch.',
                    ]);
                }

                $preparedMaterials[] = [
                    'raw_material' => $rawMaterial,
                    'quantity' => $quantity,
                    'available_stock' => $mainStock,
                    'batches' => $batches,
                ];
            }

            /*
             * Setelah seluruh validasi berhasil,
             * lakukan pengeluaran stok FIFO.
             */
            $addedMaterials = [];

            foreach ($preparedMaterials as $prepared) {
                $rawMaterial = $prepared['raw_material'];
                $quantity = $prepared['quantity'];
                $remainingToUse = $quantity;

                $batchUsages = [];

                foreach ($prepared['batches'] as $batch) {
                    if ($remainingToUse <= 0) {
                        break;
                    }

                    $batchStock = round(
                        (float) $batch->remaining_quantity,
                        2
                    );

                    if ($batchStock <= 0) {
                        continue;
                    }

                    $usedQuantity = round(
                        min($batchStock, $remainingToUse),
                        2
                    );

                    if ($usedQuantity <= 0) {
                        continue;
                    }

                    $batch->remaining_quantity = round(
                        $batchStock - $usedQuantity,
                        2
                    );

                    $batch->save();

                    $batchUsages[] = [
                        'batch_id' => $batch->id,
                        'quantity' => $usedQuantity,
                    ];

                    $remainingToUse = round(
                        $remainingToUse - $usedQuantity,
                        2
                    );
                }

                if ($remainingToUse > 0) {
                    throw ValidationException::withMessages([
                        'materials' =>
                            'Pengeluaran FIFO bahan baku ' .
                            $rawMaterial->name .
                            ' tidak dapat dipenuhi. Seluruh perubahan stok dibatalkan.',
                    ]);
                }

                /*
                 * Kurangi stok utama bahan baku.
                 */
                $rawMaterial->stock = round(
                    (float) $rawMaterial->stock - $quantity,
                    2
                );

                $rawMaterial->save();

                /*
                 * Catat transaksi stok keluar.
                 */
                $stockTransaction = StockTransaction::create([
                    'raw_material_id' => $rawMaterial->id,
                    'production_plan_id' => $lockedPlan->id,
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $quantity,
                    'description' =>
                        'Pengeluaran bahan baku untuk produksi ' .
                        $lockedPlan->production_code .
                        ' (FIFO)',
                    'transaction_date' => now()->toDateString(),
                ]);

                /*
                 * Catat alokasi setiap batch yang digunakan.
                 */
                foreach ($batchUsages as $batchUsage) {
                    RawMaterialBatchAllocation::create([
                        'stock_transaction_id' => $stockTransaction->id,
                        'raw_material_batch_id' => $batchUsage['batch_id'],
                        'quantity' => $batchUsage['quantity'],
                    ]);
                }

                /*
                 * Simpan kebutuhan sekaligus catatan bahan yang dibawa.
                 * available_stock menyimpan stok sebelum pengeluaran.
                 */
                MaterialRequirement::create([
                    'production_plan_id' => $lockedPlan->id,
                    'raw_material_id' => $rawMaterial->id,
                    'required_quantity' => $quantity,
                    'unit' => $rawMaterial->unit,
                    'available_stock' => $prepared['available_stock'],
                    'shortage' => 0,
                    'status' => 'available',
                ]);

                $addedMaterials[] = [
                    'name' => $rawMaterial->name,
                    'quantity' => $quantity,
                    'unit' => $rawMaterial->unit,
                ];
            }

            /*
             * Tandai bahwa bahan baku sudah dikeluarkan.
             * Penanda ini mencegah pengeluaran kedua kali.
             */
            $lockedPlan->status = 'in_progress';
            $lockedPlan->material_stock_deducted_at = now();
            $lockedPlan->save();

            return [
                'production_plan_id' => $lockedPlan->id,
                'production_code' => $lockedPlan->production_code,
                'product_name' => $lockedPlan->product?->name
                    ?? $lockedPlan->planned_product_name
                    ?? 'Produk',
                'materials' => $addedMaterials,
            ];
        });

        $materialDescriptions = collect($result['materials'])
            ->map(function ($material) {
                return $material['name'] . ' ' .
                    number_format($material['quantity'], 2, ',', '.') .
                    ' ' . $material['unit'];
            })
            ->implode(', ');

        $this->notifyOwners(
            'Bahan Baku Produksi Dikeluarkan',
            'Bahan baku untuk produksi ' .
                $result['production_code'] .
                ' (' . $result['product_name'] .
                ') sudah dikeluarkan dari persediaan menggunakan FIFO: ' .
                $materialDescriptions . '.',
            $result['production_plan_id']
        );

        return redirect()
            ->route('production-plans.show', $productionPlan)
            ->with(
                'success',
                'Bahan baku berhasil dicatat dan langsung dikeluarkan dari persediaan menggunakan FIFO. Riwayat transaksi dan alokasi batch berhasil disimpan.'
            );
    }

    /**
     * Menampilkan form edit kebutuhan bahan baku.
     *
     * Setelah stok dikeluarkan, data tidak boleh diedit.
     */
    public function edit(MaterialRequirement $materialRequirement)
    {
        $productionPlan = ProductionPlan::findOrFail(
            $materialRequirement->production_plan_id
        );

        if (!$this->canManageRequirements($productionPlan)) {
            return redirect()
                ->route('production-plans.show', $productionPlan)
                ->with(
                    'error',
                    'Bahan baku sudah dikeluarkan dari persediaan sehingga jumlahnya tidak dapat diedit.'
                );
        }

        $materialRequirement->load('rawMaterial');

        if (!$materialRequirement->rawMaterial) {
            return redirect()
                ->route('production-plans.show', $productionPlan)
                ->with(
                    'error',
                    'Data bahan baku tidak ditemukan.'
                );
        }

        return view(
            'material-requirements.edit',
            compact('productionPlan', 'materialRequirement')
        );
    }

    /**
     * Memperbarui kebutuhan bahan baku sebelum stok dikeluarkan.
     */
    public function update(
        Request $request,
        MaterialRequirement $materialRequirement
    ) {
        $validated = $request->validate(
            [
                'required_quantity' => [
                    'required',
                    'numeric',
                    'gt:0',
                    'decimal:0,2',
                    'max:9999999999.99',
                ],
            ],
            [
                'required_quantity.required' => 'Jumlah kebutuhan wajib diisi.',
                'required_quantity.numeric' => 'Jumlah kebutuhan harus berupa angka.',
                'required_quantity.gt' => 'Jumlah kebutuhan harus lebih dari 0.',
                'required_quantity.decimal' => 'Jumlah kebutuhan maksimal menggunakan dua angka desimal.',
                'required_quantity.max' => 'Jumlah kebutuhan terlalu besar.',
            ]
        );

        $productionPlanId = $materialRequirement->production_plan_id;

        $result = DB::transaction(function () use (
            $materialRequirement,
            $productionPlanId,
            $validated
        ) {
            $productionPlan = ProductionPlan::query()
                ->lockForUpdate()
                ->findOrFail($productionPlanId);

            if (!$this->canManageRequirements($productionPlan)) {
                throw ValidationException::withMessages([
                    'required_quantity' =>
                        'Bahan baku sudah dikeluarkan dari persediaan sehingga jumlahnya tidak dapat diedit.',
                ]);
            }

            $requirement = MaterialRequirement::query()
                ->whereKey($materialRequirement->id)
                ->where('production_plan_id', $productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $rawMaterial = RawMaterial::query()
                ->lockForUpdate()
                ->find($requirement->raw_material_id);

            if (!$rawMaterial) {
                throw ValidationException::withMessages([
                    'required_quantity' => 'Data bahan baku tidak ditemukan.',
                ]);
            }

            $oldQuantity = (float) $requirement->required_quantity;
            $newQuantity = (float) $validated['required_quantity'];
            $availableStock = (float) $rawMaterial->stock;

            $requirement->update([
                'required_quantity' => $newQuantity,
                'unit' => $rawMaterial->unit,
                'available_stock' => $availableStock,
                'shortage' => max(
                    0,
                    round($newQuantity - $availableStock, 2)
                ),
                'status' => $availableStock >= $newQuantity
                    ? 'available'
                    : 'shortage',
            ]);

            return [
                'production_plan_id' => $productionPlan->id,
                'production_code' => $productionPlan->production_code,
                'product_name' => $productionPlan->product?->name
                    ?? $productionPlan->planned_product_name
                    ?? 'Produk',
                'material_name' => $rawMaterial->name,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'unit' => $rawMaterial->unit,
            ];
        });

        $this->notifyOwners(
            'Kebutuhan Bahan Baku Diperbarui',
            'Kebutuhan ' . $result['material_name'] .
                ' pada produksi ' . $result['production_code'] .
                ' (' . $result['product_name'] . ') diubah dari ' .
                number_format($result['old_quantity'], 2, ',', '.') .
                ' menjadi ' .
                number_format($result['new_quantity'], 2, ',', '.') .
                ' ' . $result['unit'] . '.',
            $result['production_plan_id']
        );

        return redirect()
            ->route('production-plans.show', $productionPlanId)
            ->with(
                'success',
                'Data kebutuhan bahan baku berhasil diperbarui.'
            );
    }

    /**
     * Menghapus kebutuhan bahan baku sebelum stok dikeluarkan.
     */
    public function destroy(MaterialRequirement $materialRequirement)
    {
        $productionPlanId = $materialRequirement->production_plan_id;

        $result = DB::transaction(function () use (
            $materialRequirement,
            $productionPlanId
        ) {
            $productionPlan = ProductionPlan::query()
                ->lockForUpdate()
                ->findOrFail($productionPlanId);

            if (!$this->canManageRequirements($productionPlan)) {
                throw ValidationException::withMessages([
                    'materials' =>
                        'Bahan baku sudah dikeluarkan dari persediaan sehingga catatannya tidak dapat dihapus.',
                ]);
            }

            $requirement = MaterialRequirement::query()
                ->whereKey($materialRequirement->id)
                ->where('production_plan_id', $productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $materialName = $requirement->rawMaterial?->name
                ?? 'Bahan baku';

            $requirement->delete();

            $remainingRequirements = MaterialRequirement::query()
                ->where('production_plan_id', $productionPlan->id)
                ->exists();

            if (
                !$remainingRequirements &&
                $productionPlan->status === 'in_progress'
            ) {
                $productionPlan->status = 'planned';
                $productionPlan->save();
            }

            return [
                'production_plan_id' => $productionPlan->id,
                'production_code' => $productionPlan->production_code,
                'product_name' => $productionPlan->product?->name
                    ?? $productionPlan->planned_product_name
                    ?? 'Produk',
                'material_name' => $materialName,
            ];
        });

        $this->notifyOwners(
            'Kebutuhan Bahan Baku Dihapus',
            'Kebutuhan bahan baku ' . $result['material_name'] .
                ' pada produksi ' . $result['production_code'] .
                ' (' . $result['product_name'] . ') telah dihapus.',
            $result['production_plan_id']
        );

        return redirect()
            ->route('production-plans.show', $productionPlanId)
            ->with(
                'success',
                'Data kebutuhan bahan baku berhasil dihapus.'
            );
    }
}
