@extends('layouts.app')

@section('title', 'Notifikasi')

@section('page-heading', 'Notifikasi')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Notifikasi</h1>
            <p class="text-sm text-gray-400 mt-1">
                Pemberitahuan aktivitas terbaru sistem.
            </p>
        </div>

        @if($notifications->total() > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit"
                    class="px-4 py-2 rounded-lg text-sm font-semibold
                    bg-teal-700 hover:bg-teal-600 text-white transition">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    {{-- DAFTAR NOTIFIKASI --}}
    <div class="rounded-xl border border-white/10 bg-[#18181b] overflow-hidden">

        @forelse($notifications as $notification)

            @php
                $data = $notification->data ?? [];
                $title = data_get($data, 'title', 'Pemberitahuan');
                $message = data_get($data, 'message', 'Ada aktivitas baru.');
            @endphp

            <div class="flex flex-col sm:flex-row sm:items-center gap-4
                p-4 border-b border-white/5 last:border-b-0 bg-teal-500/5">

                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center
                    rounded-xl border border-teal-500/20 bg-teal-500/10 text-teal-400">

                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 21h4"/>
                    </svg>
                </div>

                <div class="flex-1 min-w-0">

                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-semibold text-white">
                            {{ $title }}
                        </h3>

                        <span class="text-xs px-2 py-1 rounded-full
                            bg-teal-500/15 text-teal-400 font-medium">
                            Baru
                        </span>
                    </div>

                    <p class="text-sm text-gray-400 mt-1">
                        {{ $message }}
                    </p>

                    <p class="text-xs text-gray-500 mt-2">
                        {{ $notification->created_at
                            ? $notification->created_at
                                ->timezone('Asia/Jakarta')
                                ->translatedFormat('d M Y, H:i')
                            : '-' }} WIB
                    </p>
                </div>

                <div class="flex items-center gap-2">

                    <a href="{{ route('notifications.open', $notification->id) }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium
                        bg-teal-700 hover:bg-teal-600 text-white transition">
                        Lihat
                    </a>

                    <form
                        action="{{ route('notifications.read', $notification->id) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="px-3 py-2 rounded-lg text-sm
                            border border-white/10 text-gray-300
                            hover:bg-white/10 transition">
                            Tandai Dibaca
                        </button>
                    </form>

                </div>
            </div>

        @empty

            <div class="p-10 text-center">

                <div class="flex justify-center mb-4">
                    <div class="flex h-14 w-14 items-center justify-center
                        rounded-full bg-zinc-800 text-zinc-500">

                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 21h4"/>
                        </svg>
                    </div>
                </div>

                <h3 class="text-white font-semibold">
                    Tidak Ada Notifikasi Baru
                </h3>

                <p class="text-sm text-gray-400 mt-1">
                    Semua pemberitahuan terbaru sudah dibaca.
                </p>
            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    @if($notifications->hasPages())
        <div>
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection
