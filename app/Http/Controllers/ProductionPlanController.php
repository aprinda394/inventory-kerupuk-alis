<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\MaterialRequirement;
use App\Models\RawMaterial;
use App\Models\RawMaterialBatch;
use App\Models\RawMaterialBatchAllocation;
use App\Models\StockTransaction;
use App\Models\User;
use App\Models\MaterialPurchaseContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductionPlanController extends Controller
{
    /**
     * Menampilkan daftar instruksi produksi dari Owner.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:planned,in_progress,pending_qc,completed,cancelled',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';

        $ownerPlans = ProductionPlan::whereHas('user', function ($query) {
            $query->where('is_admin', false);
        });

        $productionPlans = (clone $ownerPlans)
            ->with([
                'product',
                'user',
                'qualityControls',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('production_code', 'like', '%' . $search . '%')
                        ->orWhere('planned_product_name', 'like', '%' . $search . '%')
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('code', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('production_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalPlans = (clone $ownerPlans)->count();
        $planned = (clone $ownerPlans)->where('status', 'planned')->count();
        $inProgress = (clone $ownerPlans)->where('status', 'in_progress')->count();
        $pendingQc = (clone $ownerPlans)->where('status', 'pending_qc')->count();
        $completed = (clone $ownerPlans)->where('status', 'completed')->count();
        $cancelled = (clone $ownerPlans)->where('status', 'cancelled')->count();

        return view('production-plans.index', compact(
            'productionPlans',
            'search',
            'status',
            'totalPlans',
            'planned',
            'inProgress',
            'pendingQc',
            'completed',
            'cancelled'
        ));
    }

    /**
     * Admin tidak membuat instruksi produksi sendiri.
     */
    public function create()
    {
        return redirect()
            ->route('production-plans.index')
            ->with(
                'info',
                'Instruksi produksi dikirim oleh Owner. Silakan periksa daftar instruksi masuk.'
            );
    }

    /**
     * Admin tidak dapat membuat instruksi produksi sendiri.
     */
    public function store(Request $request)
    {
        return redirect()
            ->route('production-plans.index')
            ->with(
                'error',
                'Admin tidak dapat membuat instruksi produksi sendiri. Silakan menunggu instruksi dari Owner.'
            );
    }

    /**
     * Menampilkan detail produksi.
     */
    public function show(ProductionPlan $productionPlan)
    {
        $productionPlan->load([
            'product',
            'productionContact',
            'materialRequirements.rawMaterial',
            'qualityControls.user',
            'rawMaterialStockTransactions.rawMaterial',
            'rawMaterialStockTransactions.batchAllocations.batch.rawMaterial',
        ]);

        /*
         * Mengambil kontak Petugas Produksi yang aktif.
         *
         * Admin hanya menghubungi petugas melalui WhatsApp.
         * Petugas Produksi menentukan sendiri bahan baku yang dibawa.
         * Admin belum melakukan pencatatan bahan baku pada tahap ini.
         */
        $productionContacts = MaterialPurchaseContact::query()
            ->produksi()
            ->aktif()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'whatsapp_number',
            ]);

        return view('production-plans.show', compact(
            'productionPlan',
            'productionContacts'
        ));
    }

    /**
     * Admin tidak diperbolehkan mengedit instruksi produksi Owner.
     */
    public function edit(ProductionPlan $productionPlan)
    {
        return redirect()
            ->route('production-plans.show', $productionPlan)
            ->with('error', 'Admin tidak memiliki akses untuk mengedit instruksi produksi. Perubahan instruksi menjadi kewenangan Owner sebelum proses dikonfirmasi.');
    }

    /**
     * Admin tidak diperbolehkan memperbarui instruksi produksi Owner.
     */
    public function update(Request $request, ProductionPlan $productionPlan)
    {
        return redirect()
            ->route('production-plans.show', $productionPlan)
            ->with('error', 'Admin tidak memiliki akses untuk mengubah instruksi produksi.');
    }

    /**
     * Konfirmasi manual setelah Admin benar-benar mengirim pesan melalui WhatsApp.
     * Pembukaan WhatsApp saja tidak mengubah status produksi.
     */
    public function markWhatsappSent(Request $request, ProductionPlan $productionPlan)
    {
        $validated = $request->validate([
            'production_contact_id' => [
                'required',
                'integer',
                'exists:material_purchase_contacts,id',
            ],
        ], [
            'production_contact_id.required' => 'Pilih Petugas Produksi terlebih dahulu.',
            'production_contact_id.exists' => 'Kontak Petugas Produksi tidak ditemukan.',
        ]);

        $result = DB::transaction(function () use ($productionPlan, $validated) {
            $plan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$plan->user || $plan->user->is_admin) {
                abort(404);
            }

            if ($plan->status !== 'planned' || $plan->whatsapp_sent_at !== null) {
                throw ValidationException::withMessages([
                    'whatsapp_sent' => 'Konfirmasi WhatsApp hanya dapat dilakukan satu kali ketika instruksi masih berstatus Direncanakan.',
                ]);
            }

            $contact = MaterialPurchaseContact::query()
                ->whereKey($validated['production_contact_id'])
                ->where('contact_type', 'produksi')
                ->where('is_active', true)
                ->first();

            if (!$contact) {
                throw ValidationException::withMessages([
                    'production_contact_id' => 'Petugas yang dipilih tidak aktif atau bukan Petugas Produksi.',
                ]);
            }

            $plan->material_purchase_contact_id = $contact->id;
            $plan->whatsapp_sent_at = now();
            $plan->status = 'in_progress';
            $plan->save();

            return [
                'id' => $plan->id,
                'production_code' => $plan->production_code,
                'product_name' => $plan->planned_product_name,
                'contact_name' => $contact->name,
            ];
        });

        $this->notifyOwners(
            'Instruksi Produksi Telah Dikirim',
            'Admin telah mengonfirmasi bahwa instruksi produksi ' .
                $result['production_code'] . ' untuk produk ' .
                $result['product_name'] .
                ' telah dikirim melalui WhatsApp kepada Petugas Produksi ' .
                $result['contact_name'] . '. Status produksi sekarang Sedang Berjalan.',
            route('owner.production.show', $result['id'], false)
        );

        return redirect()
            ->route('production-plans.show', $result['id'])
            ->with('success', 'Pengiriman instruksi WhatsApp kepada ' . $result['contact_name'] . ' telah dikonfirmasi. Status produksi berubah menjadi Sedang Berjalan.');
    }

    /**
     * Mencatat hasil produksi setelah bahan baku dikeluarkan.
     *
     * Pengeluaran bahan baku dan alokasi FIFO dilakukan saat Admin
     * menyimpan daftar bahan yang dibawa melalui MaterialRequirementController.
     *
     * Method ini hanya memvalidasi catatan pengeluaran, menyimpan hasil produksi,
     * lalu mengubah status menjadi pending_qc.
     *
     * Tidak ada pengurangan stok bahan baku di sini.
     */
    public function complete(Request $request, ProductionPlan $productionPlan)
    {
        $validated = $request->validate([
            'result_quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
            ],
        ], [
            'result_quantity.required' => 'Jumlah hasil produksi wajib diisi.',
            'result_quantity.numeric' => 'Jumlah hasil produksi harus berupa angka.',
            'result_quantity.decimal' => 'Hasil produksi maksimal menggunakan dua angka desimal.',
            'result_quantity.min' => 'Jumlah hasil produksi minimal 0,01 Kg.',
        ]);

        $result = DB::transaction(function () use ($productionPlan, $validated) {
            $plan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Produksi hanya dapat diselesaikan jika bahan sudah dikeluarkan.
             */
            if (
                $plan->material_stock_deducted_at === null ||
                $plan->product_stock_added_at !== null ||
                !in_array($plan->status, ['in_progress'], true)
            ) {
                throw ValidationException::withMessages([
                    'result_quantity' =>
                        'Hasil produksi hanya dapat dicatat setelah bahan baku dikeluarkan dan status produksi sedang berjalan.',
                ]);
            }

            /*
             * Ambil kebutuhan bahan baku.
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
                    'result_quantity' =>
                        'Belum ada catatan bahan baku yang dikeluarkan untuk produksi ini.',
                ]);
            }

            /*
             * Pastikan setiap kebutuhan bahan sudah memiliki transaksi
             * stok keluar yang terhubung dengan produksi ini.
             *
             * Stok tidak dikurangi ulang di method ini.
             */
            $outgoingTransactions = StockTransaction::query()
                ->where('production_plan_id', $plan->id)
                ->where('type', 'out')
                ->get()
                ->groupBy('raw_material_id');

            foreach ($requirements->groupBy('raw_material_id') as $rawMaterialId => $materialRequirements) {
                $rawMaterial = RawMaterial::find($rawMaterialId);

                if (!$rawMaterial) {
                    throw ValidationException::withMessages([
                        'result_quantity' =>
                            'Salah satu bahan baku tidak ditemukan. Periksa kembali data produksi.',
                    ]);
                }

                $requiredQuantity = round(
                    (float) $materialRequirements->sum('required_quantity'),
                    2
                );

                $transactions = $outgoingTransactions->get(
                    $rawMaterialId,
                    collect()
                );

                $deductedQuantity = round(
                    (float) $transactions->sum('quantity'),
                    2
                );

                if (abs($deductedQuantity - $requiredQuantity) > 0.009) {
                    throw ValidationException::withMessages([
                        'result_quantity' =>
                            'Catatan pengeluaran bahan baku "' . $rawMaterial->name .
                            '" belum sesuai. Jumlah yang tercatat keluar: ' .
                            number_format($deductedQuantity, 2, ',', '.') .
                            ', sedangkan jumlah bahan yang dicatat: ' .
                            number_format($requiredQuantity, 2, ',', '.') .
                            '. Periksa kembali pencatatan bahan sebelum menyimpan hasil produksi.',
                    ]);
                }

                /*
                 * Pastikan seluruh transaksi keluar memiliki alokasi batch FIFO.
                 */
                foreach ($transactions as $transaction) {
                    $allocationQuantity = round(
                        (float) $transaction->batchAllocations()->sum('quantity'),
                        2
                    );

                    if (abs($allocationQuantity - (float) $transaction->quantity) > 0.009) {
                        throw ValidationException::withMessages([
                            'result_quantity' =>
                                'Alokasi batch FIFO untuk bahan baku "' . $rawMaterial->name .
                                '" belum sesuai dengan transaksi stok keluar. Periksa riwayat batch sebelum melanjutkan.',
                        ]);
                    }
                }
            }

            /*
             * Pastikan produk tujuan sudah terdaftar.
             */
            $product = null;

            if ($plan->product_id !== null) {
                $product = Product::whereKey($plan->product_id)
                    ->lockForUpdate()
                    ->first();
            }

            if (!$product) {
                $matchingProducts = Product::where(
                    'name',
                    trim($plan->planned_product_name)
                )
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($matchingProducts->count() > 1) {
                    throw ValidationException::withMessages([
                        'result_quantity' =>
                            'Ditemukan beberapa produk dengan nama "' .
                            $plan->planned_product_name .
                            '". Periksa data produk agar hasil produksi tidak terhubung ke produk yang salah.',
                    ]);
                }

                $product = $matchingProducts->first();
            }

            if (!$product) {
                throw ValidationException::withMessages([
                    'result_quantity' =>
                        'Produk "' . $plan->planned_product_name .
                        '" belum terdaftar di menu Produk Jadi. Tambahkan produk terlebih dahulu sebelum menyelesaikan produksi.',
                ]);
            }

            $resultQuantity = round(
                (float) $validated['result_quantity'],
                2
            );

            /*
             * Stok produk belum bertambah sebelum hasil lolos QC.
             *
             * material_stock_deducted_at tidak diubah karena pengeluaran
             * sudah dilakukan saat pencatatan bahan baku.
             */
            $plan->product_id = $product->id;
            $plan->planned_product_unit = 'kg';
            $plan->result_quantity = $resultQuantity;
            $plan->status = 'pending_qc';
            $plan->save();

            return [
                'id' => $plan->id,
                'production_code' => $plan->production_code,
                'product_name' => $product->name,
                'result_quantity' => $resultQuantity,
                'target_quantity' => $plan->target_quantity,
            ];
        });

        $this->notifyOwners(
            'Hasil Produksi Menunggu QC',
            'Hasil produksi ' . $result['production_code'] .
                ' untuk produk ' . $result['product_name'] .
                ' telah dicatat sebanyak ' .
                number_format((float) $result['result_quantity'], 2, ',', '.') .
                ' Kg. Pengeluaran bahan baku sebelumnya sudah tercatat menggunakan FIFO. Produksi menunggu pemeriksaan Quality Control.',
            route('owner.production.show', $result['id'], false)
        );

        return redirect()
            ->route('production-plans.show', $productionPlan)
            ->with(
                'success',
                'Hasil produksi berhasil dicatat. Pengeluaran bahan baku tidak diulang karena sudah tercatat saat bahan disimpan. Produksi sekarang menunggu pemeriksaan Quality Control.'
            );
    }

    /**
     * Membuat kode produksi otomatis.
     */
    private function generateProductionCode(): string
    {
        $lastCode = ProductionPlan::query()
            ->whereRaw("production_code REGEXP '^[0-9]+$'")
            ->orderByRaw('CAST(production_code AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->value('production_code');

        $nextNumber = ((int) $lastCode) + 1;

        return str_pad(
            (string) $nextNumber,
            3,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Menghapus produksi yang masih direncanakan.
     */
    public function destroy(ProductionPlan $productionPlan)
    {
        $deletedPlan = DB::transaction(function () use ($productionPlan) {
            $plan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $plan->status !== 'planned' ||
                $plan->isMaterialStockDeducted() ||
                $plan->isProductStockAdded()
            ) {
                throw ValidationException::withMessages([
                    'production_plan' =>
                        'Rencana produksi hanya dapat dihapus jika statusnya masih Direncanakan dan stok bahan baku belum dikurangi.',
                ]);
            }

            $data = [
                'production_code' => $plan->production_code,
                'product_name' => $plan->planned_product_name,
            ];

            $plan->delete();

            return $data;
        });

        $this->notifyOwners(
            'Rencana Produksi Dihapus',
            'Rencana produksi ' . $deletedPlan['production_code'] .
                ' untuk produk ' . $deletedPlan['product_name'] .
                ' telah dihapus.',
            route('owner.production.index', [], false)
        );

        return redirect()
            ->route('production-plans.index')
            ->with('success', 'Perencanaan produksi berhasil dihapus.');
    }

    /**
     * Mengirim notifikasi aktivitas produksi kepada seluruh Owner.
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
                'type' => 'production_plan_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'production',
                    'url' => $url,
                ],
            ]);
        }
    }

    /**
     * Mengubah status produksi menjadi label.
     */
    private function statusLabel(string $status): string
    {
        return match ($status) {
            'planned' => 'Direncanakan',
            'in_progress' => 'Sedang Berjalan',
            'pending_qc' => 'Menunggu QC',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $status,
        };
    }
}
