<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatchDamage;
use App\Models\ProductStockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Mengirim notifikasi kepada Owner.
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
                'type' => 'product_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'products',
                    'url' => $url,
                ],
            ]);
        }
    }

    /**
     * Menampilkan daftar produk jadi.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');

        return view('products.index', compact(
            'products',
            'totalProducts',
            'totalStock',
            'search'
        ));
    }

    /**
     * Form tambah produk.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',
        ]);

        $product = DB::transaction(function () use ($validated) {
            $product = Product::create([
                'code' => 'TEMP-' . Str::uuid(),
                'name' => trim($validated['name']),
                'unit' => 'Kg',
                'stock' => 0,
            ]);

            $product->update([
                'code' => 'KRK-' . str_pad(
                    (string) $product->id,
                    3,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);

            return $product;
        });

        $this->notifyOwners(
            'Produk Baru Ditambahkan',
            'Admin menambahkan produk baru: '
                . $product->name
                . ' dengan kode '
                . $product->code
                . '. Stok awal: 0 Kg.',
            route('owner.products.show', $product->id, false)
        );

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Detail produk beserta riwayat stok.
     */
    public function show(Request $request, Product $product)
    {
        $validated = $request->validate([
            'history_search' => ['nullable', 'string', 'max:100'],
        ]);

        $historySearch = trim($validated['history_search'] ?? '');

        /*
         * Ambil seluruh transaksi untuk perhitungan ringkasan.
         * Data ini tidak dipengaruhi oleh pencarian.
         */
        $product->load([
            'stockTransactions' => function ($query) {
                $query->with([
                    'user',
                    'productionPlan',
                    'cancelledBy',
                ])
                    ->orderByDesc('transaction_date')
                    ->orderByDesc('created_at');
            },
        ]);

        // Transaksi yang masih aktif.
        $activeTransactions = $product->stockTransactions
            ->where('is_cancelled', false);

        // Transaksi kerusakan dikenali dari keterangan khusus.
        $damageTransactions = $activeTransactions
            ->filter(function ($transaction) {
                return str_starts_with(
                    (string) $transaction->description,
                    'Kerusakan Produk Jadi'
                );
            })
            ->values();

        // Total barang masuk dari hasil produksi yang lolos QC.
        $totalStockIn = $activeTransactions
            ->where('type', 'in')
            ->sum(function ($transaction) {
                return (float) (
                    $transaction->stock_quantity
                    ?? $transaction->quantity
                );
            });

        // Total distribusi aktif, tidak termasuk kerusakan.
        $distributionTransactions = $activeTransactions
            ->filter(function ($transaction) {
                return $transaction->type === 'out'
                    && !str_starts_with(
                        (string) $transaction->description,
                        'Kerusakan Produk Jadi'
                    );
            });

        $totalDistribution = $distributionTransactions
            ->sum(function ($transaction) {
                return (float) (
                    $transaction->stock_quantity
                    ?? $transaction->quantity
                );
            });

        // Total produk rusak.
        $totalDamage = $damageTransactions
            ->sum(function ($transaction) {
                return (float) (
                    $transaction->stock_quantity
                    ?? $transaction->quantity
                );
            });

        // Tambahkan produk rusak yang berasal dari pengembalian distribusi.
        $totalReturnDamage = ProductBatchDamage::query()
            ->where('source', 'return')
            ->whereHas('batch', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->sum('quantity');

        $totalDamage += (float) $totalReturnDamage;

        // Transaksi distribusi yang dibatalkan.
        $cancelledTransactions = $product->stockTransactions
            ->where('is_cancelled', true);

        /*
         * Gabungkan transaksi stok dengan catatan kerusakan yang berasal
         * dari pengembalian distribusi. Catatan pengembalian disimpan pada
         * product_batch_damages, bukan sebagai transaksi stok baru.
         */
        $transactionRows = $product->stockTransactions()
            ->with([
                'user',
                'productionPlan',
                'cancelledBy',
            ])
            ->get();

        // Gabungkan rincian pengembalian per transaksi distribusi asal.
        // Detail per batch FIFO tetap tersimpan, tetapi tabel menampilkan satu baris.
        $returnedDamageGroups = ProductBatchDamage::query()
            ->with(['user', 'returnedFromTransaction', 'batch'])
            ->where('source', 'return')
            ->whereHas('batch', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->get()
            ->groupBy(function (ProductBatchDamage $damage) {
                return $damage->returned_from_transaction_id
                    ? 'transaction-' . $damage->returned_from_transaction_id
                    : 'damage-' . $damage->id;
            });

        $returnedDamageRows = $returnedDamageGroups->map(function ($damages) {
            $firstDamage = $damages->first();
            $sourceTransaction = $firstDamage->returnedFromTransaction;
            $sourceCode = $sourceTransaction?->transaction_code
                ?? ('#' . ($sourceTransaction?->id ?? '-'));
            $totalQuantity = (float) $damages->sum(fn ($damage) => (float) $damage->quantity);
            $reasons = $damages->pluck('reason_label')->filter()->unique()->values()->implode(', ');
            $notes = $damages->pluck('description')->filter()->unique()->values()->implode('; ');

            $description = 'Pengembalian dari Barang Keluar ' . $sourceCode
                . '. Dicatat sebagai produk rusak.'
                . ($reasons !== '' ? ' Alasan: ' . $reasons . '.' : '');
            if ($notes !== '') {
                $description .= ' Keterangan: ' . $notes;
            }

            $row = new ProductStockTransaction();
            $row->forceFill([
                'id' => -1 * (int) $firstDamage->id,
                'transaction_code' => $firstDamage->damage_code,
                'product_id' => $firstDamage->batch?->product_id,
                'user_id' => $firstDamage->user_id,
                'type' => 'out',
                'quantity' => $totalQuantity,
                'unit' => 'Kg',
                'stock_quantity' => $totalQuantity,
                'description' => $description,
                'transaction_date' => $firstDamage->damage_date,
                'is_cancelled' => false,
                'cancellation_reason' => null,
                'created_at' => $firstDamage->created_at,
            ]);
            $row->setRelation('user', $firstDamage->user);
            $row->setAttribute('is_return_damage', true);
            $row->setAttribute('damage_source_code', $sourceCode);
            return $row;
        })->values();

        $allHistoryRows = $transactionRows->concat($returnedDamageRows);

        if ($historySearch !== '') {
            $allHistoryRows = $allHistoryRows->filter(function ($row) use ($historySearch) {
                return Str::contains((string) $row->transaction_date, $historySearch, true)
                    || Str::contains((string) $row->type, $historySearch, true)
                    || Str::contains((string) $row->description, $historySearch, true)
                    || Str::contains((string) $row->quantity, $historySearch, true)
                    || Str::contains((string) $row->stock_quantity, $historySearch, true)
                    || Str::contains((string) ($row->user?->name ?? ''), $historySearch, true)
                    || Str::contains((string) ($row->transaction_code ?? ''), $historySearch, true);
            });
        }

        $allHistoryRows = $allHistoryRows
            ->sortByDesc(function ($row) {
                $date = $row->transaction_date?->format('Ymd') ?? '00000000';
                $created = (string) ($row->created_at?->timestamp ?? 0);
                return $date . str_pad($created, 12, '0', STR_PAD_LEFT)
                    . str_pad((string) abs((int) $row->getKey()), 12, '0', STR_PAD_LEFT);
            })
            ->values();

        $perPage = 10;
        $currentPage = max(1, LengthAwarePaginator::resolveCurrentPage('history_page'));
        $stockTransactions = new LengthAwarePaginator(
            $allHistoryRows->forPage($currentPage, $perPage)->values(),
            $allHistoryRows->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
                'pageName' => 'history_page',
            ]
        );

        return view('products.show', compact(
            'product',
            'totalStockIn',
            'totalDistribution',
            'totalDamage',
            'damageTransactions',
            'cancelledTransactions',
            'stockTransactions',
            'historySearch'
        ));
    }

    /**
     * Form edit produk.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Memperbarui nama produk.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',
        ]);

        $oldName = $product->name;
        $newName = trim($validated['name']);

        $product->update([
            'name' => $newName,
        ]);

        if ($oldName !== $newName) {
            $this->notifyOwners(
                'Data Produk Diperbarui',
                'Admin memperbarui nama produk '
                    . $product->name
                    . ' ('
                    . $product->code
                    . ').',
                route('owner.products.show', $product->id, false)
            );
        }

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dengan perlindungan data persediaan.
     */
    public function destroy(Product $product)
    {
        $result = DB::transaction(function () use ($product) {

            // Mengunci data produk selama proses pemeriksaan.
            $lockedProduct = Product::whereKey($product->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa stok terlebih dahulu.
            if ((float) $lockedProduct->stock > 0) {
                return [
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena stok masih tersedia. Habiskan atau kelola stok melalui proses persediaan yang sesuai.',
                ];
            }

            // Periksa seluruh riwayat transaksi,
            // termasuk transaksi yang sudah dibatalkan.
            if ($lockedProduct->stockTransactions()->exists()) {
                return [
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi stok. Riwayat tersebut harus tetap dipertahankan.',
                ];
            }

            // Periksa keterkaitan dengan rencana produksi.
            if ($lockedProduct->productionPlans()->exists()) {
                return [
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena sudah digunakan dalam data perencanaan produksi.',
                ];
            }

            $productName = $lockedProduct->name;
            $productCode = $lockedProduct->code;

            // Produk hanya dihapus jika seluruh pemeriksaan lolos.
            $lockedProduct->delete();

            return [
                'success' => true,
                'message' => 'Produk berhasil dihapus.',
                'name' => $productName,
                'code' => $productCode,
            ];
        });

        // Jika penghapusan ditolak.
        if (!$result['success']) {
            return redirect()
                ->route('products.index')
                ->with('error', $result['message']);
        }

        // Notifikasi dikirim setelah transaksi database berhasil.
        $this->notifyOwners(
            'Produk Dihapus',
            'Admin menghapus produk '
                . $result['name']
                . ' dengan kode '
                . $result['code']
                . '.',
            route('owner.products.index', [], false)
        );

        return redirect()
            ->route('products.index')
            ->with('success', $result['message']);
    }
}
