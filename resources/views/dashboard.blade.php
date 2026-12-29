<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Analisis Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* AREA UTAMA */
        .main {
            min-height: 100vh;
            margin-left: 220px;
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
            flex: 0 0 42px;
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

        .content {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 30px 35px;
        }

        .section-title {
            margin-bottom: 20px;
            font-size: 21px;
        }

        /* KARTU RINGKASAN */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card,
        .panel {
            min-width: 0;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35,40,90,.035);
        }

        .card {
            padding: 23px;
            transition: transform .2s, box-shadow .2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(35,40,90,.08);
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

        .icon-purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .icon-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .icon-green {
            background: #d1fae5;
            color: #059669;
        }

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

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
            padding: 10px 15px;
            border-radius: 9px;
            background: #5146e5;
            color: white;
            text-decoration: none;
            font-size: 13px;
            transition: background .2s, transform .2s;
        }

        .button:hover {
            transform: translateY(-1px);
            background: #4338ca;
        }

        /* LAYOUT DASHBOARD YANG DIPERBAIKI */
        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            grid-template-areas:
                "insight chart"
                "insight products";
            align-items: start;
            gap: 22px;
        }

        /* Pembungkus tetap ada, isi panel menjadi item grid langsung */
        .dashboard-column {
            display: contents;
        }

        .panel {
            width: 100%;
            min-width: 0;
            padding: 24px;
            overflow-wrap: anywhere;
        }

        .insight-panel {
            grid-area: insight;
            align-self: stretch;
        }

        .chart-panel {
            grid-area: chart;
            align-self: start;
        }

        .products-panel {
            grid-area: products;
            align-self: start;
            margin-top: 0;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .panel-heading i {
            color: #6d5ce7;
            font-size: 21px;
        }

        .panel-heading h3 {
            font-size: 18px;
            line-height: 1.4;
        }

        .panel-description {
            margin-bottom: 16px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* INSIGHT DAN ANALISIS BISNIS */
        .insight-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #eef0f6;
        }

        .insight-icon {
            width: 40px;
            height: 40px;
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #efedff;
            color: #7654f6;
            font-size: 18px;
        }

        .insight-icon-gold {
            background: #fef3c7;
            color: #b7791f;
        }

        .insight-item h4 {
            margin-bottom: 6px;
            font-size: 13px;
        }

        .insight-item p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .trend-box {
            margin: 18px 0;
            padding: 18px;
            border: 1px solid #e7e5ff;
            border-radius: 13px;
            background: linear-gradient(135deg, #f8f7ff, #f2f7ff);
        }

        .trend-topline {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .trend-label {
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
        }

        .trend-value {
            margin: 13px 0 8px;
            color: #373078;
            font-size: 25px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .trend-caption {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .trend-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .trend-up {
            background: #d1fae5;
            color: #047857;
        }

        .trend-down {
            background: #fee2e2;
            color: #b91c1c;
        }

        .trend-steady {
            background: #e0e7ff;
            color: #4338ca;
        }

        .trend-comparison {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #e5e7eb;
        }

        .trend-comparison span {
            display: block;
            margin-bottom: 6px;
            color: #64748b;
            font-size: 11px;
        }

        .trend-comparison strong {
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .insight-subheading {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 20px 0 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .insight-subheading i {
            color: #7654f6;
        }

        .low-product-row {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 0;
            border-bottom: 1px solid #eef0f6;
        }

        .low-product-icon {
            width: 40px;
            height: 40px;
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fff7ed;
            color: #c2410c;
            font-size: 18px;
        }

        .low-product-info {
            flex: 1;
            min-width: 0;
        }

        .low-product-info strong {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .low-product-info span {
            color: #64748b;
            font-size: 12px;
        }

        .low-product-count {
            color: #b45309;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .recommendation-heading {
            margin-top: 20px;
        }

        .recommendation-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 0;
        }

        .recommendation-icon {
            width: 30px;
            height: 30px;
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            color: #047857;
            background: #d1fae5;
        }

        .recommendation-item p {
            color: #475569;
            font-size: 12px;
            line-height: 1.7;
        }

        .insight-disclaimer {
            margin-top: 12px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.6;
        }

        /* PRODUK TERLARIS */
        .products-panel .product-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .products-panel .product-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-width: 0;
            padding: 14px 0;
            border-bottom: 1px solid #eef0f4;
        }

        .products-panel .product-item:last-child {
            border-bottom: none;
        }

        .products-panel .product-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #e8efff;
            color: #4f46e5;
        }

        .products-panel .product-info {
            flex: 1;
            min-width: 0;
        }

        .products-panel .product-info h4 {
            margin: 0 0 5px;
            font-size: 13px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .products-panel .product-info p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
        }

        .products-panel .product-number {
            flex-shrink: 0;
            color: #5b4bd8;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* GRAFIK TRANSAKSI */
        .chart-stats {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 12px;
            margin: 20px 0;
        }

        .chart-stat-main,
        .chart-stat-small {
            min-width: 0;
            padding: 16px;
            border: 1px solid #e9e7ff;
            border-radius: 13px;
            background: linear-gradient(145deg, #faf9ff, #f3f6ff);
        }

        .chart-stat-main {
            grid-row: span 2;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .chart-stat-label {
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
        }

        .chart-stat-value {
            margin-top: 8px;
            color: #373078;
            font-size: 25px;
            font-weight: 750;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .chart-stat-small .chart-stat-value {
            font-size: 19px;
        }

        .chart-stat-caption {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 7px;
            color: #7c83a0;
            font-size: 11px;
            line-height: 1.5;
        }

        .chart-legend-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #64748b;
            font-size: 12px;
        }

        .chart-legend-dot {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #6957e8;
            box-shadow: 0 0 0 4px #ede9fe;
        }

        .chart-period-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            padding: 7px 10px;
            border: 1px solid #e8e5ff;
            border-radius: 8px;
            background: #f5f3ff;
            color: #5b4bd8;
            font-size: 11px;
            font-weight: 600;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 280px;
            padding: 12px 5px 4px;
            border: 1px solid #eeecff;
            border-radius: 14px;
            background: linear-gradient(145deg, #ffffff, #faf9ff);
        }

        .chart-footer {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 14px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.6;
        }

        .chart-footer i {
            flex-shrink: 0;
            margin-top: 1px;
            color: #8b7cf6;
        }

        .empty-state {
            padding: 24px 10px;
            color: #64748b;
            text-align: center;
            font-size: 13px;
            line-height: 1.8;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: #cbd5e1;
            font-size: 30px;
        }

        .compact-empty {
            padding: 14px 5px;
            text-align: left;
        }

        /* TABLET */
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

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                gap: 16px;
            }

            .panel {
                padding: 19px;
            }
        }

        /* HP */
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

            body.sidebar-open { overflow: hidden; }
            body.sidebar-open .sidebar { transform: translateX(0); }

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

            body.sidebar-open .sidebar-overlay { opacity: 1; visibility: visible; }
            .sidebar-toggle { display: inline-flex; }

            .main {
                margin-left: 0;
            }

            .content,
            .header {
                padding: 20px 16px;
            }

            .cards {
                grid-template-columns: minmax(0, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
                grid-template-areas:
                    "insight"
                    "chart"
                    "products";
                gap: 16px;
            }

            .header-right {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-profile {
                width: 100%;
            }

            .chart-stats {
                grid-template-columns: 1fr 1fr;
                gap: 9px;
            }

            .chart-stat-main {
                grid-column: 1 / -1;
                grid-row: auto;
            }

            .chart-stat-value {
                font-size: 23px;
            }

            .chart-stat-small .chart-stat-value {
                font-size: 18px;
            }

            .chart-container {
                height: 240px;
            }

            .panel {
                padding: 18px;
            }

            .products-panel .product-item {
                flex-wrap: nowrap;
            }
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


        /* =====================================
           DARK MODE - DASHBOARD
        ===================================== */
        body.dark-mode {
            background: #111827;
            color: #f9fafb;
        }

        .dark-mode .content {
            color: #f9fafb;
        }

        .dark-mode .section-title,
        .dark-mode .panel-heading h3,
        .dark-mode .insight-item h4,
        .dark-mode .insight-subheading,
        .dark-mode .low-product-info strong,
        .dark-mode .trend-comparison strong,
        .dark-mode .products-panel .product-info h4 {
            color: #f3f4f6;
        }

        .dark-mode .card,
        .dark-mode .panel {
            background: #1f2937;
            border-color: #374151;
            color: #f9fafb;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .15);
        }

        .dark-mode .card-title,
        .dark-mode .card-note,
        .dark-mode .panel-description,
        .dark-mode .insight-item p,
        .dark-mode .low-product-info span,
        .dark-mode .recommendation-item p,
        .dark-mode .products-panel .product-info p,
        .dark-mode .chart-stat-label,
        .dark-mode .chart-stat-caption,
        .dark-mode .chart-legend-custom,
        .dark-mode .chart-footer,
        .dark-mode .empty-state,
        .dark-mode .trend-label,
        .dark-mode .trend-caption,
        .dark-mode .trend-comparison span {
            color: #9ca3af;
        }

        .dark-mode .card-value,
        .dark-mode .trend-value,
        .dark-mode .trend-comparison strong,
        .dark-mode .chart-stat-value {
            color: #f9fafb;
        }

        .dark-mode .insight-item,
        .dark-mode .low-product-row,
        .dark-mode .products-panel .product-item {
            border-color: #374151;
        }

        .dark-mode .trend-box,
        .dark-mode .chart-stat-main,
        .dark-mode .chart-stat-small,
        .dark-mode .chart-container {
            background: #172033;
            border-color: #374151;
        }

        .dark-mode .trend-comparison {
            border-color: #374151;
        }

        /* PENINGKATAN KONTRAS TEKS DARK MODE - WARNA SAJA */
        .dark-mode .section-title,
        .dark-mode .panel-heading h3,
        .dark-mode .insight-item h4,
        .dark-mode .insight-subheading,
        .dark-mode .low-product-info strong,
        .dark-mode .trend-comparison strong,
        .dark-mode .products-panel .product-info h4,
        .dark-mode .card-value,
        .dark-mode .trend-value,
        .dark-mode .chart-stat-value {
            color: #ffffff;
        }

        .dark-mode .card-title,
        .dark-mode .card-note,
        .dark-mode .panel-description,
        .dark-mode .insight-item p,
        .dark-mode .low-product-info span,
        .dark-mode .recommendation-item p,
        .dark-mode .products-panel .product-info p,
        .dark-mode .chart-stat-label,
        .dark-mode .chart-stat-caption,
        .dark-mode .chart-legend-custom,
        .dark-mode .chart-footer,
        .dark-mode .empty-state,
        .dark-mode .trend-label,
        .dark-mode .trend-caption,
        .dark-mode .trend-comparison span,
        .dark-mode .insight-disclaimer {
            color: #d1d5db;
        }

        .dark-mode .low-product-count {
            color: #fcd34d;
        }

        .dark-mode .products-panel .product-number {
            color: #a5b4fc;
        }

        .dark-mode .menu-title {
            color: #cbd5e1;
        }

        .dark-mode .menu a {
            color: #e5e7eb;
        }

        .dark-mode .logout-button {
            color: #fecaca;
        }

        .dark-mode .chart-period-badge {
            background: #312e81;
            border-color: #4338ca;
            color: #c7d2fe;
        }

        .dark-mode .user-role {
            background: #ffffff;
            border-color: #ddd6fe;
            color: #4338ca;
        }

        .dark-mode .user-role::before {
            background: #4f46e5;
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

            <a href="{{ route('dashboard') }}" class="active">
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
    <a href="{{ route('employees.index') }}">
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

    <button type="button" class="sidebar-overlay" id="sidebarOverlay" aria-label="Tutup menu navigasi" tabindex="-1"></button>

    <main class="main">
        <header class="header">
            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-controls="mobileSidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h1>Ringkasan Bisnis</h1>
                <p class="header-description">
                    Pantau data dan perkembangan usaha Anda melalui satu dashboard.
                </p>
            </div>

            <div class="header-right">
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
                        <div class="user-role">
    {{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}
</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">
            <h2 class="section-title">Ringkasan</h2>

            <div class="cards">
                <div class="card">
                    <div class="card-heading">
                        <div class="card-title">Total Transaksi</div>
                        <div class="card-icon icon-blue">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>

                    <div class="card-value">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </div>

                    <div class="card-note">
                        Jumlah transaksi yang tersimpan di database.
                    </div>

                    <a href="{{ route('transactions.index') }}" class="button">
                        <i class="bi bi-arrow-right"></i>
                        Lihat Transaksi
                    </a>
                </div>

                <div class="card">
                    <div class="card-heading">
                        <div class="card-title">Total Penjualan</div>
                        <div class="card-icon icon-green">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>

                    <div class="card-value">
                        Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                    </div>

                    <div class="card-note">
                        Akumulasi nilai seluruh transaksi yang tersimpan.
                    </div>

                    <a href="{{ route('transactions.index') }}" class="button">
                        <i class="bi bi-arrow-right"></i>
                        Lihat Transaksi
                    </a>
                </div>

                <div class="card">
                    <div class="card-heading">
                        <div class="card-title">Jumlah Produk</div>
                        <div class="card-icon icon-purple">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>

                    <div class="card-value">
                        {{ number_format($totalProduk, 0, ',', '.') }}
                    </div>

                    <div class="card-note">
                        Jumlah produk yang tersimpan di database.
                    </div>

                    <a href="{{ route('products.index') }}" class="button">
                        <i class="bi bi-arrow-right"></i>
                        Kelola Produk
                    </a>
                </div>
            </div>

            <!-- DUA KOLOM DASHBOARD -->
            <div class="dashboard-grid">

                <!-- KOLOM KIRI: INSIGHT -->
                <div class="dashboard-column">
                    <section class="panel insight-panel">
                        <div class="panel-heading">
                            <i class="bi bi-lightbulb"></i>
                            <h3>Insight dan Analisis Bisnis</h3>
                        </div>

                        <p class="panel-description">
                            Ringkasan berdasarkan data transaksi untuk membantu mengevaluasi penjualan.
                        </p>

                        <div class="trend-box">
                            <div class="trend-topline">
                                <span class="trend-label">
                                    <i class="bi bi-graph-up-arrow"></i>
                                    Tren Penjualan Minggu Ini
                                </span>

                                @if ($trenPenjualan === 'naik')
                                    <span class="trend-badge trend-up">
                                        <i class="bi bi-arrow-up-right"></i>
                                        Meningkat
                                    </span>
                                @elseif ($trenPenjualan === 'turun')
                                    <span class="trend-badge trend-down">
                                        <i class="bi bi-arrow-down-right"></i>
                                        Menurun
                                    </span>
                                @else
                                    <span class="trend-badge trend-steady">
                                        <i class="bi bi-dash-lg"></i>
                                        Stabil
                                    </span>
                                @endif
                            </div>

                            <div class="trend-value">
                                Rp {{ number_format($penjualanMingguIni, 0, ',', '.') }}
                            </div>

                            <p class="trend-caption">
                                @if ($perubahanPenjualanPersen !== null)
                                    @if ($perubahanPenjualanPersen > 0)
                                        Penjualan naik
                                        {{ number_format($perubahanPenjualanPersen, 1, ',', '.') }}%
                                        dibandingkan minggu sebelumnya.
                                    @elseif ($perubahanPenjualanPersen < 0)
                                        Penjualan turun
                                        {{ number_format(abs($perubahanPenjualanPersen), 1, ',', '.') }}%
                                        dibandingkan minggu sebelumnya.
                                    @else
                                        Nilai penjualan sama dengan minggu sebelumnya.
                                    @endif
                                @elseif ($penjualanMingguIni > 0)
                                    Belum ada penjualan minggu sebelumnya sebagai pembanding.
                                @else
                                    Belum ada data penjualan pada minggu ini.
                                @endif
                            </p>

                            <div class="trend-comparison">
                                <div>
                                    <span>Minggu ini</span>
                                    <strong>
                                        Rp {{ number_format($penjualanMingguIni, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div>
                                    <span>Minggu lalu</span>
                                    <strong>
                                        Rp {{ number_format($penjualanMingguLalu, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <div class="insight-item">
                            <div class="insight-icon insight-icon-gold">
                                <i class="bi bi-trophy-fill"></i>
                            </div>

                            <div>
                                <h4>Produk Terlaris</h4>

                                @if ($produkTeratas)
                                    <p>
                                        <strong>{{ $produkTeratas->name }}</strong>
                                        mencatat penjualan tertinggi sebanyak
                                        {{ number_format($produkTeratas->jumlah_terjual, 0, ',', '.') }}
                                        unit.
                                    </p>
                                @else
                                    <p>
                                        Belum ada transaksi penjualan untuk menentukan produk terlaris.
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="insight-subheading">
                            <i class="bi bi-exclamation-circle"></i>
                            Produk dengan Penjualan Terendah
                        </div>

                        @forelse ($produkKurangLaku as $produk)
                            <div class="low-product-row">
                                <div class="low-product-icon">
                                    <i class="bi bi-box-seam"></i>
                                </div>

                                <div class="low-product-info">
                                    <strong>{{ $produk->name }}</strong>
                                    <span>
                                        Stok tersedia:
                                        {{ number_format($produk->stock, 0, ',', '.') }}
                                    </span>
                                </div>

                                <span class="low-product-count">
                                    {{ number_format($produk->jumlah_terjual, 0, ',', '.') }}
                                    unit
                                </span>
                            </div>
                        @empty
                            <div class="empty-state compact-empty">
                                Belum ada data produk untuk dianalisis.
                            </div>
                        @endforelse

                        <div class="insight-subheading recommendation-heading">
                            <i class="bi bi-stars"></i>
                            Rekomendasi Bisnis
                        </div>

                        @forelse ($rekomendasiBisnis as $rekomendasi)
                            <div class="recommendation-item">
                                <div class="recommendation-icon">
                                    <i class="bi bi-check2-circle"></i>
                                </div>

                                <p>
                                    {{ is_array($rekomendasi)
                                        ? ($rekomendasi['pesan'] ?? $rekomendasi['message'] ?? 'Tinjau kembali data penjualan untuk menentukan langkah bisnis berikutnya.')
                                        : $rekomendasi }}
                                </p>
                            </div>
                        @empty
                            <div class="recommendation-item">
                                <div class="recommendation-icon">
                                    <i class="bi bi-info-circle"></i>
                                </div>

                                <p>
                                    Tambahkan transaksi secara berkala agar rekomendasi dapat dibuat berdasarkan data penjualan.
                                </p>
                            </div>
                        @endforelse

                        <p class="insight-disclaimer">
                            Insight ini merupakan analisis berbasis aturan dari data transaksi, bukan hasil model AI.
                        </p>

                        <a href="{{ route('explore.index') }}" class="button">
                            <i class="bi bi-search"></i>
                            Explore Pola
                        </a>
                    </section>
                </div>

                <!-- KOLOM KANAN: GRAFIK DAN PRODUK -->
                <div class="dashboard-column">

                    <section class="panel chart-panel">
                        <div class="panel-heading">
                            <i class="bi bi-graph-up-arrow"></i>
                            <h3>Aktivitas Transaksi</h3>
                        </div>

                        <p class="panel-description">
                            Pantau perkembangan jumlah transaksi selama empat minggu terakhir.
                        </p>

                        <div class="chart-stats">
                            <div class="chart-stat-main">
                                <div class="chart-stat-label">Total Transaksi</div>
                                <div class="chart-stat-value" id="chartTotal">0</div>
                                <div class="chart-stat-caption">
                                    <i class="bi bi-calendar3"></i>
                                    Dalam 4 minggu terakhir
                                </div>
                            </div>

                            <div class="chart-stat-small">
                                <div class="chart-stat-label">Rata-rata per minggu</div>
                                <div class="chart-stat-value" id="chartAverage">0</div>
                            </div>

                            <div class="chart-stat-small">
                                <div class="chart-stat-label">Minggu tertinggi</div>
                                <div class="chart-stat-value" id="chartPeak">—</div>
                                <div class="chart-stat-caption" id="chartPeakCount">
                                    Belum ada transaksi
                                </div>
                            </div>
                        </div>

                        <div class="chart-legend-custom">
                            <span class="chart-legend-dot"></span>
                            Jumlah transaksi

                            <span class="chart-period-badge">
                                <i class="bi bi-calendar-week"></i>
                                4 Minggu
                            </span>
                        </div>

                        <div class="chart-container">
                            <canvas id="transactionChart"></canvas>
                        </div>

                        <div class="chart-footer">
                            <i class="bi bi-info-circle"></i>
                            <span>
                                Arahkan kursor ke titik grafik untuk melihat jumlah transaksi setiap minggu.
                            </span>
                        </div>
                    </section>

                    <section class="panel products-panel">
                        <div class="panel-heading">
                            <i class="bi bi-trophy"></i>
                            <h3>Produk Terlaris</h3>
                        </div>

                        <div class="product-list">
                            @forelse ($produkTerlaris as $produk)
                                <div class="product-item">
                                    <div class="product-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <div class="product-info">
                                        <h4>{{ $produk->name }}</h4>
                                        <p>
                                            Stok tersedia:
                                            {{ number_format($produk->stock, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="product-number">
                                        {{ number_format($produk->jumlah_terjual, 0, ',', '.') }}
                                        unit
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <i class="bi bi-box"></i>
                                    Belum ada produk untuk ditampilkan.<br>
                                    Tambahkan produk dan transaksi terlebih dahulu.
                                </div>
                            @endforelse
                        </div>

                        <a href="{{ route('products.index') }}" class="button">
                            <i class="bi bi-arrow-right"></i>
                            Kelola Produk
                        </a>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <script>
        const labels = @json($grafikLabels);

        const dataTransaksi = @json($grafikData).map(
            nilai => Number(nilai || 0)
        );

        const formatAngka = nilai =>
            new Intl.NumberFormat('id-ID').format(nilai);

        const chartCanvas = document.getElementById('transactionChart');

        const totalTransaksi = dataTransaksi.reduce(
            (total, nilai) => total + nilai,
            0
        );

        const rataRata = dataTransaksi.length
            ? totalTransaksi / dataTransaksi.length
            : 0;

        const nilaiTertinggi = dataTransaksi.length
            ? Math.max(...dataTransaksi)
            : 0;

        const indeksTertinggi = dataTransaksi.indexOf(nilaiTertinggi);

        document.getElementById('chartTotal').textContent =
            formatAngka(totalTransaksi);

        document.getElementById('chartAverage').textContent =
            formatAngka(Math.round(rataRata));

        document.getElementById('chartPeak').textContent =
            indeksTertinggi >= 0 && labels.length
                ? labels[indeksTertinggi]
                : '—';

        document.getElementById('chartPeakCount').textContent =
            dataTransaksi.length
                ? formatAngka(nilaiTertinggi) + ' transaksi'
                : 'Belum ada data';

        const isDarkMode = document.body.classList.contains('dark-mode');
        const chartTextColor = isDarkMode ? '#e2e8f0' : '#64748b';
        const chartGridColor = isDarkMode
            ? 'rgba(148, 163, 184, 0.12)'
            : 'rgba(148, 163, 184, 0.15)';

        if (chartCanvas && typeof Chart !== 'undefined') {
            const ctx = chartCanvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 280);

            gradient.addColorStop(0, 'rgba(105, 87, 232, 0.30)');
            gradient.addColorStop(0.65, 'rgba(139, 124, 246, 0.10)');
            gradient.addColorStop(1, 'rgba(139, 124, 246, 0.01)');

            new Chart(ctx, {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: dataTransaksi,
                        borderColor: '#6957e8',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointHitRadius: 14,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#6957e8',
                        pointBorderWidth: 3,
                        pointHoverBackgroundColor: '#6957e8',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 3
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    animation: {
                        duration: 900,
                        easing: 'easeOutQuart'
                    },

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            enabled: true,
                            backgroundColor: '#1e1b4b',
                            titleColor: '#ffffff',
                            bodyColor: '#ede9fe',
                            padding: 13,
                            cornerRadius: 10,
                            displayColors: false,

                            callbacks: {
                                title: items =>
                                    items.length ? items[0].label : '',

                                label: context =>
                                    ' ' + formatAngka(context.parsed.y) + ' transaksi'
                            }
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            },

                            ticks: {
                                color: chartTextColor,
                                maxRotation: 0,

                                font: {
                                    size: 11
                                }
                            }
                        },

                        y: {
                            beginAtZero: true,

                            border: {
                                display: false
                            },

                            grid: {
                                color: chartGridColor,
                                drawTicks: false
                            },

                            ticks: {
                                precision: 0,
                                padding: 10,
                                color: chartTextColor,

                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        }

        // Navigasi sidebar khusus HP. Pada laptop sidebar tetap selalu terlihat.
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mobileSidebar = document.getElementById('mobileSidebar');

        const closeMobileSidebar = () => {
            document.body.classList.remove('sidebar-open');
            sidebarToggle?.setAttribute('aria-expanded', 'false');
            sidebarToggle?.setAttribute('aria-label', 'Buka menu navigasi');
        };

        sidebarToggle?.addEventListener('click', () => {
            const isOpen = document.body.classList.toggle('sidebar-open');
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            sidebarToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        });

        sidebarOverlay?.addEventListener('click', closeMobileSidebar);
        mobileSidebar?.querySelectorAll('.menu a').forEach(link => {
            link.addEventListener('click', closeMobileSidebar);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeMobileSidebar();
        });
    </script>
</body>
</html>