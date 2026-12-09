@php
    $productName = $productionPlan->product?->name
        ?? $productionPlan->planned_product_name
        ?? 'Produk belum ditentukan';

    $productionDate = $productionPlan->production_date
        ? $productionPlan->production_date->format('d/m/Y')
        : '-';

    $ownerInstruction = trim(
        (string) ($productionPlan->owner_instruction ?? '')
    );

    $message = "Halo, Petugas Produksi.\n\n";
    $message .= "Ada instruksi produksi baru dari Owner.\n\n";
    $message .= "Kode Produksi: {$productionPlan->production_code}\n";
    $message .= "Produk: {$productName}\n";
    $message .= "Target Produksi: "
        . number_format((float) $productionPlan->target_quantity, 2, ',', '.')
        . " Kg\n";
    $message .= "Tanggal Produksi: {$productionDate}\n";

    if ($ownerInstruction !== '') {
        $message .= "\nInstruksi Owner:\n{$ownerInstruction}\n";
    }

    $message .= "\nSilakan datang untuk melaksanakan proses produksi. "
        . "Bahan baku yang diperlukan ditentukan oleh Petugas Produksi "
        . "dan dibawa saat datang.\n\n";
    $message .= "Terima kasih.";

    $encodedMessage = rawurlencode($message);
@endphp

