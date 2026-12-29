{{-- resources/views/activity-logs/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aktivitas - Analisis Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f6fb; color: #1e293b; }

        /* SIDEBAR - disamakan dengan dashboard */
        .sidebar {
            width: 220px; height: 100vh; position: fixed; inset: 0 auto 0 0;
            z-index: 10; display: flex; flex-direction: column; overflow-y: auto;
            padding: 25px 18px; background: #111827; color: white;
        }
        .brand { display: flex; align-items: center; gap: 11px; padding: 0 8px; margin-bottom: 20px; font-size: 19px; font-weight: bold; }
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
        .brand-icon { width: 36px; height: 36px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); font-size: 20px; }
        .menu-title { margin: 18px 12px 12px; color: #9ca3af; font-size: 11px; letter-spacing: 1px; text-transform: uppercase; }
        .menu a { display: flex; align-items: center; gap: 12px; padding: 12px; margin-bottom: 5px; border-radius: 8px; color: #d1d5db; text-decoration: none; font-size: 14px; transition: background .2s, color .2s; }
        .menu a i { width: 22px; text-align: center; font-size: 18px; }
        .menu a:hover { background: #273449; color: white; }
        .menu a.active { background: linear-gradient(110deg, #4f46e5, #6855ed); color: white; }
        .logout-form { margin-top: 12px; padding-top: 12px; border-top: 1px solid #374151; flex-shrink: 0; }
        .logout-button { width: 100%; display: flex; align-items: center; gap: 12px; padding: 12px; border: 0; border-radius: 8px; background: transparent; color: #fca5a5; text-align: left; font-size: 14px; cursor: pointer; }
        .logout-button:hover { background: #273449; }
        .logout-button i { width: 22px; text-align: center; font-size: 18px; }

        /* HEADER DAN KONTEN - mengikuti dashboard */
        .main { min-height: 100vh; margin-left: 220px; min-width: 0; }
        .header { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding: 28px 35px; color: white; background: linear-gradient(115deg, #7654f6 0%, #535ce8 52%, #3189ed 100%); }
        .header h1 { margin-bottom: 9px; font-size: 27px; }
        .header-description { color: #e8eaff; font-size: 14px; line-height: 1.6; }
        .header-right { display: flex; align-items: center; justify-content: flex-end; gap: 20px; min-width: 0; }
        .search-form { display: flex; min-width: 210px; overflow: hidden; border-radius: 8px; background: white; }
        .search-form input { width: 180px; min-width: 0; padding: 11px 12px; border: 0; outline: none; font-size: 13px; }
        .search-form button { padding: 0 12px; border: 0; background: white; color: #64748b; cursor: pointer; }
        .user-profile { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .user-avatar { width: 44px; height: 44px; display: flex; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 50%; background: rgba(255,255,255,.2); font-size: 21px; }
        .user-information { min-width: 0; }
        .user-name { margin-bottom: 5px; font-size: 14px; font-weight: bold; overflow-wrap: anywhere; }
        .user-email { color: #e0e7ff; font-size: 12px; overflow-wrap: anywhere; }
        .user-role { display: inline-flex; align-items: center; gap: 7px; width: fit-content; margin-top: 7px; padding: 5px 11px; border: 1px solid #ddd6fe; border-radius: 7px; background: #fff; color: #4338ca; font-size: 12px; font-weight: 700; line-height: 1.25; letter-spacing: .15px; box-shadow: 0 2px 6px rgba(31,41,55,.12); }
        .user-role::before { content: ''; width: 7px; height: 7px; flex: 0 0 7px; border-radius: 50%; background: #4f46e5; }
        .content { width: 100%; max-width: 1800px; margin: 0 auto; padding: 30px 35px; }

        /* KARTU DAN TABEL RIWAYAT */
        .card { overflow: hidden; border: 1px solid #e7e9f2; border-radius: 18px; background: white; box-shadow: 0 3px 10px rgba(0,0,0,.03); }
        .card-heading { padding: 22px 24px; border-bottom: 1px solid #edf0f5; }
        .card-heading h2 { margin-bottom: 6px; font-size: 17px; }
        .card-heading p { color: #64748b; font-size: 13px; line-height: 1.5; }
        .date-filter {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 14px;
            padding: 18px 24px;
            border-bottom: 1px solid #edf0f5;
        }
        .date-filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 180px;
        }
        .date-filter-group label {
            color: #475569;
            font-size: 12px;
            font-weight: 700;
        }
        .date-filter-group input {
            min-height: 39px;
            padding: 8px 10px;
            border: 1px solid #dbe1ea;
            border-radius: 7px;
            background: #fff;
            color: #1e293b;
            font: inherit;
            font-size: 13px;
        }
        .date-filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .date-filter-button {
            min-height: 39px;
            padding: 0 15px;
            border: 0;
            border-radius: 7px;
            background: #4f46e5;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .date-filter-reset {
            border: 1px solid #dbe1ea;
            background: #fff;
            color: #475569;
        }
        .date-filter-error {
            width: 100%;
            color: #dc2626;
            font-size: 12px;
        }
        body.dark-mode .date-filter {
            border-bottom-color: #374151;
        }
        body.dark-mode .date-filter-group label {
            color: #e5e7eb;
        }
        body.dark-mode .date-filter-group input {
            border-color: #4b5563;
            background: #172033;
            color: #f9fafb;
            color-scheme: dark;
        }
        body.dark-mode .date-filter-reset {
            border-color: #64748b;
            background: #172033;
            color: #f1f5f9;
        }

        .table-wrap { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 760px; }
        th, td { padding: 15px 18px; border-bottom: 1px solid #edf0f5; text-align: left; vertical-align: top; font-size: 13px; }
        th { background: #f8fafc; color: #475569; font-size: 12px; font-weight: 700; }
        tbody tr:last-child td { border-bottom: 0; }
        .actor { font-weight: 700; color: #1e293b; }
        .muted { display: block; margin-top: 4px; color: #64748b; font-size: 12px; overflow-wrap: anywhere; }
        .action { display: inline-block; padding: 5px 9px; border-radius: 6px; background: #eef2ff; color: #4338ca; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .description { max-width: 430px; line-height: 1.55; overflow-wrap: anywhere; }
        .empty { padding: 45px 20px; text-align: center; color: #64748b; }
        .empty i { display: block; margin-bottom: 12px; color: #94a3b8; font-size: 30px; }
        .pagination { padding: 18px 22px; border-top: 1px solid #edf0f5; }
        .pagination nav { display: flex; justify-content: flex-end; }
        .pagination a, .pagination span { display: inline-block; margin: 0 2px; padding: 7px 11px; border: 1px solid #e2e8f0; border-radius: 6px; color: #475569; text-decoration: none; font-size: 12px; }
        .pagination [aria-current=page] span { background: #4f46e5; color: white; border-color: #4f46e5; }

        /* DARK MODE - mengikuti tema akun dari user_settings */
        body.dark-mode {
            background: #111827;
            color: #f9fafb;
        }

        body.dark-mode .content {
            color: #f9fafb;
        }

        /* Pastikan teks utama pada area konten memiliki kontras tinggi */
        body.dark-mode .card-heading h2,
        body.dark-mode td,
        body.dark-mode .description {
            color: #f9fafb;
        }

        body.dark-mode .card {
            background: #1f2937;
            border-color: #374151;
            color: #f9fafb;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .15);
        }

        body.dark-mode .card-heading {
            border-bottom-color: #374151;
        }

        body.dark-mode .card-heading h2,
        body.dark-mode .description,
        body.dark-mode td {
            color: #f3f4f6;
        }

        /* Teks sekunder dibuat lebih terang agar tetap mudah dibaca */
        body.dark-mode .card-heading p,
        body.dark-mode .muted,
        body.dark-mode .empty {
            color: #d1d5db;
        }

        body.dark-mode th {
            background: #172033;
            color: #f1f5f9;
            border-bottom-color: #4b5563;
        }

        body.dark-mode td {
            background: #1f2937;
            border-bottom-color: #374151;
        }

        body.dark-mode .actor {
            color: #f9fafb;
        }

        body.dark-mode .action {
            background: #312e81;
            color: #e0e7ff;
        }

        body.dark-mode .empty i {
            color: #cbd5e1;
        }

        body.dark-mode .pagination {
            border-top-color: #374151;
        }

        body.dark-mode .pagination a,
        body.dark-mode .pagination span {
            background: #172033;
            border-color: #64748b;
            color: #f1f5f9;
        }

        body.dark-mode .pagination [aria-current=page] span {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
        }

        /* Badge role tetap putih pada Light Mode maupun Dark Mode */
        body.dark-mode .user-information .user-role {
            background: #ffffff !important;
            border-color: #ddd6fe !important;
            color: #4338ca !important;
        }

        body.dark-mode .user-information .user-role::before {
            background: #4f46e5 !important;
        }

        @media (max-width: 1100px) { .sidebar { width: 200px; } .main { margin-left: 200px; } .header { align-items: flex-start; flex-direction: column; } .header-right { width: 100%; justify-content: space-between; } .content, .header { padding: 24px; } }
        @media (max-width: 750px) { .sidebar { position: relative; width: 100%; height: auto; overflow: visible; } .main { margin-left: 0; } .content, .header { padding: 20px 16px; } .header-right, .user-profile { width: 100%; } .header-right { align-items: flex-start; flex-direction: column; } .search-form { width: 100%; } .search-form input { width: 100%; } }


        /* RESPONSIVE MOBILE: sidebar desktop tetap, navigasi ponsel menjadi off-canvas */
        .sidebar-toggle {
            display: none;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 9px;
            background: rgba(255,255,255,.14);
            color: #fff;
            font-size: 23px;
            cursor: pointer;
        }
        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 750px) {
            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 1001;
                width: min(280px, 82vw);
                height: 100dvh;
                padding: 25px 18px;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform .25s ease;
                box-shadow: 8px 0 24px rgba(15,23,42,.18);
            }
            .sidebar.is-open {
                transform: translateX(0);
            }
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 1000;
                display: block;
                background: rgba(15,23,42,.48);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity .25s ease, visibility .25s ease;
            }
            .sidebar-overlay.is-visible {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }
            .main {
                width: 100%;
                min-height: 100vh;
                margin-left: 0;
            }
            .header {
                align-items: flex-start;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 14px;
                padding: 20px 16px;
            }
            .sidebar-toggle {
                display: inline-flex;
            }
            .header > div:first-of-type {
                flex: 1 1 calc(100% - 54px);
                min-width: 0;
            }
            .header h1 {
                margin-bottom: 6px;
                font-size: clamp(21px, 5vw, 25px);
                line-height: 1.25;
            }
            .header-description {
                font-size: 13px;
            }
            .header-right {
                width: 100%;
                justify-content: flex-start;
                padding-left: 0;
            }
            .user-profile {
                width: 100%;
                align-items: flex-start;
                gap: 10px;
            }
            .user-avatar {
                width: 40px;
                height: 40px;
                font-size: 19px;
            }
            .user-information {
                flex: 1;
            }
            .content {
                padding: 18px 12px 24px;
            }
            .card {
                border-radius: 13px;
            }
            .card-heading {
                padding: 18px 16px;
            }
            .card-heading h2 {
                font-size: 16px;
            }
            .card-heading p {
                font-size: 12px;
            }
            .table-wrap {
                -webkit-overflow-scrolling: touch;
            }
            table {
                min-width: 720px;
            }
            th, td {
                padding: 13px 14px;
                font-size: 12px;
            }
            .pagination {
                padding: 14px 12px;
                overflow-x: auto;
            }
            .pagination nav {
                justify-content: flex-start;
                min-width: max-content;
            }
        }

        @media (max-width: 380px) {
            .header {
                padding: 18px 12px;
            }
            .content {
                padding-right: 10px;
                padding-left: 10px;
            }
            .user-name {
                font-size: 13px;
            }
            .user-email {
                font-size: 11px;
            }
        }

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
    <aside class="sidebar" id="appSidebar">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
            <div class="brand-text">
                <span>Analisis Transaksi</span>
                <span class="brand-store-name">
                    {{ Auth::user()->store?->name ?? 'Belum terhubung ke toko' }}
                </span>
            </div>
        </div>

        <nav class="menu">
            <div class="menu-title">Menu Utama</div>
            <a href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
            <a href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i><span>Produk</span></a>
            <a href="{{ route('transactions.index') }}"><i class="bi bi-receipt"></i><span>Transaksi</span></a>
            <a href="{{ route('explore.index') }}"><i class="bi bi-search"></i><span>Explore Pola</span></a>
            @if (Auth::user()->isAdmin())
                <a href="{{ route('employees.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Manajemen Karyawan</span>
                </a>
                <a href="{{ route('activity-logs.index') }}" class="active">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Aktivitas</span>
                </a>
            @endif

            <div class="menu-title">Pengaturan</div>
            <a href="{{ route('profile.edit') }}"><i class="bi bi-person-circle"></i><span>Pengaturan Akun</span></a>
            <a href="{{ route('settings.index') }}"><i class="bi bi-gear-fill"></i><span>Pengaturan</span></a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-button"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></button>
        </form>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">
        <header class="header">
            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1>Riwayat Aktivitas</h1>
                <p class="header-description">Pantau aktivitas yang dilakukan oleh anggota toko.</p>
            </div>
            <div class="header-right">

                <div class="user-profile">
                    <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
                    <div class="user-information">
                        <div class="user-name">Halo, {{ Auth::user()->name }}!</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                        <div class="user-role">{{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}</div>
                    </div>
                </div>
            </div>
        </header>

        <section class="content">
            <div class="card">
                <div class="card-heading">
                    <h2>Aktivitas Terbaru</h2>
                    <p>Daftar aktivitas Admin dan anggota pada toko ini, diurutkan dari yang paling baru.</p>
                </div>
                <form method="GET" action="{{ route('activity-logs.index') }}" class="date-filter">
                    <div class="date-filter-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="{{ $tanggalMulai }}"
                            max="{{ $tanggalSelesai ?: '' }}"
                        >
                    </div>
                    <div class="date-filter-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input
                            type="date"
                            id="tanggal_selesai"
                            name="tanggal_selesai"
                            value="{{ $tanggalSelesai }}"
                            min="{{ $tanggalMulai ?: '' }}"
                        >
                    </div>
                    <div class="date-filter-actions">
                        <button type="submit" class="date-filter-button">
                            <i class="bi bi-funnel"></i>&nbsp; Terapkan
                        </button>
                        <a href="{{ route('activity-logs.index') }}" class="date-filter-button date-filter-reset">
                            Reset
                        </a>
                    </div>
                    @if ($errors->has('tanggal_mulai') || $errors->has('tanggal_selesai'))
                        <div class="date-filter-error">
                            {{ $errors->first('tanggal_mulai') ?: $errors->first('tanggal_selesai') }}
                        </div>
                    @endif
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Aktivitas</th>
                                <th>Deskripsi</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activityLogs as $log)
                                <tr>
                                    <td>
                                        <span class="actor">{{ $log->user?->name ?? 'Pengguna tidak tersedia' }}</span>
                                        <span class="muted">{{ $log->user?->email ?? '-' }}</span>
                                    </td>
                                    <td><span class="action">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span></td>
                                    <td class="description">{{ $log->description ?? '-' }}</td>
                                    <td>
                                        {{ $log->created_at?->format('d/m/Y') }}
                                        <span class="muted">{{ $log->created_at?->format('H:i') }} WIB</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty">
                                        <i class="bi bi-clock-history"></i>
                                        Belum ada aktivitas yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($activityLogs->hasPages())
                    <div class="pagination">{{ $activityLogs->withQueryString()->links() }}</div>
                @endif
            </div>
        </section>
    </main>

    <script>
        (() => {
            const sidebar = document.getElementById('appSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !toggle || !overlay) return;

            const mobileQuery = window.matchMedia('(max-width: 750px)');

            function setSidebarOpen(open) {
                const shouldOpen = Boolean(open) && mobileQuery.matches;
                sidebar.classList.toggle('is-open', shouldOpen);
                overlay.classList.toggle('is-visible', shouldOpen);
                toggle.setAttribute('aria-expanded', String(shouldOpen));
                toggle.setAttribute(
                    'aria-label',
                    shouldOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'
                );
                document.body.style.overflow = shouldOpen ? 'hidden' : '';
            }

            toggle.addEventListener('click', () => {
                setSidebarOpen(!sidebar.classList.contains('is-open'));
            });

            overlay.addEventListener('click', () => setSidebarOpen(false));

            sidebar.querySelectorAll('.menu a, .logout-button').forEach((item) => {
                item.addEventListener('click', () => setSidebarOpen(false));
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') setSidebarOpen(false);
            });

            mobileQuery.addEventListener('change', () => setSidebarOpen(false));
        })();
    </script>

</body>
</html>
