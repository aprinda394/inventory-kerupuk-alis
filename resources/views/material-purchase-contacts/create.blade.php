
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-zinc-950 px-4 py-6 text-white sm:px-6 lg:px-8">

    <div class="mx-auto max-w-4xl">

        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('material-purchase-contacts.index') }}"
               class="transition hover:text-teal-400">
                Kontak Petugas
            </a>
            <span>/</span>
            <span class="text-white">Tambah Kontak</span>
        </div>

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white">
                Tambah Kontak Petugas
            </h1>
            <p class="mt-1 text-sm text-slate-400">
                Tambahkan kontak petugas bahan baku atau petugas produksi.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                    <div>
                        <p class="font-semibold text-red-400">
                            Terdapat kesalahan pada formulir
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Form Card --}}
        <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

            <div class="border-b border-zinc-800 px-6 py-5">
                <h2 class="text-base font-semibold text-white">
                    Informasi Kontak
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Lengkapi informasi petugas yang akan disimpan.
                </p>
            </div>

            <form action="{{ route('material-purchase-contacts.store') }}"
                  method="POST"
                  class="space-y-6 p-6">

                @csrf

                {{-- Jenis Petugas --}}
                <div>
                    <label for="contact_type"
                           class="mb-2 block text-sm font-medium text-slate-300">
                        Jenis Petugas
                        <span class="text-red-400">*</span>
                    </label>

                    <select name="contact_type"
                            id="contact_type"
                            required
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                        <option value="bahan_baku"
                            {{ old('contact_type', 'bahan_baku') === 'bahan_baku' ? 'selected' : '' }}>
                            Petugas Bahan Baku
                        </option>

                        <option value="produksi"
                            {{ old('contact_type') === 'produksi' ? 'selected' : '' }}>
                            Petugas Produksi
                        </option>
                    </select>

                    <p class="mt-2 text-xs text-slate-500">
                        Pilih jenis petugas sesuai dengan tugas dan tanggung jawabnya.
                    </p>
                </div>

                {{-- Nama Petugas --}}
                <div>
                    <label for="name"
                           class="mb-2 block text-sm font-medium text-slate-300">
                        Nama Petugas
                        <span class="text-red-400">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           required
                           placeholder="Masukkan nama petugas"
                           class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    @error('name')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor WhatsApp --}}
                <div>
                    <label for="whatsapp_number"
                           class="mb-2 block text-sm font-medium text-slate-300">
                        Nomor WhatsApp
                        <span class="text-red-400">*</span>
                    </label>

                    <input type="text"
                           name="whatsapp_number"
                           id="whatsapp_number"
                           value="{{ old('whatsapp_number') }}"
                           required
                           placeholder="Contoh: 081234567890"
                           class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                    @error('whatsapp_number')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @enderror

                    <p class="mt-2 text-xs text-slate-500">
                        Masukkan nomor WhatsApp aktif agar dapat dihubungi melalui sistem.
                    </p>
                </div>

                {{-- Status Aktif --}}
                <div class="rounded-xl border border-zinc-800 bg-zinc-950 p-4">
                    <label class="flex cursor-pointer items-start gap-3">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                               class="mt-1 h-4 w-4 rounded border-zinc-600 bg-zinc-900 text-teal-500 focus:ring-teal-500 focus:ring-offset-zinc-950">

                        <span>
                            <span class="block text-sm font-medium text-white">
                                Aktifkan kontak petugas
                            </span>
                            <span class="mt-1 block text-xs text-slate-400">
                                Kontak aktif dapat digunakan oleh Admin untuk menghubungi petugas.
                            </span>
                        </span>
                    </label>
                </div>

                {{-- Informasi Jenis Kontak --}}
                <div class="rounded-xl border border-teal-500/20 bg-teal-500/5 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-teal-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-teal-400">
                                Informasi Jenis Petugas
                            </p>

                            <ul class="mt-2 space-y-1.5 text-xs leading-relaxed text-slate-400">
                                <li>
                                    <span class="font-medium text-slate-300">
                                        Petugas Bahan Baku:
                                    </span>
                                    dihubungi Admin untuk pembelian atau pengadaan bahan baku.
                                </li>
                                <li>
                                    <span class="font-medium text-slate-300">
                                        Petugas Produksi:
                                    </span>
                                    dihubungi Admin untuk menyampaikan instruksi atau target produksi.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('material-purchase-contacts.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-medium text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-5 py-3 text-sm font-semibold text-zinc-950 transition hover:bg-teal-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-zinc-900">
                        <svg class="h-4 w-4"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Simpan Kontak
                    </button>

                </div>

            </form>
        </div>

    </div>
</div>
@endsection
