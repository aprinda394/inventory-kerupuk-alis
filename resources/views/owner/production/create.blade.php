@extends('layouts.app')

@section('title', 'Kirim Instruksi Produksi')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-6 shadow-xl">
        <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-500/5 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 flex items-center gap-2 text-sm text-slate-400">
                <a href="{{ route('owner.dashboard') }}" class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <a href="{{ route('owner.production.index') }}" class="transition hover:text-teal-400">
                    Pemantauan Produksi
                </a>
                <span>/</span>
                <span class="text-slate-500">Instruksi Baru</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-500/20 bg-teal-500/10 px-3 py-1 text-xs font-semibold text-teal-400">
                        <span class="h-2 w-2 rounded-full bg-teal-400"></span>
                        PANEL OWNER
                    </span>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Kirim Instruksi Produksi
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">
                        Buat instruksi produksi baru untuk diteruskan kepada Admin dan tim produksi.
                    </p>
                </div>

                <a href="{{ route('owner.production.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-slate-300 transition hover:border-zinc-600 hover:bg-zinc-700 hover:text-white">
                    <span>←</span>
                    Kembali
                </a>
            </div>
        </div>
    </section>

    {{-- INFORMASI ALUR --}}
    <section class="rounded-2xl border border-teal-500/20 bg-teal-500/5 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-lg text-teal-400">
                ℹ
            </div>

            <div>
                <h2 class="font-semibold text-teal-300">
                    Informasi Pengiriman Instruksi
                </h2>

                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                    Pilih produk yang sudah terdaftar, tentukan target dan tanggal produksi,
                    kemudian tambahkan instruksi khusus jika diperlukan.
                    Admin akan menerima notifikasi melalui aplikasi.
                </p>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
            <div class="flex items-start gap-3">
                <span class="text-lg text-red-400">⚠</span>

                <div>
                    <h3 class="font-semibold text-red-300">
                        Periksa kembali data yang dimasukkan
                    </h3>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-300">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- FORM INSTRUKSI --}}
    <form action="{{ route('owner.production.store') }}"
          method="POST"
          class="space-y-6">

        @csrf

        <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

            {{-- JUDUL FORM --}}
            <div class="border-b border-zinc-800 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-white">
                            Form Instruksi Produksi
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">
                            Lengkapi informasi produksi yang akan diperintahkan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- ISI FORM --}}
            <div class="space-y-6 p-6">

                {{-- PILIH PRODUK --}}
                <div>
                    <label for="product_id"
                           class="mb-2 block text-sm font-semibold text-slate-200">
                        Pilih Produk
                        <span class="text-red-400">*</span>
                    </label>

                    <div class="relative">
                        <select
                            name="product_id"
                            id="product_id"
                            required
                            class="w-full appearance-none rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 pr-11 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 @error('product_id') border-red-500 @enderror"
                        >
                            <option value="">-- Pilih Produk --</option>

                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}
                                >
                                    {{ $product->name }}
                                    @if ($product->code)
                                        ({{ $product->code }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    @error('product_id')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @else
                        <p class="mt-2 text-xs text-slate-500">
                            Pilih produk yang sudah terdaftar pada menu Produk Jadi.
                        </p>
                    @enderror

                    @if ($products->isEmpty())
                        <div class="mt-3 rounded-lg border border-amber-500/20 bg-amber-500/5 p-3">
                            <p class="text-xs leading-relaxed text-amber-300">
                                Belum ada produk yang terdaftar. Silakan tambahkan produk melalui menu Produk terlebih dahulu.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- TARGET DAN TANGGAL --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- TARGET PRODUKSI --}}
                    <div>
                        <label for="target_quantity"
                               class="mb-2 block text-sm font-semibold text-slate-200">
                            Target Produksi
                            <span class="text-red-400">*</span>
                        </label>

                        <div class="relative">
                            <input
                                type="number"
                                id="target_quantity"
                                name="target_quantity"
                                value="{{ old('target_quantity') }}"
                                placeholder="Contoh: 100"
                                min="0.01"
                                max="9999999999.99"
                                step="0.01"
                                required
                                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 pr-14 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 @error('target_quantity') border-red-500 @enderror"
                            >

                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-teal-400">
                                Kg
                            </span>
                        </div>

                        @error('target_quantity')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @else
                            <p class="mt-2 text-xs text-slate-500">
                                Tentukan jumlah produk yang harus dihasilkan.
                            </p>
                        @enderror
                    </div>

                    {{-- TANGGAL PRODUKSI --}}
                    <div>
                        <label for="production_date"
                               class="mb-2 block text-sm font-semibold text-slate-200">
                            Tanggal Produksi
                            <span class="text-red-400">*</span>
                        </label>

                        <input
                            type="date"
                            id="production_date"
                            name="production_date"
                            value="{{ old('production_date') }}"
                            required
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm text-white outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 [color-scheme:dark] @error('production_date') border-red-500 @enderror"
                        >

                        @error('production_date')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @else
                            <p class="mt-2 text-xs text-slate-500">
                                Tentukan tanggal pelaksanaan produksi.
                            </p>
                        @enderror
                    </div>

                </div>

                {{-- INSTRUKSI TAMBAHAN OWNER --}}
                <div>
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <label for="owner_instruction"
                               class="block text-sm font-semibold text-slate-200">
                            Instruksi Tambahan Owner
                        </label>

                        <span class="rounded-full border border-zinc-700 bg-zinc-800 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                            Opsional
                        </span>
                    </div>

                    <textarea
                        id="owner_instruction"
                        name="owner_instruction"
                        rows="5"
                        maxlength="2000"
                        placeholder="Tuliskan arahan khusus untuk proses produksi, jika ada..."
                        class="w-full resize-y rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-sm leading-relaxed text-white outline-none transition placeholder:text-slate-600 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 @error('owner_instruction') border-red-500 @enderror"
                    >{{ old('owner_instruction') }}</textarea>

                    @error('owner_instruction')
                        <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                    @else
                        <div class="mt-2 flex flex-col gap-1 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                            <span>
                                Contoh: ukuran produk, jenis kemasan, atau catatan khusus produksi.
                            </span>

                            <span id="instruction-counter">
                                0 / 2000 karakter
                            </span>
                        </div>
                    @enderror
                </div>

            </div>

            {{-- FOOTER FORM --}}
            <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 bg-zinc-950/50 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs leading-relaxed text-slate-500">
                    Pastikan informasi produksi sudah benar sebelum dikirim.
                </p>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <a href="{{ route('owner.production.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-800 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-zinc-700 hover:text-white">
                        Batal
                    </a>

                    <button
                        type="submit"
                        id="submit-button"
                        {{ $products->isEmpty() ? 'disabled' : '' }}
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-teal-950/30 transition hover:bg-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 focus:ring-offset-zinc-900 disabled:cursor-not-allowed disabled:opacity-40"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 12h14m-7-7l7 7-7 7"/>
                        </svg>
                        Kirim Instruksi Produksi
                    </button>
                </div>
            </div>

        </section>
    </form>

    {{-- ALUR INSTRUKSI --}}
    <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5">
        <h3 class="text-sm font-bold text-white">
            Alur Setelah Instruksi Dikirim
        </h3>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="flex items-start gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-teal-500/10 text-sm font-bold text-teal-400">
                    1
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-200">
                        Instruksi Tersimpan
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Sistem menyimpan instruksi produksi dari Owner.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-teal-500/10 text-sm font-bold text-teal-400">
                    2
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-200">
                        Admin Menerima Notifikasi
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Admin mendapatkan pemberitahuan melalui aplikasi.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-teal-500/10 text-sm font-bold text-teal-400">
                    3
                </div>

                <div>
                    <p class="text-sm font-semibold text-slate-200">
                        Produksi Dilaksanakan
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Admin meneruskan instruksi kepada petugas produksi.
                    </p>
                </div>
            </div>

        </div>
    </section>

</div>

{{-- JAVASCRIPT HITUNG KARAKTER --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('owner_instruction');
    const counter = document.getElementById('instruction-counter');

    if (textarea && counter) {
        function updateCounter() {
            counter.textContent =
                `${textarea.value.length} / 2000 karakter`;
        }

        textarea.addEventListener('input', updateCounter);
        updateCounter();
    }
});
</script>
@endsection
