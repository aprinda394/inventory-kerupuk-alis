<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inventory Kerupuk Alis')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: dark;
            --bg: #090b0e;
            --sidebar: #080b0e;
            --panel: #11161b;
            --panel-hover: #1a2026;
            --border: #252d35;
            --text: #f4f6fa;
            --muted: #9ca8b8;
            --accent: #08d4c5;
            --accent-soft: rgba(8, 212, 197, .12);
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        * {
            box-sizing: border-box;
            scrollbar-width: thin;
            scrollbar-color: #39434e #0c1015;
        }

        html, body {
            min-height: 100%;
            margin: 0;
            background: var(--bg) !important;
            color: var(--text) !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
        }

        body {
            background: var(--bg) !important;
        }

        button, a, input, select, textarea {
            transition: background .18s ease, border-color .18s ease,
                color .18s ease, transform .18s ease;
        }

        button { cursor: pointer; }

        /* SIDEBAR */

        .app-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 50;
            display: flex;
            width: 232px;
            flex-direction: column;
            overflow-y: auto;
            border-right: 1px solid #20272d;
            background: var(--sidebar);
            transition: transform .25s ease;
        }

        .app-brand {
            display: flex;
            min-height: 98px;
            align-items: center;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }

        .app-brand img {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            object-fit: contain;
            background: transparent;
            border-radius: 0;
        }

        .app-brand-name {
            color: #fff;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .app-brand-subtitle {
            margin-top: 3px;
            color: #7e8b9a;
            font-size: 10px;
        }

        .sidebar-nav {
            padding: 9px 12px 19px;
        }

        .sidebar-section {
            padding: 8px 12px 6px;
            color: #667383;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            min-height: 46px;
            width: 100%;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 11px 13px;
            color: #a7b2c1;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .sidebar-link:hover {
            background: var(--panel-hover);
            color: #fff;
        }

        .sidebar-link.active {
            border-color: rgba(8, 212, 197, .18);
            background: rgba(8, 212, 197, .13);
            color: #fff;
        }

        .sidebar-link.active::before {
            position: absolute;
            top: 0;
            bottom: 0;
            left: -13px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--accent);
            content: "";
        }

        .sidebar-icon {
            display: inline-flex;
            width: 21px;
            height: 21px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            color: currentColor;
        }

        .sidebar-icon svg {
            width: 19px;
            height: 19px;
        }

        .sidebar-badge {
            display: inline-flex;
            min-width: 19px;
            height: 19px;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            border-radius: 999px;
            background: #dc2626;
            padding: 0 5px;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
        }

        .sidebar-badge[hidden] {
            display: none;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 14px;
            border-top: 1px solid var(--border);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 5px 13px;
        }

        .profile-avatar {
            display: flex;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(8, 212, 197, .35);
            border-radius: 50%;
            background: rgba(8, 212, 197, .15);
            color: #5eead4;
            font-size: 14px;
            font-weight: 800;
        }

        .sidebar-user-name {
            overflow: hidden;
            color: #f4f6fa;
            font-size: 12px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-role {
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        /* AREA UTAMA */

        .app-main {
            display: flex;
            min-height: 100vh;
            margin-left: 232px;
            flex-direction: column;
        }

        .app-topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            min-height: 64px;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid var(--border);
            background: rgba(8, 11, 14, .96);
            padding: 8px 27px;
            backdrop-filter: blur(14px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-toggle {
            display: inline-flex;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #aab5c4;
        }

        .sidebar-toggle:hover {
            background: var(--panel-hover);
            color: var(--accent);
        }

        .sidebar-toggle svg {
            width: 22px;
            height: 22px;
        }

        .app-topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* JAM WIB - DIPERTAHANKAN */

        .clock-widget {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--panel);
            padding: 8px 13px;
        }

        .clock-widget svg {
            width: 19px;
            height: 19px;
            color: var(--accent);
        }

        .clock-day {
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
            text-transform: capitalize;
        }

        .clock-time {
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .app-topbar-profile {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 9px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            padding: 4px 8px;
            text-decoration: none;
        }

        .app-topbar-profile:hover {
            background: var(--panel-hover);
        }

        .app-topbar-profile .profile-avatar {
            width: 34px;
            height: 34px;
        }

        .app-topbar-profile-name {
            color: #f4f6fa;
            font-size: 12px;
            font-weight: 700;
        }

        .app-topbar-profile-role {
            margin-top: 2px;
            color: var(--muted);
            font-size: 10px;
        }

        .app-topbar-profile svg {
            width: 15px;
            height: 15px;
            color: #94a3b8;
        }

        .app-content {
            width: 100%;
            max-width: 1800px;
            flex: 1;
            margin: 0 auto;
            padding: 25px 28px 30px;
        }

        .app-footer {
            border-top: 1px solid var(--border);
            padding: 15px 28px;
            color: #697586;
            font-size: 10px;
        }

        /* NOTIFIKASI - STRUKTUR DAN DATA TIDAK DIUBAH */

        .notification-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .notification-button {
            position: relative;
            display: flex;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            color: #aab5c4;
            cursor: pointer;
            list-style: none;
        }

        .notification-button::-webkit-details-marker {
            display: none;
        }

        .notification-button:hover,
        .notification-wrapper[open] .notification-button {
            border-color: rgba(8, 212, 197, .25);
            background: var(--accent-soft);
            color: var(--accent);
        }

        .notification-button svg {
            width: 21px;
            height: 21px;
        }

        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            display: flex;
            min-width: 17px;
            height: 17px;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--bg);
            border-radius: 99px;
            background: #dc2626;
            padding: 0 4px;
            color: white;
            font-size: 9px;
            font-weight: 800;
        }

        .notification-badge[hidden] {
            display: none;
        }

        .notification-dropdown {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 100;
            width: 355px;
            max-width: calc(100vw - 24px);
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #11161c;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .5);
        }

        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 1px solid var(--border);
            padding: 14px 15px;
        }

        .notification-header-title {
            color: #f4f6fa;
            font-size: 13px;
            font-weight: 800;
        }

        .notification-header-count {
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .notification-read-all {
            border: 0;
            background: transparent;
            color: #5eead4;
            font-size: 10px;
            font-weight: 700;
        }

        .notification-read-all:disabled {
            color: #64748b;
            cursor: not-allowed;
        }

        .notification-list {
            max-height: 370px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-bottom: 1px solid rgba(60, 70, 80, .4);
            padding: 13px 14px;
            text-decoration: none;
        }

        .notification-item:hover {
            background: var(--panel-hover);
        }

        .notification-icon {
            display: flex;
            width: 33px;
            height: 33px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(8, 212, 197, .2);
            border-radius: 9px;
            background: var(--accent-soft);
            color: var(--accent);
        }

        .notification-icon svg {
            width: 17px;
            height: 17px;
        }

        .notification-item-content {
            min-width: 0;
            flex: 1;
        }

        .notification-feature-label {
            display: inline-block;
            margin-bottom: 5px;
            border: 1px solid rgba(8, 212, 197, .2);
            border-radius: 20px;
            background: var(--accent-soft);
            padding: 3px 7px;
            color: #5eead4;
            font-size: 9px;
            font-weight: 700;
        }

        .notification-item-title {
            color: #f4f6fa;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
        }

        .notification-item-message {
            margin-top: 4px;
            color: #9ca8b8;
            font-size: 10px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .notification-item-time {
            margin-top: 6px;
            color: #64748b;
            font-size: 9px;
        }

        .notification-unread-dot {
            width: 7px;
            height: 7px;
            flex-shrink: 0;
            margin-top: 5px;
            border-radius: 50%;
            background: var(--accent);
        }

        .notification-empty {
            padding: 28px 16px;
            text-align: center;
        }

        .notification-empty-title {
            color: #e2e8f0;
            font-size: 12px;
            font-weight: 700;
        }

        .notification-empty-text {
            margin-top: 5px;
            color: #718096;
            font-size: 10px;
        }

        .notification-footer {
            border-top: 1px solid var(--border);
            padding: 11px;
            color: #718096;
            font-size: 10px;
            text-align: center;
        }

        .notification-footer a {
            color: #5eead4;
            font-weight: 700;
            text-decoration: none;
        }

        /* TOAST */

        .app-toast-container {
            position: fixed;
            top: 75px;
            right: 20px;
            z-index: 200;
            display: flex;
            width: min(360px, calc(100vw - 30px));
            flex-direction: column;
            gap: 9px;
            pointer-events: none;
        }

        .app-toast {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #151b21;
            padding: 13px 15px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .35);
            color: #e5e7eb;
            font-size: 12px;
            animation: toast-in .2s ease-out;
            pointer-events: auto;
        }

        .app-toast.success { border-color: rgba(16, 185, 129, .4); }
        .app-toast.error { border-color: rgba(239, 68, 68, .4); }

        @keyframes toast-in {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* KONTEN UMUM */

        .app-content .bg-white,
        .app-content .bg-gray-50,
        .app-content .bg-slate-50 {
            background-color: var(--panel) !important;
        }

        .app-content .text-gray-900,
        .app-content .text-slate-900 {
            color: #f4f6fa !important;
        }

        .app-content .text-gray-700,
        .app-content .text-slate-700 {
            color: #cbd5e1 !important;
        }

        .app-content .text-gray-500,
        .app-content .text-slate-500 {
            color: #94a3b8 !important;
        }

        .app-content input,
        .app-content select,
        .app-content textarea {
            background-color: #0c1116;
            border-color: #303943;
            color: #f4f6fa;
        }

        .app-content input:focus,
        .app-content select:focus,
        .app-content textarea:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(8, 212, 197, .1);
        }

        .app-content table thead th {
            background: #1b2229;
            color: #e2e8f0;
        }

        .app-content table tbody tr {
            border-color: var(--border);
        }

        .app-content table tbody tr:hover {
            background: #171e24;
        }

        /* RESPONSIVE */

        .app-mobile-overlay {
            position: fixed;
            inset: 0;
            z-index: 45;
            display: none;
            background: rgba(0, 0, 0, .65);
        }

        .app-mobile-overlay.active {
            display: block;
        }

        @media (max-width: 900px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.mobile-open {
                transform: translateX(0);
            }

            .app-main {
                margin-left: 0;
            }

            .app-topbar {
                padding: 8px 16px;
            }

            .app-content {
                padding: 20px 16px;
            }

            .app-footer {
                padding: 14px 16px;
            }
        }

        @media (max-width: 520px) {
            .clock-widget {
                gap: 6px;
                padding: 7px 8px;
            }

            .clock-widget {
                max-width: 205px;
                gap: 5px 7px;
            }

            .clock-day {
                font-size: 9px;
                line-height: 1.3;
            }

            .clock-time { font-size: 10px; }

            .app-topbar-actions { gap: 4px; }

            .app-topbar-profile-info,
            .app-topbar-profile-chevron {
                display: none;
            }

            .notification-dropdown {
                position: fixed;
                top: 65px;
                right: 10px;
                left: 10px;
                width: auto;
                max-width: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $currentUser = auth()->user();
    $isOwner = $currentUser && $currentUser->isOwner();

    $dashboardRoute = $isOwner ? 'owner.dashboard' : 'dashboard';
    $profileRoute = $isOwner ? 'owner.profile.edit' : 'profile.edit';

    $unreadNotifications = $currentUser
        ? $currentUser->unreadNotifications()->latest()->get()
        : collect();

    $recentNotifications = $unreadNotifications->take(8);
    $unreadNotificationCount = $unreadNotifications->count();

    $notificationCounts = $unreadNotifications
        ->groupBy(fn ($notification) => data_get($notification->data, 'feature', ''))
        ->map(fn ($items) => $items->count());

    $notificationBadge = function ($menus) use ($notificationCounts) {
        $count = collect(
            \App\Support\NotificationFeatures::featuresFor($menus)
        )->sum(fn ($feature) => (int) $notificationCounts->get($feature, 0));

        $features = implode(
            ',',
            \App\Support\NotificationFeatures::featuresFor($menus)
        );

        return '<span class="sidebar-badge"
            data-notification-features="' . e($features) . '"
            ' . ($count < 1 ? 'hidden' : '') . '>'
            . e(\App\Support\NotificationFeatures::formatBadge($count))
            . '</span>';
    };

    $rawMaterialActive = request()->routeIs(
        'raw-materials.*',
        'owner.raw-materials.*',
        'stock-transactions.*',
        'raw-material-batch-damages.*'
    );

    $productActive = request()->routeIs(
        'products.*',
        'owner.products.*',
        'product-batches.*',
        'owner.product-batches.*',
        'product-batch-damages.*'
    );

    $productionActive = request()->routeIs(
        'production-plans.*',
        'material-requirements.*',
        'owner.production.*'
    );

    $purchaseActive = request()->routeIs(
        'purchase-requests.*',
        'owner.purchase-requests.*'
    );

    $distributionActive = request()->routeIs(
        'product-stock-transactions.*'
    );

    $qualityActive = request()->routeIs(
        'quality-controls.*',
        'owner.quality-controls.*'
    );

    $contactActive = request()->routeIs(
        'material-purchase-contacts.*'
    );

    $reportActive = request()->routeIs('reports.*', 'owner.reports.*');
    $reportRoute = $isOwner ? 'owner.reports.index' : 'reports.index';

    $notificationFeatureLabels = [
        'raw_materials' => 'Persediaan Bahan Baku',
        'stock_transactions' => 'Riwayat Stok',
        'purchase_requests' => 'Pembelian',
        'raw_material_damages' => 'Bahan Baku Rusak',
        'products' => 'Persediaan Produk',
        'product_batches' => 'Hasil Produksi',
        'product_damages' => 'Produk Rusak',
        'distributions' => 'Distribusi',
        'production' => 'Produksi',
        'material_requirements' => 'Kebutuhan Bahan Baku',
        'quality_control' => 'Quality Control',
        'contacts' => 'Kontak Petugas',
        'other' => 'Aktivitas Lainnya',
    ];
@endphp

{{-- SIDEBAR --}}

<aside class="app-sidebar" id="app-sidebar">

    <a href="{{ route($dashboardRoute) }}" class="app-brand">
        <img
            src="{{ asset('images/logo-kerupuk-alis-transparent.png') }}"
            alt="Logo Kerupuk Alis"
            onerror="this.onerror=null;this.src='{{ asset('images/logo-kerupuk-alis.jpeg') }}';"
        >

        <div>
            <div class="app-brand-name">Kerupuk Alis</div>
            <div class="app-brand-subtitle">Inventory Management</div>
        </div>
    </a>

    <nav class="sidebar-nav">

        <div class="sidebar-section">Menu Utama</div>

        {{-- DASHBOARD --}}
        <a href="{{ route($dashboardRoute) }}"
           class="sidebar-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="8" height="8" rx="1"/>
                    <rect x="13" y="3" width="8" height="5" rx="1"/>
                    <rect x="13" y="10" width="8" height="11" rx="1"/>
                    <rect x="3" y="13" width="8" height="8" rx="1"/>
                </svg>
            </span>
            Dashboard
        </a>

        {{-- PERSEDIAAN BAHAN BAKU --}}
        <a href="{{ $isOwner ? route('owner.raw-materials.index') : route('raw-materials.index') }}"
           class="sidebar-link {{ $rawMaterialActive ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3 3 7.5 12 12l9-4.5L12 3Zm-9 4.5v9L12 21l9-4.5v-9M12 12v9"/>
                </svg>
            </span>
            Persediaan Bahan Baku
            {!! $notificationBadge(['raw_materials', 'raw_material_damages', 'stock_transactions']) !!}
        </a>

        {{-- PERSEDIAAN PRODUK --}}
        <a href="{{ $isOwner ? route('owner.products.index') : route('products.index') }}"
           class="sidebar-link {{ $productActive ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m3 7 9-4 9 4-9 4-9-4Zm0 0v10l9 4 9-4V7m-9 4v10"/>
                </svg>
            </span>
            Persediaan Produk
            {!! $notificationBadge(['products', 'product_batches', 'product_damages']) !!}
        </a>

        {{-- PRODUKSI --}}
        <a href="{{ $isOwner ? route('owner.production.index') : route('production-plans.index') }}"
           class="sidebar-link {{ $productionActive ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 21V9l6 3V9l6 3V5l6-2v18H3Zm5-4h2m3 0h2m3 0h2"/>
                </svg>
            </span>
            Produksi
            {!! $notificationBadge(['production', 'material_requirements']) !!}
        </a>

        {{-- QUALITY CONTROL --}}
        <a href="{{ $isOwner ? route('owner.quality-controls.index') : route('quality-controls.index') }}"
           class="sidebar-link {{ $qualityActive ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m9 12 2 2 4-4m5 1a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/>
                </svg>
            </span>
            Quality Control
            {!! $notificationBadge('quality_control') !!}
        </a>

        {{-- PEMBELIAN --}}
        <a href="{{ $isOwner ? route('owner.purchase-requests.index') : route('purchase-requests.index') }}"
           class="sidebar-link {{ $purchaseActive ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"/>
                    <circle cx="10" cy="20" r="1"/>
                    <circle cx="18" cy="20" r="1"/>
                </svg>
            </span>
            Pembelian
            {!! $notificationBadge('purchase_requests') !!}
        </a>

        {{-- LAPORAN --}}
        <a href="{{ route($reportRoute) }}"
           class="sidebar-link {{ $reportActive ? 'active' : '' }}">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6m4 6V4"/>
                </svg>
            </span>
            Laporan
        </a>

        {{-- DISTRIBUSI --}}
        @unless($isOwner)
            <a href="{{ route('product-stock-transactions.index') }}"
               class="sidebar-link {{ $distributionActive ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 7h11v11H3zM14 11h4l3 3v4h-7z"/>
                        <circle cx="7.5" cy="19" r="1.5"/>
                        <circle cx="17.5" cy="19" r="1.5"/>
                    </svg>
                </span>
                Distribusi
                {!! $notificationBadge('distributions') !!}
            </a>
        @endunless

        {{-- KONTAK PETUGAS --}}
        @unless($isOwner)
            <a href="{{ route('material-purchase-contacts.index') }}"
               class="sidebar-link {{ $contactActive ? 'active' : '' }}">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="3.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.5 20a6.5 6.5 0 0 1 13 0m2-11a3 3 0 0 1 0 6m1 2a5 5 0 0 1 3 3"/>
                    </svg>
                </span>
                Kontak Petugas
                {!! $notificationBadge('contacts') !!}
            </a>
        @endunless

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-user">
            <div class="profile-avatar">
                {{ strtoupper(substr($currentUser->name ?? 'A', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <div class="sidebar-user-name">
                    {{ $currentUser->name ?? 'Pengguna' }}
                </div>
                <div class="sidebar-user-role">
                    {{ $isOwner ? 'Owner' : 'Admin' }}
                </div>
            </div>
        </div>

        <a href="{{ route($profileRoute) }}" class="sidebar-link">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/>
                </svg>
            </span>
            Pengaturan Akun
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                    class="sidebar-link w-full text-left">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 17l5-5-5-5m5 5H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/>
                    </svg>
                </span>
                Keluar
            </button>
        </form>

    </div>
</aside>

<div class="app-mobile-overlay" id="app-mobile-overlay"></div>

{{-- AREA UTAMA --}}

<div class="app-main">

    {{-- TOPBAR --}}

    <header class="app-topbar">

        <div class="topbar-left">
            <button type="button"
                    class="sidebar-toggle"
                    id="app-sidebar-toggle"
                    aria-label="Buka atau tutup sidebar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div class="app-topbar-actions">

            {{-- HARI DAN JAM WIB --}}

            <div class="clock-widget" aria-label="Hari, tanggal, bulan, tahun, dan waktu WIB">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 7v5l3 2"/>
                </svg>

                <span class="clock-day" id="app-clock-day">Memuat tanggal...</span>
                <span class="clock-time" id="app-clock-time">--:--:--</span>
            </div>

            {{-- NOTIFIKASI --}}

            <details class="notification-wrapper"
                     data-notification-summary-url="{{ route('notifications.summary') }}"
                     data-notification-index-url="{{ route('notifications.index') }}">

                <summary class="notification-button"
                         aria-label="Notifikasi"
                         title="Notifikasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 21h4"/>
                    </svg>

                    <span class="notification-badge"
                          data-notification-total
                          @if($unreadNotificationCount < 1) hidden @endif>
                        {{ \App\Support\NotificationFeatures::formatBadge($unreadNotificationCount) }}
                    </span>
                </summary>

                <div class="notification-dropdown">

                    <div class="notification-header">
                        <div>
                            <p class="notification-header-title">Notifikasi</p>
                            <p class="notification-header-count" data-notification-count-text>
                                {{ $unreadNotificationCount }} notifikasi baru
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('notifications.read-all') }}"
                              data-ajax-notification-read-all>
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="notification-read-all"
                                    data-notification-read-all
                                    @disabled($unreadNotificationCount < 1)>
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    </div>

                    <div class="notification-list" data-notification-list>

                        @forelse($recentNotifications as $notification)
                            @php
                                $notificationData = $notification->data ?? [];
                                $feature = data_get($notificationData, 'feature', 'other');
                            @endphp

                            <a href="{{ route('notifications.open', $notification->id) }}"
                               class="notification-item">

                                <div class="notification-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                    </svg>
                                </div>

                                <div class="notification-item-content">
                                    <span class="notification-feature-label">
                                        {{ $notificationFeatureLabels[$feature] ?? 'Aktivitas Lainnya' }}
                                    </span>

                                    <p class="notification-item-title">
                                        {{ data_get($notificationData, 'title', 'Notifikasi Baru') }}
                                    </p>

                                    <p class="notification-item-message">
                                        {{ data_get($notificationData, 'message', 'Ada informasi baru untuk Anda.') }}
                                    </p>

                                    <p class="notification-item-time">
                                        {{ $notification->created_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                    </p>
                                </div>

                                <span class="notification-unread-dot"></span>
                            </a>
                        @empty
                            <div class="notification-empty">
                                <p class="notification-empty-title">Tidak ada notifikasi baru</p>
                                <p class="notification-empty-text">
                                    Semua aktivitas terbaru sudah diperiksa.
                                </p>
                            </div>
                        @endforelse

                    </div>

                    <div class="notification-footer" data-notification-footer>
                        @if($unreadNotificationCount > $recentNotifications->count())
                            Menampilkan {{ $recentNotifications->count() }} dari
                            {{ $unreadNotificationCount }} notifikasi.
                            <a href="{{ route('notifications.index') }}">Lihat semua</a>
                        @elseif($unreadNotificationCount > 0)
                            Menampilkan notifikasi terbaru yang belum dibaca.
                        @else
                            Notifikasi baru akan muncul di sini.
                        @endif
                    </div>

                </div>
            </details>

            {{-- PROFIL --}}

            <a href="{{ route($profileRoute) }}"
               class="app-topbar-profile"
               aria-label="Pengaturan profil">

                <div class="profile-avatar">
                    {{ strtoupper(substr($currentUser->name ?? 'A', 0, 1)) }}
                </div>

                <div class="app-topbar-profile-info">
                    <p class="app-topbar-profile-name">
                        {{ $currentUser->name ?? 'Pengguna' }}
                    </p>
                    <p class="app-topbar-profile-role">
                        {{ $isOwner ? 'Owner' : 'Admin' }}
                    </p>
                </div>

                <svg class="app-topbar-profile-chevron"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m7 10 5 5 5-5"/>
                </svg>
            </a>

        </div>
    </header>

    {{-- KONTEN --}}

    <main class="app-content">

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-800 bg-emerald-950/40 p-4 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl border border-red-900 bg-red-950/40 p-4 text-sm text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-900 bg-red-950/40 p-4">
                <p class="mb-2 text-sm font-semibold text-red-300">
                    Ada data yang perlu diperbaiki:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-200">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="app-footer">
        <div class="flex flex-col items-center justify-between gap-2 text-center sm:flex-row sm:text-left">
            <p>
                &copy; {{ now()->timezone('Asia/Jakarta')->format('Y') }}
                Inventory Kerupuk Alis
            </p>
            <p>Sistem Persediaan dan Produksi</p>
        </div>
    </footer>

</div>

{{-- TOAST GLOBAL --}}

<div class="app-toast-container" id="app-toast-container" aria-live="polite"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* PEMBARUAN NOTIFIKASI OTOMATIS TANPA RELOAD HALAMAN */
    const notificationWrapper = document.querySelector('.notification-wrapper');

    if (notificationWrapper) {
        const summaryUrl = notificationWrapper.dataset.notificationSummaryUrl;
        const notificationList = notificationWrapper.querySelector('[data-notification-list]');
        const totalBadge = notificationWrapper.querySelector('[data-notification-total]');
        const countText = notificationWrapper.querySelector('[data-notification-count-text]');
        const readAllButton = notificationWrapper.querySelector('[data-notification-read-all]');
        const footer = notificationWrapper.querySelector('[data-notification-footer]');

        const featureLabels = {
            raw_materials: 'Persediaan Bahan Baku',
            stock_transactions: 'Riwayat Stok',
            purchase_requests: 'Pembelian',
            raw_material_damages: 'Bahan Baku Rusak',
            products: 'Persediaan Produk',
            product_batches: 'Batch Produk',
            product_damages: 'Kerusakan Produk',
            distributions: 'Distribusi',
            production: 'Produksi',
            material_requirements: 'Kebutuhan Bahan Baku',
            quality_control: 'Quality Control',
            contacts: 'Kontak Petugas'
        };

        const formatBadge = (count) => count > 99 ? '99+' : String(count);

        async function refreshNotifications() {
            if (!summaryUrl) return;

            try {
                const response = await fetch(summaryUrl, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });

                if (!response.ok) return;

                const result = await response.json();
                const total = Number(result.total || 0);
                const features = result.features || {};
                const notifications = Array.isArray(result.notifications)
                    ? result.notifications
                    : [];

                if (totalBadge) {
                    totalBadge.textContent = total > 0 ? formatBadge(total) : '';
                    totalBadge.hidden = total < 1;
                }

                if (countText) countText.textContent = total + ' notifikasi baru';
                if (readAllButton) readAllButton.disabled = total < 1;

                document.querySelectorAll('[data-notification-features]').forEach((badge) => {
                    const keys = (badge.dataset.notificationFeatures || '')
                        .split(',').filter(Boolean);
                    const count = keys.reduce((sum, key) => sum + Number(features[key] || 0), 0);
                    badge.textContent = count > 0 ? formatBadge(count) : '';
                    badge.hidden = count < 1;
                });

                if (!notificationList) return;
                notificationList.replaceChildren();

                if (notifications.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'notification-empty';
                    const title = document.createElement('p');
                    title.className = 'notification-empty-title';
                    title.textContent = 'Tidak ada notifikasi baru';
                    const description = document.createElement('p');
                    description.className = 'notification-empty-text';
                    description.textContent = 'Semua aktivitas terbaru sudah diperiksa.';
                    empty.append(title, description);
                    notificationList.appendChild(empty);
                } else {
                    notifications.forEach((item) => {
                        const link = document.createElement('a');
                        link.href = item.open_url || '#';
                        link.className = 'notification-item';

                        const icon = document.createElement('div');
                        icon.className = 'notification-icon';
                        icon.textContent = '•';

                        const content = document.createElement('div');
                        content.className = 'notification-item-content';

                        const feature = document.createElement('span');
                        feature.className = 'notification-feature-label';
                        feature.textContent = featureLabels[item.feature] || 'Aktivitas Lainnya';

                        const title = document.createElement('p');
                        title.className = 'notification-item-title';
                        title.textContent = item.title || 'Notifikasi Baru';

                        const message = document.createElement('p');
                        message.className = 'notification-item-message';
                        message.textContent = item.message || '';

                        const time = document.createElement('p');
                        time.className = 'notification-item-time';
                        time.textContent = item.created_at || '';

                        content.append(feature, title, message, time);
                        const dot = document.createElement('span');
                        dot.className = 'notification-unread-dot';
                        link.append(icon, content, dot);
                        notificationList.appendChild(link);
                    });
                }

                if (footer) {
                    footer.textContent = total > notifications.length
                        ? 'Menampilkan ' + notifications.length + ' dari ' + total + ' notifikasi. '
                        : (total > 0 ? 'Menampilkan notifikasi terbaru yang belum dibaca.' : '');
                    if (total > notifications.length) {
                        const allLink = document.createElement('a');
                        allLink.href = notificationWrapper.dataset.notificationIndexUrl || '#';
                        allLink.textContent = 'Lihat semua';
                        footer.appendChild(allLink);
                    }
                }
            } catch (error) {
                // Notifikasi tetap dapat dilihat melalui pemuatan halaman berikutnya.
            }
        }

        refreshNotifications();
        window.setInterval(refreshNotifications, 15000);
    }

    /* TANGGAL LENGKAP DAN JAM WIB */

    const dayElement = document.getElementById('app-clock-day');
    const timeElement = document.getElementById('app-clock-time');

    function updateClock() {
        const now = new Date();

        if (dayElement) {
            dayElement.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            }).format(now);
        }

        if (timeElement) {
            timeElement.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).format(now) + ' WIB';
        }
    }

    updateClock();
    window.setInterval(updateClock, 1000);

    /* SIDEBAR RESPONSIVE */

    const sidebar = document.getElementById('app-sidebar');
    const toggle = document.getElementById('app-sidebar-toggle');
    const overlay = document.getElementById('app-mobile-overlay');
    const main = document.querySelector('.app-main');

    function closeSidebar() {
        sidebar?.classList.remove('mobile-open');
        overlay?.classList.remove('active');
    }

    toggle?.addEventListener('click', function () {
        if (!sidebar) return;

        if (window.innerWidth <= 900) {
            sidebar.classList.toggle('mobile-open');
            overlay?.classList.toggle('active');
        } else {
            sidebar.classList.toggle('desktop-collapsed');

            if (sidebar.classList.contains('desktop-collapsed')) {
                sidebar.style.transform = 'translateX(-100%)';
                if (main) main.style.marginLeft = '0';
            } else {
                sidebar.style.transform = '';
                if (main) main.style.marginLeft = '232px';
            }
        }
    });

    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.app-sidebar a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 900) closeSidebar();
        });
    });

    /* TOAST GLOBAL */

    window.showAppToast = function (message, type = 'success') {
        const container = document.getElementById('app-toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'app-toast ' + type;
        toast.textContent = message;

        container.appendChild(toast);

        window.setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-6px)';

            window.setTimeout(function () {
                toast.remove();
            }, 250);
        }, 3500);
    };

    /* NOTIFIKASI: TANDAI SEMUA DIBACA TANPA RELOAD */

    const readAllForm = document.querySelector(
        '[data-ajax-notification-read-all]'
    );

    readAllForm?.addEventListener('submit', async function (event) {
        event.preventDefault();

        const button = readAllForm.querySelector(
            '[data-notification-read-all]'
        );

        if (button?.disabled) return;

        const originalText = button?.textContent;

        if (button) {
            button.disabled = true;
            button.textContent = 'Memproses...';
        }

        try {
            const response = await fetch(readAllForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
                body: new FormData(readAllForm),
            });

            if (!response.ok) {
                throw new Error('Gagal memperbarui notifikasi.');
            }

            document.querySelectorAll('[data-notification-total]').forEach(function (badge) {
                badge.textContent = '';
                badge.hidden = true;
            });

            document.querySelectorAll('[data-notification-features]').forEach(function (badge) {
                badge.textContent = '';
                badge.hidden = true;
            });

            const countText = document.querySelector('[data-notification-count-text]');
            if (countText) countText.textContent = '0 notifikasi baru';

            const list = document.querySelector('[data-notification-list]');
            if (list) {
                list.innerHTML = `
                    <div class="notification-empty">
                        <p class="notification-empty-title">Tidak ada notifikasi baru</p>
                        <p class="notification-empty-text">
                            Semua aktivitas terbaru sudah diperiksa.
                        </p>
                    </div>
                `;
            }

            const footer = document.querySelector('[data-notification-footer]');
            if (footer) {
                footer.textContent = 'Notifikasi baru akan muncul di sini.';
            }

            if (button) {
                button.textContent = 'Semua Dibaca';
            }

            window.showAppToast('Semua notifikasi berhasil ditandai dibaca.', 'success');

        } catch (error) {
            if (button) {
                button.disabled = false;
                button.textContent = originalText || 'Tandai Semua Dibaca';
            }

            window.showAppToast(
                error.message || 'Terjadi kesalahan saat memperbarui notifikasi.',
                'error'
            );
        }
    });

});
</script>

@stack('scripts')

</body>
</html>