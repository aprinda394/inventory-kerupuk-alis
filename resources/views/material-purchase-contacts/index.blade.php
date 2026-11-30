@extends('layouts.app')

@section('title', 'Kontak Petugas')

@section('content')
<div class="space-y-7">

    {{-- HEADER KONTAK PETUGAS --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-xl sm:p-7">
        <div class="mb-5 flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                Dashboard
            </a>
            <span>/</span>
            <span class="text-slate-400">Kontak Petugas</span>
        </div>

        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                    <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                    MANAJEMEN KONTAK
                </span>

                <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Kontak Petugas
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Kelola kontak WhatsApp petugas bahan baku dan petugas produksi.
                </p>
            </div>

            <a href="{{ route('material-purchase-contacts.create') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4"/>
                </svg>

                Tambah Kontak
            </a>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm font-medium text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm font-medium text-red-300">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN KONTAK --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-xl sm:p-6">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-white">
                Ringkasan Kontak
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                Informasi keseluruhan kontak petugas dalam sistem.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            {{-- TOTAL KONTAK --}}
            <div class="relative overflow-hidden rounded-2xl border border-zinc-700/70 bg-zinc-950/70 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Total Kontak</p>
                        <p class="mt-3 text-3xl font-bold text-white">
                            {{ $totalContacts }}
                        </p>
                        <p class="mt-1 text-xs text-teal-400">
                            Seluruh petugas terdaftar
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-2xl">
                        👥
                    </span>
                </div>
            </div>

            {{-- KONTAK AKTIF --}}
            <div class="relative overflow-hidden rounded-2xl border border-zinc-700/70 bg-zinc-950/70 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Kontak Aktif</p>
                        <p class="mt-3 text-3xl font-bold text-emerald-400">
                            {{ $totalActiveContacts }}
                        </p>
                        <p class="mt-1 text-xs text-emerald-400">
                            Kontak siap digunakan
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-emerald-500/20 bg-emerald-500/10 text-2xl">
                        ✓
                    </span>
                </div>
            </div>

            {{-- PENGAJUAN AKTIF --}}
            <div class="relative overflow-hidden rounded-2xl border border-zinc-700/70 bg-zinc-950/70 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-400">Pengajuan Pembelian Aktif</p>
                        <p class="mt-3 text-3xl font-bold text-amber-400">
                            {{ $totalActiveRequests }}
                        </p>
                        <p class="mt-1 text-xs text-amber-400">
                            Pengajuan masih berjalan
                        </p>
                    </div>

                    <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-2xl">
                        📋
                    </span>
                </div>
            </div>

        </div>
    </section>

    {{-- TABEL PETUGAS BAHAN BAKU --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sky-500/20 bg-sky-500/10 text-xl">
                        🛒
                    </span>

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            Petugas Pembeli Bahan Baku
                        </h2>
                        <p class="mt-1 text-sm text-slate-400">
                            Kontak untuk komunikasi pembelian bahan baku.
                        </p>
                    </div>
                </div>

                <span class="w-fit rounded-full border border-sky-500/20 bg-sky-500/10 px-3 py-1.5 text-xs font-semibold text-sky-300">
                    {{ $bahanBakuContacts->total() }} Kontak
                </span>
            </div>

            {{-- PENCARIAN BAHAN BAKU --}}
            <form action="{{ route('material-purchase-contacts.index') }}"
                  method="GET"
                  class="mt-5 flex flex-col gap-2 sm:flex-row">

                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35"/>
                    </svg>

                    <input
                        type="text"
                        name="search_bahan_baku"
                        value="{{ $bahanBakuSearch }}"
                        placeholder="Cari nama atau nomor WhatsApp petugas bahan baku..."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                <button type="submit"
                        class="rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    Cari
                </button>

                @if($bahanBakuSearch)
                    <a href="{{ route('material-purchase-contacts.index', ['search_produksi' => $produksiSearch]) }}"
                       class="rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-center text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-950/60 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Petugas</th>
                        <th class="px-6 py-4">Nomor WhatsApp</th>
                        <th class="px-6 py-4">Pengajuan Aktif</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($bahanBakuContacts as $index => $contact)
                        <tr class="transition hover:bg-zinc-800/40">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $bahanBakuContacts->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-200">
                                {{ $contact->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-300">
                                {{ $contact->whatsapp_number }}
                            </td>

                            <td class="px-6 py-4">
                                @if($contact->active_purchase_requests_count > 0)
                                    <span class="rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1.5 text-xs font-semibold text-amber-300">
                                        {{ $contact->active_purchase_requests_count }} pengajuan
                                    </span>
                                @else
                                    <span class="rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs text-slate-400">
                                        0 pengajuan
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if($contact->is_active)
                                    <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-400">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('material-purchase-contacts.edit', $contact) }}"
                                       class="rounded-lg border border-amber-500/20 bg-amber-500/10 px-3 py-2 text-xs font-semibold text-amber-300 transition hover:bg-amber-500/20">
                                        Edit
                                    </a>

                                    <form action="{{ route('material-purchase-contacts.destroy', $contact) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kontak {{ addslashes($contact->name) }}?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-300 transition hover:bg-red-500/20">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-3xl">🛒</div>
                                <p class="mt-3 font-semibold text-white">
                                    Belum Ada Kontak Petugas Bahan Baku
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan kontak petugas pembeli bahan baku.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bahanBakuContacts->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $bahanBakuContacts->links() }}
            </div>
        @endif

    </section>

    {{-- TABEL PETUGAS PRODUKSI --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-xl">
                        🏭
                    </span>

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            Petugas Produksi
                        </h2>
                        <p class="mt-1 text-sm text-slate-400">
                            Kontak untuk pengiriman instruksi produksi melalui WhatsApp.
                        </p>
                    </div>
                </div>

                <span class="w-fit rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-300">
                    {{ $produksiContacts->total() }} Kontak
                </span>
            </div>

            {{-- PENCARIAN PRODUKSI --}}
            <form action="{{ route('material-purchase-contacts.index') }}"
                  method="GET"
                  class="mt-5 flex flex-col gap-2 sm:flex-row">

                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-width="2" d="m21 21-4.35-4.35"/>
                    </svg>

                    <input
                        type="text"
                        name="search_produksi"
                        value="{{ $produksiSearch }}"
                        placeholder="Cari nama atau nomor WhatsApp petugas produksi..."
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 py-3 pl-11 pr-4 text-sm text-white placeholder:text-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                <button type="submit"
                        class="rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400">
                    Cari
                </button>

                @if($produksiSearch)
                    <a href="{{ route('material-purchase-contacts.index', ['search_bahan_baku' => $bahanBakuSearch]) }}"
                       class="rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-center text-sm font-semibold text-slate-300 transition hover:bg-zinc-700">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="border-b border-zinc-800 bg-zinc-950/60 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Petugas</th>
                        <th class="px-6 py-4">Nomor WhatsApp</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-800">
                    @forelse($produksiContacts as $index => $contact)
                        <tr class="transition hover:bg-zinc-800/40">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $produksiContacts->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-200">
                                {{ $contact->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-300">
                                {{ $contact->whatsapp_number }}
                            </td>

                            <td class="px-6 py-4">
                                @if($contact->is_active)
                                    <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold text-emerald-300">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-slate-400">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('material-purchase-contacts.edit', $contact) }}"
                                       class="rounded-lg border border-amber-500/20 bg-amber-500/10 px-3 py-2 text-xs font-semibold text-amber-300 transition hover:bg-amber-500/20">
                                        Edit
                                    </a>

                                    <form action="{{ route('material-purchase-contacts.destroy', $contact) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kontak {{ addslashes($contact->name) }}?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-300 transition hover:bg-red-500/20">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="text-3xl">🏭</div>
                                <p class="mt-3 font-semibold text-white">
                                    Belum Ada Kontak Petugas Produksi
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan kontak petugas produksi untuk pengiriman instruksi.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($produksiContacts->hasPages())
            <div class="border-t border-zinc-800 px-5 py-4 sm:px-6">
                {{ $produksiContacts->links() }}
            </div>
        @endif

    </section>

</div>
@endsection
