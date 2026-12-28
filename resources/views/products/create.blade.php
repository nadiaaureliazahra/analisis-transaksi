
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Analisis Transaksi</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #1e293b;
        }

        /* SIDEBAR: disamakan dengan Dashboard */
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
        }

        .header {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            color: white;
            padding: 28px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .header p {
            color: #e0e7ff;
            font-size: 14px;
            line-height: 1.6;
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
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .user-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .user-email {
            font-size: 12px;
            color: #e0e7ff;
            overflow-wrap: anywhere;
        }

        .content {
            padding: 30px 35px;
            max-width: 1100px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .page-heading p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .form-card-heading {
            padding: 22px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #ede9fe;
            color: #6d28d9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .form-card-heading h3 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .form-card-heading p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .form-body {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
        }

        .required {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #1e293b;
            background: white;
        }

        .form-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
        }

        .form-group small {
            display: block;
            margin-top: 7px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            border-top: 1px solid #e5e7eb;
            padding-top: 22px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                padding: 24px 20px;
            }

            .content {
                padding: 22px 18px;
            }

            .form-card-heading,
            .form-body {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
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

            <a href="{{ route('products.index') }}" class="active">
                <i class="bi bi-box-seam"></i>
                <span>Produk</span>
            </a>

            <a href="{{ route('transactions.index') }}">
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
                <span>Profil Pengguna</span>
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


    {{-- KONTEN UTAMA --}}
    <main class="main">

        <header class="header">

            <div>
                <h1>Tambah Produk</h1>
                <p>Masukkan informasi produk yang akan dikelola dalam aplikasi.</p>
            </div>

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
                </div>

            </div>

        </header>


        <section class="content">

            <div class="breadcrumb">
                <i class="bi bi-house"></i>
                Dashboard / Produk / Tambah Produk
            </div>

            <div class="page-heading">
                <h2>Informasi Produk</h2>
                <p>
                    Lengkapi data di bawah ini. Produk yang berhasil disimpan
                    akan muncul pada daftar produk.
                </p>
            </div>

            {{-- PESAN VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Produk belum berhasil disimpan.</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- FORM TAMBAH PRODUK --}}
            <div class="form-card">

                <div class="form-card-heading">
                    <div class="heading-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div>
                        <h3>Data Produk Baru</h3>
                        <p>Isi setiap kolom sesuai informasi produk.</p>
                    </div>
                </div>

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="form-body">

                        <div class="form-group">
                            <label for="name">
                                Nama Produk <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Kopi Arabika"
                                required
                            >

                            @error('name')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="category">Kategori Produk</label>

                            <input
                                type="text"
                                id="category"
                                name="category"
                                value="{{ old('category') }}"
                                placeholder="Contoh: Minuman"
                            >

                            <small>
                                Masukkan kategori produk, misalnya makanan,
                                minuman, atau perlengkapan.
                            </small>

                            @error('category')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="price">
                                Harga Produk (Rp) <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                value="{{ old('price') }}"
                                min="0"
                                step="1"
                                placeholder="Contoh: 25000"
                                required
                            >

                            @error('price')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="stock">
                                Jumlah Stok <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                value="{{ old('stock') }}"
                                min="0"
                                step="1"
                                placeholder="Contoh: 50"
                                required
                            >

                            @error('stock')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="description">Deskripsi Produk</label>

                            <textarea
                                id="description"
                                name="description"
                                placeholder="Tuliskan keterangan produk jika diperlukan."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-actions">

                            <a href="{{ route('products.index') }}"
                               class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy"></i>
                                Simpan Produk
                            </button>

                        </div>

                    </div>
                </form>

            </div>

        </section>

    </main>

</body>
</html>
