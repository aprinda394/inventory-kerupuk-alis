<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\RawMaterialBatch;
use App\Models\RawMaterialBatchDamage;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RawMaterialBatchDamageController extends Controller
{
    /**
     * Mengirim notifikasi kepada Owner.
     */
    private function notifyOwners(
        string $title,
        string $message
    ): void {
        $owners = User::where('is_admin', false)->get();

        foreach ($owners as $owner) {
            $owner->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'raw_material_damage_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'raw_material_damages',
                    'url' => route('owner.raw-materials.index', [], false),
                ],
            ]);
        }
    }

    /**
     * Menampilkan riwayat kerusakan bahan baku.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($validated['search'] ?? '');

        $damages = RawMaterialBatchDamage::with([
            'batch.rawMaterial',
            'stockTransaction',
            'user',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('damage_code', 'like', "%{$search}%")
                        ->orWhereHas('batch', function ($batchQuery) use ($search) {
                            $batchQuery
                                ->where('batch_code', 'like', "%{$search}%")
                                ->orWhereHas('rawMaterial', function ($materialQuery) use ($search) {
                                    $materialQuery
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

        $totalDamages = RawMaterialBatchDamage::count();

        $totalDamagedQuantity = RawMaterialBatchDamage::sum('quantity');

        return view('raw-material-damages.index', compact(
            'damages',
            'totalDamages',
            'totalDamagedQuantity',
            'search'
        ));
    }

    /**
     * Menampilkan form pencatatan kerusakan.
     */
    public function create()
    {
        $batches = RawMaterialBatch::with('rawMaterial')
            ->where('remaining_quantity', '>', 0)
            ->whereHas('rawMaterial')
            ->orderBy('batch_code')
            ->get();

        return view('raw-material-damages.create', compact('batches'));
    }

    /**
     * Menampilkan detail catatan kerusakan bahan baku.
     */
    public function show(RawMaterialBatchDamage $rawMaterialBatchDamage)
    {
        $rawMaterialBatchDamage->load([
            'batch.rawMaterial',
            'stockTransaction',
            'user',
        ]);

        return view('raw-material-damages.show', compact(
            'rawMaterialBatchDamage'
        ));
    }

    /**
     * Menyimpan kerusakan dan memperbarui seluruh riwayat stok.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'raw_material_batch_id' => [
                'required',
                'integer',
                'exists:raw_material_batches,id',
            ],
            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'reason' => [
                'required',
                'in:rotten,contaminated,wet,clumped,poor_quality,other',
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
            'raw_material_batch_id.required' => 'Batch bahan baku wajib dipilih.',
            'raw_material_batch_id.exists' => 'Batch bahan baku tidak ditemukan.',
            'quantity.required' => 'Jumlah kerusakan wajib diisi.',
            'quantity.numeric' => 'Jumlah kerusakan harus berupa angka.',
            'quantity.gt' => 'Jumlah kerusakan harus lebih dari 0.',
            'quantity.decimal' => 'Jumlah kerusakan maksimal menggunakan 2 angka desimal.',
            'reason.required' => 'Alasan kerusakan wajib dipilih.',
            'reason.in' => 'Alasan kerusakan tidak valid.',
            'damage_date.required' => 'Tanggal kerusakan wajib diisi.',
            'damage_date.before_or_equal' => 'Tanggal kerusakan tidak boleh melebihi hari ini.',
        ]);

        $damageData = DB::transaction(function () use ($validated) {
            $batch = RawMaterialBatch::query()
                ->whereKey($validated['raw_material_batch_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $rawMaterial = RawMaterial::query()
                ->whereKey($batch->raw_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (float) $validated['quantity'];
            $remainingBatch = (float) $batch->remaining_quantity;
            $currentStock = (float) $rawMaterial->stock;

            if ($quantity > $remainingBatch) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah kerusakan melebihi sisa stok batch. Sisa batch: '
                        . number_format($remainingBatch, 2, ',', '.')
                        . ' ' . $rawMaterial->unit . '.',
                ]);
            }

            if ($quantity > $currentStock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah kerusakan melebihi total stok bahan baku.',
                ]);
            }

            do {
                $damageCode = 'KRB-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6));
            } while (
                RawMaterialBatchDamage::where(
                    'damage_code',
                    $damageCode
                )->exists()
            );

            $reasonLabels = [
                'rotten' => 'Busuk atau berbau tengik',
                'contaminated' => 'Tercemar atau kotor',
                'wet' => 'Terkena air atau basah',
                'clumped' => 'Menggumpal',
                'poor_quality' => 'Tidak layak digunakan',
                'other' => 'Lainnya',
            ];

            $description = 'Kerusakan bahan baku - '
                . $reasonLabels[$validated['reason']]
                . ' | Kode: '
                . $damageCode
                . ' | Batch: '
                . $batch->batch_code;

            if (!empty($validated['description'])) {
                $description .= ' | Keterangan: '
                    . $validated['description'];
            }

            // Buat transaksi stok keluar terlebih dahulu.
            $stockTransaction = StockTransaction::create([
                'raw_material_id' => $rawMaterial->id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $quantity,
                'description' => $description,
                'transaction_date' => $validated['damage_date'],
            ]);

            // Simpan catatan kerusakan dengan ID transaksi stok.
            $damage = RawMaterialBatchDamage::create([
                'raw_material_batch_id' => $batch->id,
                'stock_transaction_id' => $stockTransaction->id,
                'user_id' => Auth::id(),
                'damage_code' => $damageCode,
                'quantity' => $quantity,
                'reason' => $validated['reason'],
                'description' => $validated['description'] ?? null,
                'damage_date' => $validated['damage_date'],
            ]);

            // Kurangi sisa stok batch.
            $batch->remaining_quantity = $remainingBatch - $quantity;
            $batch->save();

            // Kurangi total stok bahan baku.
            $rawMaterial->stock = $currentStock - $quantity;
            $rawMaterial->save();

            return [
                'damage_code' => $damage->damage_code,
                'material_name' => $rawMaterial->name,
                'batch_code' => $batch->batch_code,
                'quantity' => $quantity,
                'unit' => $rawMaterial->unit,
                'reason' => $reasonLabels[$validated['reason']],
            ];
        });

        // Notifikasi hanya dikirim setelah transaksi database berhasil.
        $this->notifyOwners(
            'Kerusakan Bahan Baku Dicatat',
            'Kerusakan bahan baku '
                . $damageData['material_name']
                . ' sebanyak '
                . number_format($damageData['quantity'], 2, ',', '.')
                . ' '
                . $damageData['unit']
                . ' telah dicatat. Kode: '
                . $damageData['damage_code']
                . ', Batch: '
                . $damageData['batch_code']
                . ', Penyebab: '
                . $damageData['reason']
                . '. Stok telah diperbarui.'
        );

        return redirect()
            ->route('raw-material-batch-damages.index')
            ->with(
                'success',
                'Kerusakan bahan baku berhasil dicatat. Stok batch, stok total, dan riwayat transaksi telah diperbarui.'
            );
    }
}
