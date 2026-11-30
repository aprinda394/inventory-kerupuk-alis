<?php

namespace App\Http\Controllers;

use App\Models\MaterialPurchaseRequest;
use App\Models\MaterialPurchaseContact;
use App\Models\RawMaterial;
use App\Models\RawMaterialBatch;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MaterialPurchaseRequestController extends Controller
{
    private function ensurePending(MaterialPurchaseRequest $purchaseRequest)
    {
        if ($purchaseRequest->status !== 'pending') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with(
                    'error',
                    'Pengajuan yang sudah diperiksa tidak dapat diubah atau dihapus.'
                );
        }

        return null;
    }

    /**
     * GENERATE KODE PENGAJUAN PEMBELIAN UNIK
     */
    private function generateRequestCode(): string
    {
        do {
            $requestCode = 'PB-'
                . now()->format('Ymd-His')
                . '-'
                . random_int(100000, 999999);
        } while (
            MaterialPurchaseRequest::where(
                'request_code',
                $requestCode
            )->exists()
        );

        return $requestCode;
    }

    /**
     * PERIKSA DUPLIKASI KODE PENGAJUAN
     */
    private function isRequestCodeDuplicate(QueryException $exception): bool
    {
        $sqlState = (string) (
            $exception->errorInfo[0] ?? $exception->getCode()
        );

        $message = strtolower($exception->getMessage());

        $isUniqueViolation = in_array(
            $sqlState,
            ['23000', '23505'],
            true
        );

        $isRequestCodeConstraint =
            str_contains($message, 'request_code')
            || str_contains(
                $message,
                'material_purchase_requests_request_code_unique'
            );

        return $isUniqueViolation && $isRequestCodeConstraint;
    }

    /**
     * GENERATE KODE TRANSAKSI STOK MASUK
     */
    private function generateReceivingTransactionCode(
        StockTransaction $transaction
    ): string {
        return 'BBM-'
            . now()->format('Ymd')
            . '-'
            . str_pad(
                (string) $transaction->id,
                6,
                '0',
                STR_PAD_LEFT
            );
    }

    /**
     * KIRIM NOTIFIKASI KEPADA OWNER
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
     * KIRIM NOTIFIKASI KEPADA ADMIN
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
     * QUERY PENCARIAN PENGAJUAN
     */
    private function purchaseRequestQuery(Request $request)
    {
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

        return $query;
    }

    /**
     * DAFTAR PENGAJUAN UNTUK ADMIN
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $allowedStatuses = [
            'all',
            'active',
            'pending',
            'approved',
            'rejected',
            'completed',
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'all';
        }

        $query = $this->purchaseRequestQuery($request);

        if ($status === 'active') {
            $query->whereIn('status', ['pending', 'approved']);
        } elseif ($status !== 'all') {
            $query->where('status', $status);
        }

        $purchaseRequests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $whatsappNumber = preg_replace(
            '/\D+/',
            '',
            (string) config('services.material_clerk.whatsapp')
        );

        $totalRequests = MaterialPurchaseRequest::count();

        $totalActive = MaterialPurchaseRequest::whereIn(
            'status',
            ['pending', 'approved']
        )->count();

        $totalPending = MaterialPurchaseRequest::where('status', 'pending')
            ->count();

        $totalApproved = MaterialPurchaseRequest::where('status', 'approved')
            ->count();

        $totalRejected = MaterialPurchaseRequest::where('status', 'rejected')
            ->count();

        $totalCompleted = MaterialPurchaseRequest::where('status', 'completed')
            ->count();

        return view('material-purchase-requests.index', compact(
            'purchaseRequests',
            'whatsappNumber',
            'totalRequests',
            'totalActive',
            'totalPending',
            'totalApproved',
            'totalRejected',
            'totalCompleted',
            'status'
        ));
    }

    /**
     * FORM BUAT PENGAJUAN
     *
     * HANYA MENGAMBIL KONTAK PETUGAS PEMBELI BAHAN BAKU.
     * KONTAK PETUGAS PRODUKSI TIDAK BOLEH MUNCUL DI SINI.
     */
    public function create()
    {
        $rawMaterials = RawMaterial::orderBy('name')->get();

        $contacts = MaterialPurchaseContact::where('contact_type', 'bahan_baku')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'material-purchase-requests.create',
            compact('rawMaterials', 'contacts')
        );
    }

    /**
     * SIMPAN PENGAJUAN BARU DARI ADMIN
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'material_purchase_contact_id' => [
                'required',
                Rule::exists('material_purchase_contacts', 'id')
                    ->where('is_active', true)
                    ->where('contact_type', 'bahan_baku'),
            ],
            'request_notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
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
            'material_purchase_contact_id.required' =>
                'Silakan pilih kontak petugas pembeli bahan baku.',
            'material_purchase_contact_id.exists' =>
                'Kontak tidak ditemukan atau sudah tidak aktif.',
            'items.required' => 'Minimal harus ada satu bahan baku.',
            'items.min' => 'Minimal harus ada satu bahan baku.',
            'items.*.raw_material_id.required' => 'Silakan pilih bahan baku.',
            'items.*.raw_material_id.distinct' =>
                'Bahan baku tidak boleh dipilih lebih dari satu kali.',
            'items.*.raw_material_id.exists' =>
                'Data bahan baku tidak ditemukan.',
            'items.*.requested_quantity.required' =>
                'Jumlah kebutuhan wajib diisi.',
            'items.*.requested_quantity.decimal' =>
                'Jumlah pengajuan maksimal menggunakan dua angka desimal.',
            'items.*.requested_quantity.gt' =>
                'Jumlah pengajuan harus lebih dari nol.',
        ]);

        /*
         * Maksimal 5 percobaan jika terjadi benturan kode.
         * Setiap percobaan menggunakan transaksi database baru.
         */
        $purchaseRequest = null;

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            try {
                $purchaseRequest = DB::transaction(function () use ($validated) {
                    $contact = MaterialPurchaseContact::where(
                        'id',
                        $validated['material_purchase_contact_id']
                    )
                        ->where('is_active', true)
                        ->where('contact_type', 'bahan_baku')
                        ->firstOrFail();

                    $requestCode = $this->generateRequestCode();

                    $purchaseRequest = MaterialPurchaseRequest::create([
                        'request_code' => $requestCode,
                        'requested_by' => Auth::id(),
                        'material_purchase_contact_id' => $contact->id,
                        'contact_name' => $contact->name,
                        'whatsapp_number' => $contact->whatsapp_number,
                        'status' => 'pending',
                        'request_notes' => $validated['request_notes'] ?? null,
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

                break;
            } catch (QueryException $exception) {
                if (
                    !$this->isRequestCodeDuplicate($exception)
                    || $attempt === 5
                ) {
                    throw $exception;
                }
            }
        }

        $requesterName = Auth::user()->name ?? 'Admin';

        $this->notifyOwners(
            'Pengajuan Pembelian Baru',
            $requesterName . ' membuat pengajuan pembelian '
                . $purchaseRequest->request_code
                . '. Pengajuan menunggu pemeriksaan Owner.',
            route('owner.purchase-requests.index', [], false)
        );

        return redirect()
            ->route('purchase-requests.index')
            ->with(
                'success',
                'Pengajuan pembelian bahan baku berhasil dikirim kepada Owner.'
            );
    }

    /**
     * DETAIL PENGAJUAN UNTUK ADMIN
     */
    public function show(MaterialPurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load([
            'requestedBy',
            'reviewedBy',
            'receivedBy',
            'items.rawMaterial',
            'materialPurchaseContact',
        ]);

        // Hanya kontak pembeli bahan baku yang aktif yang boleh dipilih.
        $contacts = MaterialPurchaseContact::where('contact_type', 'bahan_baku')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $contact = $purchaseRequest->materialPurchaseContact;
        $validContact = $contact
            && $contact->contact_type === 'bahan_baku'
            && (bool) $contact->is_active;

        $whatsappNumber = $validContact
            ? preg_replace('/\\D+/', '', (string) $contact->whatsapp_number)
            : '';

        return view(
            'material-purchase-requests.show',
            compact('purchaseRequest', 'whatsappNumber', 'contacts', 'validContact')
        );
    }

    /**
     * TETAPKAN / GANTI KONTAK PETUGAS PEMBELI UNTUK PENGAJUAN OWNER
     */
    public function assignContact(
        Request $request,
        MaterialPurchaseRequest $purchaseRequest
    ) {
        $validated = $request->validate([
            'material_purchase_contact_id' => [
                'required',
                Rule::exists('material_purchase_contacts', 'id')
                    ->where('is_active', true)
                    ->where('contact_type', 'bahan_baku'),
            ],
        ], [
            'material_purchase_contact_id.required' =>
                'Silakan pilih kontak petugas pembeli bahan baku.',
            'material_purchase_contact_id.exists' =>
                'Kontak tidak ditemukan, bukan kontak pembelian bahan baku, atau sudah tidak aktif.',
        ]);

        $result = DB::transaction(function () use ($purchaseRequest, $validated) {
            $lockedRequest = MaterialPurchaseRequest::where('id', $purchaseRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'approved') {
                return 'not_approved';
            }

            // Kontak tidak boleh diganti setelah WhatsApp dibuka/dikonfirmasi
            // agar penerima instruksi tetap konsisten.
            if (
                $lockedRequest->whatsapp_opened_at
                || $lockedRequest->whatsapp_sent_at
                || $lockedRequest->status === 'completed'
            ) {
                return 'already_processed';
            }

            $contact = MaterialPurchaseContact::where(
                'id',
                $validated['material_purchase_contact_id']
            )
                ->where('contact_type', 'bahan_baku')
                ->where('is_active', true)
                ->first();

            if (!$contact) {
                return 'invalid_contact';
            }

            $lockedRequest->update([
                'material_purchase_contact_id' => $contact->id,
                'contact_name' => $contact->name,
                'whatsapp_number' => $contact->whatsapp_number,
            ]);

            return 'success';
        }, 3);

        if ($result === 'not_approved') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Kontak pembeli hanya dapat ditetapkan setelah pengajuan disetujui Owner.');
        }

        if ($result === 'already_processed') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Kontak tidak dapat diganti setelah WhatsApp dibuka atau dikonfirmasi terkirim.');
        }

        if ($result === 'invalid_contact') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Kontak pembeli tidak valid atau sudah tidak aktif.');
        }

        return redirect()
            ->route('purchase-requests.show', $purchaseRequest->id)
            ->with('success', 'Kontak petugas pembeli bahan baku berhasil ditetapkan.');
    }

    /**
     * BUKA WHATSAPP UNTUK MENGIRIM PESAN KEPADA PETUGAS
     */
    public function openWhatsapp(MaterialPurchaseRequest $purchaseRequest)
    {
        $purchaseRequest->load([
            'items.rawMaterial',
            'materialPurchaseContact',
        ]);

        if ($purchaseRequest->status !== 'approved') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Pengajuan belum disetujui Owner.');
        }

        if ($purchaseRequest->whatsapp_sent_at) {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('info', 'Konfirmasi pengiriman WhatsApp sudah tercatat.');
        }

        $contact = $purchaseRequest->materialPurchaseContact;

        if (
            !$contact
            || $contact->contact_type !== 'bahan_baku'
            || !$contact->is_active
        ) {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Pilih kontak petugas pembeli bahan baku yang aktif terlebih dahulu.');
        }

        $number = preg_replace('/\\D+/', '', (string) $contact->whatsapp_number);

        if ($number === '') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Nomor WhatsApp pada kontak petugas pembeli belum tersedia.');
        }

        $contactName = $contact->name;

        $message = "Halo {$contactName},\n\n";
        $message .= "Saya Admin dari Pabrik Kerupuk Alis.\n\n";
        $message .= "Pengajuan pembelian bahan baku berikut telah disetujui Owner:\n";
        $message .= "Kode Pengajuan: {$purchaseRequest->request_code}\n\n";

        foreach ($purchaseRequest->items as $index => $item) {
            $materialName = $item->rawMaterial->name ?? 'Bahan baku';
            $quantity = $item->requested_quantity;
            $unit = $item->unit;

            $message .= ($index + 1) . ". {$materialName} - {$quantity} {$unit}\n";
        }

        if ($purchaseRequest->request_notes) {
            $message .= "\nCatatan pengajuan: {$purchaseRequest->request_notes}\n";
        }

        $message .= "\nMohon lakukan pembelian sesuai daftar tersebut. Terima kasih.";

        // Membuka tautan tidak berarti pesan sudah terkirim.
        $purchaseRequest->forceFill([
            'whatsapp_opened_at' => now(),
        ])->save();

        $url = 'https://wa.me/' . $number . '?text=' . urlencode($message);

        return redirect()->away($url);
    }

    /**
     * CATAT KONFIRMASI ADMIN BAHWA PESAN WHATSAPP SUDAH DIKIRIM
     */
    public function markWhatsappSent(
        Request $request,
        MaterialPurchaseRequest $purchaseRequest
    ) {
        $request->validate([
            'whatsapp_confirmation' => ['required', 'in:sent'],
        ], [
            'whatsapp_confirmation.required' =>
                'Centang konfirmasi setelah pesan benar-benar dikirim melalui WhatsApp.',
            'whatsapp_confirmation.in' =>
                'Konfirmasi pengiriman WhatsApp tidak valid.',
        ]);

        $result = DB::transaction(function () use ($purchaseRequest) {
            $lockedRequest = MaterialPurchaseRequest::where(
                'id',
                $purchaseRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'approved') {
                return 'not_approved';
            }

            if ($lockedRequest->whatsapp_sent_at) {
                return 'already_sent';
            }

            if (!$lockedRequest->whatsapp_opened_at) {
                return 'not_opened';
            }

            $lockedRequest->forceFill([
                'whatsapp_sent_at' => now(),
            ])->save();

            return 'success';
        });

        if ($result === 'not_approved') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Pengajuan belum disetujui Owner.');
        }

        if ($result === 'already_sent') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('info', 'Konfirmasi WhatsApp sudah pernah dicatat.');
        }

        if ($result === 'not_opened') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Buka WhatsApp terlebih dahulu sebelum melakukan konfirmasi.');
        }

        $this->notifyOwners(
            'Instruksi Pembelian Dikirim',
            'Admin telah mengonfirmasi bahwa instruksi pembelian '
                . $purchaseRequest->request_code
                . ' telah dikirim kepada petugas pembeli.',
            route('owner.purchase-requests.index', [], false)
        );

        return redirect()
            ->route('purchase-requests.show', $purchaseRequest->id)
            ->with(
                'success',
                'Konfirmasi pengiriman WhatsApp berhasil dicatat.'
            );
    }

    /**
     * CATAT PENERIMAAN BAHAN BAKU
     */
    public function receive(
        Request $request,
        MaterialPurchaseRequest $purchaseRequest
    ) {
        $validated = $request->validate([
            'received_quantities' => ['required', 'array'],
            'received_quantities.*' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
            ],
            'receiving_notes' => ['nullable', 'array'],
            'receiving_notes.*' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'received_quantities.required' =>
                'Jumlah bahan baku yang diterima wajib diisi.',
            'received_quantities.*.required' =>
                'Jumlah penerimaan setiap bahan baku wajib diisi.',
            'received_quantities.*.numeric' =>
                'Jumlah penerimaan harus berupa angka.',
            'received_quantities.*.decimal' =>
                'Jumlah penerimaan maksimal menggunakan dua angka desimal.',
            'received_quantities.*.min' =>
                'Jumlah penerimaan tidak boleh kurang dari nol.',
        ]);

        $result = DB::transaction(function () use (
            $purchaseRequest,
            $validated
        ) {
            $lockedRequest = MaterialPurchaseRequest::where(
                'id',
                $purchaseRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'approved') {
                return 'not_approved';
            }

            if (!$lockedRequest->whatsapp_sent_at) {
                return 'whatsapp_not_sent';
            }

            $items = $lockedRequest->items()
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                return 'empty';
            }

            if ($items->contains(
                fn ($item) => $item->received_quantity !== null
            )) {
                return 'already_received';
            }

            $submittedIds = collect(
                array_keys($validated['received_quantities'])
            )
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            $actualIds = $items->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            if ($submittedIds !== $actualIds) {
                return 'invalid_items';
            }

            /*
             * VALIDASI CATATAN DAN DATA BAHAN BAKU
             */
            foreach ($items as $item) {
                $received = round(
                    (float) $validated['received_quantities'][$item->id],
                    2
                );

                $requested = (float) $item->requested_quantity;

                $note = trim(
                    (string) (
                        $validated['receiving_notes'][$item->id] ?? ''
                    )
                );

                if ($received != $requested && $note === '') {
                    return 'missing_notes';
                }

                if ($received > 0) {
                    $rawMaterial = RawMaterial::where(
                        'id',
                        $item->raw_material_id
                    )
                        ->lockForUpdate()
                        ->first();

                    if (!$rawMaterial) {
                        return 'material_not_found';
                    }

                    if ($rawMaterial->unit !== $item->unit) {
                        return 'unit_mismatch';
                    }
                }
            }

            /*
             * SIMPAN PENERIMAAN DAN PERBARUI STOK
             */
            foreach ($items as $item) {
                $received = round(
                    (float) $validated['received_quantities'][$item->id],
                    2
                );

                $requested = (float) $item->requested_quantity;

                $shortage = round(
                    max($requested - $received, 0),
                    2
                );

                $excess = round(
                    max($received - $requested, 0),
                    2
                );

                $note = trim(
                    (string) (
                        $validated['receiving_notes'][$item->id] ?? ''
                    )
                );

                $item->update([
                    'received_quantity' => $received,
                    'shortage_quantity' => $shortage,
                    'excess_quantity' => $excess,
                    'receiving_notes' => $note !== '' ? $note : null,
                ]);

                if ($received <= 0) {
                    continue;
                }

                $rawMaterial = RawMaterial::where(
                    'id',
                    $item->raw_material_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $rawMaterial->increment('stock', $received);

                $batch = RawMaterialBatch::create([
                    'raw_material_id' => $rawMaterial->id,
                    'batch_code' => 'PB-' . now()->format('YmdHis')
                        . '-' . strtoupper(Str::random(5)),
                    'initial_quantity' => $received,
                    'remaining_quantity' => $received,
                    'received_at' => now(),
                ]);

                $transaction = StockTransaction::create([
                    'raw_material_id' => $rawMaterial->id,
                    'type' => 'in',
                    'quantity' => $received,
                    'unit' => $item->unit,
                    'stock_quantity' => $received,
                    'transaction_date' => now(),
                    'notes' => 'Penerimaan pembelian '
                        . $lockedRequest->request_code
                        . ' - Batch '
                        . $batch->batch_code,
                    'user_id' => Auth::id(),
                ]);

                $transaction->update([
                    'transaction_code' =>
                        $this->generateReceivingTransactionCode($transaction),
                ]);
            }

            $lockedRequest->update([
                'status' => 'completed',
                'received_by' => Auth::id(),
            ]);

            return 'success';
        }, 3);

        if ($result === 'not_approved') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Pengajuan belum disetujui Owner.');
        }

        if ($result === 'whatsapp_not_sent') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Instruksi pembelian belum dikonfirmasi terkirim melalui WhatsApp.');
        }

        if ($result === 'empty') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Tidak ada bahan baku dalam pengajuan ini.');
        }

        if ($result === 'already_received') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Penerimaan untuk pengajuan ini sudah pernah dicatat.');
        }

        if ($result === 'invalid_items') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Data bahan baku yang dikirim tidak sesuai dengan pengajuan.');
        }

        if ($result === 'missing_notes') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with(
                    'error',
                    'Catatan wajib diisi jika jumlah diterima berbeda dari jumlah pengajuan.'
                );
        }

        if ($result === 'material_not_found') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Data bahan baku tidak ditemukan.');
        }

        if ($result === 'unit_mismatch') {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with('error', 'Satuan bahan baku tidak sesuai dengan satuan pengajuan.');
        }

        $this->notifyOwners(
            'Penerimaan Bahan Baku Selesai',
            'Admin telah menyelesaikan penerimaan bahan baku untuk pengajuan '
                . $purchaseRequest->request_code
                . '. Stok dan batch bahan baku telah diperbarui.',
            route('owner.purchase-requests.index', [], false)
        );

        return redirect()
            ->route('purchase-requests.show', $purchaseRequest->id)
            ->with(
                'success',
                'Penerimaan bahan baku berhasil dicatat. Batch baru, stok total, dan riwayat transaksi stok telah diperbarui sesuai jumlah aktual.'
            );
    }

    /**
     * FORM EDIT PENGAJUAN
     */
    public function edit(MaterialPurchaseRequest $purchaseRequest)
    {
        if ($response = $this->ensurePending($purchaseRequest)) {
            return $response;
        }

        $purchaseRequest->load('items.rawMaterial');

        $rawMaterials = RawMaterial::orderBy('name')->get();

        $contacts = MaterialPurchaseContact::where(
            'contact_type',
            'bahan_baku'
        )
            ->where(function ($query) use ($purchaseRequest) {
                $query->where('is_active', true)
                    ->orWhere(
                        'id',
                        $purchaseRequest->material_purchase_contact_id
                    );
            })
            ->orderBy('name')
            ->get();

        return view(
            'material-purchase-requests.edit',
            compact('purchaseRequest', 'rawMaterials', 'contacts')
        );
    }

    /**
     * UPDATE PENGAJUAN
     */
    public function update(
        Request $request,
        MaterialPurchaseRequest $purchaseRequest
    ) {
        if ($response = $this->ensurePending($purchaseRequest)) {
            return $response;
        }

        $validated = $request->validate([
            'material_purchase_contact_id' => [
                'required',
                Rule::exists('material_purchase_contacts', 'id')
                    ->where('is_active', true)
                    ->where('contact_type', 'bahan_baku'),
            ],
            'request_notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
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
            'material_purchase_contact_id.required' =>
                'Silakan pilih kontak petugas pembeli bahan baku.',
            'material_purchase_contact_id.exists' =>
                'Kontak tidak ditemukan atau sudah tidak aktif.',
            'items.required' => 'Minimal harus ada satu bahan baku.',
            'items.min' => 'Minimal harus ada satu bahan baku.',
            'items.*.raw_material_id.required' => 'Silakan pilih bahan baku.',
            'items.*.raw_material_id.distinct' =>
                'Bahan baku tidak boleh dipilih lebih dari satu kali.',
            'items.*.raw_material_id.exists' =>
                'Data bahan baku tidak ditemukan.',
            'items.*.requested_quantity.required' =>
                'Jumlah kebutuhan wajib diisi.',
            'items.*.requested_quantity.decimal' =>
                'Jumlah pengajuan maksimal menggunakan dua angka desimal.',
            'items.*.requested_quantity.gt' =>
                'Jumlah pengajuan harus lebih dari nol.',
        ]);

        $result = DB::transaction(function () use (
            $purchaseRequest,
            $validated
        ) {
            $lockedRequest = MaterialPurchaseRequest::where(
                'id',
                $purchaseRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            $contact = MaterialPurchaseContact::where(
                'id',
                $validated['material_purchase_contact_id']
            )
                ->where('is_active', true)
                ->where('contact_type', 'bahan_baku')
                ->firstOrFail();

            $lockedRequest->update([
                'material_purchase_contact_id' => $contact->id,
                'contact_name' => $contact->name,
                'whatsapp_number' => $contact->whatsapp_number,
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
        });

        if (!$result) {
            return redirect()
                ->route('purchase-requests.show', $purchaseRequest->id)
                ->with(
                    'error',
                    'Pengajuan sudah diperiksa dan tidak dapat diedit.'
                );
        }

        $this->notifyOwners(
            'Pengajuan Pembelian Diperbarui',
            'Admin memperbarui data pengajuan pembelian '
                . $purchaseRequest->request_code
                . '. Silakan periksa perubahan pengajuan tersebut.',
            route('owner.purchase-requests.index', [], false)
        );

        return redirect()
            ->route('purchase-requests.show', $purchaseRequest->id)
            ->with('success', 'Pengajuan berhasil diperbarui.');
    }

    /**
     * HAPUS PENGAJUAN
     */
    public function destroy(MaterialPurchaseRequest $purchaseRequest)
    {
        if ($response = $this->ensurePending($purchaseRequest)) {
            return $response;
        }

        $requestCode = $purchaseRequest->request_code;

        $result = DB::transaction(function () use ($purchaseRequest) {
            $lockedRequest = MaterialPurchaseRequest::where(
                'id',
                $purchaseRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            $lockedRequest->items()->delete();
            $lockedRequest->delete();

            return true;
        });

        if (!$result) {
            return redirect()
                ->route('purchase-requests.index')
                ->with(
                    'error',
                    'Pengajuan sudah diperiksa dan tidak dapat dihapus.'
                );
        }

        $this->notifyOwners(
            'Pengajuan Pembelian Dihapus',
            'Admin menghapus pengajuan pembelian '
                . $requestCode
                . ' sebelum diperiksa Owner.',
            route('owner.purchase-requests.index', [], false)
        );

        return redirect()
            ->route('purchase-requests.index')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }

    /**
     * OWNER MENYETUJUI ATAU MENOLAK PENGAJUAN
     */
    public function review(
        Request $request,
        MaterialPurchaseRequest $purchaseRequest
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'review_notes' => [
                Rule::requiredIf(
                    $request->input('status') === 'rejected'
                ),
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'status.required' => 'Silakan pilih keputusan pengajuan.',
            'status.in' => 'Keputusan pengajuan tidak valid.',
            'review_notes.required' =>
                'Alasan penolakan wajib diisi.',
            'review_notes.string' =>
                'Catatan pemeriksaan harus berupa teks.',
            'review_notes.max' =>
                'Catatan pemeriksaan maksimal 2.000 karakter.',
        ]);

        $result = DB::transaction(function () use (
            $purchaseRequest,
            $validated
        ) {
            $lockedRequest = MaterialPurchaseRequest::where(
                'id',
                $purchaseRequest->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'reviewed_by' => Auth::id(),
                'review_notes' => isset($validated['review_notes'])
                    ? trim($validated['review_notes'])
                    : null,
                'reviewed_at' => now(),
            ]);

            return true;
        });

        if (!$result) {
            return redirect()
                ->route('owner.purchase-requests.index')
                ->with(
                    'error',
                    'Pengajuan ini sudah pernah diperiksa.'
                );
        }

        $isApproved = $validated['status'] === 'approved';

        $title = $isApproved
            ? 'Pengajuan Pembelian Disetujui'
            : 'Pengajuan Pembelian Ditolak';

        $message = $isApproved
            ? 'Owner menyetujui pengajuan pembelian '
                . $purchaseRequest->request_code
                . '. Admin dapat melanjutkan proses pembelian.'
            : 'Owner menolak pengajuan pembelian '
                . $purchaseRequest->request_code
                . '. Silakan periksa catatan keputusan Owner.';

        $this->notifyAdmins(
            $title,
            $message,
            route('purchase-requests.show', $purchaseRequest->id, false)
        );

        $message = $isApproved
            ? 'Pengajuan berhasil disetujui.'
            : 'Pengajuan berhasil ditolak.';

        return redirect()
            ->route('owner.purchase-requests.index')
            ->with('success', $message);
    }
}