@if($productionPlan->status === 'planned' && $productionPlan->whatsapp_sent_at === null)
<section class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-xl">

    {{-- HEADER --}}
    <div class="border-b border-zinc-800 bg-gradient-to-r from-zinc-900 via-zinc-900 to-emerald-950/30 px-5 py-5 sm:px-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-7 w-7"
                     fill="currentColor"
                     viewBox="0 0 24 24">
                    <path d="M20.52 3.48A11.8 11.8 0 0012.08 0C5.56 0 .25 5.3.25 11.82c0 2.08.54 4.11 1.57 5.9L.15 24l6.44-1.69a11.8 11.8 0 005.49 1.36h.01c6.52 0 11.83-5.3 11.83-11.82 0-3.16-1.23-6.13-3.4-8.37zM12.09 21.7h-.01a9.83 9.83 0 01-5.01-1.37l-.36-.21-3.82 1 1.02-3.72-.24-.38a9.8 9.8 0 01-1.5-5.2c0-5.42 4.42-9.83 9.85-9.83 2.63 0 5.1 1.02 6.96 2.88a9.77 9.77 0 012.88 6.96c0 5.43-4.42 9.87-9.77 9.87zm5.4-7.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.46-.9-.8-1.5-1.78-1.68-2.08-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.07-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.02-1.05 2.49s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.1 4.48.71.31 1.27.5 1.7.64.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-400">
                    Komunikasi Petugas
                </p>

                <h2 class="mt-1 text-lg font-bold text-white sm:text-xl">
                    Kirim Instruksi Produksi
                </h2>

                <p class="mt-1 text-sm leading-relaxed text-zinc-400">
                    Hubungi Petugas Produksi untuk menyampaikan instruksi dari Owner melalui WhatsApp.
                </p>
            </div>

        </div>
    </div>

    <div class="space-y-5 p-5 sm:p-6">

        @if(isset($productionContacts) && $productionContacts->isNotEmpty())

            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-white">
                        Daftar Petugas Produksi
                    </h3>
                    <p class="mt-1 text-xs text-zinc-400">
                        Pilih petugas yang akan menerima instruksi.
                    </p>
                </div>

                <span class="rounded-lg bg-zinc-800 px-3 py-1.5 text-xs font-semibold text-zinc-300">
                    {{ $productionContacts->count() }} Kontak Aktif
                </span>
            </div>

            <div class="space-y-3">

                @foreach($productionContacts as $contact)

                    @php
                        $phone = preg_replace(
                            '/\D+/',
                            '',
                            (string) $contact->whatsapp_number
                        );

                        if (str_starts_with($phone, '0')) {
                            $phone = '62' . substr($phone, 1);
                        } elseif (str_starts_with($phone, '8')) {
                            $phone = '62' . $phone;
                        }

                        $validPhone = strlen($phone) >= 10
                            && strlen($phone) <= 15;

                        $whatsappUrl = $validPhone
                            ? 'https://wa.me/' . $phone . '?text=' . $encodedMessage
                            : null;
                    @endphp

                    <div class="flex flex-col gap-4 rounded-xl border border-zinc-800 bg-zinc-800/40 p-4 sm:flex-row sm:items-center sm:justify-between">

                        {{-- INFORMASI KONTAK --}}
                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-teal-500/20 bg-teal-500/10 text-base font-bold text-teal-300">
                                {{ strtoupper(substr($contact->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-white">
                                    {{ $contact->name }}
                                </p>

                                <p class="mt-1 text-sm text-zinc-400">
                                    {{ $contact->whatsapp_number }}
                                </p>

                                <p class="mt-1 text-xs text-zinc-500">
                                    Petugas Produksi
                                </p>
                            </div>

                        </div>

                        {{-- TOMBOL WHATSAPP --}}
                        <div class="w-full sm:w-auto sm:min-w-[230px]">

                            @if($whatsappUrl)

                                <a href="{{ $whatsappUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   onclick="document.getElementById('production-contact-id-{{ $productionPlan->id }}').value = '{{ $contact->id }}'; document.getElementById('whatsapp-confirm-{{ $productionPlan->id }}').classList.remove('hidden')"
                                   class="flex w-full items-center justify-center gap-3 rounded-xl bg-[#16a34a] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-950/30 transition duration-200 hover:bg-[#15803d] hover:shadow-emerald-900/40 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-offset-2 focus:ring-offset-zinc-900">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-6 w-6 shrink-0"
                                         fill="currentColor"
                                         viewBox="0 0 24 24">
                                        <path d="M20.52 3.48A11.8 11.8 0 0012.08 0C5.56 0 .25 5.3.25 11.82c0 2.08.54 4.11 1.57 5.9L.15 24l6.44-1.69a11.8 11.8 0 005.49 1.36h.01c6.52 0 11.83-5.3 11.83-11.82 0-3.16-1.23-6.13-3.4-8.37zM12.09 21.7h-.01a9.83 9.83 0 01-5.01-1.37l-.36-.21-3.82 1 1.02-3.72-.24-.38a9.8 9.8 0 01-1.5-5.2c0-5.42 4.42-9.83 9.85-9.83 2.63 0 5.1 1.02 6.96 2.88a9.77 9.77 0 012.88 6.96c0 5.43-4.42 9.87-9.77 9.87zm5.4-7.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.46-.9-.8-1.5-1.78-1.68-2.08-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.07-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.02-1.05 2.49s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.1 4.48.71.31 1.27.5 1.7.64.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/>
                                    </svg>

                                    <span class="text-left">
                                        <span class="block">
                                            Kirim Instruksi
                                        </span>
                                        <span class="mt-0.5 block text-xs font-medium text-emerald-100">
                                            Buka WhatsApp
                                        </span>
                                    </span>

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="ml-auto h-4 w-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M7 17L17 7M8 7h9v9"/>
                                    </svg>

                                </a>

                            @else

                                <div class="flex items-center justify-center gap-2 rounded-xl border border-red-900/60 bg-red-950/30 px-4 py-3 text-sm font-semibold text-red-300">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.8">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M12 9v3m0 4h.01M5.5 20h13a2 2 0 001.73-3L13.73 5a2 2 0 00-3.46 0L3.77 17a2 2 0 001.73 3z"/>
                                    </svg>
                                    Nomor WhatsApp Tidak Valid
                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- KETERANGAN --}}
            <div class="flex gap-3 rounded-xl border border-emerald-900/50 bg-emerald-950/20 p-4">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="mt-0.5 h-5 w-5 shrink-0 text-emerald-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M13 16h-1v-4h-1m1-4h.01M12 3a9 9 0 100 18 9 9 0 000-18z"/>
                </svg>

                <div>
                    <p class="text-sm font-bold text-emerald-300">
                        Informasi Pengiriman Instruksi
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-emerald-200/80">
                        Tombol di atas akan membuka WhatsApp dengan pesan instruksi produksi yang sudah disiapkan.
                        Admin dapat memeriksa pesan sebelum menekan tombol kirim di WhatsApp.
                        Petugas menentukan sendiri bahan baku yang diperlukan dan membawanya saat datang.
                    </p>

                    <p class="mt-2 text-xs font-semibold text-emerald-300">
                        Pengiriman WhatsApp tidak mengurangi stok bahan baku maupun menambah stok produk.
                    </p>
                </div>

            </div>

        @else

            <div class="rounded-xl border border-dashed border-zinc-700 bg-zinc-800/30 px-5 py-9 text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-zinc-800 text-zinc-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-7 w-7"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 5.5A2.5 2.5 0 015.5 3h13A2.5 2.5 0 0121 5.5v13a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 18.5v-13z"/>
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M7 8h10M7 12h6"/>
                    </svg>
                </div>

                <p class="mt-4 text-sm font-bold text-white">
                    Kontak Petugas Produksi Belum Tersedia
                </p>

                <p class="mx-auto mt-2 max-w-md text-xs leading-relaxed text-zinc-400">
                    Tambahkan kontak dengan jenis Petugas Produksi dan status aktif pada menu Kontak Petugas agar instruksi dapat dikirim melalui WhatsApp.
                </p>

            </div>

        @endif

        {{-- KONFIRMASI DITAMPILKAN SETELAH ADMIN MEMBUKA WHATSAPP --}}
        <div id="whatsapp-confirm-{{ $productionPlan->id }}" class="hidden rounded-xl border border-amber-700/50 bg-amber-950/20 p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-bold text-amber-300">Konfirmasi WhatsApp</p>
                    <p class="mt-1 text-xs leading-relaxed text-zinc-300">Setelah pesan benar-benar dikirim melalui WhatsApp, tekan tombol konfirmasi berikut.</p>
                </div>
                <form method="POST" action="{{ route('production-plans.whatsapp-sent', $productionPlan) }}" onsubmit="return confirm('Apakah instruksi produksi sudah benar-benar dikirim melalui WhatsApp kepada petugas yang dipilih?');">
                    @csrf
                    @method('PATCH')
                    <input type="hidden"
                           name="production_contact_id"
                           id="production-contact-id-{{ $productionPlan->id }}"
                           value="">
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-500 sm:w-auto">
                        Konfirmasi WhatsApp Sudah Dikirim
                    </button>
                </form>
            </div>
        </div>

    </div>

</section>
@elseif($productionPlan->whatsapp_sent_at !== null)
    <section class="rounded-2xl border border-emerald-800/60 bg-emerald-950/20 p-5">
        <p class="text-sm font-bold text-emerald-300">Instruksi WhatsApp Telah Dikonfirmasi</p>
        <p class="mt-1 text-sm text-zinc-300">Status produksi: Sedang Berjalan.</p>
        <p class="mt-1 text-xs text-zinc-400">
            Dikonfirmasi pada {{ $productionPlan->whatsapp_sent_at->format('d/m/Y H:i') }} WIB.
        </p>
    </section>
@endif
