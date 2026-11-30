@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="mx-auto max-w-4xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard Owner
                </a>
                <span>/</span>
                <a href="{{ route('owner.products.index') }}" class="transition hover:text-teal-400">
                    Persediaan Produk Jadi
                </a>
                <span>/</span>
                <span class="text-teal-400">Tambah Produk</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DATA PRODUK JADI
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Tambah Produk
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Daftarkan jenis produk jadi yang akan dikelola dalam persediaan.
                    </p>
                </div>

                <a href="{{ route('owner.products.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-teal-500/30 hover:bg-zinc-700 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            <p class="font-semibold">Data belum dapat disimpan.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        {{-- FORM HEADER --}}
        <div class="border-b border-zinc-800 px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-white">Informasi Produk</h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Lengkapi informasi produk yang akan didaftarkan.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('owner.products.store') }}" method="POST" class="space-y-6 p-5 sm:p-7">
            @csrf

            {{-- NAMA PRODUK --}}
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">
                    Nama Produk <span class="text-red-400">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Kerupuk Alis Original"
                    maxlength="150"
                    autocomplete="off"
                    required
                    autofocus
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white placeholder-slate-600 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                >

                @error('name')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-500">
                    Gunakan nama produk yang jelas dan mudah dikenali.
                </p>
            </div>

            {{-- KODE PRODUK --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">
                    Kode Produk
                </label>

                <div class="flex items-center justify-between rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-500/10 text-teal-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10v10H7zM4 4h4v4H4zM16 4h4v4h-4zM4 16h4v4H4z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-white">
                                Dibuat Otomatis
                            </p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Format kode: KRK-001, KRK-002, dan seterusnya.
                            </p>
                        </div>
                    </div>

                    <span class="rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        Otomatis
                    </span>
                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Kode produk akan dibuat oleh sistem setelah data berhasil disimpan.
                </p>
            </div>

            {{-- SATUAN STOK --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">
                    Satuan Stok
                </label>

                <div class="flex items-center justify-between rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-500/10 text-teal-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-6-6h12"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-white">
                                Kilogram (Kg)
                            </p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Satuan dasar persediaan produk
                            </p>
                        </div>
                    </div>

                    <span class="rounded-lg border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        Otomatis
                    </span>
                </div>

                <p class="mt-2 text-xs text-slate-500">
                    Seluruh stok produk jadi disimpan menggunakan satuan Kg.
                </p>
            </div>

            {{-- STOK AWAL --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">
                    Stok Awal
                </label>

                <div class="flex items-center justify-between rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3">
                    <div>
                        <p class="text-2xl font-bold text-white">
                            0 <span class="text-base text-slate-400">Kg</span>
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Belum ada stok produk
                        </p>
                    </div>

                    <span class="rounded-lg border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-xs font-semibold text-violet-300">
                        Otomatis
                    </span>
                </div>

                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Stok akan bertambah setelah hasil produksi dinyatakan lolos QC. Stok awal tidak diinput melalui halaman ini.
                </p>
            </div>

            {{-- INFORMASI --}}
            <div class="rounded-xl border border-sky-500/20 bg-sky-500/5 p-4">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-sky-300">
                            Informasi Pengelolaan Stok
                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            Produk yang berhasil didaftarkan akan memiliki stok awal 0 Kg. Produk jadi yang lolos pemeriksaan Quality Control akan tercatat sebagai stok masuk beserta riwayat produksinya.
                        </p>
                    </div>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('owner.products.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Produk
                </button>

            </div>

        </form>
    </section>
</div>
@endsection
