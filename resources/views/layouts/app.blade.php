<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Inventory Kerupuk Alis')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="min-h-screen">

        {{-- =========================
            NAVBAR
        ========================== --}}
        <nav class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="flex min-h-16 items-center justify-between gap-4">

                    {{-- LOGO / BRAND --}}
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-sm font-bold text-slate-800">
                                Inventory Kerupuk Alis
                            </p>

                            <p class="text-xs text-slate-500">
                                Sistem Manajemen Produksi
                            </p>
                        </div>

                    </a>


                    {{-- NAVIGATION --}}
                    <div class="hidden items-center gap-1 lg:flex">

                        {{-- Dashboard --}}
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition
                           {{ request()->routeIs('dashboard')
                               ? 'bg-blue-50 text-blue-700'
                               : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Dashboard
                        </a>

                        {{-- Bahan Baku --}}
                        <a href="{{ route('raw-materials.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition
                           {{ request()->routeIs('raw-materials.*')
                               ? 'bg-blue-50 text-blue-700'
                               : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Bahan Baku
                        </a>

                        {{-- Transaksi Stok --}}
                        <a href="{{ route('stock-transactions.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition
                           {{ request()->routeIs('stock-transactions.*')
                               ? 'bg-blue-50 text-blue-700'
                               : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Transaksi Stok
                        </a>

                        {{-- Produk --}}
                        <a href="{{ route('products.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition
                           {{ request()->routeIs('products.*')
                               ? 'bg-blue-50 text-blue-700'
                               : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Produk
                        </a>

                        {{-- Produksi --}}
                        <a href="{{ route('production-plans.index') }}"
                           class="rounded-lg px-3 py-2 text-sm font-medium transition
                           {{ request()->routeIs('production-plans.*')
                               ? 'bg-blue-50 text-blue-700'
                               : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Produksi
                        </a>

                    </div>


                    {{-- USER AREA --}}
                    <div class="flex items-center gap-3">

                        {{-- PROFILE --}}
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 rounded-lg px-2 py-1.5 transition hover:bg-slate-100">

                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>

                            <div class="hidden text-left md:block">
                                <p class="max-w-32 truncate text-sm font-semibold text-slate-700">
                                    {{ auth()->user()->name ?? 'Administrator' }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    Administrator
                                </p>
                            </div>

                        </a>


                        {{-- LOGOUT --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                                <span class="hidden sm:inline">
                                    Logout
                                </span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5 sm:hidden"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>

                            </button>
                        </form>

                    </div>

                </div>


                {{-- MOBILE NAVIGATION --}}
                <div class="flex gap-1 overflow-x-auto border-t border-slate-100 py-2 lg:hidden">

                    <a href="{{ route('dashboard') }}"
                       class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium
                       {{ request()->routeIs('dashboard')
                           ? 'bg-blue-50 text-blue-700'
                           : 'text-slate-600 hover:bg-slate-100' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('raw-materials.index') }}"
                       class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium
                       {{ request()->routeIs('raw-materials.*')
                           ? 'bg-blue-50 text-blue-700'
                           : 'text-slate-600 hover:bg-slate-100' }}">
                        Bahan Baku
                    </a>

                    <a href="{{ route('stock-transactions.index') }}"
                       class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium
                       {{ request()->routeIs('stock-transactions.*')
                           ? 'bg-blue-50 text-blue-700'
                           : 'text-slate-600 hover:bg-slate-100' }}">
                        Transaksi Stok
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium
                       {{ request()->routeIs('products.*')
                           ? 'bg-blue-50 text-blue-700'
                           : 'text-slate-600 hover:bg-slate-100' }}">
                        Produk
                    </a>

                    <a href="{{ route('production-plans.index') }}"
                       class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-medium
                       {{ request()->routeIs('production-plans.*')
                           ? 'bg-blue-50 text-blue-700'
                           : 'text-slate-600 hover:bg-slate-100' }}">
                        Produksi
                    </a>

                </div>

            </div>
        </nav>


        {{-- =========================
            MAIN CONTENT
        ========================== --}}
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7" />
                    </svg>

                    <p class="text-sm font-medium">
                        {{ session('success') }}
                    </p>

                </div>
            @endif


            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>

                    <p class="text-sm font-medium">
                        {{ session('error') }}
                    </p>

                </div>
            @endif


            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">

                    <p class="mb-2 text-sm font-semibold text-red-800">
                        Terdapat kesalahan:
                    </p>

                    <ul class="list-inside list-disc space-y-1 text-sm text-red-700">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif


            {{-- ISI HALAMAN --}}
            @yield('content')

        </main>


        {{-- =========================
            FOOTER
        ========================== --}}
        <footer class="mt-8 border-t border-slate-200 bg-white">

            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-center sm:flex-row sm:px-6 lg:px-8">

                <p class="text-xs text-slate-500">
                    &copy; {{ date('Y') }} Inventory Kerupuk Alis
                </p>

                <p class="text-xs text-slate-400">
                    Sistem Inventory Control & Perencanaan Produksi
                </p>

            </div>

        </footer>

    </div>

</body>
</html>