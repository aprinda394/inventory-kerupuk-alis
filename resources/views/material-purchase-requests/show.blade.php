@extends('layouts.app')

@section('title', 'Detail Pengajuan Pembelian')

@section('content')

@php
    // Nomor dan status kontak sudah divalidasi oleh controller.
    // Tidak menggunakan nomor cadangan dari konfigurasi.
    $whatsappNumber = $whatsappNumber ?? '';

    $contactName = $validContact
        ? $purchaseRequest->materialPurchaseContact->name
        : null;

    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
    ];

    $statusColors = [
        'pending' => 'border-amber-500/20 bg-amber-500/10 text-amber-300',
        'approved' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
        'rejected' => 'border-red-500/20 bg-red-500/10 text-red-300',
        'completed' => 'border-blue-500/20 bg-blue-500/10 text-blue-300',
    ];

    $status = $purchaseRequest->status;
    $canEdit = $status === 'pending';

    $whatsappSent = !is_null($purchaseRequest->whatsapp_sent_at);
    $whatsappOpened = !is_null($purchaseRequest->whatsapp_opened_at);

    $receivingCompleted = $purchaseRequest->items->isNotEmpty()
        && $purchaseRequest->items->every(
            fn ($item) => $item->received_quantity !== null
        );

    $whatsappMessage = "Halo " . ($contactName ?: 'Petugas Pembeli Bahan Baku') . ",\n\n";
    $whatsappMessage .= "Saya Admin dari Pabrik Kerupuk Alis.\n\n";
    $whatsappMessage .= "Berikut daftar pembelian bahan baku yang telah disetujui:\n";
    $whatsappMessage .= "Kode Pengajuan: {$purchaseRequest->request_code}\n\n";

    foreach ($purchaseRequest->items as $index => $item) {
        $whatsappMessage .= ($index + 1) . ". ";
        $whatsappMessage .= $item->rawMaterial->name ?? 'Bahan baku';
        $whatsappMessage .= " - ";
        $whatsappMessage .= $item->requested_quantity . " ";
        $whatsappMessage .= $item->unit . "\n";
    }

    if ($purchaseRequest->request_notes) {
        $whatsappMessage .= "\nCatatan: {$purchaseRequest->request_notes}\n";
    }

    $whatsappMessage .= "\nMohon dilakukan pembelian sesuai daftar tersebut. Terima kasih.";

    $whatsappUrl = $whatsappNumber
        ? 'https://wa.me/' . $whatsappNumber . '?text=' . urlencode($whatsappMessage)
        : null;
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-r from-zinc-900 via-zinc-900 to-teal-950 p-6 shadow-xl">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-teal-500/10 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-sm text-zinc-400">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                    Inventory
                </a>
                <span>/</span>
                <a href="{{ route('purchase-requests.index') }}" class="transition hover:text-teal-400">
                    Pengajuan Pembelian
                </a>
                <span>/</span>
                <span class="text-zinc-300">Detail Pengajuan</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-teal-400">
                        Manajemen Pembelian
                    </p>

                    <h1 class="text-2xl font-bold text-white sm:text-3xl">
                        Detail Pengajuan Pembelian
                    </h1>

                    <p class="mt-2 text-sm text-zinc-400">
                        Informasi lengkap pengajuan pembelian bahan baku.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold {{ $statusColors[$status] ?? 'border-zinc-700 bg-zinc-800 text-zinc-300' }}">
                    <span class="h-2 w-2 rounded-full bg-current"></span>
                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                </span>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm font-medium text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm font-medium text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="rounded-xl border border-blue-500/30 bg-blue-500/10 p-4 text-sm font-medium text-blue-300">
            {{ session('info') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
            <p class="font-semibold text-red-300">
                Terdapat kesalahan pada pengisian:
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI PENGAJUAN --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Informasi Pengajuan
                    </h2>
                    <p class="mt-1 text-sm text-zinc-400">
                        Data umum pengajuan pembelian bahan baku.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                    Kode Pengajuan
                </p>
                <p class="mt-2 font-bold text-white">
                    {{ $purchaseRequest->request_code }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                    Tanggal Pengajuan
                </p>
                <p class="mt-2 font-semibold text-zinc-200">
                    {{ $purchaseRequest->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                    Admin Pengaju
                </p>
                <p class="mt-2 font-semibold text-zinc-200">
                    {{ $purchaseRequest->requestedBy->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                    Petugas Pembeli Bahan Baku
                </p>
                <p class="mt-2 font-semibold text-zinc-200">
                    {{ $contactName ?: 'Belum dipilih' }}
                </p>
                <p class="mt-1 text-sm text-zinc-400">
                    {{ $validContact ? $purchaseRequest->materialPurchaseContact->whatsapp_number : 'Kontak belum ditetapkan' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                    Status Pengajuan
                </p>
                <p class="mt-2 font-semibold text-zinc-200">
                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                </p>
            </div>

        </div>
    </div>

    {{-- PENETAPAN PETUGAS PEMBELI --}}
    @if($status === 'approved' && !$whatsappOpened && !$whatsappSent)
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">
            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-lg font-bold text-white">Petugas Pembeli Bahan Baku</h2>
                <p class="mt-1 text-sm text-zinc-400">
                    Pilih kontak petugas pembeli yang akan menerima instruksi pembelian melalui WhatsApp.
                    Hanya kontak pembelian bahan baku yang aktif yang tersedia.
                </p>
            </div>

            <form
                action="{{ route('purchase-requests.assign-contact', $purchaseRequest->id) }}"
                method="POST"
                class="space-y-4 p-6"
            >
                @csrf
                @method('PATCH')

                <div>
                    <label for="material_purchase_contact_id" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Pilih Petugas Pembeli
                    </label>

                    <select
                        id="material_purchase_contact_id"
                        name="material_purchase_contact_id"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >
                        <option value="">-- Pilih petugas pembeli --</option>
                        @foreach($contacts as $contact)
                            <option
                                value="{{ $contact->id }}"
                                @selected((string) old('material_purchase_contact_id', $validContact ? $purchaseRequest->material_purchase_contact_id : '') === (string) $contact->id)
                            >
                                {{ $contact->name }} - {{ $contact->whatsapp_number }}
                            </option>
                        @endforeach
                    </select>

                    @if($contacts->isEmpty())
                        <p class="mt-2 text-sm text-amber-300">
                            Belum ada kontak petugas pembeli bahan baku yang aktif. Tambahkan atau aktifkan kontak terlebih dahulu pada menu Kontak Petugas Pembelian.
                        </p>
                    @else
                        <p class="mt-2 text-xs text-zinc-500">
                            Kontak produksi tidak ditampilkan pada daftar ini.
                        </p>
                    @endif
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    @if($validContact)
                        <p class="text-sm text-emerald-300">
                            Kontak saat ini: {{ $purchaseRequest->materialPurchaseContact->name }}
                        </p>
                    @else
                        <p class="text-sm text-amber-300">
                            Petugas pembeli belum ditetapkan.
                        </p>
                    @endif

                    <button
                        type="submit"
                        @disabled($contacts->isEmpty())
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-teal-500 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Simpan Petugas Pembeli
                    </button>
                </div>
            </form>
        </div>
    @elseif($status === 'approved' && (!$validContact || $whatsappNumber === '') && !$whatsappSent)
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4">
            <p class="text-sm leading-6 text-amber-200">
                Kontak petugas pembeli belum valid atau nomor WhatsApp belum tersedia. Periksa data kontak sebelum melanjutkan proses pembelian.
            </p>
        </div>
    @endif

    {{-- DAFTAR BAHAN BAKU --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Daftar Bahan Baku
                    </h2>
                    <p class="mt-1 text-sm text-zinc-400">
                        Rincian bahan baku yang diajukan untuk pembelian.
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-zinc-800 text-zinc-300">
                    <tr>
                        <th class="px-6 py-3 font-semibold">No.</th>
                        <th class="px-6 py-3 font-semibold">Bahan Baku</th>
                        <th class="px-6 py-3 font-semibold">Kode</th>
                        <th class="px-6 py-3 font-semibold">Jumlah Pembelian</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($purchaseRequest->items as $index => $item)
                        <tr class="transition hover:bg-zinc-800/40">
                            <td class="px-6 py-4 text-zinc-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $item->rawMaterial->name ?? 'Bahan baku tidak ditemukan' }}
                            </td>

                            <td class="px-6 py-4 text-zinc-400">
                                {{ $item->rawMaterial->code ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-teal-300">
                                {{ number_format((float) $item->requested_quantity, 2, ',', '.') }}
                                {{ $item->unit }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-zinc-500">
                                Belum ada bahan baku dalam pengajuan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- CATATAN PENGAJUAN --}}
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 shadow-lg">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h8M8 14h5m-8 7l3-3h10a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v13l1 3z"/>
                </svg>
            </div>

            <h2 class="text-lg font-bold text-white">
                Catatan Pengajuan
            </h2>
        </div>

        <div class="mt-5 rounded-xl border border-zinc-800 bg-zinc-800/60 p-4">
            <p class="whitespace-pre-line text-sm leading-6 text-zinc-300">
                {{ $purchaseRequest->request_notes ?: 'Tidak ada catatan pengajuan.' }}
            </p>
        </div>
    </div>

    {{-- INFORMASI KEPUTUSAN OWNER --}}
    @if($status !== 'pending')
        <div class="rounded-2xl border {{ $status === 'rejected' ? 'border-red-500/30 bg-red-500/5' : 'border-emerald-500/30 bg-emerald-500/5' }} p-6">

            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $status === 'rejected' ? 'bg-red-500/10 text-red-400' : 'bg-emerald-500/10 text-emerald-400' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.003 12.003 0 003 9c0 5.591 3.824 10.291 9 11.622 5.176-1.331 9-6.031 9-11.622 0-1.042-.133-2.053-.382-3.016z"/>
                    </svg>
                </div>

                <h2 class="text-lg font-bold {{ $status === 'rejected' ? 'text-red-300' : 'text-emerald-300' }}">
                    Informasi Keputusan Owner
                </h2>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium text-zinc-500">
                        Diperiksa Oleh
                    </p>
                    <p class="mt-2 text-sm font-semibold text-zinc-200">
                        {{ $purchaseRequest->reviewedBy->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-zinc-500">
                        Waktu Pemeriksaan
                    </p>
                    <p class="mt-2 text-sm font-semibold text-zinc-200">
                        {{ $purchaseRequest->reviewed_at?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="mt-5">
                <p class="text-xs font-medium text-zinc-500">
                    Catatan Owner
                </p>

                <div class="mt-2 rounded-xl border border-zinc-700 bg-zinc-900/70 p-4">
                    <p class="whitespace-pre-line text-sm leading-6 text-zinc-300">
                        {{ $purchaseRequest->review_notes ?: 'Tidak ada catatan dari Owner.' }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- FORM PENERIMAAN BAHAN BAKU --}}
    @if($status === 'approved')

        @if($whatsappSent)

            <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

                <div class="border-b border-zinc-800 bg-teal-500/5 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/10 text-teal-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-white">
                                Penerimaan Bahan Baku
                            </h2>
                            <p class="mt-1 text-sm text-zinc-400">
                                Catat jumlah bahan baku yang benar-benar diterima dari petugas.
                            </p>
                        </div>
                    </div>
                </div>

                @if(!$receivingCompleted)

                    <form
                        action="{{ route('purchase-requests.receive', $purchaseRequest->id) }}"
                        method="POST"
                        class="p-6"
                    >
                        @csrf

                        <div class="mb-5 rounded-xl border border-amber-500/20 bg-amber-500/10 p-4">
                            <p class="text-sm leading-6 text-amber-200">
                                Isi jumlah aktual yang diterima. Jika bahan baku tidak tersedia,
                                isi angka 0 dan jelaskan alasannya pada catatan. Jika jumlah
                                diterima kurang atau lebih dari jumlah diajukan, catatan wajib
                                diisi. Stok hanya bertambah sesuai jumlah yang benar-benar diterima.
                            </p>
                        </div>

                        <div class="space-y-5">

                            @foreach($purchaseRequest->items as $index => $item)

                                <div class="rounded-xl border border-zinc-700 bg-zinc-800/40 p-5">

                                    <div class="mb-4">
                                        <p class="text-xs font-medium uppercase tracking-wider text-zinc-500">
                                            Bahan Baku {{ $index + 1 }}
                                        </p>

                                        <h3 class="mt-1 font-bold text-white">
                                            {{ $item->rawMaterial->name ?? 'Bahan baku tidak ditemukan' }}
                                        </h3>

                                        <p class="mt-1 text-sm text-zinc-400">
                                            Kode: {{ $item->rawMaterial->code ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                        <div>
                                            <label class="mb-2 block text-sm font-medium text-zinc-300">
                                                Jumlah Diajukan
                                            </label>

                                            <div class="rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 font-semibold text-zinc-200">
                                                {{ number_format((float) $item->requested_quantity, 2, ',', '.') }}
                                                {{ $item->unit }}
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                for="received_quantity_{{ $item->id }}"
                                                class="mb-2 block text-sm font-medium text-zinc-300"
                                            >
                                                Jumlah Diterima
                                            </label>

                                            <div class="flex items-center gap-2">
                                                <input
                                                    type="number"
                                                    id="received_quantity_{{ $item->id }}"
                                                    name="received_quantities[{{ $item->id }}]"
                                                    value="{{ old('received_quantities.' . $item->id) }}"
                                                    min="0"
                                                    step="0.01"
                                                    required
                                                    placeholder="Masukkan jumlah"
                                                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                                                >

                                                <span class="text-sm font-medium text-zinc-400">
                                                    {{ $item->unit }}
                                                </span>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="mt-4">
                                        <label
                                            for="receiving_notes_{{ $item->id }}"
                                            class="mb-2 block text-sm font-medium text-zinc-300"
                                        >
                                            Catatan Penerimaan
                                        </label>

                                        <textarea
                                            id="receiving_notes_{{ $item->id }}"
                                            name="receiving_notes[{{ $item->id }}]"
                                            rows="2"
                                            maxlength="1000"
                                            placeholder="Wajib diisi jika jumlah diterima berbeda. Contoh: Diterima lebih 5 kg karena petugas membeli dalam jumlah lebih banyak."
                                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                                        >{{ old('receiving_notes.' . $item->id) }}</textarea>

                                        <p class="mt-1 text-xs text-zinc-500">
                                            Catatan wajib jika jumlah diterima kurang, lebih, atau nol.
                                        </p>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                            <button
                                type="submit"
                                onclick="return confirm('Pastikan jumlah dan catatan penerimaan sudah benar. Stok akan langsung diperbarui setelah disimpan.');"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-teal-950/30 transition hover:bg-teal-500"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Penerimaan Bahan Baku
                            </button>
                        </div>

                    </form>

                @else

                    <div class="p-6">

                        <div class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4">
                            <p class="font-semibold text-emerald-300">
                                Penerimaan bahan baku sudah dicatat.
                            </p>

                            <p class="mt-1 text-sm text-emerald-200/80">
                                Stok telah diperbarui sesuai jumlah aktual yang diterima.
                            </p>
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-zinc-700">
                            <table class="w-full text-left text-sm">

                                <thead class="bg-zinc-800 text-zinc-300">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Bahan Baku</th>
                                        <th class="px-4 py-3 font-semibold">Diajukan</th>
                                        <th class="px-4 py-3 font-semibold">Diterima</th>
                                        <th class="px-4 py-3 font-semibold">Kekurangan</th>
                                        <th class="px-4 py-3 font-semibold">Kelebihan</th>
                                        <th class="px-4 py-3 font-semibold">Catatan</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-zinc-800">
                                    @foreach($purchaseRequest->items as $item)

                                        @php
                                            $received = (float) $item->received_quantity;
                                            $requested = (float) $item->requested_quantity;

                                            $excess = max(
                                                (float) ($item->excess_quantity ?? 0),
                                                $received - $requested,
                                                0
                                            );
                                        @endphp

                                        <tr>
                                            <td class="px-4 py-4 font-semibold text-white">
                                                {{ $item->rawMaterial->name ?? '-' }}
                                            </td>

                                            <td class="px-4 py-4 text-zinc-300">
                                                {{ number_format($requested, 2, ',', '.') }}
                                                {{ $item->unit }}
                                            </td>

                                            <td class="px-4 py-4 font-semibold text-emerald-400">
                                                {{ number_format($received, 2, ',', '.') }}
                                                {{ $item->unit }}
                                            </td>

                                            <td class="px-4 py-4 font-semibold {{ (float) $item->shortage_quantity > 0 ? 'text-red-400' : 'text-zinc-500' }}">
                                                {{ number_format((float) $item->shortage_quantity, 2, ',', '.') }}
                                                {{ $item->unit }}
                                            </td>

                                            <td class="px-4 py-4 font-semibold {{ $excess > 0 ? 'text-blue-400' : 'text-zinc-500' }}">
                                                {{ number_format($excess, 2, ',', '.') }}
                                                {{ $item->unit }}
                                            </td>

                                            <td class="px-4 py-4 text-zinc-400">
                                                {{ $item->receiving_notes ?: '-' }}
                                            </td>
                                        </tr>

                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>

                @endif

            </div>

        @else

            <div class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-6">

                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-amber-300">
                            Penerimaan Belum Dapat Dicatat
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-amber-200/80">
                            Pengajuan sudah disetujui Owner, tetapi pesan WhatsApp kepada
                            petugas pembeli belum ditandai terkirim.
                        </p>

                        <p class="mt-2 text-sm leading-6 text-amber-200/80">
                            Silakan kirim daftar pembelian melalui tombol WhatsApp di
                            bagian bawah halaman. Setelah pesan benar-benar terkirim,
                            tekan tombol <strong class="text-amber-300">Konfirmasi WhatsApp Sudah Dikirim</strong>.
                            Form penerimaan bahan baku akan tersedia setelah langkah tersebut.
                        </p>
                    </div>
                </div>

            </div>

        @endif
    @endif

    {{-- RINCIAN PENERIMAAN SETELAH SELESAI --}}
    @if($status === 'completed')

        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-800 bg-blue-500/5 px-6 py-5">
                <h2 class="text-lg font-bold text-white">
                    Rincian Penerimaan Bahan Baku
                </h2>

                <p class="mt-1 text-sm text-zinc-400">
                    Berikut hasil penerimaan bahan baku yang telah dicatat oleh Admin.
                </p>
            </div>

            <div class="p-6">

                <div class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4">
                    <p class="font-semibold text-emerald-300">
                        Pembelian bahan baku telah selesai.
                    </p>

                    <p class="mt-1 text-sm leading-6 text-emerald-200/80">
                        Penerimaan sudah disimpan dan stok bahan baku telah diperbarui
                        sesuai jumlah aktual yang diterima. Pengajuan ini tidak dapat
                        diproses kembali.
                    </p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-zinc-700">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-zinc-800 text-zinc-300">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Bahan Baku</th>
                                <th class="px-4 py-3 font-semibold">Diajukan</th>
                                <th class="px-4 py-3 font-semibold">Diterima</th>
                                <th class="px-4 py-3 font-semibold">Kekurangan</th>
                                <th class="px-4 py-3 font-semibold">Kelebihan</th>
                                <th class="px-4 py-3 font-semibold">Catatan</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-zinc-800">
                            @foreach($purchaseRequest->items as $item)

                                @php
                                    $received = (float) $item->received_quantity;
                                    $requested = (float) $item->requested_quantity;

                                    $excess = max(
                                        (float) ($item->excess_quantity ?? 0),
                                        $received - $requested,
                                        0
                                    );
                                @endphp

                                <tr>
                                    <td class="px-4 py-4 font-semibold text-white">
                                        {{ $item->rawMaterial->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-4 text-zinc-300">
                                        {{ number_format($requested, 2, ',', '.') }}
                                        {{ $item->unit }}
                                    </td>

                                    <td class="px-4 py-4 font-semibold text-emerald-400">
                                        {{ number_format($received, 2, ',', '.') }}
                                        {{ $item->unit }}
                                    </td>

                                    <td class="px-4 py-4 font-semibold {{ (float) $item->shortage_quantity > 0 ? 'text-red-400' : 'text-zinc-500' }}">
                                        {{ number_format((float) $item->shortage_quantity, 2, ',', '.') }}
                                        {{ $item->unit }}
                                    </td>

                                    <td class="px-4 py-4 font-semibold {{ $excess > 0 ? 'text-blue-400' : 'text-zinc-500' }}">
                                        {{ number_format($excess, 2, ',', '.') }}
                                        {{ $item->unit }}
                                    </td>

                                    <td class="px-4 py-4 text-zinc-400">
                                        {{ $item->receiving_notes ?: '-' }}
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    @endif

    {{-- INFORMASI STATUS --}}
    @if($status === 'pending')

        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4">
            <p class="text-sm leading-6 text-amber-200">
                Pengajuan masih menunggu pemeriksaan Owner. Kamu masih dapat
                mengubah atau menghapus pengajuan selama belum disetujui atau ditolak.
            </p>
        </div>

    @elseif($status === 'approved')

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg">

            <h2 class="font-bold text-white">
                Status Pengiriman WhatsApp
            </h2>

            @if($whatsappSent)

                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-4 py-2 text-sm font-semibold text-emerald-300">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Sudah Dikirim
                </div>

                <p class="mt-3 text-sm text-zinc-300">
                    Pesan WhatsApp dicatat telah dikirim pada:
                    <strong class="text-white">
                        {{ $purchaseRequest->whatsapp_sent_at->format('d/m/Y H:i') }}
                    </strong>
                </p>

            @else

                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-amber-500/20 bg-amber-500/10 px-4 py-2 text-sm font-semibold text-amber-300">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    Belum Dikirim
                </div>

                <p class="mt-3 text-sm leading-6 text-zinc-300">
                    Pengajuan telah disetujui Owner. Klik tombol
                    <strong class="text-white">Kirim ke {{ $contactName ?: 'Petugas' }}</strong>
                    untuk membuka WhatsApp di tab baru. Setelah pesan benar-benar terkirim,
                    kembali ke tab pengajuan dan konfirmasikan pengiriman tanpa perlu
                    memuat ulang halaman.
                </p>

                @if($whatsappOpened)

                    <p class="mt-3 rounded-lg border border-blue-500/20 bg-blue-500/10 p-3 text-sm text-blue-300">
                        WhatsApp sudah dibuka pada
                        <strong>{{ $purchaseRequest->whatsapp_opened_at->format('d/m/Y H:i') }}</strong>.
                        Pastikan pesan benar-benar sudah dikirim sebelum melakukan konfirmasi.
                    </p>

                @else

                    <p id="whatsapp-status-instruction" class="mt-3 rounded-lg border border-amber-500/20 bg-amber-500/10 p-3 text-sm text-amber-300">
                        Tombol konfirmasi akan tersedia setelah tombol WhatsApp diklik.
                    </p>

                @endif

            @endif

        </div>

    @elseif($status === 'rejected')

        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="text-sm leading-6 text-red-300">
                Pengajuan telah ditolak Owner. Pengajuan ini tidak dapat diedit
                maupun dihapus.
            </p>
        </div>

    @elseif($status === 'completed')

        <div class="rounded-xl border border-blue-500/20 bg-blue-500/10 p-4">
            <p class="text-sm leading-6 text-blue-300">
                Pengajuan pembelian telah selesai diproses. Data penerimaan sudah
                tersimpan dan tidak dapat diubah atau diterima ulang.
            </p>
        </div>

    @endif

    {{-- TOMBOL AKSI --}}
    <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-between">

        <a
            href="{{ route('purchase-requests.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-zinc-300 transition hover:bg-zinc-700 hover:text-white"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>

        <div class="flex flex-col gap-3 sm:flex-row">

            @if($canEdit)

                <a
                    href="{{ route('purchase-requests.edit', $purchaseRequest->id) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-500"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Pengajuan
                </a>

                <form
                    action="{{ route('purchase-requests.destroy', $purchaseRequest->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus pengajuan ini? Data yang dihapus tidak dapat dikembalikan.');"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-500/20 bg-red-500/10 px-5 py-3 text-sm font-semibold text-red-400 transition hover:bg-red-500/20"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Pengajuan
                    </button>
                </form>

            @endif

            @if($status === 'approved' && !empty($whatsappNumber))

                {{-- TOMBOL WHATSAPP HANYA MUNCUL SEBELUM DIKONFIRMASI --}}
                @if(!$whatsappSent)

                    <a
                        href="{{ route('purchase-requests.whatsapp-open', $purchaseRequest->id) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        id="open-whatsapp-purchase"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-950/30 transition hover:bg-emerald-500"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.52 3.48A11.9 11.9 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.16 1.6 5.97L.06 24l6.28-1.65a11.9 11.9 0 005.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.43zM12.06 21.8h-.01a9.9 9.9 0 01-5.04-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.87 9.87 0 01-1.52-5.28c0-5.46 4.45-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.9a9.84 9.84 0 012.9 7.01c0 5.46-4.45 9.9-9.92 9.9zm5.43-7.42c-.3-.15-1.77-.87-2.05-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47-.89-.8-1.49-1.78-1.66-2.08-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.08 4.49.71.31 1.27.5 1.7.64.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35z"/>
                        </svg>

                        Kirim ke {{ $contactName ?: 'Petugas Pembeli' }}
                    </a>

                    {{-- FORM KONFIRMASI --}}
                    <div
                        id="whatsapp-confirmation-wrapper"
                        class="space-y-3"
                        @if(!$whatsappOpened) hidden @endif
                    >
                        <form
                            action="{{ route('purchase-requests.whatsapp-sent', $purchaseRequest->id) }}"
                            method="POST"
                            class="space-y-3"
                        >
                            @csrf
                            @method('PATCH')

                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-blue-500/20 bg-blue-500/10 p-3">
                                <input
                                    type="checkbox"
                                    name="whatsapp_confirmation"
                                    value="sent"
                                    required
                                    class="mt-1 h-4 w-4 rounded border-zinc-600 bg-zinc-800 text-teal-500 focus:ring-teal-500"
                                >

                                <span class="text-sm leading-6 text-blue-200">
                                    Saya sudah menekan tombol <strong>Kirim</strong>
                                    di WhatsApp dan pesan berhasil terkirim kepada petugas.
                                </span>
                            </label>

                            <button
                                type="submit"
                                onclick="return confirm('Apakah pesan benar-benar sudah terkirim kepada petugas melalui WhatsApp?');"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-teal-500"
                            >
                                Konfirmasi WhatsApp Sudah Dikirim
                            </button>
                        </form>
                    </div>

                    @if(!$whatsappOpened)
                        <button
                            type="button"
                            id="whatsapp-not-opened"
                            disabled
                            class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-zinc-800 px-5 py-3 text-sm font-bold text-zinc-500"
                        >
                            Buka WhatsApp Terlebih Dahulu
                        </button>
                    @endif

                @else

                    {{-- TOMBOL KIRIM WHATSAPP TIDAK DITAMPILKAN LAGI --}}
                    <span class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-3 text-sm font-semibold text-emerald-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                        WhatsApp Sudah Dikirim
                    </span>

                @endif

            @elseif($status === 'approved')

                <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-sm text-amber-200">
                    Petugas pembeli bahan baku belum ditetapkan atau nomor WhatsApp belum tersedia. Tetapkan kontak yang aktif terlebih dahulu pada bagian Petugas Pembeli Bahan Baku.
                </div>

            @endif

        </div>
    </div>

</div>

{{-- JAVASCRIPT KONFIRMASI WHATSAPP TANPA REFRESH --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const whatsappLink = document.getElementById('open-whatsapp-purchase');
    const confirmationWrapper = document.getElementById('whatsapp-confirmation-wrapper');
    const whatsappNotOpened = document.getElementById('whatsapp-not-opened');
    const statusInstruction = document.getElementById('whatsapp-status-instruction');

    if (!whatsappLink || !confirmationWrapper) {
        return;
    }

    whatsappLink.addEventListener('click', function () {

        // Tampilkan form konfirmasi langsung di halaman saat WhatsApp dibuka.
        confirmationWrapper.hidden = false;

        // Hilangkan tombol yang meminta pengguna membuka WhatsApp terlebih dahulu.
        if (whatsappNotOpened) {
            whatsappNotOpened.hidden = true;
        }

        // Perbarui petunjuk tanpa memuat ulang halaman.
        if (statusInstruction) {
            statusInstruction.textContent =
                'WhatsApp telah dibuka di tab baru. Setelah pesan benar-benar terkirim, kembali ke halaman ini dan lakukan konfirmasi.';
        }

    });

});
</script>

@endsection