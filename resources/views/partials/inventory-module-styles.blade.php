@once
    @push('styles')
        <style>
            /* Tema khusus modul Persediaan Bahan Baku. Tidak mengubah halaman lain. */
            .inventory-module {
                color: var(--text, #f4f6fa);
                --inventory-panel: #11161b;
                --inventory-panel-soft: #0d1217;
                --inventory-border: #252d35;
                --inventory-text: #edf2f7;
                --inventory-muted: #9ca8b8;
                --inventory-accent: #08d4c5;
            }

            .inventory-module .bg-white {
                background-color: var(--inventory-panel) !important;
            }

            .inventory-module .bg-slate-50,
            .inventory-module .bg-gray-50 {
                background-color: var(--inventory-panel-soft) !important;
            }

            .inventory-module .bg-slate-100,
            .inventory-module .bg-slate-200 {
                background-color: #1a222a !important;
            }

            .inventory-module .border-slate-100,
            .inventory-module .border-slate-200,
            .inventory-module .border-slate-300,
            .inventory-module .border-gray-200,
            .inventory-module .border-gray-300 {
                border-color: var(--inventory-border) !important;
            }

            .inventory-module .text-slate-800,
            .inventory-module .text-slate-700,
            .inventory-module .text-gray-800,
            .inventory-module .text-gray-700 {
                color: var(--inventory-text) !important;
            }

            .inventory-module .text-slate-600,
            .inventory-module .text-slate-500,
            .inventory-module .text-gray-500 {
                color: #aab5c2 !important;
            }

            .inventory-module .text-slate-400 {
                color: #7f8b99 !important;
            }

            .inventory-module .text-blue-600,
            .inventory-module .text-blue-700 {
                color: var(--inventory-accent) !important;
            }

            .inventory-module .bg-blue-50,
            .inventory-module .bg-blue-100 {
                background-color: rgba(8, 212, 197, .10) !important;
            }

            .inventory-module .border-blue-100,
            .inventory-module .border-blue-200 {
                border-color: rgba(8, 212, 197, .25) !important;
            }

            .inventory-module .border-blue-500 {
                border-color: var(--inventory-accent) !important;
            }

            .inventory-module .bg-blue-600 {
                background-color: var(--inventory-accent) !important;
                color: #061514 !important;
            }

            .inventory-module .hover\:bg-blue-700:hover {
                background-color: #06b7aa !important;
            }

            .inventory-module .bg-amber-50 {
                background-color: rgba(245, 158, 11, .12) !important;
            }

            .inventory-module .bg-amber-100 {
                background-color: rgba(245, 158, 11, .18) !important;
            }

            .inventory-module .border-amber-100,
            .inventory-module .border-amber-200 {
                border-color: rgba(245, 158, 11, .28) !important;
            }

            .inventory-module .text-amber-600,
            .inventory-module .text-amber-700,
            .inventory-module .text-amber-800 {
                color: #fbbf24 !important;
            }

            .inventory-module .bg-emerald-50,
            .inventory-module .bg-emerald-50\/50 {
                background-color: rgba(16, 185, 129, .11) !important;
            }

            .inventory-module .bg-emerald-100 {
                background-color: rgba(16, 185, 129, .17) !important;
            }

            .inventory-module .border-emerald-100,
            .inventory-module .border-emerald-200 {
                border-color: rgba(16, 185, 129, .25) !important;
            }

            .inventory-module .text-emerald-600,
            .inventory-module .text-emerald-700 {
                color: #34d399 !important;
            }

            .inventory-module .bg-red-50,
            .inventory-module .bg-red-100 {
                background-color: rgba(239, 68, 68, .12) !important;
            }

            .inventory-module .border-red-100,
            .inventory-module .border-red-200 {
                border-color: rgba(239, 68, 68, .25) !important;
            }

            .inventory-module .text-red-500,
            .inventory-module .text-red-600,
            .inventory-module .text-red-700 {
                color: #fb7185 !important;
            }

            .inventory-module .bg-red-600 {
                background-color: #dc3545 !important;
                color: #fff !important;
            }

            .inventory-module .hover\:bg-red-700:hover {
                background-color: #b91c1c !important;
            }

            .inventory-module input:not([type="checkbox"]):not([type="radio"]),
            .inventory-module select,
            .inventory-module textarea {
                color: var(--inventory-text) !important;
                background-color: #0b1015 !important;
                border-color: #303b46 !important;
            }

            .inventory-module input::placeholder,
            .inventory-module textarea::placeholder {
                color: #718092 !important;
            }

            .inventory-module input:focus,
            .inventory-module select:focus,
            .inventory-module textarea:focus {
                border-color: var(--inventory-accent) !important;
                outline: none;
                box-shadow: 0 0 0 3px rgba(8, 212, 197, .12) !important;
            }

            .inventory-module option {
                color: var(--inventory-text);
                background: #11161b;
            }

            .inventory-module table {
                color: var(--inventory-text);
            }

            .inventory-module thead {
                background: #0d1217 !important;
            }

            .inventory-module tbody tr {
                border-color: var(--inventory-border) !important;
            }

            .inventory-module .hover\:bg-slate-50:hover,
            .inventory-module .hover\:bg-gray-50:hover {
                background-color: #182129 !important;
            }

            .inventory-module .hover\:bg-slate-200:hover {
                background-color: #26323c !important;
            }

            .inventory-module .shadow-sm,
            .inventory-module .shadow {
                box-shadow: 0 12px 32px rgba(0, 0, 0, .18) !important;
            }

            .inventory-module .rounded-2xl {
                border-radius: 18px;
            }

            .inventory-module a:focus-visible,
            .inventory-module button:focus-visible {
                outline: 2px solid var(--inventory-accent);
                outline-offset: 2px;
            }

            .inventory-module nav[role="navigation"] a {
                color: #c5cfda !important;
                background: #11161b !important;
                border-color: var(--inventory-border) !important;
            }

            .inventory-module nav[role="navigation"] span[aria-current="page"] span {
                color: #061514 !important;
                background: var(--inventory-accent) !important;
                border-color: var(--inventory-accent) !important;
            }

            @media (max-width: 640px) {
                .inventory-module {
                    min-width: 0;
                }

                .inventory-module .overflow-x-auto {
                    border-radius: 0 0 16px 16px;
                }

                .inventory-module h1 {
                    font-size: 1.45rem;
                    line-height: 1.9rem;
                }
            }
        </style>
    @endpush
@endonce
