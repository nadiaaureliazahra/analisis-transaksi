<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Analisis Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fb;
            color: #1e293b;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 10;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            padding: 25px 18px;
            background: #111827;
            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 8px;
            margin-bottom: 20px;
            font-size: 19px;
            font-weight: bold;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.35;
        }

        .brand-store-name {
            margin-top: 3px;
            color: #a5b4fc;
            font-size: 11px;
            font-weight: 400;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            font-size: 20px;
        }

        .menu-title {
            margin: 18px 12px 12px;
            color: #9ca3af;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 14px;
            transition: background .2s, color .2s;
        }

        .menu a i {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .menu a:hover {
            background: #273449;
            color: white;
        }

        .menu a.active {
            background: linear-gradient(110deg, #4f46e5, #6855ed);
            color: white;
        }

        .logout-form {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #374151;
            flex-shrink: 0;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #fca5a5;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #273449;
        }

        .logout-button i {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }


        .main {
            margin-left: 220px;
            min-height: 100vh;
            min-width: 0;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 28px 35px;
            color: white;
            background: linear-gradient(115deg, #7654f6 0%, #535ce8 52%, #3189ed 100%);
        }

        .sidebar-toggle {
            display: none;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 10px;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-size: 22px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        .header h1 {
            margin-bottom: 9px;
            font-size: 27px;
        }

        .header-description {
            color: #e8eaff;
            font-size: 14px;
            line-height: 1.6;
        }

        .header-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 20px;
            min-width: 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            font-size: 21px;
        }

        .user-name {
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .user-email {
            color: #e0e7ff;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .user-role {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            width: fit-content;
            margin-top: 7px;
            padding: 5px 11px;
            border: 1px solid #ddd6fe;
            border-radius: 7px;
            background: #ffffff;
            color: #4338ca;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: .15px;
            box-shadow: 0 2px 6px rgba(31, 41, 55, .12);
        }

        .user-role::before {
            content: "";
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: #4f46e5;
        }

        .content {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 30px 35px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }
        .page-heading h2 {
            margin: 0 0 7px;
            font-size: 22px;
        }
        .muted {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }
        .card {
            min-width: 0;
            padding: 24px;
            margin-bottom: 22px;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35, 40, 90, .035);
        }
        .section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }
        .heading-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #ede9fe;
            color: #7c3aed;
            font-size: 21px;
        }
        .section-heading h3 {
            margin: 0 0 5px;
            font-size: 18px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        .field {
            min-width: 0;
        }
        label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 650;
        }
        input,
        select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dfe1ed;
            border-radius: 9px;
            background: white;
            color: #252943;
            font-family: inherit;
            font-size: 13px;
        }
        input:focus,
        select:focus {
            outline: none;
            border-color: #8170ed;
            box-shadow: 0 0 0 3px #8170ed20;
        }
        .hint {
            margin-top: 8px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }
        .items-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }
        .items-heading .section-heading {
            margin-bottom: 0;
        }
        .item-row {
            padding: 18px;
            margin-bottom: 14px;
            border: 1px solid #e8e8f2;
            border-radius: 12px;
            background: #fdfdff;
        }
        .item-grid {
            display: grid;
            grid-template-columns:
                minmax(180px, 2fr)
                minmax(90px, .8fr)
                minmax(125px, 1fr)
                40px;
            align-items: end;
            gap: 14px;
        }
        .price-display {
            min-height: 44px;
            display: flex;
            align-items: center;
            color: #5550bc;
            font-size: 13px;
            font-weight: 650;
        }
        .remove-btn {
            width: 40px;
            height: 44px;
            border: 0;
            border-radius: 9px;
            background: #fff0f0;
            color: #d94b5b;
            font-size: 17px;
            cursor: pointer;
        }
        .remove-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
        }
        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 0;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primary {
            color: white;
            background: #5146e5;
        }
        .btn-primary:hover {
            background: #4338ca;
        }
        .btn-add {
            color: #5146e5;
            background: #ede9fe;
        }
        .btn-add:hover {
            background: #ddd6fe;
        }
        .btn-secondary {
            color: #475569;
            background: #f0f1f7;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px;
            border: 1px solid #e8e3ff;
            border-radius: 12px;
            background: #f5f3ff;
        }
        .summary-label {
            color: #696d86;
            font-size: 13px;
        }
        .summary-total {
            margin-top: 5px;
            color: #6252d3;
            font-size: 25px;
            font-weight: 750;
        }
        .summary-count {
            color: #696d86;
            font-size: 13px;
            text-align: right;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }
        .alert {
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.7;
        }
        .alert-error {
            border: 1px solid #ffd8dd;
            background: #fff0f0;
            color: #a62c3c;
        }
        .alert-success {
            padding: 14px 16px;
            margin-bottom: 18px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            background: #f0fdf4;
            color: #166534;
            font-size: 13px;
        }

        @media (max-width: 1100px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }
            .header { flex-direction: column; align-items: flex-start; }
            .header-right { width: 100%; justify-content: space-between; }
            .content, .header { padding: 24px; }
            .item-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 750px) {
            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 1001;
                width: 220px;
                max-width: 85vw;
                height: 100vh;
                height: 100dvh;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform .25s ease;
                box-shadow: 12px 0 30px rgba(15, 23, 42, .18);
            }

            body.sidebar-open {
                overflow: hidden;
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 1000;
                display: block;
                border: 0;
                background: rgba(15, 23, 42, .48);
                opacity: 0;
                visibility: hidden;
                transition: opacity .25s ease, visibility .25s ease;
            }

            body.sidebar-open .sidebar-overlay {
                opacity: 1;
                visibility: visible;
            }

            .sidebar-toggle {
                position: absolute;
                top: 18px;
                right: 16px;
                display: inline-flex;
            }

            .header {
                position: relative;
                padding: 20px 16px;
            }

            .header > div:first-child {
                max-width: calc(100% - 52px);
            }

            .main {
                margin-left: 0;
            }

            .content {
                padding: 20px 16px;
            }

            .header-right {
                align-items: flex-start;
                flex-direction: column;
            }


            .header-right { align-items: flex-start; flex-direction: column; }
            .user-profile { width: 100%; }
            .page-heading h2 { font-size: 18px; }
            .muted { font-size: 12px; line-height: 1.5; }
            .card { padding: 16px; border-radius: 12px; }
            .section-heading { gap: 10px; margin-bottom: 16px; }
            .heading-icon { width: 36px; height: 36px; font-size: 18px; border-radius: 10px; }
            .section-heading h3 { font-size: 15px; }
            .form-grid, .item-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
            .items-heading { align-items: flex-start; flex-direction: column; }
            .items-heading .btn-add { width: 100%; min-height: 42px; }
            .item-row { padding: 14px; }
            input, select { font-size: 16px; }
            .remove-btn { width: 100%; height: 40px; }
            .summary { align-items: flex-start; flex-direction: column; gap: 10px; padding: 16px; }
            .summary-total { font-size: 22px; }
            .summary-count { text-align: left; font-size: 12px; }
            .form-actions { flex-direction: column-reverse; gap: 9px; }
            .form-actions .btn { width: 100%; min-height: 42px; }
        }

        /* ===== DARK MODE ===== */
        body.dark-mode { background: #0f172a; color: #f8fafc; }
        body.dark-mode .card { background: #1e293b; border-color: #334155; box-shadow: 0 5px 22px rgba(0,0,0,.18); }
        body.dark-mode .item-row { background: #172237; border-color: #334155; }
        body.dark-mode .muted,
        body.dark-mode .hint,
        body.dark-mode .summary-label,
        body.dark-mode .summary-count { color: #cbd5e1; }
        body.dark-mode input,
        body.dark-mode select { background: #0f172a; color: #f8fafc; border-color: #475569; color-scheme: dark; }
        body.dark-mode .heading-icon { background: #312e55; color: #c4b5fd; }
        body.dark-mode .summary { background: #2a2850; border-color: #4c4580; }
        body.dark-mode .summary-total,
        body.dark-mode .price-display { color: #c7d2fe; }
        body.dark-mode .btn-add { background: #37336b; color: #e0d7ff; }
        body.dark-mode .btn-secondary { background: #334155; color: #f1f5f9; }
        body.dark-mode .remove-btn { background: #592b3a; color: #fecdd3; }
        body.dark-mode .alert-error { background: #4c2632; border-color: #7f3445; color: #fecdd3; }
        body.dark-mode .alert-success { background: #123329; border-color: #166534; color: #bbf7d0; }
        body.dark-mode .header { color: #fff; }
    </style>

<style id="mobile-header-standardization">
@media (max-width: 750px) {
  .header {
    box-sizing: border-box !important;
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    column-gap: 14px !important;
    min-height: 142px !important;
    padding: 16px 18px !important;
  }
  .header > .sidebar-toggle {
    position: static !important;
    inset: auto !important;
    order: 0 !important;
    display: inline-flex !important;
    flex: 0 0 36px !important;
    align-items: center !important;
    justify-content: center !important;
    width: 36px !important;
    height: 36px !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: 19px !important;
  }
  .header > div:not(.header-right) {
    order: 1 !important;
    flex: 1 1 0 !important;
    width: auto !important;
    max-width: none !important;
    min-width: 0 !important;
    margin: 0 !important;
  }
  .header > .header-right {
    order: 2 !important;
    display: flex !important;
    flex: 0 1 35% !important;
    width: 35% !important;
    min-width: 0 !important;
    max-width: 35% !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    justify-content: flex-end !important;
    align-self: center !important;
  }
  .header h1 {
    margin: 0 0 5px !important;
    font-family: inherit !important;
    font-size: 17px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    letter-spacing: -.2px !important;
    overflow-wrap: anywhere !important;
  }
  .header .header-description {
    margin: 0 !important;
    max-width: 100% !important;
    font-family: inherit !important;
    font-size: 10.5px !important;
    font-weight: 400 !important;
    line-height: 1.4 !important;
    overflow-wrap: anywhere !important;
  }
  .header .user-profile {
    display: flex !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 0 !important;
  }
  .header .user-avatar { display: none !important; }
  .header .user-information,
  .header .user-profile > div:last-child {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-end !important;
    min-width: 0 !important;
    max-width: 100% !important;
    gap: 3px !important;
    text-align: right !important;
  }
  .header .user-name {
    max-width: 100% !important;
    margin: 0 !important;
    font-family: inherit !important;
    font-size: 10.5px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .header .user-email {
    max-width: 100% !important;
    margin: 0 !important;
    font-family: inherit !important;
    font-size: 9px !important;
    line-height: 1.3 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .header .user-role {
    display: inline-flex !important;
    align-self: flex-end !important;
    flex: 0 0 auto !important;
    width: fit-content !important;
    max-width: max-content !important;
    margin: 3px 0 0 !important;
    padding: 2px 7px !important;
    border-radius: 999px !important;
    font-family: inherit !important;
    font-size: 9px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
  }
}
@media (max-width: 390px) {
  .header { column-gap: 10px !important; padding-left: 12px !important; padding-right: 12px !important; }
  .header > .sidebar-toggle { flex-basis: 34px !important; width: 34px !important; height: 34px !important; }
  .header > .header-right { flex-basis: 34% !important; width: 34% !important; max-width: 34% !important; }
  .header h1 { font-size: 15px !important; }
  .header .header-description { font-size: 9.5px !important; }
  .header .user-name { font-size: 9.5px !important; }
  .header .user-email { font-size: 8px !important; }
}
</style>
</head>
@php
    $appTheme = \Illuminate\Support\Facades\DB::table('user_settings')
        ->where('user_id', auth()->id())
        ->value('theme') ?? 'light';
@endphp

<body class="{{ $appTheme === 'dark' ? 'dark-mode' : '' }}">
    <aside class="sidebar" id="mobileSidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-bar-chart-line-fill"></i>
        </div>
        <div class="brand-text">
            <span>Analisis Transaksi</span>
            <span class="brand-store-name">
                {{ Auth::user()->store?->name ?? 'Belum terhubung ke toko' }}
            </span>
        </div>
    </div>

    <nav class="menu">
        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('products.index') }}"
           class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Produk</span>
        </a>

        <a href="{{ route('transactions.index') }}"
           class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Transaksi</span>
        </a>

        <a href="{{ route('explore.index') }}"
           class="{{ request()->routeIs('explore.*') ? 'active' : '' }}">
            <i class="bi bi-search"></i>
            <span>Explore Pola</span>
        </a>

        @if (Auth::user()->isAdmin())
            <a href="{{ route('employees.index') }}">
                <i class="bi bi-people"></i>
                <span>Manajemen Karyawan</span>
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Aktivitas</span>
            </a>
        @endif

        <div class="menu-title">Pengaturan</div>

        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Pengaturan Akun</span>
        </a>

        <a href="{{ route('settings.index') }}"
           class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
        </a>

    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar</span>
        </button>
    </form>
</aside>

    <button type="button" class="sidebar-overlay" id="sidebarOverlay"
            aria-label="Tutup menu navigasi" tabindex="-1"></button>

    <main class="main">
        <header class="header">
            <button type="button" class="sidebar-toggle" id="sidebarToggle"
                    aria-label="Buka menu navigasi" aria-controls="mobileSidebar"
                    aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1>Manajemen Transaksi</h1>
                <p class="header-description">Kelola transaksi penjualan usaha.</p>
            </div>

            <div class="header-right">

                <div class="user-profile">
                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="user-name">
                        Halo, {{ Auth::user()->name }}!
                    </div>
                    <div class="user-email">
                        {{ Auth::user()->email }}
                    </div>
                    <div class="user-role">
                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}
                    </div>
                </div>
                </div>
            </div>
        </header>

        <section class="content">
            @if (session('success'))
                <div class="alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>
                        <i class="bi bi-exclamation-circle"></i>
                        Periksa kembali data berikut:
                    </strong>
                    <ul style="margin:8px 0 0; padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="page-heading">
                <div>
                    <h2>Formulir Transaksi</h2>
                    <p class="muted">
                        Isi informasi penjualan dan pilih produk yang dibeli.
                    </p>
                </div>
            </div>
            <form
                action="{{ route('transactions.store') }}"
                method="POST"
                id="transactionForm"
            >
                @csrf
                <section class="card">
                    <div class="section-heading">
                        <div class="heading-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div>
                            <h3>Informasi Transaksi</h3>
                            <p class="muted">
                                Tanggal dan waktu terisi otomatis, tetapi tetap bisa diubah.
                            </p>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="transaction_date">
                                Tanggal dan Waktu Penjualan
                                <span style="color:#dc3545">*</span>
                            </label>
                            <input
                                type="datetime-local"
                                id="transaction_date"
                                name="transaction_date"
                                value="{{ old('transaction_date', now()->format('Y-m-d\TH:i')) }}"
                                required
                            >
                            <p class="hint">
                                Nilai awal mengikuti waktu sekarang. Ubah tanggal atau jam
                                jika ingin mencatat transaksi pada waktu yang berbeda.
                            </p>
                        </div>
                    </div>
                </section>
                <section class="card">
                    <div class="items-heading">
                        <div class="section-heading">
                            <div class="heading-icon">
                                <i class="bi bi-basket2"></i>
                            </div>
                            <div>
                                <h3>Produk yang Dibeli</h3>
                                <p class="muted">
                                    Tambahkan produk yang termasuk dalam pembelian yang sama.
                                </p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-add" id="addItem">
                            <i class="bi bi-plus-lg"></i>
                            Tambah Produk
                        </button>
                    </div>
                    <div id="itemsContainer">
                        @php
                            $oldItems = old('items', [
                                ['product_id' => '', 'quantity' => 1]
                            ]);
                        @endphp
                        @foreach ($oldItems as $index => $oldItem)
                            <div class="item-row">
                                <div class="item-grid">
                                    <div class="field">
                                        <label>
                                            Nama Produk
                                            <span style="color:#dc3545">*</span>
                                        </label>
                                        <select
                                            name="items[{{ $index }}][product_id]"
                                            class="product-select"
                                            required
                                        >
                                            <option value="">-- Pilih Produk --</option>
                                            @foreach ($products as $product)
                                                <option
                                                    value="{{ $product->id }}"
                                                    data-price="{{ $product->price }}"
                                                    data-stock="{{ $product->stock }}"
                                                    {{ (string) ($oldItem['product_id'] ?? '') === (string) $product->id ? 'selected' : '' }}
                                                >
                                                    {{ $product->name }} — Stok: {{ $product->stock }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label>
                                            Jumlah
                                            <span style="color:#dc3545">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][quantity]"
                                            class="quantity-input"
                                            min="1"
                                            step="1"
                                            value="{{ $oldItem['quantity'] ?? 1 }}"
                                            required
                                        >
                                    </div>
                                    <div class="field">
                                        <label>Harga Satuan</label>
                                        <div class="price-display">Rp 0</div>
                                    </div>
                                    <button
                                        type="button"
                                        class="remove-btn"
                                        title="Hapus produk"
                                        aria-label="Hapus produk"
                                    >
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                                <p class="hint stock-hint">
                                    Pilih produk untuk melihat harga dan stok yang tersedia.
                                </p>
                            </div>
                        @endforeach
                    </div>
                    <p class="hint">
                        Harga diambil dari data produk. Stok akan diperiksa kembali
                        ketika transaksi disimpan. Setiap produk hanya boleh dipilih
                        satu kali dalam formulir ini.
                    </p>
                </section>
                <section class="card">
                    <div class="summary">
                        <div>
                            <div class="summary-label">Estimasi Total Transaksi</div>
                            <div class="summary-total" id="grandTotal">Rp 0</div>
                        </div>
                        <div class="summary-count">
                            <div id="itemCount">0 produk dipilih</div>
                            <div style="margin-top:5px;">Total dihitung otomatis</div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <a
                            href="{{ route('transactions.index') }}"
                            class="btn btn-secondary"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle"></i>
                            Simpan Transaksi
                        </button>
                    </div>
                </section>
            </form>
        </section>
    </main>

    <template id="itemTemplate">
        <div class="item-row">
            <div class="item-grid">
                <div class="field">
                    <label>
                        Nama Produk
                        <span style="color:#dc3545">*</span>
                    </label>
                    <select class="product-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option
                                value="{{ $product->id }}"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock }}"
                            >
                                {{ $product->name }} — Stok: {{ $product->stock }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>
                        Jumlah
                        <span style="color:#dc3545">*</span>
                    </label>
                    <input
                        type="number"
                        class="quantity-input"
                        min="1"
                        step="1"
                        value="1"
                        required
                    >
                </div>
                <div class="field">
                    <label>Harga Satuan</label>
                    <div class="price-display">Rp 0</div>
                </div>
                <button
                    type="button"
                    class="remove-btn"
                    title="Hapus produk"
                    aria-label="Hapus produk"
                >
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
            <p class="hint stock-hint">
                Pilih produk untuk melihat harga dan stok yang tersedia.
            </p>
        </div>
    </template>
    <script>
        const container = document.getElementById('itemsContainer');
        const template = document.getElementById('itemTemplate');
        const addButton = document.getElementById('addItem');
        const form = document.getElementById('transactionForm');
        const rupiah = (value) => new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value || 0);
        function reindexRows() {
            const rows = container.querySelectorAll('.item-row');
            const onlyOneRow = rows.length === 1;
            rows.forEach((row, index) => {
                row.querySelector('.product-select').name =
                    `items[${index}][product_id]`;
                row.querySelector('.quantity-input').name =
                    `items[${index}][quantity]`;
                const removeButton = row.querySelector('.remove-btn');
                removeButton.disabled = onlyOneRow;
                removeButton.style.opacity = onlyOneRow ? '0.4' : '1';
            });
        }
        function updateTotals() {
            let grandTotal = 0;
            let selectedCount = 0;
            const rows = [...container.querySelectorAll('.item-row')];
            const selectedIds = rows
                .map(row => row.querySelector('.product-select').value)
                .filter(Boolean);
            rows.forEach(row => {
                const select = row.querySelector('.product-select');
                const quantityInput = row.querySelector('.quantity-input');
                const option = select.options[select.selectedIndex];
                const price = Number(option?.dataset.price || 0);
                const stock = Number(option?.dataset.stock || 0);
                const quantity = Math.max(0, Number(quantityInput.value || 0));
                const lineTotal = price * quantity;
                row.querySelector('.price-display').textContent = rupiah(price);
                row.querySelector('.stock-hint').textContent = select.value
                    ? `Stok tersedia: ${stock} | Subtotal: ${rupiah(lineTotal)}`
                    : 'Pilih produk untuk melihat harga dan stok yang tersedia.';
                if (select.value) {
                    grandTotal += lineTotal;
                    selectedCount++;
                }
                const duplicate = select.value &&
                    selectedIds.filter(id => id === select.value).length > 1;
                select.setCustomValidity(
                    duplicate ? 'Produk ini sudah dipilih pada baris lain.' : ''
                );
            });
            document.getElementById('grandTotal').textContent = rupiah(grandTotal);
            document.getElementById('itemCount').textContent =
                `${selectedCount} produk dipilih`;
            reindexRows();
        }
        function bindRow(row) {
            row.querySelector('.product-select').addEventListener('change', updateTotals);
            row.querySelector('.quantity-input').addEventListener('input', updateTotals);
            row.querySelector('.remove-btn').addEventListener('click', () => {
                if (container.querySelectorAll('.item-row').length > 1) {
                    row .remove();
                    updateTotals();
                }
            });
        }
        container.querySelectorAll('.item-row').forEach(bindRow);
        addButton.addEventListener('click', () => {
            const newRow = template.content.firstElementChild.cloneNode(true);
            container.appendChild(newRow);
            bindRow(newRow);
            updateTotals();
        });
        form.addEventListener('submit', event => {
            updateTotals();
            const rows = [...container.querySelectorAll('.item-row')];
            const ids = rows
                .map(row => row.querySelector('.product-select').value)
                .filter(Boolean);
            if (ids.length !== rows.length) {
                event.preventDefault();
                alert('Silakan pilih produk pada setiap baris.');
                return;
            }
            if (new Set(ids).size !== ids.length) {
                event.preventDefault();
                alert('Produk yang sama tidak boleh dipilih lebih dari satu kali.');
                return;
            }
            for (const row of rows) {
                const select = row.querySelector('.product-select');
                const option = select.options[select.selectedIndex];
                const stock = Number(option.dataset.stock || 0);
                const quantity = Number(
                    row.querySelector('.quantity-input').value || 0
                );
                if (quantity < 1 || !Number.isInteger(quantity)) {
                    event.preventDefault();
                    alert('Jumlah setiap produk harus berupa bilangan bulat minimal 1.');
                    return;
                }
                if (quantity > stock) {
                    event.preventDefault();
                    alert(
                        `Stok ${option.text.split(' — Stok:')[0]} tidak mencukupi. ` +
                        `Stok tersedia: ${stock}.`
                    );
                    return;
                }
            }
        });
        updateTotals();
    </script>

    <script>
        // Sidebar hamburger hanya aktif pada layar HP.
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mobileSidebar = document.getElementById('mobileSidebar');

        function closeMobileSidebar() {
            document.body.classList.remove('sidebar-open');
            sidebarToggle?.setAttribute('aria-expanded', 'false');
            sidebarToggle?.setAttribute('aria-label', 'Buka menu navigasi');
        }

        sidebarToggle?.addEventListener('click', function () {
            const isOpen = document.body.classList.toggle('sidebar-open');
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            sidebarToggle.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            );
        });

        sidebarOverlay?.addEventListener('click', closeMobileSidebar);

        mobileSidebar?.querySelectorAll('.menu a').forEach(function (link) {
            link.addEventListener('click', closeMobileSidebar);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileSidebar();
            }
        });
    </script>
</body>
</html>