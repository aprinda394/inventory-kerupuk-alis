<?php

namespace App\Http\Controllers;

use App\Models\MaterialPurchaseRequest;
use App\Models\RawMaterial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerPurchaseRequestController extends Controller
{
    /**
     * Generate kode instruksi pembelian unik.
     */
    private function generateRequestCode(): string
    {
        do {
            $requestCode = 'PB-' . now()->format('Ymd-His')
                . '-' . random_int(100000, 999999);
        } while (
            MaterialPurchaseRequest::where('request_code', $requestCode)->exists()
        );

        return $requestCode;
    }

    /**
     * Kirim notifikasi kepada seluruh Admin.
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
                'type' => 'material_purchase_request_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'purchase_requests',
                    'url' => $url,
                ],
            ]);
        }
    }

    /**
     * Pastikan instruksi masih dapat diedit Owner.
     */
    private function ensureEditable(MaterialPurchaseRequest $purchaseRequest)
    {
        if (
            (int) $purchaseRequest->requested_by !== (int) Auth::id()
            || $purchaseRequest->status !== 'approved'
            || $purchaseRequest->whatsapp_sent_at !== null
        ) {
            return redirect()
                ->route('owner.purchase-requests.show', $purchaseRequest->id)
                ->with(
                    'error',
                    'Instruksi tidak dapat diedit. Instruksi hanya dapat diedit oleh pembuatnya sebelum WhatsApp dikirim Admin.'
                );
        }

        return null;
    }

    /**
     * Form membuat instruksi pembelian.
     */
    public function create()
    {
        $rawMaterials = RawMaterial::orderBy('name')->get();

        return view(
            'owner.material-purchase-requests.create',
            compact('rawMaterials')
        );
    }

    /**
     * Simpan instruksi pembelian dari Owner.
     *
     * Owner tidak memilih petugas pembeli.
     * Admin akan menentukan petugas setelah instruksi dibuat.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'request_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.raw_material_id' => [
                'required',
                'distinct',
                'exists:raw_materials,id',
            ],
            'items.*.requested_quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'gt:0',
            ],
        ], [
            'items.required' => 'Minimal harus ada satu bahan baku.',
            'items.min' => 'Minimal harus ada satu bahan baku.',
            'items.*.raw_material_id.required' => 'Silakan pilih bahan baku.',
            'items.*.raw_material_id.distinct' =>
                'Bahan baku tidak boleh dipilih lebih dari satu kali.',
            'items.*.raw_material_id.exists' =>
                'Data bahan baku tidak ditemukan.',
            'items.*.requested_quantity.required' =>
                'Jumlah kebutuhan wajib diisi.',
            'items.*.requested_quantity.numeric' =>
                'Jumlah kebutuhan harus berupa angka.',
            'items.*.requested_quantity.decimal' =>
                'Jumlah maksimal menggunakan dua angka desimal.',
            'items.*.requested_quantity.gt' =>
                'Jumlah kebutuhan harus lebih dari nol.',
        ]);

        $purchaseRequest = DB::transaction(function () use ($validated) {
            $ownerId = Auth::id();

            $purchaseRequest = MaterialPurchaseRequest::create([
                'request_code' => $this->generateRequestCode(),
                'requested_by' => $ownerId,
                'reviewed_by' => $ownerId,
                'status' => 'approved',
                'request_notes' => $validated['request_notes'] ?? null,
                'review_notes' => null,
                'reviewed_at' => now(),

                // Kontak petugas ditentukan Admin, bukan Owner.
                'material_purchase_contact_id' => null,
                'contact_name' => null,
                'whatsapp_number' => null,
            ]);

            foreach ($validated['items'] as $item) {
                $rawMaterial = RawMaterial::findOrFail(
                    $item['raw_material_id']
                );

                $purchaseRequest->items()->create([
                    'raw_material_id' => $rawMaterial->id,
                    'requested_quantity' => round(
                        (float) $item['requested_quantity'],
                        2
                    ),
                    'unit' => $rawMaterial->unit,
                ]);
            }

            return $purchaseRequest;
        }, 3);

        $this->notifyAdmins(
            'Instruksi Pembelian Baru dari Owner',
            'Owner membuat instruksi pembelian '
                . $purchaseRequest->request_code
                . '. Silakan tentukan Petugas Pembeli Bahan Baku dan proses pengiriman WhatsApp.',
            route('purchase-requests.show', $purchaseRequest->id, false)
        );

        return redirect()
            ->route('owner.purchase-requests.show', $purchaseRequest->id)
            ->with(
                'success',
                'Instruksi pembelian berhasil dibuat. Notifikasi telah dikirim kepada Admin.'
            );
    }

    /**
     * Daftar instruksi dan pengajuan pembelian Owner.
     */
    public function index(Request $request)
    {
        $allowedStatuses = [
            'all',
            'active',
            'pending',
            'approved',
            'rejected',
            'completed',
        ];

        $status = $request->query('status', 'all');

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }

        $totalRequests = MaterialPurchaseRequest::count();

        $totalActive = MaterialPurchaseRequest::whereIn(
            'status',
            ['pending', 'approved']
        )->count();

        $totalPending = MaterialPurchaseRequest::where(
            'status',
            'pending'
        )->count();

        $totalApproved = MaterialPurchaseRequest::where(
            'status',
            'approved'
        )->count();

        $totalRejected = MaterialPurchaseRequest::where(
            'status',
            'rejected'
        )->count();

        $totalCompleted = MaterialPurchaseRequest::where(
            'status',
            'completed'
        )->count();

        $query = MaterialPurchaseRequest::with([
            'requestedBy',
            'items.rawMaterial',
            'reviewedBy',
            'receivedBy',
            'materialPurchaseContact',
        ]);

        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('request_code', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp_number', 'like', "%{$search}%")
                    ->orWhereHas('requestedBy', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items.rawMaterial', function ($materialQuery) use ($search) {
                        $materialQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        if ($status === 'active') {
            $query->whereIn('status', ['pending', 'approved']);
        } elseif ($status !== 'all') {
            $query->where('status', $status);
        }

        $purchaseRequests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'owner.material-purchase-requests.index',
            compact(
                'purchaseRequests',
                'status',
                'totalRequests',
                'totalActive',
                'totalPending',
                'totalApproved',
                'totalRejected',
                'totalCompleted'
            )
        );
    }

    /**
     * Detail instruksi pembelian Owner.
     */
    public function show(MaterialPurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load([
            'requestedBy',
            'reviewedBy',
            'receivedBy',
            'materialPurchaseContact',
            'items.rawMaterial',
        ]);

        return view(
            'owner.material-purchase-requests.show',
            compact('purchaseRequest')
        );
    }

    /**
     * Form edit instruksi pembelian Owner.
     */
    public function edit(MaterialPurchaseRequest $purchaseRequest)
    {
        if ($response = $this->ensureEditable($purchaseRequest)) {
            return $response;
        }

        $purchaseRequest->load('items.rawMaterial');

        $rawMaterials = RawMaterial::orderBy('name')->get();

        return view(
            'owner.material-purchase-requests.edit',
            compact('purchaseRequest', 'rawMaterials')
        );
    }

    /**
     * Perbarui instruksi pembelian Owner.
     */
    public function update(
        Request $request,
        MaterialPurchaseRequest $purchaseRequest
    ) {
        if ($response = $this->ensureEditable($purchaseRequest)) {
            return $response;
        }

        $validated = $request->validate([
            'request_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.raw_material_id' => [
                'required',
                'distinct',
                'exists:raw_materials,id',
            ],
            'items.*.requested_quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'gt:0',
            ],
        ], [
            'items.required' => 'Minimal harus ada satu bahan baku.',
            'items.min' => 'Minimal harus ada satu bahan baku.',
            'items.*.raw_material_id.required' => 'Silakan pilih bahan baku.',
            'items.*.raw_material_id.distinct' =>
                'Bahan baku tidak boleh dipilih lebih dari satu kali.',
            'items.*.raw_material_id.exists' =>
                'Data bahan baku tidak ditemukan.',
            'items.*.requested_quantity.required' =>
                'Jumlah kebutuhan wajib diisi.',
            'items.*.requested_quantity.numeric' =>
                'Jumlah kebutuhan harus berupa angka.',
            'items.*.requested_quantity.decimal' =>
                'Jumlah maksimal menggunakan dua angka desimal.',
            'items.*.requested_quantity.gt' =>
                'Jumlah kebutuhan harus lebih dari nol.',
        ]);

        $updated = DB::transaction(function () use (
            $purchaseRequest,
            $validated
        ) {
            $lockedRequest = MaterialPurchaseRequest::whereKey(
                $purchaseRequest->id
            )->lockForUpdate()->firstOrFail();

            if (
                (int) $lockedRequest->requested_by !== (int) Auth::id()
                || $lockedRequest->status !== 'approved'
                || $lockedRequest->whatsapp_sent_at !== null
            ) {
                return false;
            }

            $lockedRequest->update([
                'request_notes' => $validated['request_notes'] ?? null,
            ]);

            $lockedRequest->items()->delete();

            foreach ($validated['items'] as $item) {
                $rawMaterial = RawMaterial::findOrFail(
                    $item['raw_material_id']
                );

                $lockedRequest->items()->create([
                    'raw_material_id' => $rawMaterial->id,
                    'requested_quantity' => round(
                        (float) $item['requested_quantity'],
                        2
                    ),
                    'unit' => $rawMaterial->unit,
                ]);
            }

            return true;
        }, 3);

        if (!$updated) {
            return redirect()
                ->route('owner.purchase-requests.show', $purchaseRequest->id)
                ->with(
                    'error',
                    'Instruksi sudah tidak dapat diedit karena WhatsApp telah dikirim atau statusnya berubah.'
                );
        }

        $this->notifyAdmins(
            'Instruksi Pembelian Diperbarui',
            'Owner memperbarui instruksi pembelian '
                . $purchaseRequest->request_code
                . '. Silakan periksa perubahan sebelum mengirim WhatsApp.',
            route('purchase-requests.show', $purchaseRequest->id, false)
        );

        return redirect()
            ->route('owner.purchase-requests.show', $purchaseRequest->id)
            ->with('success', 'Instruksi pembelian berhasil diperbarui. Admin telah menerima notifikasi.');
    }
}
