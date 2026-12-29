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
            margin: 0;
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
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            padding: 28px 35px;
            color: white;
            background: linear-gradient(
                115deg,
                #7654f6 0%,
                #535ce8 52%,
                #3189ed 100%
            );
        }
        .header h1 {
            margin: 0 0 9px;
            font-size: 27px;
        }
        .header-description {
            margin: 0;
            color: #e8eaff;
            font-size: 14px;
            line-height: 1.6;
        }
        .header-right {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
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
            background: rgba(255, 255, 255, .2);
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
            .sidebar {
                width: 200px;
            }
            .main {
                margin-left: 200px;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .header-right {
                justify-content: flex-start;
                width: 100%;
            }
            .content,
            .header {
                padding: 24px;
            }
            .item-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                overflow: visible;}
            .logout-form {
                margin-top: 10px;
            }
            .main {
                margin-left: 0;
            }
            .content,
            .header {
                padding: 20px 16px;
            }
            .form-grid,
            .item-grid {
                grid-template-columns: 1fr;
            }
            .items-heading,
            .summary {
                align-items: flex-start;
                flex-direction: column;
            }
            .summary-count {
                text-align: left;
            }
            .form-actions {
                flex-direction: column;
            }
            .form-actions .btn {
                width: 100%;
            }
        }

        /* Standar heading dan formulir mobile; desktop tetap menggunakan aturan sebelumnya. */
        .mobile-menu-toggle,
        .mobile-sidebar-backdrop { display: none; }

        .header-title { min-width: 0; }

        @media (max-width: 750px) {
            body { overflow-x: hidden; }

            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                width: min(280px, 82vw);
                height: 100dvh;
                z-index: 1001;
                overflow-y: auto;
                transform: translateX(-100%);
                transition: transform .25s ease;
                padding: 22px 16px;
            }
            .sidebar.mobile-open { transform: translateX(0); }

            .mobile-sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1000;
                background: rgba(15,23,42,.48);
                opacity: 0;
                visibility: hidden;
                transition: opacity .2s ease, visibility .2s ease;
            }
            .mobile-sidebar-backdrop.visible { opacity: 1; visibility: visible; }

            .main { margin-left: 0; width: 100%; min-width: 0; }

            .header {
                display: grid;
                grid-template-columns: 38px minmax(0, 1fr) minmax(92px, 34%);
                align-items: center;
                gap: 10px;
                padding: 17px 14px;
                min-height: 112px;
            }
            .mobile-menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                padding: 0;
                border: 1px solid rgba(255,255,255,.28);
                border-radius: 9px;
                background: rgba(255,255,255,.14);
                color: #fff;
                font-size: 23px;
                cursor: pointer;
            }
            .header-title h1 { margin: 0 0 5px; font-size: 17px; line-height: 1.25; overflow-wrap: anywhere; }
            .header-description { font-size: 11px; line-height: 1.4; }
            .header-right { width: 100%; min-width: 0; justify-content: flex-end; }
            .user-profile { min-width: 0; justify-content: flex-end; gap: 0; text-align: right; }
            .user-avatar { display: none; }
            .user-details { min-width: 0; }
            .user-name { margin: 0 0 3px; font-size: 11px; line-height: 1.3; overflow-wrap: anywhere; }
            .user-email { font-size: 9px; line-height: 1.3; overflow-wrap: anywhere; }
            .user-role { margin-top: 5px; padding: 3px 7px; font-size: 9px; border-radius: 5px; }

            .content { padding: 18px 14px 24px; }
            .page-heading h2 { font-size: 18px; line-height: 1.3; }
            .muted { font-size: 12px; line-height: 1.5; }
            .card { padding: 16px; border-radius: 12px; }
            .section-heading { gap: 10px; margin-bottom: 16px; }
            .heading-icon { width: 36px; height: 36px; font-size: 18px; border-radius: 10px; }
            .section-heading h3 { font-size: 15px; }
            .form-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
            .items-heading { align-items: flex-start; flex-direction: column; gap: 12px; }
            .items-heading .btn-add { width: 100%; min-height: 42px; }
            .item-grid { grid-template-columns: minmax(0, 1fr); gap: 13px; }
            .item-row { padding: 14px; }
            input, select { min-height: 44px; font-size: 16px; }
            .remove-btn { width: 100%; height: 40px; }
            .summary { align-items: flex-start; flex-direction: column; gap: 10px; padding: 16px; }
            .summary-total { font-size: 22px; }
            .summary-count { text-align: left; font-size: 12px; }
            .form-actions { flex-direction: column-reverse; gap: 9px; }
            .form-actions .btn { width: 100%; min-height: 42px; }
        }

        @media (max-width: 360px) {
            .header { grid-template-columns: 34px minmax(0, 1fr) minmax(82px, 33%); gap: 7px; padding-inline: 10px; }
            .mobile-menu-toggle { width: 34px; height: 36px; }
            .header-title h1 { font-size: 15px; }
            .header-description { font-size: 10px; }
            .user-name { font-size: 10px; }
            .user-email { font-size: 8px; }
            .content { padding-inline: 11px; }
            .card { padding: 13px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar, .mobile-sidebar-backdrop { transition: none; }
        }

    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-bar-chart-line-fill"></i>
            </div>
            <span>Analisis Transaksi</span>
        </div>
        <nav class="menu">
            <div class="menu-title">Menu Utama</div>
            <a href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('products.index') }}">
                <i class="bi bi-box-seam"></i>
                <span>Produk</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="active">
                <i class="bi bi-receipt"></i>
                <span>Transaksi</span>
            </a>
            <a href="{{ route('explore.index') }}">
                <i class="bi bi-search"></i>
                <span>Explore Pola</span>
            </a>
            <div class="menu-title">Pengaturan</div>
            <a href="{{ route('profile.edit') }}">
                <i class="bi bi-person-gear"></i>
                <span>Pengaturan Akun</span>
            </a>
            <a href="{{ route('settings.index') }}">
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

    <div class="mobile-sidebar-backdrop"></div>
    <main class="main">
        <header class="header">
            <button type="button" class="mobile-menu-toggle" aria-label="Buka menu" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <div class="header-title">
                <h1>Tambah Transaksi</h1>
                <p class="header-description">Catat penjualan produk dan tentukan waktu transaksi dengan mudah.</p>
            </div>

            <div class="header-right">
                <div class="user-profile">
                    <div class="user-details">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                        <div class="user-role">{{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}</div>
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
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            const backdrop = document.querySelector('.mobile-sidebar-backdrop');
            if (!sidebar || !toggle || !backdrop) return;

            function closeMenu() {
                sidebar.classList.remove('mobile-open');
                backdrop.classList.remove('visible');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
            function openMenu() {
                sidebar.classList.add('mobile-open');
                backdrop.classList.add('visible');
                toggle.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }
            toggle.addEventListener('click', function () {
                sidebar.classList.contains('mobile-open') ? closeMenu() : openMenu();
            });
            backdrop.addEventListener('click', closeMenu);
            sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
            document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });
            window.addEventListener('resize', () => { if (window.innerWidth > 750) closeMenu(); });
        });
    </script>

</body>
</html>
