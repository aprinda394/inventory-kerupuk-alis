@extends('layouts.app')

@section('title', 'Profil Admin')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    {{-- HEADER --}}
    <div>

        <p class="text-sm font-medium text-blue-600">
            Administrator
        </p>

        <h1 class="mt-1 text-2xl font-bold text-slate-900">
            Profil Admin
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Kelola informasi akun administrator.
        </p>

    </div>


    {{-- SUCCESS --}}
    @if (session('success'))

        <div
            class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
        >
            {{ session('success') }}
        </div>

    @endif


    {{-- ERROR --}}
    @if ($errors->any())

        <div
            class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        >

            <ul class="list-inside list-disc space-y-1">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- PROFILE CARD --}}
    <div
        class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200"
    >

        <div class="border-b border-slate-200 px-6 py-5">

            <div class="flex items-center gap-4">

                <div
                    class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-700"
                >
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>

                    <h2 class="font-bold text-slate-900">
                        {{ $user->name }}
                    </h2>

                    <p class="text-sm text-slate-500">
                        Administrator Sistem
                    </p>

                </div>

            </div>

        </div>


        <form
            action="{{ route('profile.update') }}"
            method="POST"
            class="space-y-6 p-6"
        >

            @csrf

            @method('PUT')


            {{-- NAMA --}}
            <div>

                <label
                    for="name"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Nama
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
                >

            </div>


            {{-- EMAIL --}}
            <div>

                <label
                    for="email"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
                >

            </div>


            <div class="border-t border-slate-200 pt-6">

                <h3 class="font-semibold text-slate-900">
                    Ubah Password
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Kosongkan jika tidak ingin mengubah password.
                </p>

            </div>


            {{-- PASSWORD --}}
            <div>

                <label
                    for="password"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Password Baru
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
                >

            </div>


            {{-- CONFIRM PASSWORD --}}
            <div>

                <label
                    for="password_confirmation"
                    class="mb-2 block text-sm font-semibold text-slate-700"
                >
                    Konfirmasi Password Baru
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="w-full rounded-xl border-slate-300 px-4 py-3 focus:border-blue-500 focus:ring-blue-500"
                >

            </div>


            {{-- BUTTON --}}
            <div class="flex justify-end">

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection