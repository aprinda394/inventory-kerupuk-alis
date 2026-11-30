<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\RawMaterialBatch;
use App\Models\RawMaterialBatchAllocation;
use App\Models\RawMaterialBatchDamage;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi stok.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'in:in,out'],
        ]);

        $search = trim($validated['search'] ?? '');
        $type = $validated['type'] ?? '';

        $transactions = StockTransaction::with([
            'rawMaterial',
            'user',
            'batchAllocations.batch',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('transaction_code', 'like', "%{$search}%")
                        ->orWhereHas('rawMaterial', function ($materialQuery) use ($search) {
                            $materialQuery
                                ->where('code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        })
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($type !== '', function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $movementByUnit = StockTransaction::query()
            ->join(
                'raw_materials',
                'stock_transactions.raw_material_id',
                '=',
                'raw_materials.id'
            )
            ->selectRaw(
                'raw_materials.unit as unit,
                stock_transactions.type as type,
                SUM(stock_transactions.quantity) as total_quantity'
            )
            ->groupBy(
                'raw_materials.unit',
                'stock_transactions.type'
            )
            ->orderBy('raw_materials.unit')
            ->get();

        $totalTransactions = StockTransaction::count();

        return view('stock-transactions.index', compact(
            'transactions',
            'search',
            'type',
            'movementByUnit',
            'totalTransactions'
        ));
    }

    /**
     * Menampilkan form tambah transaksi.
     */
    public function create()
    {
        $rawMaterials = RawMaterial::orderBy('name')->get();

        return view('stock-transactions.create', compact(
            'rawMaterials'
        ));
    }

    /**
     * Menyimpan transaksi stok.
     *
     * Stok masuk akan membuat batch baru.
     * Stok keluar akan menggunakan FIFO dan mencatat alokasi batch.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'raw_material_id' => [
                'required',
                'integer',
                'exists:raw_materials,id',
            ],
            'type' => [
                'required',
                'in:in,out',
            ],
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'transaction_date' => [
                'required',
                'date',
            ],
        ], [
            'raw_material_id.required' => 'Bahan baku wajib dipilih.',
            'raw_material_id.exists' => 'Bahan baku tidak ditemukan.',
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'type.in' => 'Jenis transaksi tidak valid.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.numeric' => 'Jumlah harus berupa angka.',
            'quantity.gt' => 'Jumlah transaksi harus lebih dari 0.',
            'quantity.decimal' => 'Jumlah maksimal menggunakan 2 angka di belakang koma.',
            'description.max' => 'Keterangan maksimal 1000 karakter.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Tanggal transaksi tidak valid.',
        ]);

        try {
            $transactionData = DB::transaction(function () use ($validated) {
                $rawMaterial = RawMaterial::query()
                    ->lockForUpdate()
                    ->findOrFail($validated['raw_material_id']);

                $quantity = round((float) $validated['quantity'], 2);
                $currentStock = round((float) $rawMaterial->stock, 2);

                if ($currentStock < 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok bahan baku tidak valid. Periksa data persediaan.',
                    ]);
                }

                // Ambil batch yang masih memiliki stok.
                // Urutan ID digunakan sebagai urutan FIFO penerimaan.
                $batches = RawMaterialBatch::query()
                    ->where('raw_material_id', $rawMaterial->id)
                    ->where('remaining_quantity', '>', 0)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $availableBatchStock = round(
                    (float) $batches->sum('remaining_quantity'),
                    2
                );

                // Pastikan stok total dan stok batch konsisten
                // sebelum transaksi baru dilakukan.
                if (abs($currentStock - $availableBatchStock) > 0.01) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            'Transaksi tidak dapat dilakukan karena stok total dan stok batch belum sesuai. '
                            . 'Stok total: '
                            . number_format($currentStock, 2, ',', '.')
                            . ' '
                            . $rawMaterial->unit
                            . ', stok batch: '
                            . number_format($availableBatchStock, 2, ',', '.')
                            . ' '
                            . $rawMaterial->unit
                            . '. Periksa persediaan terlebih dahulu.',
                    ]);
                }

                if (
                    $validated['type'] === 'out' &&
                    $availableBatchStock < $quantity
                ) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            'Stok bahan baku "' . $rawMaterial->name
                            . '" tidak mencukupi. Stok tersedia: '
                            . number_format($availableBatchStock, 2, ',', '.')
                            . ' '
                            . $rawMaterial->unit
                            . '.',
                    ]);
                }

                $description = trim($validated['description'] ?? '');

                $transaction = StockTransaction::create([
                    'raw_material_id' => $rawMaterial->id,
                    'production_plan_id' => null,
                    'user_id' => Auth::id(),
                    'type' => $validated['type'],
                    'quantity' => $quantity,
                    'description' => $description !== ''
                        ? $description
                        : (
                            $validated['type'] === 'in'
                                ? 'Penerimaan stok bahan baku.'
                                : 'Pengeluaran stok bahan baku.'
                        ),
                    'transaction_date' => $validated['transaction_date'],
                ]);

                /*
                 * STOK MASUK
                 *
                 * Setiap penerimaan manual dibuat sebagai batch baru.
                 */
                if ($validated['type'] === 'in') {
                    $batchCode = $this->generateBatchCode();

                    RawMaterialBatch::create([
                        'raw_material_id' => $rawMaterial->id,
                        'batch_code' => $batchCode,
                        'source' => 'adjustment',
                        'received_date' => $validated['transaction_date'],
                        'initial_quantity' => $quantity,
                        'remaining_quantity' => $quantity,
                        'notes' => 'Batch penerimaan dari transaksi stok '
                            . $transaction->transaction_code
                            . '. '
                            . ($description !== '' ? $description : ''),
                    ]);

                    $rawMaterial->stock = round(
                        $currentStock + $quantity,
                        2
                    );

                    $rawMaterial->save();
                }

                /*
                 * STOK KELUAR
                 *
                 * Pengeluaran menggunakan FIFO.
                 * Setiap pengambilan dicatat dalam tabel alokasi batch.
                 */
                if ($validated['type'] === 'out') {
                    $remainingToAllocate = $quantity;

                    foreach ($batches as $batch) {
                        if ($remainingToAllocate <= 0) {
                            break;
                        }

                        $batchStock = round(
                            (float) $batch->remaining_quantity,
                            2
                        );

                        if ($batchStock <= 0) {
                            continue;
                        }

                        $allocatedQuantity = round(
                            min($batchStock, $remainingToAllocate),
                            2
                        );

                        if ($allocatedQuantity <= 0) {
                            continue;
                        }

                        $batch->remaining_quantity = round(
                            $batchStock - $allocatedQuantity,
                            2
                        );

                        $batch->save();

                        RawMaterialBatchAllocation::create([
                            'stock_transaction_id' => $transaction->id,
                            'raw_material_batch_id' => $batch->id,
                            'quantity' => $allocatedQuantity,
                        ]);

                        $remainingToAllocate = round(
                            $remainingToAllocate - $allocatedQuantity,
                            2
                        );
                    }

                    if ($remainingToAllocate > 0.001) {
                        throw ValidationException::withMessages([
                            'quantity' => 'Alokasi stok batch tidak berhasil diselesaikan. Transaksi dibatalkan.',
                        ]);
                    }

                    $rawMaterial->stock = round(
                        $currentStock - $quantity,
                        2
                    );

                    $rawMaterial->save();
                }

                return [
                    'material_id' => $rawMaterial->id,
                    'material_name' => $rawMaterial->name,
                    'material_code' => $rawMaterial->code,
                    'unit' => $rawMaterial->unit,
                    'type' => $validated['type'],
                    'quantity' => $quantity,
                    'transaction_id' => $transaction->id,
                    'transaction_code' => $transaction->transaction_code,
                ];
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => 'Transaksi gagal disimpan. Silakan periksa data stok dan coba kembali.',
                ]);
        }

        $typeLabel = $transactionData['type'] === 'in'
            ? 'stok masuk'
            : 'stok keluar';

        $quantityLabel = number_format(
            $transactionData['quantity'],
            2,
            ',',
            '.'
        );

        $this->notifyOwners(
            'Transaksi Stok Bahan Baku',
            'Admin mencatat '
                . $typeLabel
                . ' dengan kode '
                . $transactionData['transaction_code']
                . ' sebanyak '
                . $quantityLabel
                . ' '
                . $transactionData['unit']
                . ' untuk bahan baku '
                . $transactionData['material_name']
                . ' ('
                . $transactionData['material_code']
                . '). Stok batch dan stok total telah diperbarui.',
            route(
                'owner.raw-materials.show',
                $transactionData['material_id'],
                false
            )
        );

        return redirect()
            ->route('stock-transactions.index')
            ->with(
                'success',
                'Transaksi stok berhasil ditambahkan dengan kode '
                    . $transactionData['transaction_code']
                    . '. Stok batch dan stok total telah diperbarui.'
            );
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(StockTransaction $stockTransaction)
    {
        $stockTransaction->load([
            'rawMaterial',
            'user',
            'batchAllocations.batch',
            'damage',
            'productionPlan',
        ]);

        return view(
            'stock-transactions.show',
            compact('stockTransaction')
        );
    }

    /**
     * Menghapus transaksi stok manual.
     *
     * Transaksi produksi dan kerusakan tidak boleh dihapus dari sini.
     * Transaksi masuk juga tidak dapat dihapus karena belum memiliki
     * relasi langsung antara transaksi penerimaan dan batch.
     */
    public function destroy(StockTransaction $stockTransaction)
    {
        try {
            $transactionData = DB::transaction(function () use ($stockTransaction) {
                $transaction = StockTransaction::query()
                    ->lockForUpdate()
                    ->findOrFail($stockTransaction->id);

                $rawMaterial = RawMaterial::query()
                    ->lockForUpdate()
                    ->findOrFail($transaction->raw_material_id);

                // Transaksi produksi dikelola oleh pembatalan produksi.
                if ($transaction->production_plan_id !== null) {
                    throw new \RuntimeException(
                        'Transaksi ini berasal dari proses produksi. Gunakan fitur pembatalan produksi.'
                    );
                }

                // Transaksi kerusakan dikelola melalui fitur kerusakan.
                if (
                    RawMaterialBatchDamage::where(
                        'stock_transaction_id',
                        $transaction->id
                    )->exists()
                ) {
                    throw new \RuntimeException(
                        'Transaksi ini merupakan catatan kerusakan bahan baku dan tidak dapat dihapus melalui riwayat stok.'
                    );
                }

                // Penerimaan stok tidak boleh dihapus sampai relasi
                // transaksi penerimaan dengan batch tersedia.
                if ($transaction->type === 'in') {
                    throw new \RuntimeException(
                        'Transaksi stok masuk tidak dapat dihapus melalui riwayat stok karena batch penerimaannya harus tetap tercatat. Lakukan penyesuaian stok melalui prosedur persediaan.'
                    );
                }

                if ($transaction->type !== 'out') {
                    throw new \RuntimeException(
                        'Jenis transaksi tidak valid.'
                    );
                }

                $allocations = RawMaterialBatchAllocation::query()
                    ->where('stock_transaction_id', $transaction->id)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($allocations->isEmpty()) {
                    throw new \RuntimeException(
                        'Transaksi tidak memiliki catatan alokasi batch sehingga stok tidak dapat dikembalikan dengan aman.'
                    );
                }

                $restoredQuantity = 0;

                foreach ($allocations as $allocation) {
                    $batch = RawMaterialBatch::query()
                        ->whereKey($allocation->raw_material_batch_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$batch) {
                        throw new \RuntimeException(
                            'Batch asal transaksi tidak ditemukan. Transaksi tidak dapat dibatalkan.'
                        );
                    }

                    if ($batch->raw_material_id !== $rawMaterial->id) {
                        throw new \RuntimeException(
                            'Batch transaksi tidak sesuai dengan bahan baku. Transaksi tidak dapat dibatalkan.'
                        );
                    }

                    $batch->remaining_quantity = round(
                        (float) $batch->remaining_quantity
                        + (float) $allocation->quantity,
                        2
                    );

                    $batch->save();

                    $restoredQuantity += (float) $allocation->quantity;
                }

                $restoredQuantity = round($restoredQuantity, 2);
                $transactionQuantity = round(
                    (float) $transaction->quantity,
                    2
                );

                if (abs($restoredQuantity - $transactionQuantity) > 0.01) {
                    throw new \RuntimeException(
                        'Jumlah alokasi batch tidak sama dengan jumlah transaksi. Pembatalan dibatalkan untuk menjaga konsistensi stok.'
                    );
                }

                $rawMaterial->stock = round(
                    (float) $rawMaterial->stock + $restoredQuantity,
                    2
                );

                $rawMaterial->save();

                $data = [
                    'material_id' => $rawMaterial->id,
                    'material_name' => $rawMaterial->name,
                    'material_code' => $rawMaterial->code,
                    'unit' => $rawMaterial->unit,
                    'type' => $transaction->type,
                    'quantity' => $transactionQuantity,
                    'transaction_code' => $transaction->transaction_code,
                ];

                // Hapus alokasi terlebih dahulu karena memiliki foreign key.
                RawMaterialBatchAllocation::where(
                    'stock_transaction_id',
                    $transaction->id
                )->delete();

                $transaction->delete();

                return $data;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Transaksi gagal dihapus. Silakan coba lagi.'
            );
        }

        $this->notifyOwners(
            'Transaksi Stok Dihapus',
            'Admin menghapus transaksi stok keluar dengan kode '
                . ($transactionData['transaction_code'] ?? '-')
                . ' sebanyak '
                . number_format($transactionData['quantity'], 2, ',', '.')
                . ' '
                . $transactionData['unit']
                . ' untuk bahan baku '
                . $transactionData['material_name']
                . ' ('
                . $transactionData['material_code']
                . '). Stok telah dikembalikan ke batch asal.',
            route(
                'owner.raw-materials.show',
                $transactionData['material_id'],
                false
            )
        );

        return redirect()
            ->route('stock-transactions.index')
            ->with(
                'success',
                'Transaksi stok keluar berhasil dihapus dan stok telah dikembalikan ke batch asal.'
            );
    }

    /**
     * Membuat kode batch penerimaan manual.
     */
    private function generateBatchCode(): string
    {
        do {
            $code = 'ADJ-'
                . now()->format('Ymd')
                . '-'
                . Str::upper(Str::random(6));
        } while (
            RawMaterialBatch::where('batch_code', $code)->exists()
        );

        return $code;
    }

    /**
     * Mengirim notifikasi perubahan stok kepada seluruh Owner.
     */
    private function notifyOwners(
        string $title,
        string $message,
        string $url
    ): void {
        $owners = User::query()
            ->where('is_admin', false)
            ->get();

        foreach ($owners as $owner) {
            $owner->notifications()->create([
                'type' => 'stock_transaction_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'stock_transactions',
                    'url' => $url,
                ],
            ]);
        }
    }
}
