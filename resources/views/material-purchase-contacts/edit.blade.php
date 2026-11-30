@extends('layouts.app')

@section('title', 'Edit Kontak Petugas')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <section>
        <div class="mb-3 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">
                Dashboard
            </a>
            <span>/</span>
            <a href="{{ route('material-purchase-contacts.index') }}" class="transition hover:text-teal-400">
                Kontak Petugas
            </a>
            <span>/</span>
            <span class="text-slate-400">Edit Kontak</span>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white">
                    Edit Kontak Petugas
                </h1>
                <p class="mt-2 text-sm text-slate-400">
                    Perbarui informasi dan jenis kontak petugas.
                </p>
            </div>

            <a href="{{ route('material-purchase-contacts.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-zinc-600 hover:bg-zinc-800 hover:text-white">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali
            </a>
        </div>
    </section>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">
            <p class="text-sm font-semibold text-red-300">
                Kontak belum dapat diperbarui:
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-300/90">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI KONTAK --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/30 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">
                        Kontak yang Diedit
                    </p>
                    <h2 class="mt-1 text-lg font-bold text-white">
                        {{ $materialPurchaseContact->name }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        {{ $materialPurchaseContact->whatsapp_number }}
                    </p>
                </div>
            </div>

            <span class="inline-flex w-fit items-center rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1.5 text-xs font-semibold text-teal-400">
                {{ $materialPurchaseContact->contact_type === 'produksi' ? 'Petugas Produksi' : 'Petugas Bahan Baku' }}
            </span>
        </div>
    </section>

    {{-- FORM EDIT --}}
    <form
        action="{{ route('material-purchase-contacts.update', $materialPurchaseContact->id) }}"
        method="POST"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

            {{-- CARD HEADER --}}
            <div class="border-b border-zinc-800 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.12 2.12 0 113 3L11 16l-4 1 1-4 10.5-10.5z"/>
                        </svg>
                    </span>

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            Informasi Kontak
                        </h2>
                        <p class="mt-1 text-sm text-slate-400">
                            Pastikan data petugas yang dimasukkan sudah benar.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-5 sm:p-6">

                {{-- JENIS PETUGAS --}}
                <div>
                    <label for="contact_type" class="mb-2 block text-sm font-semibold text-slate-300">
                        Jenis Petugas
                        <span class="text-red-400">*</span>
                    </label>

                    <select
                        name="contact_type"
                        id="contact_type"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                        <option value="bahan_baku"
                            @selected(old('contact_type', $materialPurchaseContact->contact_type ?? 'bahan_baku') === 'bahan_baku')>
                            Petugas Bahan Baku
                        </option>

                        <option value="produksi"
                            @selected(old('contact_type', $materialPurchaseContact->contact_type ?? 'bahan_baku') === 'produksi')>
                            Petugas Produksi
                        </option>
                    </select>

                    <p class="mt-2 text-xs text-slate-500">
                        Jenis petugas menentukan penggunaan kontak dalam proses operasional.
                    </p>
                </div>

                {{-- NAMA PETUGAS --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-300">
                        Nama Petugas
                        <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $materialPurchaseContact->name) }}"
                        maxlength="100"
                        required
                        placeholder="Masukkan nama petugas"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >
                </div>

                {{-- NOMOR WHATSAPP --}}
                <div>
                    <label for="whatsapp_number" class="mb-2 block text-sm font-semibold text-slate-300">
                        Nomor WhatsApp
                        <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="tel"
                        name="whatsapp_number"
                        id="whatsapp_number"
                        value="{{ old('whatsapp_number', $materialPurchaseContact->whatsapp_number) }}"
                        maxlength="20"
                        required
                        placeholder="081234567890"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Gunakan nomor WhatsApp aktif. Contoh: 081234567890 atau 6281234567890.
                    </p>
                </div>

                {{-- STATUS --}}
                <div class="rounded-xl border border-zinc-800 bg-zinc-950/60 p-4">
                    <label class="flex cursor-pointer items-start gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $materialPurchaseContact->is_active))
                            class="mt-1 h-4 w-4 rounded border-zinc-600 bg-zinc-900 text-teal-500 focus:ring-teal-500 focus:ring-offset-zinc-950"
                        >

                        <div>
                            <p class="text-sm font-semibold text-slate-200">
                                Aktifkan Kontak
                            </p>
                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                Kontak aktif dapat digunakan oleh Admin sesuai jenis petugasnya. Kontak nonaktif tidak digunakan untuk pengiriman pesan atau pengajuan baru.
                            </p>
                        </div>
                    </label>
                </div>

            </div>
        </section>

        {{-- INFORMASI --}}
        <div class="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-4 sm:p-5">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-amber-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>

                <div>
                    <p class="text-sm font-semibold text-amber-300">
                        Informasi Perubahan Kontak
                    </p>
                    <p class="mt-1 text-sm leading-6 text-slate-400">
                        Perubahan nama, nomor WhatsApp, atau jenis petugas hanya berlaku untuk penggunaan berikutnya. Riwayat pengajuan yang sudah dibuat tetap menyimpan data kontak sebelumnya.
                    </p>
                </div>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

            <a href="{{ route('material-purchase-contacts.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-900 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-800 hover:text-white">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-teal-400/20 bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>
@endsection
