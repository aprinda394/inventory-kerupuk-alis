<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerProductController extends Controller
{
    /**
     * Mengirim notifikasi kepada seluruh Admin.
     */
    private function notifyAdmins(
        string $title,
        string $message,
        string $url
    ): void {
        $admins = User::where('is_admin', true)->get();

        foreach ($admins as $admin) {
            $admin->notifications()->create([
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
     * Menampilkan daftar produk jadi untuk Owner.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        $products = Product::query()
            ->withCount('stockTransactions')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();
        $totalFinishedStock = Product::sum('stock');

        return view('owner.products.index', compact(
            'products',
            'totalProducts',
            'totalFinishedStock',
            'search'
        ));
    }

    /**
     * Form tambah produk.
     */
    public function create()
    {
        return view('owner.products.create');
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

        $this->notifyAdmins(
            'Produk Baru Ditambahkan Owner',
            'Owner menambahkan produk baru: ' .
                $product->name .
                ' dengan kode ' .
                $product->code .
                '. Stok awal: 0 Kg.',
            route('products.show', $product->id, false)
        );

        return redirect()
            ->route('owner.products.show', $product)
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Mengubah jumlah transaksi menjadi Kg.
     */
    private function convertToKg($transaction): float
    {
        if ($transaction->stock_quantity !== null) {
            return (float) $transaction->stock_quantity;
        }

        $quantity = (float) $transaction->quantity;

        return match ($transaction->unit ?? 'Kg') {
            'Pcs' => $quantity * 0.2,
            'Bal' => $quantity * 5,
            default => $quantity,
        };
    }

    /**
     * Menampilkan detail produk jadi untuk Owner.
     */
    public function show(Request $request, Product $product)
    {
        $validated = $request->validate([
            'history_search' => ['nullable', 'string', 'max:100'],
        ]);

        $historySearch = trim($validated['history_search'] ?? '');

        // Memuat seluruh riwayat transaksi untuk perhitungan ringkasan.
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

        // Transaksi yang tidak dibatalkan.
        $activeTransactions = $product->stockTransactions
            ->where('is_cancelled', false);

        // Total barang masuk dari hasil produksi.
        $totalStockIn = $activeTransactions
            ->where('type', 'in')
            ->sum(function ($transaction) {
                return $this->convertToKg($transaction);
            });

        // Identifikasi transaksi kerusakan produk jadi.
        $damageTransactions = $activeTransactions
            ->filter(function ($transaction) {
                return $transaction->type === 'out'
                    && str_starts_with(
                        (string) $transaction->description,
                        'Kerusakan Produk Jadi'
                    );
            })
            ->values();

        // Transaksi distribusi, tidak termasuk kerusakan.
        $distributionTransactions = $activeTransactions
            ->filter(function ($transaction) {
                return $transaction->type === 'out'
                    && !str_starts_with(
                        (string) $transaction->description,
                        'Kerusakan Produk Jadi'
                    );
            });

        // Total produk yang didistribusikan.
        $totalDistribution = $distributionTransactions
            ->sum(function ($transaction) {
                return $this->convertToKg($transaction);
            });

        // Total produk yang mengalami kerusakan.
        $totalDamage = $damageTransactions
            ->sum(function ($transaction) {
                return $this->convertToKg($transaction);
            });

        // Alias untuk kompatibilitas dengan tampilan lama.
        $totalStockOut = $totalDistribution + $totalDamage;

        // Riwayat transaksi yang dibatalkan.
        $cancelledTransactions = $product->stockTransactions
            ->where('is_cancelled', true)
            ->values();

        // Query riwayat transaksi untuk tabel dan pagination.
        $stockTransactions = $product->stockTransactions()
            ->with([
                'user',
                'productionPlan',
                'cancelledBy',
            ])
            ->when($historySearch !== '', function ($query) use ($historySearch) {
                $search = '%' . $historySearch . '%';

                $query->where(function ($q) use ($search) {
                    $q->where('transaction_date', 'like', $search)
                        ->orWhere('type', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhere('quantity', 'like', $search)
                        ->orWhere('stock_quantity', 'like', $search)
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', $search);
                        });
                });
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'history_page')
            ->withQueryString();

        return view('owner.products.show', compact(
            'product',
            'totalStockIn',
            'totalStockOut',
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
        return view('owner.products.edit', compact('product'));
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

        $result = DB::transaction(function () use ($product, $validated) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldName = $lockedProduct->name;
            $newName = trim($validated['name']);

            $lockedProduct->update([
                'name' => $newName,
            ]);

            return [
                'id' => $lockedProduct->id,
                'code' => $lockedProduct->code,
                'old_name' => $oldName,
                'new_name' => $newName,
                'changed' => $oldName !== $newName,
            ];
        });

        if ($result['changed']) {
            $this->notifyAdmins(
                'Data Produk Diperbarui Owner',
                'Owner memperbarui nama produk dari "' .
                    $result['old_name'] .
                    '" menjadi "' .
                    $result['new_name'] .
                    '" dengan kode ' .
                    $result['code'] .
                    '.',
                route('products.show', $result['id'], false)
            );
        }

        return redirect()
            ->route('owner.products.show', $product)
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk jika stok sudah habis.
     * Riwayat transaksi dan produksi tetap dipertahankan.
     */
    public function destroy(Product $product)
    {
        $result = DB::transaction(function () use ($product) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Produk hanya boleh dihapus jika stok sudah 0.
            if ((float) $lockedProduct->stock > 0) {
                return [
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena stok masih tersedia.',
                ];
            }

            $productName = $lockedProduct->name;
            $productCode = $lockedProduct->code;

            // Soft delete: data produk dan riwayatnya tetap tersimpan.
            $lockedProduct->delete();

            return [
                'success' => true,
                'message' => 'Produk berhasil dihapus. Riwayat transaksi tetap tersimpan.',
                'name' => $productName,
                'code' => $productCode,
            ];
        });

        if (!$result['success']) {
            return redirect()
                ->route('owner.products.index')
                ->with('error', $result['message']);
        }

        $this->notifyAdmins(
            'Produk Dihapus oleh Owner',
            'Owner menghapus produk ' .
                $result['name'] .
                ' dengan kode ' .
                $result['code'] .
                '. Riwayat transaksi tetap tersimpan.',
            route('products.index', [], false)
        );

        return redirect()
            ->route('owner.products.index')
            ->with('success', $result['message']);
    }
}
