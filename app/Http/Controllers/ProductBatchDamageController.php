<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductBatchDamage;
use App\Models\ProductStockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductBatchDamageController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mencatat kerusakan.
     */
    private function ensureAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->isAdmin(),
            403,
            'Anda tidak memiliki akses untuk mencatat kerusakan produk.'
        );
    }

    /**
     * Menampilkan daftar kerusakan produk jadi.
     * Admin dan Owner dapat melihat riwayat.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($validated['search'] ?? '');

        $damages = ProductBatchDamage::with([
            'batch.product',
            'user',
            'returnedFromTransaction',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('damage_code', 'like', "%{$search}%")
                        ->orWhere('source', 'like', "%{$search}%")
                        ->orWhereHas('returnedFromTransaction', function ($transactionQuery) use ($search) {
                            $transactionQuery->where(
                                'transaction_code',
                                'like',
                                "%{$search}%"
                            );
                        })
                        ->orWhereHas('batch', function ($batchQuery) use ($search) {
                            $batchQuery
                                ->where('batch_code', 'like', "%{$search}%")
                                ->orWhereHas('product', function ($productQuery) use ($search) {
                                    $productQuery
                                        ->where('code', 'like', "%{$search}%")
                                        ->orWhere('name', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->orderByDesc('damage_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalDamages = ProductBatchDamage::count();

        $totalDamagedQuantity = ProductBatchDamage::sum('quantity');

        return view('product-batch-damages.index', compact(
            'damages',
            'totalDamages',
            'totalDamagedQuantity',
            'search'
        ));
    }

    /**
     * Menampilkan formulir pencatatan kerusakan.
     * KHUSUS ADMIN.
     */
    public function create()
    {
        $this->ensureAdmin();

        $batches = ProductBatch::with('product')
            ->where('remaining_quantity', '>', 0)
            ->whereHas('product')
            ->orderBy('product_id')
            ->orderBy('batch_code')
            ->get();

        return view('product-batch-damages.create', compact('batches'));
    }

    /**
     * Menyimpan pencatatan kerusakan produk jadi.
     * KHUSUS ADMIN.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'product_batch_id' => [
                'required',
                'integer',
                'exists:product_batches,id',
            ],
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'reason' => [
                'required',
                'in:stale,moldy,damaged_packaging,unfit_for_sale,other',
            ],
            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'damage_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ], [
            'product_batch_id.required' => 'Pilih batch produk yang mengalami kerusakan.',
            'product_batch_id.exists' => 'Batch produk tidak ditemukan.',
            'quantity.required' => 'Jumlah produk rusak wajib diisi.',
            'quantity.numeric' => 'Jumlah produk rusak harus berupa angka.',
            'quantity.gt' => 'Jumlah produk rusak harus lebih dari 0.',
            'quantity.decimal' => 'Jumlah maksimal menggunakan 2 angka di belakang koma.',
            'reason.required' => 'Pilih alasan kerusakan produk.',
            'reason.in' => 'Alasan kerusakan tidak valid.',
            'description.max' => 'Keterangan maksimal 2.000 karakter.',
            'damage_date.required' => 'Tanggal kerusakan wajib diisi.',
            'damage_date.before_or_equal' => 'Tanggal kerusakan tidak boleh melebihi hari ini.',
        ]);

        $damage = DB::transaction(function () use ($validated) {
            $batch = ProductBatch::query()
                ->whereKey($validated['product_batch_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $product = Product::query()
                ->whereKey($batch->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (float) $validated['quantity'];

            $remainingBatch = (float) $batch->remaining_quantity;
            $currentStock = (float) $product->stock;

            if ($remainingBatch <= 0) {
                throw ValidationException::withMessages([
                    'product_batch_id' => 'Batch ini sudah tidak memiliki stok.',
                ]);
            }

            if ($quantity > $remainingBatch) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah kerusakan melebihi sisa stok batch. Sisa batch: '
                        . number_format($remainingBatch, 2, ',', '.') . ' Kg.',
                ]);
            }

            if ($quantity > $currentStock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah kerusakan melebihi total stok produk.',
                ]);
            }

            do {
                $damageCode = 'RSK-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6));
            } while (
                ProductBatchDamage::where('damage_code', $damageCode)->exists()
            );

            $reasonLabels = [
                'stale' => 'Melempem atau tidak renyah',
                'moldy' => 'Berjamur',
                'damaged_packaging' => 'Kemasan rusak',
                'unfit_for_sale' => 'Tidak layak dijual',
                'other' => 'Lainnya',
            ];

            $reasonLabel = $reasonLabels[$validated['reason']];

            $damage = ProductBatchDamage::create([
                'product_batch_id' => $batch->id,
                'user_id' => Auth::id(),
                'damage_code' => $damageCode,
                'quantity' => $quantity,
                'reason' => $validated['reason'],
                'description' => $validated['description'] ?? null,
                'damage_date' => $validated['damage_date'],
                'source' => 'manual',
                'returned_from_transaction_id' => null,
            ]);

            // Kurangi stok batch untuk pencatatan kerusakan manual.
            $batch->remaining_quantity = $remainingBatch - $quantity;

            $batch->status = (float) $batch->remaining_quantity <= 0
                ? 'empty'
                : 'available';

            $batch->save();

            // Kurangi stok keseluruhan produk.
            $product->stock = $currentStock - $quantity;
            $product->save();

            // Catat transaksi stok keluar.
            $transactionDescription = 'Kerusakan Produk Jadi'
                . ' | Kode: ' . $damageCode
                . ' | Batch: ' . $batch->batch_code
                . ' | Alasan: ' . $reasonLabel;

            if (!empty($validated['description'])) {
                $transactionDescription .=
                    ' | Keterangan: ' . $validated['description'];
            }

            ProductStockTransaction::create([
                'product_id' => $product->id,
                'production_plan_id' => null,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $quantity,
                'unit' => 'Kg',
                'stock_quantity' => $quantity,
                'description' => $transactionDescription,
                'transaction_date' => $validated['damage_date'],
            ]);

            return [
                'damage_code' => $damage->damage_code,
                'quantity' => $quantity,
                'reason' => $reasonLabel,
                'batch_id' => $batch->id,
                'batch_code' => $batch->batch_code,
                'product_name' => $product->name,
            ];
        });

        $this->notifyOwners(
            'Kerusakan Produk Jadi',
            'Kerusakan produk ' . $damage['product_name'] .
                ' pada batch ' . $damage['batch_code'] .
                ' berhasil dicatat. Kode kerusakan: ' .
                $damage['damage_code'] .
                '. Jumlah: ' .
                number_format($damage['quantity'], 2, ',', '.') .
                ' Kg. Alasan: ' . $damage['reason'] . '.',
            route('owner.product-batches.show', $damage['batch_id'], false)
        );

        return redirect()
            ->route('product-batch-damages.index')
            ->with(
                'success',
                'Kerusakan produk berhasil dicatat. Stok batch, stok produk, dan riwayat transaksi stok telah diperbarui.'
            );
    }

    /**
     * Menampilkan detail satu catatan kerusakan produk jadi.
     */
    public function show(ProductBatchDamage $productBatchDamage)
    {
        $productBatchDamage->load([
            'batch.product',
            'user',
            'returnedFromTransaction',
        ]);

        $damage = $productBatchDamage;

        return view('product-batch-damages.show', compact('damage'));
    }

    /**
     * Mengirim notifikasi aktivitas kerusakan produk kepada Owner.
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
                'type' => 'product_batch_damage_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'product_damages',
                    'url' => $url,
                ],
            ]);
        }
    }
}
