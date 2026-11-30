@extends('layouts.app')

@php
    $isOwner = auth()->check() && auth()->user()->isOwner();
    $roleName = $isOwner ? 'Owner' : 'Administrator';
    $profileTitle = $isOwner ? 'Pengaturan Akun Owner' : 'Pengaturan Akun Admin';
@endphp

@section('title', $profileTitle)

@section('content')
<div class="mx-auto max-w-4xl space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-900 to-teal-950/40 p-6 shadow-xl sm:p-8">
        <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-teal-500/10 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 flex items-center gap-2 text-xs font-medium text-zinc-400">
                <a href="{{ $isOwner ? route('owner.dashboard') : route('dashboard') }}"
                   class="transition hover:text-teal-400">
                    Dashboard
                </a>
                <span>/</span>
                <span class="text-teal-400">Pengaturan Akun</span>
            </div>

            <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-400">
                MANAJEMEN AKUN
            </p>

            <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                {{ $profileTitle }}
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-relaxed text-zinc-400">
                Kelola informasi pribadi dan keamanan akun {{ strtolower($roleName) }} Anda.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            <div class="mb-2 flex items-center gap-2 font-semibold">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.72 3h16.92a2 2 0 001.72-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>
                Terdapat kesalahan pada pengisian data
            </div>

            <ul class="list-inside list-disc space-y-1 text-red-300">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI AKUN --}}
    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-lg">

        <div class="border-b border-zinc-800 p-5 sm:p-6">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-teal-500/20 bg-teal-500/10 text-2xl font-bold text-teal-400">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="truncate text-lg font-bold text-white">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-1 text-sm text-zinc-400">
                        {{ $user->email }}
                    </p>
                    <span class="mt-2 inline-flex items-center rounded-full border border-teal-500/20 bg-teal-500/10 px-2.5 py-1 text-xs font-semibold text-teal-400">
                        {{ $roleName }} Sistem
                    </span>
                </div>
            </div>
        </div>

        <form
            action="{{ $isOwner ? route('owner.profile.update') : route('profile.update') }}"
            method="POST"
            class="space-y-7 p-5 sm:p-6"
        >
            @csrf
            @method('PUT')

            {{-- INFORMASI PRIBADI --}}
            <section class="space-y-5">
                <div>
                    <h3 class="text-base font-bold text-white">
                        Informasi Pribadi
                    </h3>
                    <p class="mt-1 text-sm text-zinc-500">
                        Perbarui nama dan alamat email akun Anda.
                    </p>
                </div>

                {{-- NAMA --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="100"
                        autocomplete="name"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="email"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                        placeholder="nama@email.com"
                    >
                </div>
            </section>

            <div class="border-t border-zinc-800"></div>

            {{-- KEAMANAN AKUN --}}
            <section class="space-y-5">
                <div>
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm2-11V7a4 4 0 118 0v4H8z"/>
                        </svg>
                        <h3 class="text-base font-bold text-white">
                            Keamanan Akun
                        </h3>
                    </div>

                    <p class="mt-1 text-sm text-zinc-500">
                        Kosongkan kedua kolom password jika tidak ingin menggantinya.
                    </p>
                </div>

                {{-- PASSWORD BARU --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Password Baru
                    </label>

                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 pr-12 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                            placeholder="Masukkan password baru"
                        >

                        <button
                            type="button"
                            onclick="togglePasswordVisibility('password', 'eye-password')"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-zinc-500 transition hover:text-teal-400"
                            aria-label="Tampilkan password"
                            title="Tampilkan atau sembunyikan password"
                        >
                            <svg id="eye-password" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7S2.25 12 2.25 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-zinc-300">
                        Konfirmasi Password Baru
                    </label>

                    <div class="relative">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-zinc-700 bg-zinc-800/70 px-4 py-3 pr-12 text-sm text-white outline-none transition placeholder:text-zinc-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10"
                            placeholder="Ulangi password baru"
                        >

                        <button
                            type="button"
                            onclick="togglePasswordVisibility('password_confirmation', 'eye-password-confirmation')"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-zinc-500 transition hover:text-teal-400"
                            aria-label="Tampilkan konfirmasi password"
                            title="Tampilkan atau sembunyikan password"
                        >
                            <svg id="eye-password-confirmation" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7S2.25 12 2.25 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold text-zinc-950 shadow-lg shadow-teal-500/10 transition hover:bg-teal-400 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:ring-offset-2 focus:ring-offset-zinc-900"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- INFORMASI TAMBAHAN --}}
    <div class="flex items-start gap-3 rounded-xl border border-zinc-800 bg-zinc-900/60 p-4">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.72 3h16.92a2 2 0 001.72-3L13.7 3.86a2 2 0 00-3.4 0z"/>
        </svg>

        <p class="text-xs leading-relaxed text-zinc-400">
            Pastikan informasi akun selalu benar dan gunakan password yang kuat untuk menjaga keamanan akun sistem.
        </p>
    </div>
</div>

{{-- SCRIPT LIHAT PASSWORD --}}
<script>
    function togglePasswordVisibility(inputId, buttonId) {
        const input = document.getElementById(inputId);
        const button = document.getElementById(buttonId);

        if (!input || !button) {
            return;
        }

        if (input.type === 'password') {
            input.type = 'text';

            button.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 3l18 18M10.584 10.587a2 2 0 002.829 2.829"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9.88 5.09A10.7 10.7 0 0112 4.875c6.25 0 9.75 7.125 9.75 7.125a17.5 17.5 0 01-3.05 3.89M6.61 6.61C3.79 8.2 2.25 12 2.25 12s3.5 7.125 9.75 7.125c1.18 0 2.25-.25 3.21-.68"/>
            `;
        } else {
            input.type = 'password';

            button.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7S2.25 12 2.25 12Z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
</script>
@endsection
