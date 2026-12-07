<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OwnerProductionController extends Controller
{
    /**
     * Menampilkan daftar instruksi dan monitoring produksi Owner.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:planned,in_progress,pending_qc,monitoring_completed,completed,cancelled',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? null;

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
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            // Tetap urut berdasarkan tanggal produksi.
            ->orderByDesc('production_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalPlans = (clone $ownerPlans)->count();
        $planned = (clone $ownerPlans)->where('status', 'planned')->count();
        $inProgress = (clone $ownerPlans)->where('status', 'in_progress')->count();
        $pendingQC = (clone $ownerPlans)->where('status', 'pending_qc')->count();
        $completed = (clone $ownerPlans)->where('status', 'completed')->count();
        $cancelled = (clone $ownerPlans)->where('status', 'cancelled')->count();

        return view('owner.production.index', compact(
            'productionPlans',
            'search',
            'status',
            'totalPlans',
            'planned',
            'inProgress',
            'pendingQC',
            'completed',
            'cancelled'
        ));
    }

    /**
     * Form untuk membuat instruksi produksi.
     */
    public function create()
    {
        $products = Product::query()
            ->select('id', 'code', 'name')
            ->orderBy('name')
            ->get();

        return view('owner.production.create', compact('products'));
    }

    /**
     * Menyimpan instruksi produksi dari Owner.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'target_quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
            ],
            'production_date' => [
                'required',
                'date',
            ],
            'owner_instruction' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'product_id.required' => 'Silakan pilih produk yang akan diproduksi.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'target_quantity.required' => 'Target produksi wajib diisi.',
            'target_quantity.numeric' => 'Target produksi harus berupa angka.',
            'target_quantity.decimal' => 'Target produksi maksimal menggunakan dua angka desimal.',
            'target_quantity.min' => 'Target produksi minimal 0,01 Kg.',
            'production_date.required' => 'Tanggal produksi wajib diisi.',
            'production_date.date' => 'Tanggal produksi tidak valid.',
            'owner_instruction.max' => 'Instruksi tambahan maksimal 2.000 karakter.',
        ]);

        $productionPlan = DB::transaction(function () use ($validated) {

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $productionCode = $this->generateProductionCode();

            return ProductionPlan::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'planned_product_name' => $product->name,
                'planned_product_unit' => 'kg',
                'production_code' => $productionCode,
                'target_quantity' => $validated['target_quantity'],
                'owner_instruction' => !empty($validated['owner_instruction'])
                    ? trim($validated['owner_instruction'])
                    : null,
                'production_date' => $validated['production_date'],
                'status' => 'planned',
            ]);
        });

        $this->notifyAdmins(
            'Instruksi Produksi Baru',
            'Owner mengirim instruksi produksi ' .
                $productionPlan->production_code .
                ' untuk produk ' .
                $productionPlan->planned_product_name .
                ' dengan target ' .
                number_format(
                    (float) $productionPlan->target_quantity,
                    2,
                    ',',
                    '.'
                ) .
                ' Kg. Silakan periksa detail instruksi produksi.',
            route('production-plans.show', $productionPlan->id, false)
        );

        return redirect()
            ->route('owner.production.show', $productionPlan)
            ->with(
                'success',
                'Instruksi produksi berhasil dikirim. Admin telah menerima notifikasi.'
            );
    }

    /**
     * Detail monitoring produksi Owner.
     */
    public function show(ProductionPlan $productionPlan)
    {
        abort_unless(
            $productionPlan->user && !$productionPlan->user->is_admin,
            404
        );

        $productionPlan->load([
            'product',
            'user',
            'materialRequirements.rawMaterial',
            'qualityControls.user',
            'rawMaterialStockTransactions.rawMaterial',
            'rawMaterialStockTransactions.batchAllocations.batch.rawMaterial',
        ]);

        $canEditInstruction = $productionPlan->status === 'planned'
            && $productionPlan->whatsapp_sent_at === null
            && $productionPlan->material_stock_deducted_at === null
            && $productionPlan->product_stock_added_at === null;

        $products = $canEditInstruction
            ? Product::query()->select('id', 'code', 'name')->orderBy('name')->get()
            : collect();

        return view('owner.production.show', compact(
            'productionPlan',
            'products',
            'canEditInstruction'
        ));
    }

    /**
     * Membatalkan instruksi produksi oleh Owner.
     *
     * Pembatalan hanya diperbolehkan jika:
     * - Instruksi memang dibuat oleh Owner yang sedang login.
     * - Status masih planned.
     * - WhatsApp belum dikonfirmasi terkirim.
     * - Belum ada pengurangan stok bahan baku.
     * - Belum ada penambahan stok produk jadi.
     */
    /**
     * Memperbarui instruksi produksi oleh Owner sebelum WhatsApp dikonfirmasi.
     */
    public function update(Request $request, ProductionPlan $productionPlan)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'target_quantity' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'production_date' => ['required', 'date'],
            'owner_instruction' => ['nullable', 'string', 'max:2000'],
        ], [
            'product_id.required' => 'Silakan pilih produk yang akan diproduksi.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'target_quantity.required' => 'Target produksi wajib diisi.',
            'target_quantity.numeric' => 'Target produksi harus berupa angka.',
            'target_quantity.decimal' => 'Target produksi maksimal menggunakan dua angka desimal.',
            'target_quantity.min' => 'Target produksi minimal 0,01 Kg.',
            'production_date.required' => 'Tanggal produksi wajib diisi.',
            'production_date.date' => 'Tanggal produksi tidak valid.',
            'owner_instruction.max' => 'Instruksi tambahan maksimal 2.000 karakter.',
        ]);

        $updatedPlan = DB::transaction(function () use ($productionPlan, $validated) {
            $lockedPlan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $lockedPlan->user_id !== (int) Auth::id()
                || !$lockedPlan->user
                || $lockedPlan->user->is_admin
            ) {
                abort(404);
            }

            if (
                $lockedPlan->status !== 'planned'
                || $lockedPlan->whatsapp_sent_at !== null
                || $lockedPlan->material_stock_deducted_at !== null
                || $lockedPlan->product_stock_added_at !== null
            ) {
                throw ValidationException::withMessages([
                    'production' => 'Instruksi hanya dapat diedit selama status masih Direncanakan dan Admin belum mengonfirmasi pengiriman WhatsApp.',
                ]);
            }

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPlan->update([
                'product_id' => $product->id,
                'planned_product_name' => $product->name,
                'planned_product_unit' => 'kg',
                'target_quantity' => $validated['target_quantity'],
                'production_date' => $validated['production_date'],
                'owner_instruction' => filled($validated['owner_instruction'] ?? null)
                    ? trim($validated['owner_instruction'])
                    : null,
            ]);

            return $lockedPlan->fresh(['product']);
        });

        $this->notifyAdmins(
            'Instruksi Produksi Diperbarui',
            'Owner memperbarui instruksi produksi ' .
                $updatedPlan->production_code .
                '. Silakan periksa kembali detail instruksi sebelum mengirim pesan WhatsApp kepada petugas.',
            route('production-plans.show', $updatedPlan->id, false)
        );

        return redirect()
            ->route('owner.production.show', $updatedPlan)
            ->with('success', 'Instruksi produksi berhasil diperbarui. Admin menerima notifikasi perubahan.');
    }

    public function cancel(ProductionPlan $productionPlan)
    {
        $result = DB::transaction(function () use ($productionPlan) {

            $lockedPlan = ProductionPlan::whereKey($productionPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan instruksi milik Owner yang sedang login.
            if (
                (int) $lockedPlan->user_id !== (int) Auth::id()
                || !$lockedPlan->user
                || $lockedPlan->user->is_admin
            ) {
                abort(404);
            }

            // Tidak boleh dibatalkan setelah status berubah.
            if ($lockedPlan->status !== 'planned') {
                throw ValidationException::withMessages([
                    'production' => 'Instruksi tidak dapat dibatalkan karena proses produksi sudah dimulai atau statusnya telah berubah.',
                ]);
            }

            // Tidak boleh dibatalkan setelah konfirmasi WhatsApp.
            if ($lockedPlan->whatsapp_sent_at !== null) {
                throw ValidationException::withMessages([
                    'production' => 'Instruksi tidak dapat dibatalkan karena Admin sudah mengonfirmasi pengiriman WhatsApp.',
                ]);
            }

            // Pastikan belum ada perubahan stok.
            if (
                $lockedPlan->material_stock_deducted_at !== null
                || $lockedPlan->product_stock_added_at !== null
            ) {
                throw ValidationException::withMessages([
                    'production' => 'Instruksi tidak dapat dibatalkan karena sudah terdapat perubahan stok.',
                ]);
            }

            $lockedPlan->update([
                'status' => 'cancelled',
            ]);

            return [
                'id' => $lockedPlan->id,
                'production_code' => $lockedPlan->production_code,
                'planned_product_name' => $lockedPlan->planned_product_name,
            ];
        });

        // Beri tahu seluruh Admin bahwa instruksi dibatalkan.
        $this->notifyAdmins(
            'Instruksi Produksi Dibatalkan',
            'Owner membatalkan instruksi produksi ' .
                $result['production_code'] .
                ' untuk produk ' .
                $result['planned_product_name'] .
                '.',
            route('production-plans.show', $result['id'], false)
        );

        return redirect()
            ->route('owner.production.show', $result['id'])
            ->with(
                'success',
                'Instruksi produksi berhasil dibatalkan.'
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
     * Mengirim notifikasi instruksi kepada Admin.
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
                'type' => 'production_instruction',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'production',
                    'url' => $url,
                ],
            ]);
        }
    }
}
