<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductBatchAllocation;
use App\Models\ProductBatchDamage;
use App\Models\ProductStockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductStockTransactionController extends Controller
{
    /**
     * Menampilkan riwayat transaksi stok produk.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:in,out'],
        ]);

        $search = trim($validated['search'] ?? '');
        $type = $validated['type'] ?? '';

        $transactions = ProductStockTransaction::with([
            'product',
            'user',
            'cancelledBy',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('transaction_code', 'like', '%' . $search . '%')
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where(function ($productSearch) use ($search) {
                                $productSearch->where('name', 'like', '%' . $search . '%')
                                    ->orWhere('code', 'like', '%' . $search . '%');
                            });
                        });
                });
            })
            ->when($type !== '', function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        /*
         * Ambil catatan pengembalian produk rusak untuk transaksi
         * pada halaman ini. Pengembalian tetap ditampilkan terpisah
         * dari status masa berlaku transaksi.
         */
        $transactionIds = $transactions->getCollection()->pluck('id');

        $returnDamageByTransaction = ProductBatchDamage::query()
            ->whereIn('returned_from_transaction_id', $transactionIds)
            ->get()
            ->groupBy('returned_from_transaction_id');

        $transactions->getCollection()->transform(function ($transaction) use ($returnDamageByTransaction) {
            $returnRecords = $returnDamageByTransaction->get(
                $transaction->id,
                collect()
            );

            $transaction->setAttribute(
                'returned_damage_quantity',
                round((float) $returnRecords->sum('quantity'), 2)
            );

            $transaction->setAttribute(
                'has_returned_product',
                $returnRecords->isNotEmpty()
            );

            /*
             * Masa aktif pada tabel mengikuti batas pengembalian 14 hari.
             * Pembatalan tetap memiliki batas tersendiri, yaitu 24 jam,
             * dan divalidasi kembali oleh method cancel().
             */
            $transaction->setAttribute(
                'is_within_distribution_period',
                $transaction->type === 'out'
                    && $transaction->created_at !== null
                    && $transaction->created_at->gte(now()->subDays(14))
            );

            return $transaction;
        });

        $totalTransactions = ProductStockTransaction::count();

        $totalStockIn = ProductStockTransaction::where('type', 'in')
            ->where('is_cancelled', false)
            ->sum('stock_quantity');

        $totalStockOut = ProductStockTransaction::where('type', 'out')
            ->where('is_cancelled', false)
            ->sum('stock_quantity');

        return view('product-stock-transactions.index', compact(
            'transactions',
            'search',
            'type',
            'totalTransactions',
            'totalStockIn',
            'totalStockOut'
        ));
    }

    /**
     * Menampilkan form distribusi produk.
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('product-stock-transactions.create', compact(
            'products'
        ));
    }

    /**
     * Menyimpan transaksi distribusi menggunakan metode FIFO.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'type' => ['required', 'in:out'],
            'quantity' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'unit' => ['required', 'in:Kg,Pcs,Bal'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'type.in' => 'Menu ini hanya digunakan untuk mencatat barang keluar.',
            'quantity.required' => 'Jumlah distribusi wajib diisi.',
            'quantity.numeric' => 'Jumlah distribusi harus berupa angka.',
            'quantity.decimal' => 'Jumlah distribusi maksimal menggunakan dua angka desimal.',
            'quantity.min' => 'Jumlah distribusi minimal 0,01.',
            'unit.required' => 'Satuan distribusi wajib dipilih.',
            'unit.in' => 'Satuan harus berupa Kg, Pcs, atau Bal.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Tanggal transaksi tidak valid.',
            'description.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        $unit = $validated['unit'];
        $quantity = (float) $validated['quantity'];

        // Pcs dan Bal hanya boleh berupa bilangan bulat.
        if (
            in_array($unit, ['Pcs', 'Bal'], true) &&
            floor($quantity) != $quantity
        ) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah Pcs dan Bal harus berupa bilangan bulat.',
            ]);
        }

        // Standar konversi distribusi ke Kg.
        $conversion = [
            'Kg' => 1,
            'Pcs' => 0.2,
            'Bal' => 5,
        ];

        $stockQuantity = round(
            $quantity * $conversion[$unit],
            2
        );

        if ($stockQuantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah distribusi tidak valid.',
            ]);
        }

        $description = trim($validated['description'] ?? '');

        $distribution = DB::transaction(function () use (
            $validated,
            $unit,
            $quantity,
            $stockQuantity,
            $description
        ) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $currentStock = round((float) $product->stock, 2);

            if ($currentStock < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok produk tidak valid. Periksa data persediaan.',
                ]);
            }

            // Ambil seluruh penerimaan yang masih memiliki stok.
            // FIFO: penerimaan paling awal digunakan terlebih dahulu.
            $batches = ProductBatch::where('product_id', $product->id)
                ->where('remaining_quantity', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $availableBatchStock = round(
                (float) $batches->sum('remaining_quantity'),
                2
            );

            if ($currentStock < $stockQuantity) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'Stok produk "' . $product->name .
                        '" tidak mencukupi. Stok tersedia: ' .
                        number_format($currentStock, 2, ',', '.') .
                        ' Kg, sedangkan kebutuhan distribusi: ' .
                        number_format($stockQuantity, 2, ',', '.') .
                        ' Kg.',
                ]);
            }

            if ($availableBatchStock < $stockQuantity) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'Stok penerimaan produk tidak mencukupi. ' .
                        'Stok tersedia: ' .
                        number_format($availableBatchStock, 2, ',', '.') .
                        ' Kg.',
                ]);
            }

            // Kurangi stok agregat produk.
            $product->stock = round(
                $currentStock - $stockQuantity,
                2
            );

            $product->save();

            // Buat riwayat transaksi distribusi.
            $transaction = ProductStockTransaction::create([
                'product_id' => $product->id,
                'production_plan_id' => null,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $quantity,
                'unit' => $unit,
                'stock_quantity' => $stockQuantity,
                'description' => $description !== ''
                    ? $description
                    : (
                        'Distribusi produk: ' .
                        number_format($quantity, 2, ',', '.') . ' ' .
                        $unit . ' (setara ' .
                        number_format($stockQuantity, 2, ',', '.') .
                        ' Kg)'
                    ),
                'transaction_date' => $validated['transaction_date'],
                'is_cancelled' => false,
            ]);

            // Buat kode distribusi otomatis berdasarkan ID transaksi.
            $transactionCode = 'DIST-' .
                now()->format('Ymd') . '-' .
                str_pad(
                    (string) $transaction->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

            $transaction->update([
                'transaction_code' => $transactionCode,
            ]);

            // Alokasikan stok dari penerimaan paling awal terlebih dahulu.
            $remainingToAllocate = $stockQuantity;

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

                $allocatedQuantity = min(
                    $batchStock,
                    $remainingToAllocate
                );

                $allocatedQuantity = round($allocatedQuantity, 2);

                $batch->remaining_quantity = round(
                    $batchStock - $allocatedQuantity,
                    2
                );

                $batch->status = (float) $batch->remaining_quantity <= 0
                    ? 'empty'
                    : 'available';

                $batch->save();

                ProductBatchAllocation::create([
                    'product_stock_transaction_id' => $transaction->id,
                    'product_batch_id' => $batch->id,
                    'quantity' => $allocatedQuantity,
                ]);

                $remainingToAllocate = round(
                    $remainingToAllocate - $allocatedQuantity,
                    2
                );
            }

            if ($remainingToAllocate > 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Alokasi stok penerimaan tidak berhasil diselesaikan. Transaksi dibatalkan.',
                ]);
            }

            return [
                'transaction_id' => $transaction->id,
                'transaction_code' => $transactionCode,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $quantity,
                'unit' => $unit,
                'stock_quantity' => $stockQuantity,
            ];
        });

        // Kirim notifikasi setelah distribusi berhasil disimpan.
        $this->notifyOwners(
            'Distribusi Produk Berhasil',
            'Distribusi produk ' . $distribution['product_name'] .
                ' berhasil dicatat dengan kode ' .
                $distribution['transaction_code'] .
                ' sebanyak ' .
                number_format($distribution['quantity'], 2, ',', '.') .
                ' ' . $distribution['unit'] .
                ' (setara ' .
                number_format($distribution['stock_quantity'], 2, ',', '.') .
                ' Kg).',
            route('owner.products.show', $distribution['product_id'], false)
        );

        return redirect()
            ->route('product-stock-transactions.index')
            ->with(
                'success',
                'Distribusi berhasil dicatat dengan kode ' .
                $distribution['transaction_code'] .
                '. Stok produk dan penerimaan berkurang sebanyak ' .
                number_format($stockQuantity, 2, ',', '.') . ' Kg menggunakan metode FIFO.'
            );
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(ProductStockTransaction $productStockTransaction)
    {
        $productStockTransaction->load([
            'product',
            'user',
            'productionPlan',
            'cancelledBy',
            'allocations.batch',
        ]);

        $returnDamageRecords = ProductBatchDamage::with('batch')
            ->where('returned_from_transaction_id', $productStockTransaction->id)
            ->orderBy('id')
            ->get();

        $hasReturned = $returnDamageRecords->isNotEmpty();

        $withinReturnPeriod = $productStockTransaction->created_at
            && $productStockTransaction->created_at->gte(now()->subDays(14));

        $canReturn = $productStockTransaction->type === 'out'
            && !$productStockTransaction->is_cancelled
            && !$hasReturned
            && $withinReturnPeriod
            && $productStockTransaction->allocations->isNotEmpty();

        return view('product-stock-transactions.show', compact(
            'productStockTransaction',
            'returnDamageRecords',
            'hasReturned',
            'withinReturnPeriod',
            'canReturn'
        ));
    }

    /**
     * Mencatat pengembalian produk sebagai kerusakan.
     *
     * Pengembalian hanya dapat dilakukan satu kali dalam 14 hari
     * sejak transaksi distribusi dibuat. Jumlah dapat sebagian
     * atau seluruhnya. Stok tidak diubah karena sudah berkurang
     * pada saat distribusi dan barang kembali tidak layak jual.
     */
    public function returnProduct(
        Request $request,
        ProductStockTransaction $productStockTransaction
    ) {
        $validated = $request->validate([
            'return_quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'return_reason' => [
                'required',
                'in:stale,moldy,damaged_packaging,unfit_for_sale,other',
            ],
            'return_description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'return_quantity.required' => 'Jumlah produk yang dikembalikan wajib diisi.',
            'return_quantity.numeric' => 'Jumlah pengembalian harus berupa angka.',
            'return_quantity.gt' => 'Jumlah pengembalian harus lebih dari 0.',
            'return_quantity.decimal' => 'Jumlah maksimal menggunakan 2 angka di belakang koma.',
            'return_reason.required' => 'Pilih alasan pengembalian.',
            'return_reason.in' => 'Alasan pengembalian tidak valid.',
            'return_description.max' => 'Keterangan maksimal 2.000 karakter.',
        ]);

        $returnResult = DB::transaction(function () use (
            $productStockTransaction,
            $validated
        ) {
            $transaction = ProductStockTransaction::query()
                ->whereKey($productStockTransaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaction->type !== 'out') {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Hanya transaksi distribusi yang dapat menerima pengembalian.',
                ]);
            }

            if ($transaction->is_cancelled) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Transaksi yang sudah dibatalkan tidak dapat menerima pengembalian.',
                ]);
            }

            if (
                !$transaction->created_at ||
                $transaction->created_at->lt(now()->subDays(14))
            ) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Batas pengembalian produk adalah 14 hari sejak transaksi distribusi dibuat.',
                ]);
            }

            $alreadyReturned = ProductBatchDamage::query()
                ->where('returned_from_transaction_id', $transaction->id)
                ->exists();

            if ($alreadyReturned) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Pengembalian untuk transaksi ini sudah pernah dicatat. Satu transaksi hanya dapat dikembalikan satu kali.',
                ]);
            }

            $returnQuantity = round((float) $validated['return_quantity'], 2);
            $distributedQuantity = round((float) $transaction->stock_quantity, 2);

            if ($returnQuantity <= 0 || $returnQuantity > $distributedQuantity) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Jumlah pengembalian tidak boleh melebihi jumlah distribusi '
                        . number_format($distributedQuantity, 2, ',', '.') . ' Kg.',
                ]);
            }

            $allocations = ProductBatchAllocation::query()
                ->where('product_stock_transaction_id', $transaction->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($allocations->isEmpty()) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Rincian batch asal tidak tersedia sehingga pengembalian tidak dapat dicatat.',
                ]);
            }

            $allocatedTotal = round((float) $allocations->sum('quantity'), 2);

            if (abs($allocatedTotal - $distributedQuantity) > 0.001) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Jumlah alokasi batch tidak sesuai dengan jumlah distribusi. Pengembalian tidak dapat diproses.',
                ]);
            }

            $reasonLabels = [
                'stale' => 'Melempem atau tidak renyah',
                'moldy' => 'Berjamur',
                'damaged_packaging' => 'Kemasan rusak',
                'unfit_for_sale' => 'Tidak layak dijual',
                'other' => 'Lainnya',
            ];

            $remainingReturn = $returnQuantity;
            $createdDamageCodes = [];

            foreach ($allocations as $allocation) {
                if ($remainingReturn <= 0) {
                    break;
                }

                $batch = ProductBatch::query()
                    ->whereKey($allocation->product_batch_id)
                    ->first();

                if (!$batch || (int) $batch->product_id !== (int) $transaction->product_id) {
                    throw ValidationException::withMessages([
                        'return_quantity' => 'Data batch asal tidak sesuai dengan produk transaksi.',
                    ]);
                }

                $damageQuantity = min(
                    round((float) $allocation->quantity, 2),
                    $remainingReturn
                );

                if ($damageQuantity <= 0) {
                    continue;
                }

                do {
                    $damageCode = 'RSK-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
                } while (ProductBatchDamage::where('damage_code', $damageCode)->exists());

                $description = 'Pengembalian dari distribusi '
                    . ($transaction->transaction_code ?? '#' . $transaction->id)
                    . '. Produk dikembalikan dan dicatat sebagai kerusakan.';

                if (!empty($validated['return_description'])) {
                    $description .= ' Keterangan: ' . trim($validated['return_description']);
                }

                ProductBatchDamage::create([
                    'product_batch_id' => $batch->id,
                    'user_id' => Auth::id(),
                    'damage_code' => $damageCode,
                    'quantity' => $damageQuantity,
                    'reason' => $validated['return_reason'],
                    'description' => $description,
                    'damage_date' => now()->toDateString(),
                    'source' => 'return',
                    'returned_from_transaction_id' => $transaction->id,
                ]);

                $createdDamageCodes[] = $damageCode;

                $remainingReturn = round(
                    $remainingReturn - $damageQuantity,
                    2
                );
            }

            if ($remainingReturn > 0.001) {
                throw ValidationException::withMessages([
                    'return_quantity' => 'Jumlah pengembalian tidak dapat dipetakan ke batch distribusi.',
                ]);
            }

            return [
                'transaction_id' => $transaction->id,
                'transaction_code' => $transaction->transaction_code,
                'product_id' => $transaction->product_id,
                'product_name' => $transaction->product?->name ?? 'Produk',
                'return_quantity' => $returnQuantity,
                'reason' => $reasonLabels[$validated['return_reason']],
                'damage_codes' => $createdDamageCodes,
            ];
        });

        $this->notifyOwners(
            'Pengembalian Produk Dicatat',
            'Pengembalian produk ' . $returnResult['product_name']
                . ' dari distribusi '
                . ($returnResult['transaction_code'] ?? '#' . $returnResult['transaction_id'])
                . ' sebanyak '
                . number_format($returnResult['return_quantity'], 2, ',', '.')
                . ' Kg telah dicatat sebagai kerusakan produk. Alasan: '
                . $returnResult['reason']
                . '.',
            route('owner.products.show', $returnResult['product_id'], false)
        );

        return redirect()
            ->route('product-stock-transactions.show', $productStockTransaction)
            ->with(
                'success',
                'Pengembalian sebanyak '
                    . number_format($returnResult['return_quantity'], 2, ',', '.')
                    . ' Kg berhasil dicatat ke Kerusakan Produk Jadi. Stok layak jual tidak berubah.'
            );
    }

    /**
     * Membatalkan transaksi dan mengembalikan stok ke penerimaan asal.
     * Pembatalan hanya diperbolehkan maksimal 24 jam sejak transaksi dibuat.
     */
    public function cancel(
        Request $request,
        ProductStockTransaction $productStockTransaction
    ) {
        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:1000'],
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 1000 karakter.',
        ]);

        $reason = trim($validated['cancellation_reason']);

        if ($reason === '') {
            throw ValidationException::withMessages([
                'cancellation_reason' => 'Alasan pembatalan tidak boleh kosong.',
            ]);
        }

        $cancellation = DB::transaction(function () use (
            $productStockTransaction,
            $reason
        ) {
            $transaction = ProductStockTransaction::whereKey(
                $productStockTransaction->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaction->is_cancelled) {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'Transaksi ini sudah dibatalkan sebelumnya.',
                ]);
            }

            if (
                ProductBatchDamage::query()
                    ->where('returned_from_transaction_id', $transaction->id)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'Transaksi yang sudah memiliki catatan pengembalian produk tidak dapat dibatalkan.',
                ]);
            }

            if ($transaction->type !== 'out') {
                throw ValidationException::withMessages([
                    'cancellation_reason' =>
                        'Transaksi barang masuk tidak dapat dibatalkan melalui menu distribusi.',
                ]);
            }

            // Batas pembatalan maksimal 24 jam sejak transaksi dibuat.
            if (
                !$transaction->created_at ||
                $transaction->created_at->lt(now()->subHours(24))
            ) {
                throw ValidationException::withMessages([
                    'cancellation_reason' =>
                        'Transaksi sudah melewati batas waktu pembatalan 24 jam. Pembatalan tidak dapat dilakukan.',
                ]);
            }

            $product = Product::whereKey($transaction->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $stockQuantity = round(
                (float) $transaction->stock_quantity,
                2
            );

            if ($stockQuantity <= 0) {
                throw ValidationException::withMessages([
                    'cancellation_reason' => 'Jumlah stok transaksi tidak valid.',
                ]);
            }

            // Ambil seluruh alokasi penerimaan transaksi.
            $allocations = ProductBatchAllocation::where(
                'product_stock_transaction_id',
                $transaction->id
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($allocations->isEmpty()) {
                throw ValidationException::withMessages([
                    'cancellation_reason' =>
                        'Transaksi ini dibuat sebelum sistem penerimaan diterapkan sehingga penerimaan asal tidak diketahui. Pembatalan melalui sistem baru tidak dapat dilakukan.',
                ]);
            }

            $allocatedTotal = round(
                (float) $allocations->sum('quantity'),
                2
            );

            if (abs($allocatedTotal - $stockQuantity) > 0.001) {
                throw ValidationException::withMessages([
                    'cancellation_reason' =>
                        'Jumlah alokasi penerimaan tidak sesuai dengan jumlah transaksi. Pembatalan tidak dapat dilakukan.',
                ]);
            }

            // Kembalikan stok ke setiap penerimaan asal.
            foreach ($allocations as $allocation) {
                $batch = ProductBatch::whereKey($allocation->product_batch_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $batch->product_id !== (int) $product->id) {
                    throw ValidationException::withMessages([
                        'cancellation_reason' =>
                            'Data penerimaan tidak sesuai dengan produk transaksi.',
                    ]);
                }

                $batch->remaining_quantity = round(
                    (float) $batch->remaining_quantity +
                    (float) $allocation->quantity,
                    2
                );

                $batch->status = (float) $batch->remaining_quantity <= 0
                    ? 'empty'
                    : 'available';

                $batch->save();
            }

            // Kembalikan stok agregat produk.
            $product->stock = round(
                (float) $product->stock + $stockQuantity,
                2
            );

            $product->save();

            // Tandai transaksi sudah dibatalkan.
            $transaction->update([
                'is_cancelled' => true,
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id(),
            ]);

            return [
                'transaction_id' => $transaction->id,
                'transaction_code' => $transaction->transaction_code,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => (float) $transaction->quantity,
                'unit' => $transaction->unit,
                'stock_quantity' => $stockQuantity,
                'reason' => $reason,
            ];
        });

        // Kirim notifikasi setelah pembatalan berhasil.
        $this->notifyOwners(
            'Distribusi Produk Dibatalkan',
            'Distribusi produk ' . $cancellation['product_name'] .
                ' dengan kode ' .
                ($cancellation['transaction_code'] ?? '#' . $cancellation['transaction_id']) .
                ' telah dibatalkan. Jumlah yang dikembalikan: ' .
                number_format($cancellation['quantity'], 2, ',', '.') .
                ' ' . $cancellation['unit'] .
                ' (setara ' .
                number_format($cancellation['stock_quantity'], 2, ',', '.') .
                ' Kg). Alasan: ' . $cancellation['reason'],
            route('owner.products.show', $cancellation['product_id'], false)
        );

        return redirect()
            ->route('product-stock-transactions.show', $productStockTransaction)
            ->with(
                'success',
                'Transaksi distribusi berhasil dibatalkan. Stok sebanyak ' .
                number_format($cancellation['stock_quantity'], 2, ',', '.') .
                ' Kg telah dikembalikan ke penerimaan asal.'
            );
    }

    /**
     * Mengirim notifikasi aktivitas distribusi kepada seluruh Owner.
     */
    private function notifyOwners(
        string $title,
        string $message,
        string $url
    ): void {
        $owners = User::where('is_admin', false)->get();

        foreach ($owners as $owner) {
            $owner->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'product_distribution_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'distributions',
                    'url' => $url,
                ],
            ]);
        }
    }
}
