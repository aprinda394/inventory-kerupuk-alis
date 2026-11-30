<?php

namespace App\Http\Controllers;

use App\Models\ProductionPlan;
use App\Models\QualityControl;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class QualityControlController extends Controller
{
    /**
     * Menampilkan halaman riwayat Quality Control.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:sesuai,sebagian_sesuai,tidak_sesuai',
            ],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Statistik Keseluruhan QC
        |--------------------------------------------------------------------------
        | Statistik tidak berubah ketika pengguna melakukan pencarian
        | atau memfilter tabel riwayat.
        */

        $baseQuery = QualityControl::query();

        $totalQualityControls = (clone $baseQuery)->count();

        $totalPassed = (clone $baseQuery)
            ->where('status', QualityControl::STATUS_SESUAI)
            ->count();

        $totalPartiallyPassed = (clone $baseQuery)
            ->where('status', QualityControl::STATUS_SEBAGIAN_SESUAI)
            ->count();

        $totalFailed = (clone $baseQuery)
            ->where('status', QualityControl::STATUS_TIDAK_SESUAI)
            ->count();

        $totalPassedQuantity = (float) (clone $baseQuery)
            ->sum('passed_quantity');

        $totalFailedQuantity = (float) (clone $baseQuery)
            ->sum('failed_quantity');

        $totalInspectedQuantity = round(
            $totalPassedQuantity + $totalFailedQuantity,
            2
        );

        $passPercentage = $totalInspectedQuantity > 0
            ? ($totalPassedQuantity / $totalInspectedQuantity) * 100
            : 0;

        $statusPercentages = [
            QualityControl::STATUS_SESUAI => $totalQualityControls > 0
                ? ($totalPassed / $totalQualityControls) * 100
                : 0,

            QualityControl::STATUS_SEBAGIAN_SESUAI => $totalQualityControls > 0
                ? ($totalPartiallyPassed / $totalQualityControls) * 100
                : 0,

            QualityControl::STATUS_TIDAK_SESUAI => $totalQualityControls > 0
                ? ($totalFailed / $totalQualityControls) * 100
                : 0,
        ];

        /*
        |--------------------------------------------------------------------------
        | Query Riwayat QC
        |--------------------------------------------------------------------------
        */

        $query = QualityControl::with([
            'productionPlan.product',
            'user',
        ]);

        // Pencarian berdasarkan produksi, produk, pemeriksa, dan catatan.
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {

                $builder->whereHas(
                    'productionPlan',
                    function ($productionQuery) use ($search) {

                        $productionQuery->where(
                            'production_code',
                            'like',
                            '%' . $search . '%'
                        );

                        $productionQuery->orWhere(
                            'planned_product_name',
                            'like',
                            '%' . $search . '%'
                        );

                        $productionQuery->orWhereHas(
                            'product',
                            function ($productQuery) use ($search) {

                                $productQuery->where(
                                    'name',
                                    'like',
                                    '%' . $search . '%'
                                );

                                $productQuery->orWhere(
                                    'code',
                                    'like',
                                    '%' . $search . '%'
                                );
                            }
                        );
                    }
                );

                $builder->orWhereHas(
                    'user',
                    function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );

                $builder->orWhere(
                    'notes',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        // Filter status QC.
        if ($status !== '') {
            $query->where('status', $status);
        }

        // Filter tanggal awal.
        if ($dateFrom) {
            $query->whereDate('inspected_at', '>=', $dateFrom);
        }

        // Filter tanggal akhir.
        if ($dateTo) {
            $query->whereDate('inspected_at', '<=', $dateTo);
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $qualityControls = $query
            ->orderByDesc('inspected_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('quality-controls.index', [
            'qualityControls' => $qualityControls,

            'totalQualityControls' => $totalQualityControls,
            'totalPassed' => $totalPassed,
            'totalPartiallyPassed' => $totalPartiallyPassed,
            'totalFailed' => $totalFailed,

            'totalPassedQuantity' => $totalPassedQuantity,
            'totalFailedQuantity' => $totalFailedQuantity,
            'totalInspectedQuantity' => $totalInspectedQuantity,

            'passPercentage' => $passPercentage,
            'statusPercentages' => $statusPercentages,

            'search' => $search,
            'status' => $status,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    /**
     * Menampilkan detail satu pemeriksaan QC.
     */
    public function show(QualityControl $qualityControl)
    {
        $qualityControl->load([
            'productionPlan.product',
            'user',
        ]);

        return view('quality-controls.show', [
            'qc' => $qualityControl,
        ]);
    }

    /**
     * Menyimpan hasil pemeriksaan Quality Control.
     */
    public function store(Request $request, ProductionPlan $productionPlan)
    {
        $validated = $request->validate([
            'passed_quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'passed_quantity.required' =>
                'Jumlah produk yang lolos wajib diisi.',

            'passed_quantity.numeric' =>
                'Jumlah produk yang lolos harus berupa angka.',

            'passed_quantity.decimal' =>
                'Jumlah produk maksimal menggunakan dua angka desimal.',

            'passed_quantity.min' =>
                'Jumlah produk yang lolos tidak boleh kurang dari 0.',

            'notes.max' =>
                'Catatan maksimal 2000 karakter.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Proses QC Dalam Database Transaction
        |--------------------------------------------------------------------------
        */

        $result = DB::transaction(function () use (
            $productionPlan,
            $validated
        ) {

            $plan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan hasil produksi sudah dicatat dan menunggu QC.
            if (
                $plan->status !== 'pending_qc' ||
                $plan->result_quantity === null ||
                (float) $plan->result_quantity <= 0
            ) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Hasil produksi harus dicatat terlebih dahulu dan berada dalam status Menunggu QC.',
                ]);
            }

            // Mencegah penambahan stok lebih dari satu kali.
            if ($plan->product_stock_added_at !== null) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Stok produk dari produksi ini sudah pernah ditambahkan.',
                ]);
            }

            // Mencegah pemeriksaan QC ganda.
            if ($plan->qualityControls()->exists()) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Hasil produksi ini sudah pernah diperiksa QC.',
                ]);
            }

            // Mencegah batch produksi ganda.
            if ($plan->productBatch()->exists()) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Riwayat hasil produksi dari produksi ini sudah pernah dibuat.',
                ]);
            }

            // Mencegah transaksi stok masuk ganda.
            if (
                $plan->productStockTransactions()
                    ->where('type', 'in')
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Transaksi stok masuk dari produksi ini sudah pernah dibuat.',
                ]);
            }

            // Pastikan satuan hasil produksi adalah Kg.
            if (
                $plan->planned_product_unit !== null &&
                strtolower($plan->planned_product_unit) !== 'kg'
            ) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Satuan hasil produksi harus menggunakan Kg.',
                ]);
            }

            $totalQuantity = round(
                (float) $plan->result_quantity,
                2
            );

            $passedQuantity = round(
                (float) $validated['passed_quantity'],
                2
            );

            // Jumlah lolos tidak boleh melebihi hasil produksi.
            if ($passedQuantity > $totalQuantity) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Jumlah produk yang lolos tidak boleh melebihi jumlah hasil produksi (' .
                        number_format($totalQuantity, 2, ',', '.') .
                        ' Kg).',
                ]);
            }

            $failedQuantity = round(
                $totalQuantity - $passedQuantity,
                2
            );

            $notes = trim($validated['notes'] ?? '');

            // Catatan wajib jika terdapat produk gagal QC.
            if ($failedQuantity > 0 && $notes === '') {
                throw ValidationException::withMessages([
                    'notes' =>
                        'Catatan kondisi produk wajib diisi jika terdapat produk yang tidak lolos QC.',
                ]);
            }

            // Menentukan status berdasarkan hasil pemeriksaan.
            if ($failedQuantity <= 0) {
                $status = QualityControl::STATUS_SESUAI;
            } elseif ($passedQuantity <= 0) {
                $status = QualityControl::STATUS_TIDAK_SESUAI;
            } else {
                $status = QualityControl::STATUS_SEBAGIAN_SESUAI;
            }

            // Pastikan produksi terhubung dengan produk.
            if (!$plan->product_id) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Produk hasil produksi belum terhubung dengan data produk.',
                ]);
            }

            // Kunci data produk selama proses penambahan stok.
            $product = Product::whereKey($plan->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'passed_quantity' =>
                        'Data produk hasil produksi tidak ditemukan.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Simpan Hasil Pemeriksaan QC
            |--------------------------------------------------------------------------
            */

            QualityControl::create([
                'production_plan_id' => $plan->id,
                'user_id' => Auth::id(),
                'status' => $status,
                'passed_quantity' => $passedQuantity,
                'failed_quantity' => $failedQuantity,
                'notes' => $notes !== '' ? $notes : null,
                'inspected_at' => now(),
            ]);

            $batch = null;

            /*
            |--------------------------------------------------------------------------
            | Penambahan Stok Produk yang Lolos QC
            |--------------------------------------------------------------------------
            */

            if ($passedQuantity > 0) {

                $product->stock = round(
                    (float) $product->stock + $passedQuantity,
                    2
                );

                $product->save();

                // Catat transaksi stok masuk.
                ProductStockTransaction::create([
                    'product_id' => $product->id,
                    'production_plan_id' => $plan->id,
                    'user_id' => Auth::id(),
                    'type' => 'in',
                    'quantity' => $passedQuantity,
                    'unit' => 'Kg',
                    'stock_quantity' => $passedQuantity,
                    'description' =>
                        'Hasil produksi lolos Quality Control ' .
                        $plan->production_code,
                    'transaction_date' => now()->toDateString(),
                ]);

                // Tentukan tanggal produksi.
                $productionDate = $plan->production_date
                    ? Carbon::parse($plan->production_date)
                    : now()->startOfDay();

                // Buat batch hanya jika ada produk yang lolos.
                $batch = ProductBatch::create([
                    'product_id' => $product->id,
                    'production_plan_id' => $plan->id,
                    'batch_code' => 'PROD-' . $plan->production_code,
                    'source' => 'production',
                    'production_date' => $productionDate->toDateString(),
                    'initial_quantity' => $passedQuantity,
                    'remaining_quantity' => $passedQuantity,
                    'status' => 'available',
                    'notes' =>
                        'Hasil produksi lolos Quality Control produksi ' .
                        $plan->production_code,
                ]);

                $plan->product_stock_added_at = now();
            }

            /*
            |--------------------------------------------------------------------------
            | Selesaikan Rencana Produksi
            |--------------------------------------------------------------------------
            */

            $plan->status = 'completed';
            $plan->save();

            return [
                'status' => $status,
                'passed_quantity' => $passedQuantity,
                'failed_quantity' => $failedQuantity,
                'production_code' => $plan->production_code,
                'product_name' => $product->name,
                'batch_id' => $batch?->id,
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | Pesan Hasil QC
        |--------------------------------------------------------------------------
        */

        $message = match ($result['status']) {

            QualityControl::STATUS_SESUAI =>
                'Hasil QC sesuai. Seluruh hasil produksi lolos, stok produk dan riwayat hasil produksi berhasil dibuat.',

            QualityControl::STATUS_SEBAGIAN_SESUAI =>
                'Hasil QC sebagian sesuai. Sebanyak ' .
                number_format(
                    $result['passed_quantity'],
                    2,
                    ',',
                    '.'
                ) .
                ' Kg berhasil ditambahkan ke stok dan riwayat hasil produksi.',

            QualityControl::STATUS_TIDAK_SESUAI =>
                'Hasil QC tidak sesuai. Seluruh hasil produksi gagal dan stok produk tidak bertambah.',
        };

        /*
        |--------------------------------------------------------------------------
        | Notifikasi kepada Owner
        |--------------------------------------------------------------------------
        */

        $notificationUrl = $result['batch_id']
            ? route(
                'owner.product-batches.show',
                $result['batch_id'],
                false
            )
            : route('owner.product-batches.index', [], false);

        $this->notifyOwners(
            'Hasil QC Produksi',
            'Produksi ' . $result['production_code'] .
                ' untuk produk ' . $result['product_name'] .
                ' telah diperiksa. ' . $message,
            $notificationUrl
        );

        return redirect()
            ->route('production-plans.show', $productionPlan)
            ->with('success', $message);
    }

    /**
     * Mengirim notifikasi aktivitas QC kepada seluruh Owner.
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
                'type' => 'quality_control_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'quality_control',
                    'url' => $url,
                ],
            ]);
        }
    }
}
