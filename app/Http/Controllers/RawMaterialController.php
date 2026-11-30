<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\RawMaterialBatch;
use App\Models\StockTransaction;
use App\Models\MaterialPurchaseRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RawMaterialController extends Controller
{
    /**
     * Menampilkan daftar bahan baku dan riwayat transaksi stok untuk Admin.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'history_search' => ['nullable', 'string', 'max:255'],
            'history_type' => ['nullable', 'in:in,out'],
        ]);

        $search = trim($validated['search'] ?? '');
        $historySearch = trim($validated['history_search'] ?? '');
        $historyType = $validated['history_type'] ?? '';

        $rawMaterials = RawMaterial::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhere('unit', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'materials_page')
            ->withQueryString();

        $totalMaterials = RawMaterial::count();

        $lowStock = RawMaterial::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $stockByUnit = RawMaterial::query()
            ->selectRaw('unit, SUM(stock) as total_stock')
            ->groupBy('unit')
            ->orderBy('unit')
            ->get();

        /*
         * Riwayat transaksi stok bahan baku.
         * Data ini ditampilkan langsung di halaman Persediaan Bahan Baku.
         */
        $transactions = StockTransaction::with([
            'rawMaterial',
            'user',
        ])
            ->when($historySearch !== '', function ($query) use ($historySearch) {
                $query->where(function ($q) use ($historySearch) {
                    $q->where('transaction_code', 'like', '%' . $historySearch . '%')
                        ->orWhere('description', 'like', '%' . $historySearch . '%')
                        ->orWhereHas('rawMaterial', function ($materialQuery) use ($historySearch) {
                            $materialQuery
                                ->where('code', 'like', '%' . $historySearch . '%')
                                ->orWhere('name', 'like', '%' . $historySearch . '%');
                        })
                        ->orWhereHas('user', function ($userQuery) use ($historySearch) {
                            $userQuery->where('name', 'like', '%' . $historySearch . '%');
                        });
                });
            })
            ->when($historyType !== '', function ($query) use ($historyType) {
                $query->where('type', $historyType);
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'transactions_page')
            ->withQueryString();

        $totalTransactions = StockTransaction::count();

        $totalStockIn = StockTransaction::where('type', 'in')
            ->sum('quantity');

        $totalStockOut = StockTransaction::where('type', 'out')
            ->sum('quantity');

        return view('raw-materials.index', compact(
            'rawMaterials',
            'totalMaterials',
            'lowStock',
            'stockByUnit',
            'search',
            'transactions',
            'historySearch',
            'historyType',
            'totalTransactions',
            'totalStockIn',
            'totalStockOut'
        ));
    }

    /**
     * Menampilkan daftar bahan baku untuk Owner.
     */
    public function ownerIndex(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        $rawMaterials = RawMaterial::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhere('unit', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalMaterials = RawMaterial::count();

        $lowStock = RawMaterial::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        $stockByUnit = RawMaterial::query()
            ->selectRaw('unit, SUM(stock) as total_stock')
            ->groupBy('unit')
            ->orderBy('unit')
            ->get();

        return view('owner.raw-materials.index', compact(
            'rawMaterials',
            'totalMaterials',
            'lowStock',
            'stockByUnit',
            'search'
        ));
    }

    /**
     * Form tambah master bahan baku khusus Owner.
     */
    public function create()
    {
        $this->authorizeOwner();

        return view('owner.raw-materials.create');
    }

    /**
     * Membuat bahan baku dan batch stok awal.
     */
    public function store(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'minimum_stock' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.decimal' => 'Stok maksimal menggunakan dua angka desimal.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
            'minimum_stock.decimal' =>
                'Stok minimum maksimal menggunakan dua angka desimal.',
        ]);

        $rawMaterial = DB::transaction(function () use ($validated) {
            $number = 1;

            do {
                $code = 'BB-' . str_pad(
                    $number,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $number++;
            } while (RawMaterial::where('code', $code)->exists());

            $rawMaterial = RawMaterial::create([
                'code' => $code,
                'name' => $validated['name'],
                'unit' => $validated['unit'],
                'stock' => $validated['stock'],
                'minimum_stock' => $validated['minimum_stock'],
            ]);

            $initialStock = round(
                (float) $validated['stock'],
                2
            );

            if ($initialStock > 0) {
                RawMaterialBatch::create([
                    'raw_material_id' => $rawMaterial->id,
                    'batch_code' => 'OPEN-' . $rawMaterial->code,
                    'source' => 'opening_stock',
                    'received_date' => now()->toDateString(),
                    'initial_quantity' => $initialStock,
                    'remaining_quantity' => $initialStock,
                    'notes' => 'Stok awal saat bahan baku didaftarkan.',
                ]);
            }

            return $rawMaterial;
        });

        $this->notifyAdmins(
            'Master Bahan Baku Baru',
            'Owner menambahkan bahan baku '
                . $rawMaterial->name
                . ' dengan kode '
                . $rawMaterial->code
                . '.',
            route(
                'owner.raw-materials.show',
                $rawMaterial->id,
                false
            )
        );

        return redirect()
            ->route('owner.raw-materials.index')
            ->with(
                'success',
                'Bahan baku berhasil ditambahkan dengan kode '
                . $rawMaterial->code
                . '. Batch stok awal juga berhasil dibuat.'
            );
    }

    /**
     * Mengambil data petugas pembelian berdasarkan kelompok stok.
     */
    private function getPurchaseRequestsByCode($batches)
    {
        $purchaseRequestCodes = $batches
            ->where('source', 'purchase')
            ->map(function ($batch) {
                return preg_replace('/-\d+$/', '', $batch->batch_code);
            })
            ->unique()
            ->values();

        return MaterialPurchaseRequest::query()
            ->whereIn('request_code', $purchaseRequestCodes)
            ->get([
                'request_code',
                'contact_name',
                'material_purchase_contact_id',
            ])
            ->keyBy('request_code');
    }

    /**
     * Detail bahan baku untuk Admin.
     */
    public function show(RawMaterial $rawMaterial)
    {
        $rawMaterial->load([
            'stockTransactions' => function ($query) {
                $query
                    ->orderByDesc('transaction_date')
                    ->orderByDesc('id');
            },

            'batches' => function ($query) {
                $query
                    ->orderBy('received_date')
                    ->orderBy('id');
            },

            'batches.damages' => function ($query) {
                $query
                    ->orderByDesc('damage_date')
                    ->orderByDesc('id');
            },

            'batches.damages.user',
        ]);

        $purchaseRequestsByCode = $this->getPurchaseRequestsByCode(
            $rawMaterial->batches
        );

        return view('raw-materials.show', compact(
            'rawMaterial',
            'purchaseRequestsByCode'
        ));
    }

    /**
     * Detail bahan baku untuk Owner.
     */
    public function ownerShow(RawMaterial $rawMaterial)
    {
        $rawMaterial->load([
            'stockTransactions' => function ($query) {
                $query
                    ->orderByDesc('transaction_date')
                    ->orderByDesc('id');
            },

            'batches' => function ($query) {
                $query
                    ->orderBy('received_date')
                    ->orderBy('id');
            },

            'batches.damages' => function ($query) {
                $query
                    ->orderByDesc('damage_date')
                    ->orderByDesc('id');
            },

            'batches.damages.user',
        ]);

        $purchaseRequestsByCode = $this->getPurchaseRequestsByCode(
            $rawMaterial->batches
        );

        return view('owner.raw-materials.show', compact(
            'rawMaterial',
            'purchaseRequestsByCode'
        ));
    }

    /**
     * Form edit master bahan baku khusus Owner.
     */
    public function edit(RawMaterial $rawMaterial)
    {
        $this->authorizeOwner();

        return view('owner.raw-materials.edit', compact('rawMaterial'));
    }

    /**
     * Memperbarui data bahan baku.
     */
    public function update(
        Request $request,
        RawMaterial $rawMaterial
    ) {
        $this->authorizeOwner();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'minimum_stock' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.decimal' => 'Stok maksimal menggunakan dua angka desimal.',
            'minimum_stock.required' => 'Stok minimum wajib diisi.',
            'minimum_stock.decimal' =>
                'Stok minimum maksimal menggunakan dua angka desimal.',
        ]);

        $oldData = [
            'name' => $rawMaterial->name,
            'unit' => $rawMaterial->unit,
            'stock' => (float) $rawMaterial->stock,
            'minimum_stock' => (float) $rawMaterial->minimum_stock,
        ];

        $result = DB::transaction(function () use (
            $rawMaterial,
            $validated
        ) {
            $material = RawMaterial::query()
                ->lockForUpdate()
                ->findOrFail($rawMaterial->id);

            $hasTransactions = $material->stockTransactions()->exists();
            $hasBatches = $material->batches()->exists();

            $stockChanged = (float) $validated['stock']
                !== (float) $material->stock;

            $unitChanged = $validated['unit'] !== $material->unit;

            if (
                ($hasTransactions || $hasBatches) &&
                $unitChanged
            ) {
                return 'unit_locked';
            }

            if (
                ($hasTransactions || $hasBatches) &&
                $stockChanged
            ) {
                return 'stock_locked';
            }

            $material->update([
                'name' => $validated['name'],
                'unit' => $validated['unit'],
                'stock' => $validated['stock'],
                'minimum_stock' => $validated['minimum_stock'],
            ]);

            $newStock = round(
                (float) $validated['stock'],
                2
            );

            if (!$hasBatches && !$hasTransactions && $newStock > 0) {
                RawMaterialBatch::create([
                    'raw_material_id' => $material->id,
                    'batch_code' => 'OPEN-' . $material->code,
                    'source' => 'opening_stock',
                    'received_date' => now()->toDateString(),
                    'initial_quantity' => $newStock,
                    'remaining_quantity' => $newStock,
                    'notes' => 'Stok awal saat data bahan baku diperbarui.',
                ]);
            }

            return 'success';
        });

        if ($result === 'unit_locked') {
            return back()
                ->withInput()
                ->withErrors([
                    'unit' => 'Satuan tidak dapat diubah karena bahan baku sudah memiliki batch atau riwayat transaksi.',
                ]);
        }

        if ($result === 'stock_locked') {
            return back()
                ->withInput()
                ->withErrors([
                    'stock' => 'Stok tidak dapat diubah melalui menu edit karena sudah memiliki batch atau riwayat transaksi. Gunakan proses penerimaan atau pencatatan stok yang sesuai.',
                ]);
        }

        $rawMaterial->refresh();

        $hasChanged =
            $oldData['name'] !== $rawMaterial->name ||
            $oldData['unit'] !== $rawMaterial->unit ||
            $oldData['stock'] !== (float) $rawMaterial->stock ||
            $oldData['minimum_stock'] !== (float) $rawMaterial->minimum_stock;

        if ($hasChanged) {
            $this->notifyAdmins(
                'Master Bahan Baku Diperbarui',
                'Owner memperbarui data bahan baku '
                    . $rawMaterial->name
                    . ' dengan kode '
                    . $rawMaterial->code
                    . '.',
                route(
                    'owner.raw-materials.show',
                    $rawMaterial->id,
                    false
                )
            );
        }

        return redirect()
            ->route('owner.raw-materials.index')
            ->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    /**
     * Menghapus bahan baku jika stok sudah habis.
     * Riwayat transaksi, batch, dan produksi tetap dipertahankan.
     */
    public function destroy(RawMaterial $rawMaterial)
    {
        $this->authorizeOwner();

        $result = DB::transaction(function () use ($rawMaterial) {
            $material = RawMaterial::query()
                ->lockForUpdate()
                ->findOrFail($rawMaterial->id);

            // Bahan baku hanya boleh dihapus jika stok sudah 0.
            if ((float) $material->stock > 0) {
                return [
                    'success' => false,
                    'message' => 'Bahan baku tidak dapat dihapus karena stok masih tersedia.',
                ];
            }

            $materialName = $material->name;
            $materialCode = $material->code;

            // Soft Delete: data utama tetap tersimpan di database.
            // Riwayat transaksi, batch, dan produksi tidak ikut dihapus.
            $material->delete();

            return [
                'success' => true,
                'name' => $materialName,
                'code' => $materialCode,
                'message' => 'Bahan baku berhasil dihapus. Riwayat transaksi tetap tersimpan.',
            ];
        });

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        $this->notifyAdmins(
            'Master Bahan Baku Dihapus',
            'Owner menghapus bahan baku '
                . $result['name']
                . ' dengan kode '
                . $result['code']
                . '. Riwayat transaksi tetap tersimpan.',
            route('owner.raw-materials.index', [], false)
        );

        return redirect()
            ->route('owner.raw-materials.index')
            ->with('success', $result['message']);
    }

    /**
     * Memastikan operasi master bahan baku hanya dilakukan oleh Owner.
     */
    private function authorizeOwner(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isOwner(),
            403,
            'Hanya Owner yang dapat mengelola master bahan baku.'
        );
    }

    /**
     * Mengirim notifikasi perubahan master bahan baku kepada seluruh Admin.
     */
    private function notifyAdmins(
        string $title,
        string $message,
        string $url
    ): void {
        $admins = User::query()
            ->where('is_admin', true)
            ->get();

        foreach ($admins as $admin) {
            $admin->notifications()->create([
                'type' => 'raw_material_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'raw_materials',
                    'url' => $url,
                ],
            ]);
        }
    }
}
