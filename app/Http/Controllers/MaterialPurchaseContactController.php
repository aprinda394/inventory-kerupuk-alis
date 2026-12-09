<?php

namespace App\Http\Controllers;

use App\Models\MaterialPurchaseContact;
use App\Models\MaterialPurchaseRequest;
use App\Models\ProductionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaterialPurchaseContactController extends Controller
{
    /**
     * Mengirim notifikasi kepada seluruh Owner.
     */
    private function notifyOwners(string $title, string $message): void
    {
        $owners = User::where('is_admin', false)->get();

        foreach ($owners as $owner) {
            $owner->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'material_purchase_contact_activity',
                'data' => [
                    'title' => $title,
                    'message' => $message,
                    'feature' => 'contacts',
                    'url' => route('owner.history.index', [], false),
                ],
            ]);
        }
    }

    /**
     * Label jenis petugas.
     */
    private function getContactTypeLabel(string $type): string
    {
        return match ($type) {
            'bahan_baku' => 'Petugas Pembeli Bahan Baku',
            'produksi' => 'Petugas Produksi',
            default => 'Petugas',
        };
    }

    /**
     * Status pengajuan pembelian yang masih menggunakan kontak.
     */
    private function hasActivePurchaseRequests(int $contactId): bool
    {
        return MaterialPurchaseRequest::query()
            ->where('material_purchase_contact_id', $contactId)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }

    /**
     * Memeriksa apakah kontak tertentu sedang ditugaskan pada produksi.
     * Hanya status in_progress yang dihitung sebagai sedang produksi.
     */
    private function hasActiveProductionPlans(int $contactId): bool
    {
        return ProductionPlan::query()
            ->where('material_purchase_contact_id', $contactId)
            ->where('status', 'in_progress')
            ->exists();
    }

    /**
     * Menampilkan dua daftar kontak dengan pencarian dan pagination terpisah.
     */
    public function index(Request $request)
    {
        $bahanBakuSearch = $request->input('search_bahan_baku');
        $produksiSearch = $request->input('search_produksi');

        $bahanBakuContacts = MaterialPurchaseContact::withCount([
            'purchaseRequests as active_purchase_requests_count' => function ($query) {
                $query->whereIn('status', ['pending', 'approved']);
            },
        ])
            ->where('contact_type', 'bahan_baku')
            ->when($bahanBakuSearch, function ($query) use ($bahanBakuSearch) {
                $query->where(function ($q) use ($bahanBakuSearch) {
                    $q->where('name', 'like', "%{$bahanBakuSearch}%")
                        ->orWhere('whatsapp_number', 'like', "%{$bahanBakuSearch}%");
                });
            })
            ->orderBy('name')
            ->paginate(5, ['*'], 'bahan_baku_page')
            ->withQueryString();

        $produksiContacts = MaterialPurchaseContact::query()
            ->withCount([
                'productionPlans as active_production_plans_count' => function ($query) {
                    $query->where('status', 'in_progress');
                },
            ])
            ->where('contact_type', 'produksi')
            ->when($produksiSearch, function ($query) use ($produksiSearch) {
                $query->where(function ($q) use ($produksiSearch) {
                    $q->where('name', 'like', "%{$produksiSearch}%")
                        ->orWhere('whatsapp_number', 'like', "%{$produksiSearch}%");
                });
            })
            ->orderBy('name')
            ->paginate(5, ['*'], 'produksi_page')
            ->withQueryString();

        $totalContacts = MaterialPurchaseContact::count();
        $totalActiveContacts = MaterialPurchaseContact::where('is_active', true)->count();
        $totalActiveRequests = MaterialPurchaseRequest::whereIn(
            'status',
            ['pending', 'approved']
        )->count();

        $totalActiveProductionPlans = ProductionPlan::where(
            'status',
            'in_progress'
        )->count();

        return view('material-purchase-contacts.index', compact(
            'bahanBakuContacts',
            'produksiContacts',
            'bahanBakuSearch',
            'produksiSearch',
            'totalContacts',
            'totalActiveContacts',
            'totalActiveRequests',
            'totalActiveProductionPlans'
        ));
    }

    /**
     * Form tambah kontak.
     */
    public function create()
    {
        return view('material-purchase-contacts.create');
    }

    /**
     * Menyimpan kontak baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'contact_type' => ['required', 'in:bahan_baku,produksi'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'name.max' => 'Nama petugas maksimal 100 karakter.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'contact_type.required' => 'Jenis petugas wajib dipilih.',
            'contact_type.in' => 'Jenis petugas tidak valid.',
        ]);

        $number = $this->normalizeWhatsappNumber($validated['whatsapp_number']);

        if (!$this->isValidWhatsappNumber($number)) {
            return back()
                ->withInput()
                ->withErrors([
                    'whatsapp_number' => 'Nomor WhatsApp harus terdiri dari 10 sampai 15 digit.',
                ]);
        }

        $contact = MaterialPurchaseContact::create([
            'name' => trim($validated['name']),
            'whatsapp_number' => $number,
            'contact_type' => $validated['contact_type'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->notifyOwners(
            'Kontak Petugas Baru',
            'Admin menambahkan kontak '
                . $this->getContactTypeLabel($contact->contact_type)
                . ' ' . $contact->name
                . ' dengan nomor WhatsApp ' . $contact->whatsapp_number . '.'
        );

        return redirect()
            ->route('material-purchase-contacts.index')
            ->with('success', 'Kontak petugas berhasil ditambahkan.');
    }

    /**
     * Form edit kontak.
     */
    public function edit(MaterialPurchaseContact $materialPurchaseContact)
    {
        return view(
            'material-purchase-contacts.edit',
            compact('materialPurchaseContact')
        );
    }

    /**
     * Memperbarui kontak.
     * Jenis kontak tidak boleh dialihkan ketika kontak masih digunakan.
     */
    public function update(
        Request $request,
        MaterialPurchaseContact $materialPurchaseContact
    ) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'contact_type' => ['required', 'in:bahan_baku,produksi'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'name.max' => 'Nama petugas maksimal 100 karakter.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'contact_type.required' => 'Jenis petugas wajib dipilih.',
            'contact_type.in' => 'Jenis petugas tidak valid.',
        ]);

        $number = $this->normalizeWhatsappNumber($validated['whatsapp_number']);

        if (!$this->isValidWhatsappNumber($number)) {
            return back()
                ->withInput()
                ->withErrors([
                    'whatsapp_number' => 'Nomor WhatsApp harus terdiri dari 10 sampai 15 digit.',
                ]);
        }

        $oldName = $materialPurchaseContact->name;
        $oldNumber = $materialPurchaseContact->whatsapp_number;
        $oldStatus = (bool) $materialPurchaseContact->is_active;
        $oldType = $materialPurchaseContact->contact_type;

        $newName = trim($validated['name']);
        $newStatus = $request->boolean('is_active');
        $newType = $validated['contact_type'];

        if ($oldType !== $newType) {
            if (
                in_array('bahan_baku', [$oldType, $newType], true) &&
                $this->hasActivePurchaseRequests($materialPurchaseContact->id)
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'Jenis kontak tidak dapat diubah karena masih digunakan dalam pengajuan pembelian yang belum selesai.');
            }

            if (
                in_array('produksi', [$oldType, $newType], true) &&
                $this->hasActiveProductionPlans($materialPurchaseContact->id)
            ) {
                return back()
                    ->withInput()
                    ->with('error', 'Jenis kontak tidak dapat diubah karena masih ada instruksi atau proses produksi yang belum selesai.');
            }
        }

        $hasChanges = $oldName !== $newName
            || $oldNumber !== $number
            || $oldStatus !== $newStatus
            || $oldType !== $newType;

        $materialPurchaseContact->update([
            'name' => $newName,
            'whatsapp_number' => $number,
            'contact_type' => $newType,
            'is_active' => $newStatus,
        ]);

        if ($hasChanges) {
            $this->notifyOwners(
                'Data Kontak Petugas Diperbarui',
                'Admin memperbarui kontak '
                    . $this->getContactTypeLabel($newType)
                    . ' ' . $newName
                    . '. Nomor WhatsApp: ' . $number
                    . '. Status: ' . ($newStatus ? 'Aktif' : 'Nonaktif') . '.'
            );
        }

        return redirect()
            ->route('material-purchase-contacts.index')
            ->with('success', 'Kontak petugas berhasil diperbarui.');
    }

    /**
     * Menghapus kontak hanya jika tidak sedang digunakan.
     * Riwayat pembelian dipertahankan melalui ON DELETE SET NULL dan
     * salinan nama/nomor petugas pada data pengajuan.
     */
    public function destroy(MaterialPurchaseContact $materialPurchaseContact)
    {
        $result = DB::transaction(function () use ($materialPurchaseContact) {
            $contact = MaterialPurchaseContact::query()
                ->whereKey($materialPurchaseContact->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $contact->contact_type === 'bahan_baku' &&
                $this->hasActivePurchaseRequests($contact->id)
            ) {
                return [
                    'deleted' => false,
                    'message' => 'Kontak tidak dapat dihapus karena masih digunakan dalam pengajuan pembelian yang belum selesai.',
                ];
            }

            if (
                $contact->contact_type === 'produksi' &&
                $this->hasActiveProductionPlans($contact->id)
            ) {
                return [
                    'deleted' => false,
                    'message' => 'Kontak tidak dapat dihapus karena masih ada instruksi atau proses produksi yang belum selesai.',
                ];
            }

            $data = [
                'name' => $contact->name,
                'type' => $contact->contact_type,
            ];

            $contact->delete();

            return [
                'deleted' => true,
                'data' => $data,
            ];
        });

        if (!$result['deleted']) {
            return redirect()
                ->route('material-purchase-contacts.index')
                ->with('error', $result['message']);
        }

        $this->notifyOwners(
            'Kontak Petugas Dihapus',
            'Admin menghapus kontak '
                . $this->getContactTypeLabel($result['data']['type'])
                . ' ' . $result['data']['name']
                . '. Riwayat pengajuan dan catatan sebelumnya tetap tersimpan.'
        );

        return redirect()
            ->route('material-purchase-contacts.index')
            ->with(
                'success',
                'Kontak berhasil dihapus. Riwayat dan catatan sebelumnya tetap tersimpan.'
            );
    }

    /**
     * Normalisasi nomor WhatsApp.
     */
    private function normalizeWhatsappNumber(string $number): string
    {
        $number = preg_replace('/\D+/', '', $number);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return $number;
    }

    /**
     * Validasi nomor WhatsApp.
     */
    private function isValidWhatsappNumber(string $number): bool
    {
        return preg_match('/^[0-9]{10,15}$/', $number) === 1;
    }
}
