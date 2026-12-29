
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Karyawan - Analisis Transaksi</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        .user-information {
            min-width: 0;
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
            background: white;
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

        /* KONTEN */
        .content {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 30px 35px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 23px;
            flex-wrap: wrap;
        }

        .page-heading h2 {
            margin-bottom: 7px;
            font-size: 21px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* ALERT */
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

        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            margin-bottom: 22px;
            border: 1px solid #fecaca;
            border-radius: 9px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 13px;
        }

        /* KARTU RINGKASAN */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            min-width: 0;
            padding: 23px;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35, 40, 90, .035);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(35, 40, 90, .07);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #ede9fe;
            color: #7c3aed;
            font-size: 21px;
        }

        .stat-value {
            color: #1e293b;
            font-size: 28px;
            font-weight: bold;
        }

        .stat-note {
            margin-top: 10px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        /* KARTU TABEL */
        .table-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35, 40, 90, .035);
        }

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

        /* PENCARIAN DAFTAR KARYAWAN */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 23px;
            border-bottom: 1px solid #e7e9f2;
        }

        .employee-search {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            max-width: 450px;
            padding: 0 14px;
            border: 1px solid #e7e9f2;
            border-radius: 8px;
            background: white;
        }

        .employee-search i {
            color: #64748b;
            font-size: 17px;
        }

        .employee-search input {
            width: 100%;
            min-width: 0;
            padding: 12px 0;
            border: none;
            outline: none;
            background: transparent;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
        }

        .employee-search input::placeholder {
            color: #94a3b8;
        }

        .table-meta {
            padding: 14px 23px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            color: #64748b;
            font-size: 12px;
        }

        .table-meta strong {
            color: #1e293b;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th {
            padding: 15px 17px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        td {
            padding: 16px 17px;
            border-bottom: 1px solid #eef0f6;
            color: #334155;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafbff;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .row-number {
            color: #94a3b8;
            font-weight: bold;
        }

        .employee-name {
            color: #1e293b;
            font-weight: bold;
        }

        .employee-email {
            color: #64748b;
        }

        .date-cell {
            color: #64748b;
            white-space: nowrap;
        }

        /* TOMBOL */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: 0;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s, transform .2s;
        }

        .btn-danger {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-danger:hover {
            background: #fecaca;
            transform: translateY(-1px);
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        /* EMPTY STATE */
        .empty-state {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 61px;
            height: 61px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 17px;
            background: #ede9fe;
            color: #7c3aed;
            font-size: 27px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            font-size: 16px;
        }

        .empty-state p {
            margin-bottom: 5px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .no-results {
            display: none;
            padding: 35px 15px;
            color: #64748b;
            text-align: center;
            font-size: 13px;
        }

        .no-results i {
            display: block;
            margin-bottom: 10px;
            font-size: 25px;
        }

        .table-footer {
            padding: 15px 20px;
            border-top: 1px solid #e7e9f2;
            color: #64748b;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-right {
                width: 100%;
                justify-content: space-between;
            }

            .content,
            .header {
                padding: 24px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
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

            .content,
            .header {
                padding: 20px 16px;
            }

            .header-right {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
            }

            .user-profile {
                width: 100%;
            }

            .stats {
                grid-template-columns: minmax(0, 1fr);
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .employee-search {
                max-width: none;
            }

            .table-meta {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* DARK MODE */
        body.dark-mode {
            background: #0f172a;
            color: #e2e8f0;
        }

        body.dark-mode .content {
            color: #e2e8f0;
        }

        body.dark-mode .page-heading p,
        body.dark-mode .stat-label,
        body.dark-mode .stat-note,
        body.dark-mode .table-heading p,
        body.dark-mode .table-meta,
        body.dark-mode .table-footer,
        body.dark-mode .empty-state p,
        body.dark-mode .no-results,
        body.dark-mode .employee-email,
        body.dark-mode .date-cell {
            color: #94a3b8;
        }

        body.dark-mode .page-heading h2,
        body.dark-mode .table-heading h3,
        body.dark-mode .stat-value,
        body.dark-mode .table-meta strong,
        body.dark-mode .empty-state h3,
        body.dark-mode .employee-name {
            color: #f1f5f9;
        }

        body.dark-mode .stat-card,
        body.dark-mode .table-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .18);
        }

        body.dark-mode .table-heading,
        body.dark-mode .table-footer,
        body.dark-mode .toolbar,
        body.dark-mode td {
            border-color: #334155;
        }

        body.dark-mode th {
            background: #263449;
            color: #cbd5e1;
        }

        body.dark-mode td {
            color: #e2e8f0;
        }

        body.dark-mode tbody tr:hover {
            background: #263449;
        }

        body.dark-mode .employee-search,
        body.dark-mode .search-form {
            background: #1e293b;
            border-color: #475569;
        }

        body.dark-mode .employee-search input,
        body.dark-mode .search-form input,
        body.dark-mode .search-form button {
            background: #1e293b;
            color: #e2e8f0;
        }

        body.dark-mode .employee-search input::placeholder {
            color: #94a3b8;
        }

        body.dark-mode .search-form button {
            border: 0;
        }

        body.dark-mode .stat-icon,
        body.dark-mode .empty-icon {
            background: #312e55;
            color: #c4b5fd;
        }

        body.dark-mode .btn-danger {
            background: #4c2632;
            color: #fda4af;
        }

        body.dark-mode .btn-danger:hover {
            background: #633044;
        }

        body.dark-mode .alert-success {
            background: #123329;
            border-color: #166534;
            color: #bbf7d0;
        }

        body.dark-mode .alert-error {
            background: #451a1a;
            border-color: #991b1b;
            color: #fecaca;
        }


        /* PENYERAGAMAN TIPOGRAFI DAN PENINGKATAN KONTRAS */
        body,
        body input,
        body button,
        body select,
        body textarea {
            font-family: Arial, Helvetica, sans-serif;
        }

        body.dark-mode {
            color: #f1f5f9;
        }

        body.dark-mode .page-heading p,
        body.dark-mode .stat-label,
        body.dark-mode .stat-note,
        body.dark-mode .table-heading p,
        body.dark-mode .table-meta,
        body.dark-mode .table-footer,
        body.dark-mode .empty-state p,
        body.dark-mode .no-results,
        body.dark-mode .employee-email,
        body.dark-mode .date-cell,
        body.dark-mode .row-number {
            color: #cbd5e1;
        }

        body.dark-mode .page-heading h2,
        body.dark-mode .table-heading h3,
        body.dark-mode .stat-value,
        body.dark-mode .table-meta strong,
        body.dark-mode .empty-state h3,
        body.dark-mode .employee-name,
        body.dark-mode td {
            color: #f8fafc;
        }

        body.dark-mode th {
            color: #e2e8f0;
        }

        body.dark-mode .employee-search i,
        body.dark-mode .search-form button {
            color: #cbd5e1;
        }

        body.dark-mode .employee-search input::placeholder {
            color: #cbd5e1;
            opacity: 1;
        }

        body.dark-mode .employee-search input,
        body.dark-mode .search-form input {
            color: #f8fafc;
            caret-color: #f8fafc;
        }

        body.dark-mode .btn-danger {
            color: #fecdd3;
        }

        /* Pastikan elemen teks tidak memakai font bawaan browser */
        body,
        body * {
            font-family: Arial, Helvetica, sans-serif;
        }

    
        /* RESPONSIVE MOBILE — SIDEBAR DAN KONTEN */
        .sidebar-toggle {
            display: none;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 10px;
            background: rgba(255,255,255,.16);
            color: #fff;
            font-size: 23px;
            cursor: pointer;
        }

        .sidebar-overlay { display: none; }

        @media (max-width: 750px) {
            html, body {
                max-width: 100%;
                overflow-x: hidden;
            }

            body.sidebar-open { overflow: hidden; }

            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 1001;
                width: min(280px, 85vw);
                height: 100dvh;
                max-height: 100dvh;
                padding: 22px 16px;
                overflow-y: auto;
                overscroll-behavior: contain;
                transform: translateX(-105%);
                transition: transform .25s ease;
                box-shadow: 12px 0 35px rgba(15,23,42,.22);
            }

            body.sidebar-open .sidebar { transform: translateX(0); }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                z-index: 1000;
                display: block;
                background: rgba(15,23,42,.48);
                opacity: 0;
                visibility: hidden;
                transition: opacity .25s ease, visibility .25s ease;
            }

            body.sidebar-open .sidebar-overlay {
                opacity: 1;
                visibility: visible;
            }

            .main {
                width: 100%;
                min-width: 0;
                margin-left: 0;
            }

            .header {
                display: grid;
                grid-template-columns: 42px minmax(0,1fr);
                align-items: start;
                gap: 12px;
                padding: 18px 16px;
            }

            .sidebar-toggle { display: inline-flex; }

            .header > div:first-of-type { min-width: 0; }

            .header h1 {
                margin: 1px 0 6px;
                font-size: 22px;
                line-height: 1.25;
            }

            .header-description {
                font-size: 12px;
                line-height: 1.55;
            }

            .header-right {
                grid-column: 1 / -1;
                width: 100%;
                min-width: 0;
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .search-form {
                width: 100%;
                min-width: 0;
            }

            .search-form input { width: 100%; }

            .user-profile {
                width: 100%;
                min-width: 0;
                align-items: flex-start;
            }

            .user-information { min-width: 0; }
            .user-name, .user-email { overflow-wrap: anywhere; }

            .content {
                width: 100%;
                padding: 20px 14px 28px;
            }

            .page-heading {
                align-items: flex-start;
                margin-bottom: 18px;
            }

            .page-heading h2 {
                font-size: 19px;
                line-height: 1.35;
            }

            .page-heading p {
                font-size: 12px;
                line-height: 1.65;
            }

            .stats {
                grid-template-columns: minmax(0,1fr);
                gap: 12px;
                margin-bottom: 18px;
            }

            .stat-card { padding: 18px; }
            .stat-value { font-size: 25px; }

            .table-card { border-radius: 13px; }
            .table-heading { padding: 16px; }
            .table-heading h3 { font-size: 15px; }
            .table-heading p { font-size: 11px; }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
                gap: 10px;
                padding: 14px 16px;
            }

            .employee-search {
                width: 100%;
                max-width: none;
            }

            .table-meta {
                align-items: flex-start;
                flex-direction: column;
                padding: 13px 16px;
                font-size: 11px;
            }

            .table-wrapper {
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            table { min-width: 700px; }

            .table-footer { padding: 13px 16px; }
        }

        @media (max-width: 380px) {
            .content { padding-right: 12px; padding-left: 12px; }
            .header { padding-right: 13px; padding-left: 13px; }
            .user-avatar { width: 38px; height: 38px; font-size: 18px; }
            .stat-card { padding: 15px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar, .sidebar-overlay { transition: none; }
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

    <!-- SIDEBAR -->
    <aside class="sidebar" id="appSidebar">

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

            <a href="{{ route('products.index') }}">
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

            @if (Auth::user()->isAdmin())
                <a href="{{ route('employees.index') }}" class="active">
                    <i class="bi bi-people"></i>
                    <span>Manajemen Karyawan</span>
                </a>

                <a href="{{ route('activity-logs.index') }}">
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

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- HEADER -->
        <header class="header">

            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h1>Manajemen Karyawan</h1>
                <p class="header-description">
                    Kelola anggota yang tergabung dalam toko Anda.
                </p>
            </div>

            <div class="header-right">

                <!-- PROFIL ADMIN -->
                <div class="user-profile">

                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="user-information">
                        <div class="user-name">
                            Halo, {{ Auth::user()->name }}!
                        </div>

                        <div class="user-email">
                            {{ Auth::user()->email }}
                        </div>

                        <span class="user-role">
                            Administrator
                        </span>
                    </div>

                </div>

            </div>

        </header>

        <!-- ISI HALAMAN -->
        <section class="content">

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- JUDUL BAGIAN -->
            <div class="page-heading">
                <div>
                    <h2>Daftar Karyawan</h2>
                    <p>
                        Lihat dan kelola karyawan yang terhubung dengan toko Anda.
                    </p>
                </div>
            </div>

            <!-- RINGKASAN -->
            <div class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Karyawan</span>

                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>

                    <div class="stat-value">
                        {{ number_format($totalEmployees, 0, ',', '.') }}
                    </div>

                    <div class="stat-note">
                        Jumlah karyawan yang saat ini terhubung dengan toko.
                    </div>
                </div>

            </div>

            <!-- DAFTAR KARYAWAN -->
            <div class="table-card">

                <div class="table-heading">
                    <h3>
                        <i class="bi bi-people-fill"
                           style="color:#6366f1; margin-right:7px;"></i>
                        Karyawan yang Terhubung
                    </h3>

                    <p>
                        Daftar akun karyawan yang tergabung melalui kode undangan toko.
                    </p>
                </div>

                @if ($employees->isNotEmpty())

                    <!-- TOOLBAR PENCARIAN -->
                    <div class="toolbar">

                        <div class="employee-search">
                            <i class="bi bi-search"></i>

                            <input
                                type="search"
                                id="searchEmployee"
                                placeholder="Cari nama atau email karyawan..."
                                aria-label="Cari nama atau email karyawan"
                            >
                        </div>

                    </div>

                    <!-- INFORMASI JUMLAH -->
                    <div class="table-meta">
                        <span>
                            Menampilkan
                            <strong id="visibleCount">
                                {{ $employees->count() }}
                            </strong>
                            dari {{ $employees->count() }} karyawan
                        </span>

                        <span>
                            <i class="bi bi-database" style="margin-right:5px;"></i>
                            Data tersimpan di database
                        </span>
                    </div>

                    <!-- TABEL -->
                    <div class="table-wrapper">

                        <table id="employeesTable">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Karyawan</th>
                                    <th>Email</th>
                                    <th>Tanggal Bergabung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($employees as $employee)

                                    <tr
                                        class="employee-row"
                                        data-search="{{ strtolower($employee->name . ' ' . $employee->email) }}"
                                    >

                                        <td class="row-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            <span class="employee-name">
                                                {{ $employee->name }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="employee-email">
                                                {{ $employee->email }}
                                            </span>
                                        </td>

                                        <td class="date-cell">
                                            {{ $employee->created_at
                                                ? $employee->created_at->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <div class="actions">

                                                <form
                                                    action="{{ route('employees.remove', $employee->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin mengeluarkan {{ addslashes($employee->name) }} dari toko? Akun dan riwayatnya tidak akan dihapus.');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger"
                                                    >
                                                        <i class="bi bi-person-dash"></i>
                                                        Keluarkan
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach

                                <!-- HASIL PENCARIAN KOSONG -->
                                <tr id="employeeNoResults" style="display:none;">
                                    <td colspan="5">
                                        <div class="no-results" style="display:block;">
                                            <i class="bi bi-search"></i>
                                            Karyawan yang dicari tidak ditemukan.
                                        </div>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                @else

                    <!-- KONDISI BELUM ADA KARYAWAN -->
                    <div class="empty-state">

                        <div class="empty-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h3>Belum Ada Karyawan</h3>

                        <p>
                            Saat ini belum ada karyawan yang terhubung dengan toko Anda.
                        </p>

                        <p>
                            Karyawan dapat bergabung menggunakan kode undangan
                            yang tersedia pada halaman Pengaturan.
                        </p>

                    </div>

                @endif

                <div class="table-footer">
                    Total {{ number_format($totalEmployees, 0, ',', '.') }}
                    karyawan terdaftar.
                </div>

            </div>

        </section>

    </main>

    <!-- JAVASCRIPT PENCARIAN -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchEmployee');
            const headerSearch = document.getElementById('headerSearch');
            const headerSearchForm = document.getElementById('headerSearchForm');

            const table = document.getElementById('employeesTable');
            const visibleCount = document.getElementById('visibleCount');
            const noResults = document.getElementById('employeeNoResults');

            if (!searchInput || !headerSearch || !headerSearchForm || !table) {
                return;
            }

            function filterEmployees() {

                const keyword = searchInput.value
                    .toLocaleLowerCase('id')
                    .trim();

                const rows = table.querySelectorAll('.employee-row');

                let visible = 0;

                rows.forEach(function (row) {

                    const employeeData = row.dataset.search || '';

                    const matches = employeeData.includes(keyword);

                    row.style.display = matches ? '' : 'none';

                    if (matches) {
                        visible++;
                    }

                });

                if (visibleCount) {
                    visibleCount.textContent = visible;
                }

                if (noResults) {
                    noResults.style.display =
                        visible === 0 ? 'table-row' : 'none';
                }

            }

            // Pencarian pada daftar karyawan
            searchInput.addEventListener('input', function () {

                headerSearch.value = searchInput.value;

                filterEmployees();

            });

            // Pencarian melalui header
            headerSearchForm.addEventListener('submit', function (event) {

                event.preventDefault();

                searchInput.value = headerSearch.value;

                filterEmployees();

                const toolbar = document.querySelector('.toolbar');

                if (toolbar) {
                    toolbar.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

            });

        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (!toggle || !sidebar || !overlay) return;

            function openSidebar() {
                document.body.classList.add('sidebar-open');
                toggle.setAttribute('aria-expanded', 'true');
                toggle.setAttribute('aria-label', 'Tutup menu navigasi');
                toggle.innerHTML = '<i class="bi bi-x-lg"></i>';
            }

            function closeSidebar() {
                document.body.classList.remove('sidebar-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Buka menu navigasi');
                toggle.innerHTML = '<i class="bi bi-list"></i>';
            }

            toggle.addEventListener('click', function () {
                document.body.classList.contains('sidebar-open')
                    ? closeSidebar()
                    : openSidebar();
            });

            overlay.addEventListener('click', closeSidebar);

            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeSidebar);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeSidebar();
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 750) closeSidebar();
            });
        });
    </script>

</body>
</html>
