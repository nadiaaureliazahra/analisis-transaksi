
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Analisis Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fb;
            color: #1e293b;
        }

        /* SIDEBAR */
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

        /* KONTEN UTAMA */
        .main {
            min-height: 100vh;
            margin-left: 220px;
            min-width: 0;
        }

        /* HEADER */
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

        .search-form {
            display: flex;
            min-width: 210px;
            overflow: hidden;
            border-radius: 8px;
            background: white;
        }

        .search-form input {
            width: 180px;
            min-width: 0;
            padding: 11px 12px;
            border: 0;
            outline: none;
            font-size: 13px;
        }

        .search-form button {
            padding: 0 12px;
            border: 0;
            background: white;
            color: #64748b;
            cursor: pointer;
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
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            font-size: 21px;
        }

        .user-information { min-width: 0; }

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

        /* AREA PRODUK */
        .content {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 30px 35px;
        }

        .section-title {
            margin-bottom: 8px;
            font-size: 21px;
        }

        .section-description {
            margin-bottom: 22px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 22px;
            border: 1px solid #bbf7d0;
            border-radius: 9px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
        }

        /* KARTU RINGKASAN */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card, .table-card {
            min-width: 0;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35, 40, 90, .035);
        }

        .card {
            padding: 23px;
            transition: transform .2s, box-shadow .2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(35, 40, 90, .07);
        }

        .card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
        }

        .card-title {
            color: #64748b;
            font-size: 14px;
        }

        .card-icon {
            width: 44px;
            height: 44px;
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 21px;
        }

        .icon-purple { background: #ede9fe; color: #7c3aed; }
        .icon-blue { background: #dbeafe; color: #2563eb; }
        .icon-green { background: #d1fae5; color: #059669; }

        .card-value {
            color: #1e293b;
            font-size: 28px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .card-note {
            margin-top: 10px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        /* PENCARIAN, FILTER, DAN TOMBOL */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .search-product {
            display: flex;
            align-items: center;
            gap: 9px;
            flex: 1;
            min-width: 150px;
            padding: 0 14px;
            border: 1px solid #e7e9f2;
            border-radius: 8px;
            background: white;
        }

        .search-product i {
            color: #64748b;
            font-size: 17px;
        }

        .search-product input {
            width: 100%;
            min-width: 0;
            padding: 12px 0;
            border: none;
            outline: none;
            background: transparent;
            font-size: 13px;
        }

        .category-select {
            min-width: 175px;
            padding: 12px;
            border: 1px solid #e7e9f2;
            border-radius: 8px;
            background: white;
            color: #334155;
            font-size: 13px;
            outline: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border: 0;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s, transform .2s;
        }

        .btn-primary { background: #5146e5; color: white; }
        .btn-primary:hover { background: #4338ca; }

        /* TABEL */
        .table-card { overflow: hidden; }

        .table-heading {
            padding: 22px 23px;
            border-bottom: 1px solid #e7e9f2;
        }

        .table-heading h3 {
            margin-bottom: 6px;
            font-size: 16px;
        }

        .table-heading p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 17px;
            border-bottom: 1px solid #eef0f6;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        tbody tr:hover { background: #fafbff; }
        tbody tr:last-child td { border-bottom: none; }
        .product-name { color: #1e293b; font-weight: bold; }

        .category-label {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 12px;
        }

        .muted { color: #94a3b8; }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 12px;
            white-space: nowrap;
        }

        .badge-low { background: #fee2e2; color: #b91c1c; }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form { margin: 0; }

        .btn-edit { background: #eef2ff; color: #4f46e5; }
        .btn-edit:hover { background: #e0e7ff; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-delete:hover { background: #fecaca; }

        .empty {
            padding: 35px;
            text-align: center;
            color: #64748b;
            line-height: 1.8;
        }

        .empty i {
            display: block;
            margin-bottom: 10px;
            color: #94a3b8;
            font-size: 30px;
        }

        .table-footer {
            padding: 15px 20px;
            border-top: 1px solid #e7e9f2;
            color: #64748b;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-right {
                width: 100%;
                justify-content: space-between;
            }

            .content, .header { padding: 24px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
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

            .main { margin-left: 0; }
            .content { padding: 20px 16px; }

            .header-right {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form { width: 100%; }
            .search-form input { width: 100%; }
            .user-profile { width: 100%; }

            .stats { grid-template-columns: minmax(0, 1fr); }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-product, .category-select, .toolbar > .btn {
                width: 100%;
            }

            .actions { flex-wrap: wrap; }
        }
    
        /* ===== DARK MODE: mengikuti tema yang tersimpan di Pengaturan ===== */
        body.dark-mode {
            background: #0f172a;
            color: #e2e8f0;
        }

        body.dark-mode .content {
            color: #e2e8f0;
        }

        body.dark-mode .breadcrumb,
        body.dark-mode .page-heading p,
        body.dark-mode .stat-label,
        body.dark-mode .table-heading p,
        body.dark-mode .table-meta,
        body.dark-mode .table-footer,
        body.dark-mode .empty-state p,
        body.dark-mode .product-description,
        body.dark-mode .text-muted {
            color: #94a3b8;
        }

        body.dark-mode .page-heading h2,
        body.dark-mode .table-heading h3,
        body.dark-mode .stat-value,
        body.dark-mode .table-meta strong,
        body.dark-mode .empty-state h3,
        body.dark-mode .product-name {
            color: #f1f5f9;
        }

        body.dark-mode .stat-card,
        body.dark-mode .table-card,
        body.dark-mode .product-card,
        body.dark-mode .form-card,
        body.dark-mode .modal-content {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .18);
        }

        body.dark-mode .table-heading,
        body.dark-mode .table-footer,
        body.dark-mode td,
        body.dark-mode .product-line + .product-line {
            border-color: #334155;
        }

        body.dark-mode th {
            background: #263449;
            color: #cbd5e1;
        }

        body.dark-mode td {
            color: #e2e8f0;
        }

        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder {
            color: #94a3b8;
        }

        body.dark-mode .quantity-badge,
        body.dark-mode .saved-label {
            background: #312e55;
            color: #c4b5fd;
            border-color: #4c4580;
        }

        body.dark-mode .btn-edit {
            background: #312e55;
            color: #c4b5fd;
        }

        body.dark-mode .btn-delete {
            background: #4c2632;
            color: #fda4af;
        }

        body.dark-mode .empty-icon,
        body.dark-mode .stat-icon {
            background: #312e55;
            color: #c4b5fd;
        }

        body.dark-mode .alert-success {
            background: #123329;
            border-color: #166534;
            color: #bbf7d0;
        }

        body.dark-mode .no-results {
            color: #94a3b8;
        }

        body.dark-mode .product-image,
        body.dark-mode .image-placeholder {
            background: #263449;
            border-color: #475569;
        }

        body.dark-mode .search-form {
            background: #1e293b;
        }

        body.dark-mode .search-form input,
        body.dark-mode .search-form button {
            background: #1e293b;
            color: #e2e8f0;
        }

    
        /* ===== PENYEMPURNAAN DARK MODE: hilangkan bidang putih yang tersisa ===== */
        body.dark-mode .card,
        body.dark-mode .table-card {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .card-title,
        body.dark-mode .card-description,
        body.dark-mode .table-heading p,
        body.dark-mode .muted {
            color: #94a3b8 !important;
        }

        body.dark-mode .card-value,
        body.dark-mode .card h3,
        body.dark-mode .card strong,
        body.dark-mode .table-heading h3,
        body.dark-mode .product-name {
            color: #f1f5f9 !important;
        }

        body.dark-mode table,
        body.dark-mode thead,
        body.dark-mode tbody,
        body.dark-mode tbody tr,
        body.dark-mode tbody td {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode th {
            background-color: #263449 !important;
            color: #cbd5e1 !important;
            border-color: #334155 !important;
        }

        body.dark-mode td {
            border-color: #334155 !important;
        }

        body.dark-mode tbody tr:hover,
        body.dark-mode tbody tr:hover td {
            background-color: #27364b !important;
        }

        body.dark-mode .table-heading {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        body.dark-mode .table-footer {
            background: #1e293b !important;
            color: #94a3b8 !important;
            border-color: #334155 !important;
        }

        body.dark-mode .search-form,
        body.dark-mode .search-form input,
        body.dark-mode .search-form button,
        body.dark-mode select,
        body.dark-mode input:not([type="checkbox"]):not([type="radio"]),
        body.dark-mode textarea {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }

        body.dark-mode .search-form input::placeholder,
        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder {
            color: #94a3b8 !important;
        }

        body.dark-mode .category-label {
            background: #312e55 !important;
            color: #c4b5fd !important;
        }

        body.dark-mode .badge {
            background: #123d32 !important;
            color: #86efac !important;
        }

        body.dark-mode .badge-low {
            background: #4c2632 !important;
            color: #fda4af !important;
        }

        body.dark-mode .btn-edit {
            background: #312e55 !important;
            color: #c4b5fd !important;
        }

        body.dark-mode .btn-delete {
            background: #4c2632 !important;
            color: #fda4af !important;
        }

        body.dark-mode .empty,
        body.dark-mode .empty-state {
            background: #1e293b !important;
            color: #94a3b8 !important;
        }

        body.dark-mode .modal-content,
        body.dark-mode .modal-body,
        body.dark-mode .modal-header,
        body.dark-mode .modal-footer {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }

        body.dark-mode label {
            color: #cbd5e1;
        }


        /* Toolbar pencarian dan filter: samakan seluruh bidang dengan tema gelap */
        body.dark-mode .toolbar .search-product {
            background: #0f172a !important;
            border-color: #475569 !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode .toolbar .search-product i {
            color: #94a3b8 !important;
        }

        body.dark-mode .toolbar .search-product input,
        body.dark-mode .toolbar .search-product input[type="search"] {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border: 0 !important;
            box-shadow: none !important;
            outline: none !important;
        }

        body.dark-mode .toolbar .search-product input::placeholder {
            color: #94a3b8 !important;
            opacity: 1;
        }

        body.dark-mode .toolbar .category-select {
            background: #0f172a !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }

        body.dark-mode .toolbar .category-select option {
            background: #1e293b !important;
            color: #e2e8f0 !important;
        }

    

        /* ===== TIPOGRAFI SERAGAM: gunakan keluarga font yang sama pada seluruh elemen ===== */
        html,
        body,
        body button,
        body input,
        body select,
        body textarea {
            font-family: Arial, sans-serif;
        }

        /* ===== DARK MODE: KONTRAS TEKS DIPERKUAT SECARA MENYELURUH ===== */
        body.dark-mode {
            color: #f1f5f9 !important;
        }

        /* Teks utama, judul, angka, dan isi tabel */
        body.dark-mode .content,
        body.dark-mode .section-title,
        body.dark-mode .table-heading h3,
        body.dark-mode .card-value,
        body.dark-mode .card h3,
        body.dark-mode .card strong,
        body.dark-mode .product-name,
        body.dark-mode td,
        body.dark-mode label,
        body.dark-mode .empty,
        body.dark-mode .empty-state h3 {
            color: #f8fafc !important;
        }

        /* Teks sekunder, deskripsi, metadata, dan keterangan */
        body.dark-mode .section-description,
        body.dark-mode .card-title,
        body.dark-mode .card-note,
        body.dark-mode .table-heading p,
        body.dark-mode .table-footer,
        body.dark-mode .muted,
        body.dark-mode .empty-state p,
        body.dark-mode .empty-state,
        body.dark-mode .no-results,
        body.dark-mode .text-muted,
        body.dark-mode small,
        body.dark-mode .table-meta,
        body.dark-mode .product-description {
            color: #dbe4f0 !important;
        }

        /* Header tabel dibuat lebih terang agar mudah dibedakan dari isi tabel */
        body.dark-mode th {
            color: #f1f5f9 !important;
        }

        /* Placeholder dan teks kontrol formulir */
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea,
        body.dark-mode .search-product input,
        body.dark-mode .search-form input {
            color: #f8fafc !important;
            caret-color: #ffffff;
        }

        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder,
        body.dark-mode .search-form input::placeholder,
        body.dark-mode .toolbar .search-product input::placeholder {
            color: #cbd5e1 !important;
            opacity: 1;
        }

        body.dark-mode .search-product i,
        body.dark-mode .empty i {
            color: #e2e8f0 !important;
        }

        /* Pertahankan warna teks semantik pada badge dan tombol agar tetap terbaca */
        body.dark-mode .category-label {
            color: #ddd6fe !important;
        }

        body.dark-mode .badge {
            color: #bbf7d0 !important;
        }

        body.dark-mode .badge-low {
            color: #fecdd3 !important;
        }

        body.dark-mode .btn-edit {
            color: #ddd6fe !important;
        }

        body.dark-mode .btn-delete {
            color: #fecdd3 !important;
        }

        /* Sidebar dan header memiliki palet tersendiri; pertahankan teks putihnya */
        body.dark-mode .sidebar,
        body.dark-mode .header {
            color: #ffffff;
        }

        body.dark-mode .user-role {
            background: #ffffff !important;
            color: #4338ca !important;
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
    @php
        $isAdmin = Auth::user()->isAdmin();
    @endphp

    <!-- SIDEBAR -->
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

            @if ($isAdmin)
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

            <a href="{{ route('profile.edit') }}">
                <i class="bi bi-person-circle"></i>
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

    <button type="button" class="sidebar-overlay" id="sidebarOverlay"
            aria-label="Tutup menu navigasi" tabindex="-1"></button>

    <!-- KONTEN UTAMA -->
    <main class="main">
        <header class="header">
            <button type="button" class="sidebar-toggle" id="sidebarToggle"
                    aria-label="Buka menu navigasi" aria-controls="mobileSidebar"
                    aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1>Manajemen Produk</h1>
                <p class="header-description">
                    Kelola daftar produk untuk pencatatan transaksi.
                </p>
            </div>

            <div class="header-right">

                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="user-information">
                        <div class="user-name">Halo, {{ Auth::user()->name }}!</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                        <span class="user-role">
                            {{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <section class="content">
            <h2 class="section-title">Ringkasan Produk</h2>
            <p class="section-description">
                Pantau jumlah produk, ketersediaan stok, dan kategori produk yang tersimpan.
            </p>

            @if (session('success'))
                <div class="alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- KARTU RINGKASAN -->
            <div class="stats">
                <div class="card">
                    <div class="card-heading">
                        <div class="card-title">Total Produk</div>
                        <div class="card-icon icon-blue">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>

                    <div class="card-value">
                        {{ number_format($products->count(), 0, ',', '.') }}
                    </div>

                    <div class="card-note">
                        Jumlah produk yang tersimpan dalam aplikasi.
                    </div>
                </div>

                <div class="card">
                    <div class="card-heading">
                        <div class="card-title">Produk Aktif</div>
                        <div class="card-icon icon-green">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </div>

                    <div class="card-value">
                        {{ number_format($products->where('stock', '>', 0)->count(), 0, ',', '.') }}
                    </div>

                    <div class="card-note">
                        Produk yang masih memiliki stok tersedia.
                    </div>
                </div>

                <div class="card">
                    <div class="card-heading">
                        <div class="card-title">Kategori Produk</div>
                        <div class="card-icon icon-purple">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>

                    <div class="card-value">
                        {{ number_format($products->pluck('category')->filter()->unique()->count(), 0, ',', '.') }}
                    </div>

                    <div class="card-note">
                        Jumlah kategori berbeda yang terdaftar.
                    </div>
                </div>
            </div>

            <!-- PENCARIAN DAN FILTER -->
            <div class="toolbar">
                <div class="search-product">
                    <i class="bi bi-search"></i>
                    <input type="search" id="searchProduct"
                           placeholder="Cari nama produk..." aria-label="Cari nama produk">
                </div>

                <select id="categoryFilter" class="category-select">
                    <option value="">Semua Kategori</option>

                    @foreach ($products->pluck('category')->filter()->unique()->sort() as $category)
                        <option value="{{ strtolower($category) }}">
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

                @if ($isAdmin)
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        Tambah Produk
                    </a>
                @endif
            </div>

            <!-- TABEL PRODUK -->
            <div class="table-card">
                <div class="table-heading">
                    <h3>Daftar Produk</h3>
                    <p>Informasi produk, harga, stok, dan status ketersediaan.</p>
                </div>

                <div class="table-wrapper">
                    <table id="productsTable">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>

                                @if ($isAdmin)
                                    <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr class="product-row"
                                    data-name="{{ strtolower($product->name) }}"
                                    data-category="{{ strtolower($product->category ?? '') }}">

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="product-name">{{ $product->name }}</span>
                                    </td>

                                    <td>
                                        @if ($product->category)
                                            <span class="category-label">
                                                {{ $product->category }}
                                            </span>
                                        @else
                                            <span class="muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $product->stock <= 5 ? 'badge-low' : '' }}">
                                            {{ number_format($product->stock, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($product->stock > 0)
                                            <span class="badge">Aktif</span>
                                        @else
                                            <span class="badge badge-low">Stok Habis</span>
                                        @endif
                                    </td>

                                    @if ($isAdmin)
                                        <td>
                                            <div class="actions">
                                                <a href="{{ route('products.edit', $product) }}"
                                                   class="btn btn-edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit
                                                </a>

                                                <form action="{{ route('products.destroy', $product) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-delete">
                                                        <i class="bi bi-trash3"></i>
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 7 : 6 }}" class="empty">
                                        <i class="bi bi-inbox"></i>

                                        Belum ada produk yang tersimpan.

                                        @if ($isAdmin)
                                            <br><br>

                                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                                <i class="bi bi-plus-lg"></i>
                                                Tambah Produk
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            <tr id="noResults" style="display:none;">
                                <td colspan="{{ $isAdmin ? 7 : 6 }}" class="empty">
                                    <i class="bi bi-search"></i>
                                    Produk yang dicari tidak ditemukan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    Total {{ number_format($products->count(), 0, ',', '.') }} produk terdaftar.
                </div>
            </div>
        </section>
    </main>

    <!-- JAVASCRIPT PENCARIAN DAN FILTER -->
    <script>
        const searchInput = document.getElementById('searchProduct');
        const categoryFilter = document.getElementById('categoryFilter');
        const headerSearch = document.getElementById('headerSearch');
        const headerSearchForm = document.getElementById('headerSearchForm');

        function filterProducts() {
            const keyword = searchInput.value.toLowerCase().trim();
            const category = categoryFilter.value;
            const rows = document.querySelectorAll('.product-row');
            const noResults = document.getElementById('noResults');

            let visibleCount = 0;

            rows.forEach(function (row) {
                const nameMatches = row.dataset.name.includes(keyword);

                const categoryMatches =
                    category === '' || row.dataset.category === category;

                const visible = nameMatches && categoryMatches;

                row.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCount++;
                }
            });

            if (noResults) {
                noResults.style.display =
                    rows.length > 0 && visibleCount === 0 ? '' : 'none';
            }
        }

        searchInput.addEventListener('input', function () {
            headerSearch.value = searchInput.value;
            filterProducts();
        });

        categoryFilter.addEventListener('change', filterProducts);

        headerSearchForm.addEventListener('submit', function (event) {
            event.preventDefault();

            searchInput.value = headerSearch.value;
            filterProducts();

            document.querySelector('.toolbar').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });

        </script>

<script id="mobile-sidebar-handler">
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('mobileSidebar') || document.getElementById('appSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  if (!toggle || !sidebar || !overlay) return;
  const mobile = window.matchMedia('(max-width: 750px)');
  function setOpen(open) {
    const active = Boolean(open) && mobile.matches;
    document.body.classList.toggle('sidebar-open', active);
    sidebar.classList.toggle('is-open', active);
    overlay.classList.toggle('is-visible', active);
    toggle.setAttribute('aria-expanded', String(active));
    toggle.setAttribute('aria-label', active ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    toggle.innerHTML = active ? '<i class="bi bi-x-lg"></i>' : '<i class="bi bi-list"></i>' ;
    document.body.style.overflow = active ? 'hidden' : '';
  }
  toggle.addEventListener('click', function () {
    setOpen(!document.body.classList.contains('sidebar-open') && !sidebar.classList.contains('is-open'));
  });
  overlay.addEventListener('click', function () { setOpen(false); });
  sidebar.querySelectorAll('a, button.logout-button').forEach(function (item) {
    item.addEventListener('click', function () { setOpen(false); });
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') setOpen(false);
  });
  mobile.addEventListener('change', function () { setOpen(false); });
});
</script>

</body>
</html>
