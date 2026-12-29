<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Transaksi - Analisis Transaksi</title>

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

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 24px;
            color: #64748b;
            font-size: 13px;
        }

        .breadcrumb a {
            color: #6366f1;
            text-decoration: none;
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
            margin-bottom: 7px;
            font-size: 22px;
        }

        .page-heading p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary {
            background: #5146e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-edit {
            background: #eef2ff;
            color: #4f46e5;
        }

        .btn-edit:hover {
            background: #e0e7ff;
        }

        .btn-delete {
            background: #fff0f0;
            color: #d92d45;
        }

        .btn-delete:hover {
            background: #ffe0e0;
        }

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
            box-shadow: 0 5px 22px rgba(35,40,90,.035);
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
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #ede9fe;
            color: #7c3aed;
            font-size: 21px;
        }

        .stat-value {
            color: #1e293b;
            font-size: 25px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .table-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35,40,90,.035);
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 25px 35px;
            border-bottom: 1px solid #e7e9f2;
        }

        .table-heading h3 {
            margin-bottom: 8px;
            font-size: 21px;
        }

        .table-heading p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .saved-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border: 1px solid #e4e0ff;
            border-radius: 12px;
            background: #f5f3ff;
            color: #5b45ed;
            font-size: 14px;
            white-space: nowrap;
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(260px, 1fr) minmax(220px, 1.2fr) auto;
            align-items: center;
            gap: 12px;
            padding: 24px 35px;
            border-bottom: 1px solid #e7e9f2;
        }

        .date-range-field {
            position: relative;
            min-width: 0;
        }

        .period-trigger {
            width: 100%;
            min-height: 54px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            border: 1px solid #dfe4ef;
            border-radius: 15px;
            background: #fbfcff;
            color: #1e293b;
            text-align: left;
            font: inherit;
            cursor: pointer;
            transition: .2s ease;
        }

        .period-trigger:hover,
        .period-trigger[aria-expanded="true"] {
            border-color: #8170ed;
            box-shadow: 0 0 0 3px #8170ed20;
        }

        .period-trigger > i:first-child {
            color: #7161e8;
            font-size: 20px;
        }

        .period-trigger-copy { min-width: 0; flex: 1; }
        .period-trigger-label { display: block; color: #64748b; font-size: 11px; margin-bottom: 3px; }
        .period-trigger-value { display: block; color: #1e293b; font-size: 13px; font-weight: 700; }
        .period-trigger > .bi-chevron-down { color: #64748b; font-size: 13px; }

        .period-popover {
            position: absolute;
            z-index: 30;
            top: calc(100% + 10px);
            left: 0;
            width: min(440px, calc(100vw - 40px));
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 16px 40px rgba(15, 23, 42, .18);
        }

        .period-popover[hidden] { display: none; }
        .period-popover-title { margin: 0 0 14px; color: #1e293b; font-size: 14px; font-weight: 700; }
        .period-date-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .period-date-field label { display: block; margin-bottom: 7px; color: #475569; font-size: 12px; font-weight: 600; }
        .period-date-field input { width: 100%; min-width: 0; height: 43px; padding: 0 10px; border: 1px solid #dbe2ee; border-radius: 10px; background: #f8fafc; color: #1e293b; font: inherit; font-size: 13px; }
        .period-date-field input:focus { outline: none; border-color: #8170ed; box-shadow: 0 0 0 3px #8170ed20; }
        .period-popover-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 15px; }
        .period-popover-actions button { min-height: 38px; padding: 0 14px; border-radius: 9px; font: inherit; font-size: 12px; font-weight: 700; cursor: pointer; }
        .period-cancel { border: 1px solid #dbe2ee; background: #fff; color: #475569; }
        .period-apply { border: 1px solid #6554df; background: #6554df; color: #fff; }

        .flatpickr-calendar {
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .18);
            font-family: Arial, sans-serif;
        }

        .filter-reset {
            min-height: 54px;
            padding: 0 18px;
            border: 1px solid #dfe4ef;
            border-radius: 15px;
            background: #f8fafc;
            color: #475569;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s ease;
        }

        .filter-reset:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #4338ca;
        }

        .filter-field {
            position: relative;
            min-width: 0;
        }

        .filter-field i {
            position: absolute;
            top: 50%;
            left: 17px;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
            pointer-events: none;
        }

        .filter-field input {
            width: 100%;
            height: 54px;
            padding: 12px 15px 12px 45px;
            border: 1px solid #dfe4ef;
            border-radius: 15px;
            outline: none;
            background: #fbfcff;
            color: #1e293b;
            font-family: inherit;
            font-size: 14px;
        }

        .filter-field input:focus {
            border-color: #8170ed;
            box-shadow: 0 0 0 3px #8170ed20;
        }

        .filter-field input::placeholder {
            color: #94a3b8;
        }

        .table-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 35px;
            color: #64748b;
            font-size: 14px;
        }

        .table-meta strong {
            color: #1e293b;
        }

        .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        table {
            width: 100%;
            min-width: 0;
            table-layout: fixed;
            border-collapse: collapse;
        }

        /* Pembagian lebar kolom agar seluruh tabel muat di area konten */
        #transactionsTable th:nth-child(1),
        #transactionsTable td:nth-child(1) { width: 5%; }

        #transactionsTable th:nth-child(2),
        #transactionsTable td:nth-child(2) { width: 16%; }

        #transactionsTable th:nth-child(3),
        #transactionsTable td:nth-child(3) { width: 29%; }

        #transactionsTable th:nth-child(4),
        #transactionsTable td:nth-child(4) { width: 13%; }

        #transactionsTable th:nth-child(5),
        #transactionsTable td:nth-child(5) { width: 16%; }

        #transactionsTable th:nth-child(6),
        #transactionsTable td:nth-child(6) { width: 21%; }

        th {
            padding: 15px 10px;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            text-align: left;
            text-transform: uppercase;
            white-space: normal;
            overflow-wrap: break-word;
        }

        td {
            padding: 16px 10px;
            border-top: 1px solid #e7e9f2;
            font-size: 14px;
            vertical-align: middle;
        }

        .row-number,
        .date-cell {
            color: #64748b;
            white-space: nowrap;
        }

        .product-list {
            width: 100%;
            min-width: 0;
            max-width: 100%;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .product-line {
            display: block;
            padding: 3px 0;
        }

        .product-line + .product-line {
            border-top: 1px dashed #e7e9f2;
        }

        .product-quantity {
            color: #64748b;
            font-size: 12px;
        }

        .quantity-badge {
            display: inline-block;
            min-width: 44px;
            padding: 9px 12px;
            border-radius: 11px;
            background: #f1f5f9;
            color: #334155;
            font-weight: bold;
            text-align: center;
        }

        .total-amount {
            color: #5146e5;
            font-weight: bold;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            max-width: 100%;
        }

        .actions .btn {
            padding: 8px 9px;
            gap: 5px;
            font-size: 12px;
        }

        .actions form {
            margin: 0;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 17px 35px;
            border-top: 1px solid #e7e9f2;
            color: #64748b;
            font-size: 13px;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: #ede9fe;
            color: #6d28d9;
            font-size: 29px;
        }

        .empty-state h3 {
            margin-bottom: 9px;
            font-size: 17px;
        }

        .empty-state p {
            margin-bottom: 20px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-success {
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            background: #f0fdf4;
            color: #166534;
            font-size: 13px;
        }

        .no-results {
            display: none;
            padding: 30px 20px;
            color: #64748b;
            text-align: center;
            font-size: 14px;
        }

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

            .stats {
                grid-template-columns: 1fr;
            }

            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content,
            .header {
                padding: 24px;
            }

            .table-heading,
            .filters,
            .table-meta,
            .table-footer {
                padding-left: 24px;
                padding-right: 24px;
            }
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

            .filters {
                grid-template-columns: 1fr;
                padding: 20px 16px;
            }

            .user-profile {
                width: 100%;
            }

            .table-heading {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px 18px;
            }

            .filters {
                grid-template-columns: 1fr;
                padding: 18px;
            }
            .period-popover { width: min(440px, calc(100vw - 52px)); }

            .table-meta,
            .table-footer {
                padding: 16px 18px;
            }

            .table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            #transactionsTable {
                min-width: 720px;
                table-layout: fixed;
            }

            .period-popover {
                max-width: calc(100vw - 52px);
            }
        }
    
        /* ===== DARK MODE: tema mengikuti pilihan di halaman Pengaturan ===== */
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
        body.dark-mode .table-meta,
        body.dark-mode .empty-state p,
        body.dark-mode .date-cell,
        body.dark-mode .product-quantity {
            color: #94a3b8;
        }

        /* Deskripsi heading tetap putih agar kontras pada Dark Mode */
        body.dark-mode .header-description {
            color: #ffffff;
        }

        body.dark-mode .page-heading h2,
        body.dark-mode .stat-value,
        body.dark-mode .table-heading h3,
        body.dark-mode .empty-state h3,
        body.dark-mode .product-line {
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

        body.dark-mode .filters,
        body.dark-mode .filter-field,
        body.dark-mode .date-range-field {
            color: #e2e8f0;
        }

        body.dark-mode .period-trigger,
        body.dark-mode .period-popover {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #475569;
        }
        body.dark-mode .period-trigger-value,
        body.dark-mode .period-popover-title { color: #f8fafc; }
        body.dark-mode .period-trigger-label,
        body.dark-mode .period-date-field label { color: #cbd5e1; }
        body.dark-mode .period-date-field input {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
            color-scheme: dark;
        }
        body.dark-mode .period-cancel {
            background: #334155;
            color: #e2e8f0;
            border-color: #475569;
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

        body.dark-mode .stat-icon,
        body.dark-mode .empty-icon {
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

        body.dark-mode .total-amount {
            color: #a5b4fc;
        }

    
        @media (max-width: 1200px) {
            .table-meta { padding: 16px 20px; }
            #transactionsTable th,
            #transactionsTable td { padding-left: 8px; padding-right: 8px; }
            #transactionsTable th { font-size: 11px; }
            #transactionsTable td { font-size: 12px; }
            .actions .btn { padding: 7px 8px; font-size: 11px; }
        }

        @media (max-width: 900px) {
            /* Tabel transaksi harus bisa digeser horizontal pada tablet dan HP. */
            .table-wrapper {
                width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
                touch-action: pan-x;
            }
            #transactionsTable th:nth-child(2),
            #transactionsTable td:nth-child(2) { width: 17%; }
            #transactionsTable th:nth-child(3),
            #transactionsTable td:nth-child(3) { width: 27%; }
            #transactionsTable th:nth-child(4),
            #transactionsTable td:nth-child(4) { width: 12%; }
            #transactionsTable th:nth-child(5),
            #transactionsTable td:nth-child(5) { width: 17%; }
            #transactionsTable th:nth-child(6),
            #transactionsTable td:nth-child(6) { width: 22%; }
            .actions { flex-direction: column; align-items: stretch; }
            .actions .btn { width: 100%; }
        }



        /* ===== PENYERAGAMAN TIPOGRAFI DAN KONTRAS DARK MODE ===== */
        /* Satu keluarga font untuk seluruh elemen tanpa mengubah ukuran atau tata letak. */
        body,
        body button,
        body input,
        body select,
        body textarea,
        body .btn,
        body .period-popover-actions button {
            font-family: Arial, sans-serif;
        }

        /* Teks utama dan judul */
        body.dark-mode,
        body.dark-mode .content,
        body.dark-mode .page-heading h2,
        body.dark-mode .table-heading h3,
        body.dark-mode .stat-value,
        body.dark-mode .empty-state h3,
        body.dark-mode .product-line,
        body.dark-mode td,
        body.dark-mode .table-meta strong {
            color: #f8fafc !important;
        }

        /* Tanggal dan jam transaksi: tetap memiliki hierarki, tetapi keduanya jelas dibaca. */
        .transaction-date {
            color: inherit;
            font-weight: 600;
        }
        .transaction-time {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 3px;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
        }
        body.dark-mode .transaction-date {
            color: #f8fafc !important;
        }
        body.dark-mode .transaction-time,
        body.dark-mode .transaction-time i {
            color: #cbd5e1 !important;
            opacity: 1;
        }

        /* Deskripsi, label, tanggal, dan informasi sekunder */
        body.dark-mode .breadcrumb,
        body.dark-mode .page-heading p,
        body.dark-mode .stat-label,
        body.dark-mode .table-heading p,
        body.dark-mode .table-meta,
        body.dark-mode .table-footer,
        body.dark-mode .empty-state p,
        body.dark-mode .date-cell,
        body.dark-mode .row-number,
        body.dark-mode .product-quantity,
        body.dark-mode .no-results {
            color: #cbd5e1 !important;
        }

        /* Tabel: header, isi, garis, dan hover */
        body.dark-mode th {
            background: #29384f !important;
            color: #f1f5f9 !important;
            border-color: #475569 !important;
        }
        body.dark-mode td {
            background: #1e293b !important;
            border-color: #475569 !important;
        }
        body.dark-mode tbody tr:hover td {
            background: #2b3b52 !important;
        }

        /* Filter periode dan pencarian */
        body.dark-mode .period-trigger,
        body.dark-mode .period-popover,
        body.dark-mode .filter-field input,
        body.dark-mode .period-date-field input {
            background: #111e31 !important;
            color: #f8fafc !important;
            border-color: #64748b !important;
        }
        body.dark-mode .period-trigger-label,
        body.dark-mode .period-date-field label,
        body.dark-mode .period-trigger > .bi-chevron-down {
            color: #e2e8f0 !important;
        }
        body.dark-mode .period-trigger-value,
        body.dark-mode .period-popover-title {
            color: #ffffff !important;
        }
        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder {
            color: #cbd5e1 !important;
            opacity: 1;
        }
        body.dark-mode .period-cancel,
        body.dark-mode .filter-reset {
            background: #334155 !important;
            color: #f1f5f9 !important;
            border-color: #64748b !important;
        }

        /* Informasi nominal dan badge */
        body.dark-mode .total-amount {
            color: #c7d2fe !important;
        }
        body.dark-mode .quantity-badge,
        body.dark-mode .saved-label {
            background: #37336b !important;
            color: #e0d7ff !important;
            border-color: #7770bd !important;
        }
        body.dark-mode .btn-edit {
            background: #37336b !important;
            color: #e0d7ff !important;
        }
        body.dark-mode .btn-delete {
            background: #592b3a !important;
            color: #fecdd3 !important;
        }

        /* Badge role pada heading tetap putih seperti tampilan yang disepakati. */
        body.dark-mode .user-role {
            background: #ffffff !important;
            color: #4338ca !important;
            border-color: #ddd6fe !important;
        }
        body.dark-mode .user-role::before {
            background: #4f46e5 !important;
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

<style id="transactions-mobile-horizontal-scroll-fix">
@media (max-width: 900px) {
  .table-wrapper {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    -webkit-overflow-scrolling: touch !important;
    overscroll-behavior-x: contain;
    touch-action: auto !important;
  }
  #transactionsTable {
    width: 900px !important;
    min-width: 900px !important;
    max-width: none !important;
    table-layout: fixed !important;
  }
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

            <div class="page-heading">
                <div>
                    <h2>Daftar Transaksi</h2>
                    <p>
                        Setiap pembelian ditampilkan sebagai satu transaksi.
                        @unless (Auth::user()->isAdmin())
                            Anda dapat melihat dan menambahkan transaksi, tetapi tidak dapat mengedit atau menghapusnya.
                        @endunless
                    </p>
                </div>

                <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        Tambah Transaksi
                    </a>
            </div>

            @php
                /*
                 * Satu pembelian dikelompokkan berdasarkan order_group_id.
                 * Jika tidak tersedia, setiap baris transaksi menjadi kelompok tersendiri.
                 */
                $groups = $transactions->groupBy(function ($transaction) {
                    if ($transaction->order_group_id) {
                        return 'order:' . $transaction->order_group_id;
                    }

                    return 'row:' . $transaction->id;
                });

                $totalSales = $transactions->sum('total');
                $totalProductsSold = $transactions->sum('quantity');
            @endphp

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Jumlah Transaksi</span>
                        <div class="stat-icon">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        {{ $groups->count() }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Penjualan</span>
                        <div class="stat-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        Rp {{ number_format($totalSales, 0, ',', '.') }}
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Jumlah Barang Terjual</span>
                        <div class="stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        {{ number_format($totalProductsSold, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="table-card">
                <div class="table-heading">
                    <div>
                        <h3>
                            <i class="bi bi-clock-history" style="color:#6366f1;margin-right:7px"></i>
                            Riwayat Transaksi
                        </h3>
                        <p>Setiap pembelian dapat memuat satu atau beberapa produk.</p>
                    </div>

                    <div class="saved-label">
                        <i class="bi bi-database-check"></i>
                        Data tersimpan
                    </div>
                </div>

                <div class="filters">
                    <div class="date-range-field">
                        <button type="button" class="period-trigger" id="periodTrigger" aria-expanded="false" aria-controls="periodPopover">
                            <i class="bi bi-calendar-range"></i>
                            <span class="period-trigger-copy">
                                <span class="period-trigger-label">Periode transaksi</span>
                                <span class="period-trigger-value" id="periodSummary">Pilih tanggal mulai dan tanggal akhir</span>
                            </span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="period-popover" id="periodPopover" hidden>
                            <h4 class="period-popover-title">Pilih periode transaksi</h4>
                            <div class="period-date-grid">
                                <div class="period-date-field">
                                    <label for="dateStart">Tanggal Mulai</label>
                                    <input type="date" id="dateStart">
                                </div>
                                <div class="period-date-field">
                                    <label for="dateEnd">Tanggal Akhir</label>
                                    <input type="date" id="dateEnd">
                                </div>
                            </div>
                            <div class="period-popover-actions">
                                <button type="button" class="period-cancel" id="periodCancel">Batal</button>
                                <button type="button" class="period-apply" id="periodApply">Terapkan</button>
                            </div>
                        </div>
                    </div>

                    <div class="filter-field">
                        <i class="bi bi-search"></i>
                        <input
                            type="search"
                            id="transactionSearch"
                            placeholder="Cari nama produk..."
                            aria-label="Cari transaksi"
                        >
                    </div>

                    <button type="button" class="filter-reset" id="resetTransactionFilters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>
                </div>

                @if ($groups->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <h3>Belum Ada Transaksi</h3>
                        <p>Tambahkan transaksi pertama untuk mulai mencatat penjualan.</p>

                        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i>
                            Tambah Transaksi
                        </a>
                    </div>
                @else
                    <div class="table-meta">
                        <span>
                            Menampilkan
                            <strong id="visibleCount">{{ $groups->count() }}</strong>
                            dari {{ $groups->count() }} transaksi
                        </span>
                        <span>
                            <i class="bi bi-arrow-down-up"></i>
                            Diurutkan dari transaksi terbaru
                        </span>
                    </div>

                    <div class="table-wrapper">
                        <table id="transactionsTable">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal dan Waktu</th>
                                    <th>Produk yang Dibeli</th>
                                    <th>Jumlah Barang</th>
                                    <th>Total Transaksi</th>
                                    @if (Auth::user()->isAdmin())
                                        <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($groups as $groupKey => $items)
                                    @php
                                        $first = $items->first();

                                        $date = \Carbon\Carbon::parse(
                                            $first->transaction_date
                                        );

                                        $groupTotal = $items->sum('total');
                                        $groupQuantity = $items->sum('quantity');

                                        $searchProducts = $items->map(function ($item) {
                                            return $item->product->name
                                                ?? 'Produk tidak tersedia';
                                        })->implode(' ');

                                        $searchText = strtolower($searchProducts);
                                    @endphp

                                    <tr
                                        data-date="{{ $date->format('Y-m-d') }}"
                                        data-search="{{ $searchText }}"
                                    >
                                        <td class="row-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="date-cell">
                                            <span class="transaction-date">{{ $date->format('d/m/Y') }}</span>
                                            <br>
                                            <small class="transaction-time">
                                                <i class="bi bi-clock" aria-hidden="true"></i>
                                                {{ $date->format('H:i') }}
                                            </small>
                                        </td>

                                        <td>
                                            <div class="product-list">
                                                @foreach ($items as $item)
                                                    <span class="product-line">
                                                        {{ $item->product->name ?? 'Produk tidak tersedia' }}
                                                        <span class="product-quantity">
                                                            ({{ number_format($item->quantity, 0, ',', '.') }} unit)
                                                        </span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>

                                        <td>
                                            <span class="quantity-badge">
                                                {{ number_format($groupQuantity, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td class="total-amount">
                                            Rp {{ number_format($groupTotal, 0, ',', '.') }}
                                        </td>

                                        @if (Auth::user()->isAdmin())
                                            <td>
                                                <div class="actions">
                                                    <a
                                                        href="{{ route('transactions.edit', $first) }}"
                                                        class="btn btn-edit"
                                                        title="Edit detail produk pertama"
                                                    >
                                                        <i class="bi bi-pencil-square"></i>
                                                        Edit
                                                    </a>

                                                    <form
                                                        action="{{ route('transactions.destroy', $first) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus pembelian ini beserta semua produknya?');"
                                                    >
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div id="noResults" class="no-results">
                        <i class="bi bi-search"></i>
                        Tidak ada transaksi yang sesuai dengan pencarian.
                    </div>

                    <div class="table-footer">
                        <span>Detail produk tetap tersimpan untuk analisis pola pembelian.</span>
                        <span id="filterStatus">Menampilkan semua transaksi.</span>
                    </div>
                @endif
            </div>
        </section>
    </main>

    <script>
        const periodTrigger = document.getElementById('periodTrigger');
        const periodPopover = document.getElementById('periodPopover');
        const periodSummary = document.getElementById('periodSummary');
        const dateStartInput = document.getElementById('dateStart');
        const dateEndInput = document.getElementById('dateEnd');
        const periodApply = document.getElementById('periodApply');
        const periodCancel = document.getElementById('periodCancel');
        const searchInput = document.getElementById('transactionSearch');
        const resetFiltersButton = document.getElementById('resetTransactionFilters');
        const table = document.getElementById('transactionsTable');
        const visibleCount = document.getElementById('visibleCount');
        const noResults = document.getElementById('noResults');
        const filterStatus = document.getElementById('filterStatus');

        let appliedStartDate = '';
        let appliedEndDate = '';

        function formatDate(value) {
            if (!value) return '';
            const [year, month, day] = value.split('-');
            return `${day}-${month}-${year}`;
        }

        function updatePeriodSummary() {
            if (!appliedStartDate && !appliedEndDate) {
                periodSummary.textContent = 'Pilih tanggal mulai dan tanggal akhir';
            } else if (appliedStartDate && appliedEndDate && appliedStartDate === appliedEndDate) {
                periodSummary.textContent = formatDate(appliedStartDate);
            } else {
                periodSummary.textContent = `${formatDate(appliedStartDate)} – ${formatDate(appliedEndDate)}`;
            }
        }

        function setPopover(open) {
            periodPopover.hidden = !open;
            periodTrigger.setAttribute('aria-expanded', String(open));
        }

        function filterTransactions() {
            if (!table) return;
            const searchValue = searchInput ? searchInput.value.trim().toLocaleLowerCase('id-ID') : '';
            const rows = Array.from(table.querySelectorAll('tbody tr'));
            let visible = 0;

            rows.forEach(row => {
                const rowDate = row.dataset.date || '';
                const rowSearch = (row.dataset.search || '').toLocaleLowerCase('id-ID');
                const matchesStart = !appliedStartDate || rowDate >= appliedStartDate;
                const matchesEnd = !appliedEndDate || rowDate <= appliedEndDate;
                const matchesSearch = !searchValue || rowSearch.includes(searchValue);
                const show = matchesStart && matchesEnd && matchesSearch;
                row.hidden = !show;
                if (show) {
                    visible++;
                    const numberCell = row.querySelector('.row-number');
                    if (numberCell) numberCell.textContent = visible;
                }
            });

            if (visibleCount) visibleCount.textContent = visible;
            if (noResults) noResults.style.display = visible === 0 ? 'block' : 'none';

            const periodText = appliedStartDate || appliedEndDate
                ? `Periode: ${formatDate(appliedStartDate)}${appliedEndDate ? ' s.d. ' + formatDate(appliedEndDate) : ''}`
                : '';
            const descriptions = [periodText, searchValue ? `Produk: "${searchValue}"` : ''].filter(Boolean);
            if (filterStatus) filterStatus.textContent = descriptions.length
                ? descriptions.join(' • ')
                : 'Menampilkan semua transaksi.';
        }

        periodTrigger?.addEventListener('click', () => {
            const willOpen = periodPopover.hidden;
            if (willOpen) {
                dateStartInput.value = appliedStartDate;
                dateEndInput.value = appliedEndDate;
            }
            setPopover(willOpen);
        });

        dateStartInput?.addEventListener('change', () => {
            dateEndInput.min = dateStartInput.value || '';
            if (dateEndInput.value && dateStartInput.value && dateEndInput.value < dateStartInput.value) {
                dateEndInput.value = dateStartInput.value;
            }
        });

        periodApply?.addEventListener('click', () => {
            const start = dateStartInput.value;
            const end = dateEndInput.value;
            if (start && end && end < start) {
                dateEndInput.setCustomValidity('Tanggal akhir tidak boleh sebelum tanggal mulai.');
                dateEndInput.reportValidity();
                dateEndInput.setCustomValidity('');
                return;
            }
            appliedStartDate = start;
            appliedEndDate = end;
            updatePeriodSummary();
            setPopover(false);
            filterTransactions();
        });

        periodCancel?.addEventListener('click', () => {
            dateStartInput.value = appliedStartDate;
            dateEndInput.value = appliedEndDate;
            setPopover(false);
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('.date-range-field')) setPopover(false);
        });

        searchInput?.addEventListener('input', filterTransactions);

        resetFiltersButton?.addEventListener('click', () => {
            appliedStartDate = '';
            appliedEndDate = '';
            dateStartInput.value = '';
            dateEndInput.value = '';
            dateEndInput.min = '';
            if (searchInput) searchInput.value = '';
            updatePeriodSummary();
            setPopover(false);
            filterTransactions();
        });

        updatePeriodSummary();
        filterTransactions();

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