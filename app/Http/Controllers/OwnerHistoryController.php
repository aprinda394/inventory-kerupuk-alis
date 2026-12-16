<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Models\ProductStockTransaction;
use App\Models\MaterialPurchaseRequest;
use App\Models\ProductionPlan;
use App\Models\QualityControl;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class OwnerHistoryController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // VALIDASI FILTER
        // ==========================================

        $validated = $request->validate([
            'category' => [
                'nullable',
                'in:bahan_baku,produk_jadi,pembelian,penerimaan,produksi,quality_control',
            ],
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
            'date_from' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        $category = $validated['category'] ?? null;
        $search = trim($validated['search'] ?? '');
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;

        $activities = collect();

        // Format angka untuk tampilan.
        $formatNumber = function ($value) {
            return number_format(
                (float) $value,
                2,
                ',',
                '.'
            );
        };


        // ==========================================
        // RIWAYAT TRANSAKSI BAHAN BAKU
        // ==========================================

        $rawMaterialTransactions = StockTransaction::with([
            'rawMaterial',
            'user',
        ])->get();

        foreach ($rawMaterialTransactions as $transaction) {
            $activities->push([
                'date' => $transaction->transaction_date,
                'created_at' => $transaction->created_at,

                'category' => 'bahan_baku',
                'category_label' => 'Stok Bahan Baku',

                'title' => $transaction->type === 'in'
                    ? 'Barang Masuk'
                    : 'Barang Keluar',

                'description' => $transaction->description,

                'item' => $transaction->rawMaterial?->name ?? '-',

                'quantity' => $formatNumber(
                    $transaction->quantity
                ),

                'unit' => $transaction->rawMaterial?->unit ?? '',

                'stock_quantity' => null,

                'status' => $transaction->type === 'in'
                    ? 'Masuk'
                    : 'Keluar',

                'user' => $transaction->user?->name ?? '-',
            ]);
        }


        // ==========================================
        // RIWAYAT TRANSAKSI PRODUK JADI
        // ==========================================

        $productTransactions = ProductStockTransaction::with([
            'product',
            'user',
            'productionPlan',
            'cancelledBy',
        ])->get();

        foreach ($productTransactions as $transaction) {
            $description = $transaction->description ?? '';

            // Informasi kode produksi.
            if ($transaction->productionPlan?->production_code) {
                $description .= ($description !== '' ? "\n" : '')
                    . 'Kode produksi: '
                    . $transaction->productionPlan->production_code;
            }

            // Informasi pembatalan.
            if ($transaction->is_cancelled) {
                $description .= ($description !== '' ? "\n" : '')
                    . 'Alasan pembatalan: '
                    . (
                        $transaction->cancellation_reason
                        ?: 'Tidak dicantumkan'
                    );

                $description .= "\nDibatalkan oleh: "
                    . ($transaction->cancelledBy?->name ?? '-');
            }

            // Stok produk jadi disimpan dalam Kg.
            // Jika data lama belum memiliki stock_quantity,
            // lakukan konversi berdasarkan satuan transaksi.
            $unit = strtolower(trim($transaction->unit ?? 'kg'));

            $quantity = (float) $transaction->quantity;

            $stockQuantity = $transaction->stock_quantity;

            if ($stockQuantity === null) {
                $stockQuantity = match ($unit) {
                    'pcs' => $quantity * 0.2,
                    'bal' => $quantity * 5,
                    default => $quantity,
                };
            }

            $activities->push([
                'date' => $transaction->transaction_date,
                'created_at' => $transaction->created_at,

                'category' => 'produk_jadi',
                'category_label' => 'Stok Produk Jadi',

                'title' => $transaction->is_cancelled
                    ? 'Transaksi Produk Dibatalkan'
                    : (
                        $transaction->type === 'in'
                            ? 'Stok Produk Masuk'
                            : 'Distribusi Produk'
                    ),

                'description' => $description,

                'item' => $transaction->product?->name ?? '-',

                'quantity' => $formatNumber(
                    $transaction->quantity
                ),

                'unit' => $transaction->unit ?? 'Kg',

                'stock_quantity' => $formatNumber(
                    $stockQuantity
                ),

                'status' => $transaction->is_cancelled
                    ? 'Dibatalkan'
                    : (
                        $transaction->type === 'in'
                            ? 'Masuk'
                            : 'Keluar'
                    ),

                'user' => $transaction->user?->name ?? '-',
            ]);
        }


        // ==========================================
        // RIWAYAT PENGAJUAN DAN PENERIMAAN
        // ==========================================

        $purchaseRequests = MaterialPurchaseRequest::with([
            'requestedBy',
            'reviewedBy',
            'receivedBy',
            'materialPurchaseContact',
            'items.rawMaterial',
        ])->get();

        foreach ($purchaseRequests as $purchaseRequest) {
            $itemNames = $purchaseRequest->items
                ->map(function ($item) {
                    return $item->rawMaterial?->name ?? '-';
                })
                ->unique()
                ->implode(', ');

            $itemDetails = $purchaseRequest->items
                ->map(function ($item) use ($formatNumber) {
                    return ($item->rawMaterial?->name ?? '-')
                        . ': '
                        . $formatNumber($item->requested_quantity)
                        . ' '
                        . ($item->unit ?? '');
                })
                ->implode("\n");

            // Nama petugas pembeli dari relasi atau snapshot kontak.
            $purchaseContactName = $purchaseRequest->contact_name
                ?: $purchaseRequest->materialPurchaseContact?->name;

            $purchaseDescription = [];

            if ($purchaseContactName) {
                $purchaseDescription[] =
                    'Petugas Pembeli Bahan Baku: '
                    . $purchaseContactName;
            }

            if ($purchaseRequest->request_notes) {
                $purchaseDescription[] =
                    'Catatan pengajuan: '
                    . $purchaseRequest->request_notes;
            }

            if ($purchaseRequest->review_notes) {
                $purchaseDescription[] =
                    'Catatan Owner: '
                    . $purchaseRequest->review_notes;
            }

            if ($itemDetails !== '') {
                $purchaseDescription[] =
                    "Rincian permintaan:\n"
                    . $itemDetails;
            }

            // Pengguna disesuaikan dengan status pengajuan.
            $requestUser = match ($purchaseRequest->status) {
                'approved', 'rejected' =>
                    $purchaseRequest->reviewedBy?->name
                    ?? $purchaseRequest->requestedBy?->name
                    ?? '-',

                'completed' =>
                    $purchaseRequest->receivedBy?->name
                    ?? $purchaseRequest->requestedBy?->name
                    ?? '-',

                default =>
                    $purchaseRequest->requestedBy?->name ?? '-',
            };

            // Aktivitas pengajuan pembelian.
            $activities->push([
                'date' => $purchaseRequest->updated_at,
                'created_at' => $purchaseRequest->created_at,

                'category' => 'pembelian',
                'category_label' => 'Pengajuan Pembelian',

                'title' => 'Pengajuan '
                    . $purchaseRequest->request_code,

                'description' => implode(
                    "\n\n",
                    $purchaseDescription
                ),

                'item' => $itemNames ?: '-',

                'quantity' => '-',
                'unit' => '',
                'stock_quantity' => null,

                'status' => match ($purchaseRequest->status) {
                    'pending' => 'Menunggu Persetujuan',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'completed' => 'Selesai Diterima',
                    default => ucfirst($purchaseRequest->status),
                },

                'user' => $requestUser,
            ]);


            // ==========================================
            // RIWAYAT PENERIMAAN BAHAN BAKU
            // SATU PENGAJUAN = SATU AKTIVITAS PENERIMAAN
            // ==========================================

            $receivedItems = $purchaseRequest->items
                ->filter(function ($item) {
                    return $item->received_quantity !== null;
                });

            if ($receivedItems->isNotEmpty()) {
                $receivingDescription = [];

                // Nama petugas pembeli.
                if ($purchaseContactName) {
                    $receivingDescription[] =
                        'Petugas Pembeli Bahan Baku: '
                        . $purchaseContactName;
                }

                $receivingDescription[] = 'Rincian penerimaan:';

                $hasShortage = false;

                // Gabungkan seluruh bahan baku dalam satu aktivitas.
                foreach ($receivedItems as $receivedItem) {
                    $materialName = $receivedItem->rawMaterial?->name ?? '-';

                    $unit = $receivedItem->unit ?? '';

                    $shortage = $receivedItem->shortage_quantity;

                    if ($shortage === null) {
                        $shortage = max(
                            0,
                            (float) $receivedItem->requested_quantity
                            - (float) $receivedItem->received_quantity
                        );
                    }

                    if ((float) $shortage > 0) {
                        $hasShortage = true;
                    }

                    // Nama bahan baku dan jumlah diterima.
                    $receivingDescription[] =
                        $materialName
                        . ': '
                        . $formatNumber($receivedItem->received_quantity)
                        . ' ' . $unit
                        . ' (Diminta: '
                        . $formatNumber($receivedItem->requested_quantity)
                        . ' ' . $unit . ')';

                    // Informasi kekurangan jika ada.
                    if ((float) $shortage > 0) {
                        $receivingDescription[] =
                            '  Kekurangan: '
                            . $formatNumber($shortage)
                            . ' ' . $unit;
                    }

                    // Catatan penerimaan setiap bahan baku.
                    if ($receivedItem->receiving_notes) {
                        $receivingDescription[] =
                            '  Catatan: '
                            . $receivedItem->receiving_notes;
                    }
                }

                // Hanya satu aktivitas untuk seluruh item diterima.
                $activities->push([
                    'date' => $purchaseRequest->updated_at,
                    'created_at' => $purchaseRequest->updated_at,

                    'category' => 'penerimaan',
                    'category_label' => 'Penerimaan Bahan Baku',

                    'title' => 'Penerimaan '
                        . $purchaseRequest->request_code,

                    'description' => implode(
                        "\n",
                        $receivingDescription
                    ),

                    'item' => $receivedItems->count()
                        . ' bahan baku',

                    'quantity' => '-',
                    'unit' => '',
                    'stock_quantity' => null,

                    'status' => $hasShortage
                        ? 'Ada Kekurangan'
                        : 'Diterima',

                    'user' => $purchaseRequest->receivedBy?->name
                        ?? '-',
                ]);
            }
        }


        // ==========================================
        // RIWAYAT PRODUKSI
        // ==========================================

        $productionPlans = ProductionPlan::with([
            'product',
            'user',
            'productionContact',
        ])->get();

        foreach ($productionPlans as $plan) {
            $productionDescription = [];

            if ($plan->productionContact?->name) {
                $productionDescription[] =
                    'Petugas Produksi: '
                    . $plan->productionContact->name;
            }

            $productionDescription[] =
                'Target produksi: '
                . $formatNumber($plan->target_quantity)
                . ' Kg';

            if ($plan->result_quantity !== null) {
                $productionDescription[] =
                    'Hasil produksi: '
                    . $formatNumber($plan->result_quantity)
                    . ' Kg';
            }

            $activities->push([
                'date' => $plan->production_date,
                'created_at' => $plan->updated_at,

                'category' => 'produksi',
                'category_label' => 'Produksi',

                'title' => 'Produksi '
                    . $plan->production_code,

                'description' => implode(
                    "\n",
                    $productionDescription
                ),

                'item' => $plan->product?->name
                    ?? $plan->planned_product_name
                    ?? '-',

                'quantity' => $formatNumber(
                    $plan->result_quantity
                    ?? $plan->target_quantity
                ),

                'unit' => 'Kg',

                'stock_quantity' => null,

                'status' => match ($plan->status) {
                    'planned' => 'Direncanakan',
                    'in_progress' => 'Berlangsung',
                    'pending_qc' => 'Menunggu QC',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($plan->status),
                },

                'user' => $plan->user?->name ?? '-',
            ]);
        }


        // ==========================================
        // RIWAYAT QUALITY CONTROL
        // ==========================================

        $qualityControls = QualityControl::with([
            'productionPlan.product',
            'user',
        ])->get();

        foreach ($qualityControls as $qc) {
            $plan = $qc->productionPlan;

            $qcDescription = [];

            $qcDescription[] =
                'Jumlah lolos: '
                . $formatNumber($qc->passed_quantity)
                . ' Kg';

            $qcDescription[] =
                'Jumlah tidak lolos: '
                . $formatNumber($qc->failed_quantity)
                . ' Kg';

            if ($qc->notes) {
                $qcDescription[] =
                    'Catatan QC: '
                    . $qc->notes;
            }

            $activities->push([
                'date' => $qc->inspected_at,
                'created_at' => $qc->created_at,

                'category' => 'quality_control',
                'category_label' => 'Quality Control',

                'title' => 'Pemeriksaan QC '
                    . ($plan?->production_code ?? ''),

                'description' => implode(
                    "\n",
                    $qcDescription
                ),

                'item' => $plan?->product?->name ?? '-',

                'quantity' => $formatNumber(
                    $qc->passed_quantity
                ),

                'unit' => 'Kg Lolos',

                'stock_quantity' => null,

                'status' => match ($qc->status) {
                    'sesuai' => 'Sesuai',
                    'sebagian_sesuai' => 'Sebagian Sesuai',
                    'tidak_sesuai' => 'Tidak Sesuai',
                    default => ucfirst($qc->status),
                },

                'user' => $qc->user?->name ?? '-',
            ]);
        }


        // ==========================================
        // FILTER KATEGORI
        // ==========================================

        if ($category) {
            $activities = $activities->where(
                'category',
                $category
            );
        }


        // ==========================================
        // FILTER PENCARIAN
        // ==========================================

        if ($search !== '') {
            $keyword = mb_strtolower($search);

            $activities = $activities->filter(
                function ($activity) use ($keyword) {
                    $searchable = mb_strtolower(
                        implode(' ', [
                            $activity['title'] ?? '',
                            $activity['description'] ?? '',
                            $activity['item'] ?? '',
                            $activity['status'] ?? '',
                            $activity['user'] ?? '',
                        ])
                    );

                    return str_contains(
                        $searchable,
                        $keyword
                    );
                }
            );
        }


        // ==========================================
        // FILTER TANGGAL
        // ==========================================

        if ($dateFrom) {
            $activities = $activities->filter(
                function ($activity) use ($dateFrom) {
                    if (!$activity['date']) {
                        return false;
                    }

                    return Carbon::parse($activity['date'])
                        ->toDateString() >= $dateFrom;
                }
            );
        }

        if ($dateTo) {
            $activities = $activities->filter(
                function ($activity) use ($dateTo) {
                    if (!$activity['date']) {
                        return false;
                    }

                    return Carbon::parse($activity['date'])
                        ->toDateString() <= $dateTo;
                }
            );
        }


        // ==========================================
        // URUTKAN AKTIVITAS TERBARU
        // ==========================================

        $activities = $activities
            ->sortByDesc(function ($activity) {
                $date = $activity['date']
                    ? Carbon::parse($activity['date'])->timestamp
                    : 0;

                $createdAt = $activity['created_at']
                    ? Carbon::parse($activity['created_at'])->timestamp
                    : 0;

                return sprintf(
                    '%020d-%020d',
                    $date,
                    $createdAt
                );
            })
            ->values();


        // ==========================================
        // PAGINATION
        // ==========================================

        $perPage = 15;

        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $history = new LengthAwarePaginator(
            $activities
                ->forPage($currentPage, $perPage)
                ->values(),

            $activities->count(),

            $perPage,

            $currentPage,

            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );


        // ==========================================
        // TAMPILKAN RIWAYAT OWNER
        // ==========================================

        return view('owner.history.index', [
            'history' => $history,
            'totalActivities' => $activities->count(),
            'selectedCategory' => $category,
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}
