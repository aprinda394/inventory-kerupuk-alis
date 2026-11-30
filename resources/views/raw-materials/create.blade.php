@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')
<div class="mx-auto max-w-4xl space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-5 shadow-xl sm:p-6">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('dashboard') }}" class="transition hover:text-teal-400">Dashboard</a>
                <span>/</span>
                <a href="{{ route('raw-materials.index') }}" class="transition hover:text-teal-400">Persediaan Bahan Baku</a>
                <span>/</span>
                <span class="text-teal-400">Tambah</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        DATA BAHAN BAKU
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Tambah Bahan Baku
                    </h1>

                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Daftarkan bahan baku baru yang digunakan dalam proses produksi Kerupuk Alis.
                    </p>
                </div>

                <a href="{{ route('raw-materials.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-900 px-4 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-800 hover:text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- ERROR VALIDATION --}}
    @if($errors->any())
        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-5">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-500/10 text-red-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <div>
                    <p class="font-semibold text-red-300">Terdapat kesalahan pada data.</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-300">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- FORM --}}
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

        <div class="border-b border-zinc-800 px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-semibold text-white">Informasi Bahan Baku</h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Lengkapi informasi bahan baku yang akan didaftarkan.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('raw-materials.store') }}" method="POST" class="p-5 sm:p-7">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- NAMA --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">
                        Nama Bahan Baku <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Tepung Tapioka"
                        required
                        maxlength="150"
                        autocomplete="off"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >

                    @error('name')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SATUAN --}}
                <div>
                    <label for="unit" class="mb-2 block text-sm font-semibold text-slate-200">
                        Satuan <span class="text-red-400">*</span>
                    </label>

                    <select
                        id="unit"
                        name="unit"
                        required
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >
                        <option value="">Pilih satuan</option>
                        <option value="Kg" {{ old('unit') === 'Kg' ? 'selected' : '' }}>Kg</option>
                        <option value="Gram" {{ old('unit') === 'Gram' ? 'selected' : '' }}>Gram</option>
                        <option value="Liter" {{ old('unit') === 'Liter' ? 'selected' : '' }}>Liter</option>
                        <option value="Pcs" {{ old('unit') === 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="Karung" {{ old('unit') === 'Karung' ? 'selected' : '' }}>Karung</option>
                    </select>

                    @error('unit')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK AWAL --}}
                <div>
                    <label for="stock" class="mb-2 block text-sm font-semibold text-slate-200">
                        Jumlah Stok Awal <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', 0) }}"
                        min="0"
                        step="0.01"
                        required
                        placeholder="Masukkan jumlah stok"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Masukkan jumlah bahan baku yang tersedia saat pertama kali didaftarkan.
                    </p>

                    @error('stock')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK MINIMUM --}}
                <div>
                    <label for="minimum_stock" class="mb-2 block text-sm font-semibold text-slate-200">
                        Batas Minimum Stok <span class="text-red-400">*</span>
                    </label>

                    <input
                        type="number"
                        id="minimum_stock"
                        name="minimum_stock"
                        value="{{ old('minimum_stock', 0) }}"
                        min="0"
                        step="0.01"
                        required
                        placeholder="Masukkan batas minimum"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20"
                    >

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                        Sistem akan memberikan pemberitahuan apabila stok mencapai atau berada di bawah jumlah ini.
                    </p>

                    @error('minimum_stock')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- INFORMASI --}}
            <div class="mt-6 rounded-xl border border-sky-500/20 bg-sky-500/5 p-4">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-sky-300">Informasi Pendaftaran</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">
                            Kode bahan baku dibuat otomatis oleh sistem. Jika jumlah stok awal lebih dari nol, sistem akan mencatatnya sebagai kelompok stok awal. Pastikan satuan dan batas minimum sudah sesuai dengan kebutuhan produksi.
                        </p>
                    </div>
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-zinc-800 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('raw-materials.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-950/20 transition hover:bg-teal-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Bahan Baku
                </button>
            </div>

        </form>
    </section>

</div>
@endsection
