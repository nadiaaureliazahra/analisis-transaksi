<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan - Analisis Transaksi</title>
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

        /* PANEL - sama dengan dashboard */
        .panel {
            width: 100%;
            min-width: 0;
            margin-bottom: 22px;
            padding: 24px;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35,40,90,.035);
            overflow-wrap: anywhere;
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

        /* NOTIFIKASI */
        .alert {
            margin-bottom: 20px;
            padding: 14px 18px;
            border: 1px solid;
            border-radius: 13px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-success { background: #d1fae5; border-color: #a7f3d0; color: #047857; }
        .alert-danger { background: #fee2e2; border-color: #fecaca; color: #b91c1c; }
        .alert ul { padding-left: 18px; }

        /* KODE UNDANGAN */
        .invitation-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 18px;
            border: 1px solid #e7e5ff;
            border-radius: 13px;
            background: linear-gradient(135deg, #f8f7ff, #f2f7ff);
        }

        .invitation-box .button { margin-top: 0; border: 0; cursor: pointer; }

        .setting-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .invitation-code {
            color: #373078;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 4px;
        }

        .setting-help {
            margin-top: 8px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        /* PILIHAN TEMA */
        .theme-select {
            width: 100%;
            max-width: 360px;
            padding: 11px 12px;
            border: 1px solid #e7e9f2;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
        }

        .theme-select:focus-visible { outline: 2px solid #6d5ce7; outline-offset: 2px; }

        .theme-status {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 12px;
            color: #64748b;
            font-size: 12px;
        }

        .theme-status.success { color: #047857; }
        .theme-status.error { color: #b91c1c; }

        /* TENTANG APLIKASI */
        .about-intro {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
            padding: 20px;
            border: 1px solid #e8e7ff;
            border-radius: 14px;
            background: linear-gradient(135deg, #f8f7ff, #f3f7ff);
        }

        .about-app-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            font-size: 23px;
        }

        .about-app-name {
            margin-bottom: 5px;
            color: #273078;
            font-size: 17px;
            font-weight: 700;
        }

        .about-text {
            color: #64748b;
            font-size: 13px;
            line-height: 1.75;
        }

        .about-section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 25px 0 13px;
            color: #263047;
            font-size: 15px;
            font-weight: 700;
        }

        .about-section-title i {
            color: #6d5ce7;
            font-size: 17px;
        }

        .about-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 11px;
        }

        .about-info-item {
            min-width: 0;
            padding: 14px;
            border: 1px solid #e8eaf2;
            border-radius: 11px;
            background: #fff;
        }

        .about-info-item i {
            display: block;
            margin-bottom: 9px;
            color: #6d5ce7;
            font-size: 18px;
        }

        .about-info-item span {
            display: block;
            margin-bottom: 4px;
            color: #64748b;
            font-size: 11px;
        }

        .about-info-item strong {
            display: block;
            color: #263047;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .about-feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .about-feature-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 0;
            padding: 14px;
            border: 1px solid #e8eaf2;
            border-radius: 11px;
            background: #fff;
        }

        .about-feature-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #f0efff;
            color: #6555d9;
            font-size: 16px;
        }

        .about-feature-item strong {
            display: block;
            margin-bottom: 4px;
            color: #263047;
            font-size: 13px;
        }

        .about-feature-item p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        .about-goal {
            padding: 17px 18px;
            border-left: 4px solid #6d5ce7;
            border-radius: 10px;
            background: #f7f7ff;
        }

        .about-goal .about-text { color: #526078; }

        @media (max-width: 900px) {
            .about-info-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .about-feature-grid { grid-template-columns: 1fr; }
            .about-intro { padding: 16px; }
        }

        /* TABLET */
        @media (max-width: 1100px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }
            .header { align-items: flex-start; flex-direction: column; }
            .header-right { width: 100%; justify-content: space-between; }
            .content, .header { padding: 24px; }
            .panel { padding: 19px; }
        }

        /* HP */
        @media (max-width: 750px) {
            .sidebar { position: relative; width: 100%; height: auto; }
            .main { margin-left: 0; }
            .content, .header { padding: 20px 16px; }
            .header-right { align-items: flex-start; flex-direction: column; }
            .user-profile { width: 100%; }
            .panel { padding: 18px; }
        }

        @media (max-width: 480px) {
            .about-row { flex-direction: column; gap: 4px; }
            .about-row strong { max-width: 100%; text-align: left; }
            .invitation-box { align-items: flex-start; flex-direction: column; }
            .invitation-code { font-size: 21px; }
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
        .dark-mode .insight-subheading { color: #f3f4f6; }

        .dark-mode .panel {
            background: #1f2937;
            border-color: #374151;
            color: #f9fafb;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .15);
        }

        .dark-mode .panel-description,
        .dark-mode .setting-help,
        .dark-mode .theme-status,
        .dark-mode .about-text,
        .dark-mode .about-label { color: #9ca3af; }

        .dark-mode .theme-status.success { color: #34d399; }
        .dark-mode .theme-status.error { color: #f87171; }
        .dark-mode .about-row { border-color: #374151; }
        .dark-mode .about-intro,
        .dark-mode .about-goal {
            background: #172033;
            border-color: #374151;
        }
        .dark-mode .about-app-name,
        .dark-mode .about-section-title,
        .dark-mode .about-info-item strong,
        .dark-mode .about-feature-item strong { color: #f3f4f6; }
        .dark-mode .about-info-item,
        .dark-mode .about-feature-item {
            background: #1f2937;
            border-color: #374151;
        }
        .dark-mode .about-feature-icon { background: #312e55; color: #c4b5fd; }
        .dark-mode .about-feature-item p,
        .dark-mode .about-goal .about-text { color: #9ca3af; }

        .dark-mode .invitation-box,
        .dark-mode .theme-select {
            background: #172033;
            border-color: #374151;
        }

        .dark-mode .theme-select,
        .dark-mode .invitation-code { color: #f9fafb; }

        /* KONTRAS DARK MODE DAN KONSISTENSI TIPOGRAFI */
        body,
        body * {
            font-family: Arial, Helvetica, sans-serif;
        }

        .dark-mode .panel-heading h3,
        .dark-mode .section-title,
        .dark-mode .insight-subheading,
        .dark-mode .setting-label,
        .dark-mode .about-section-title,
        .dark-mode .about-app-name,
        .dark-mode .about-info-item strong,
        .dark-mode .about-feature-item strong {
            color: #f8fafc;
        }

        .dark-mode .panel-description,
        .dark-mode .setting-help,
        .dark-mode .theme-status,
        .dark-mode .about-text,
        .dark-mode .about-info-item span,
        .dark-mode .about-feature-item p {
            color: #cbd5e1;
        }

        .dark-mode .about-intro,
        .dark-mode .about-goal,
        .dark-mode .invitation-box {
            background: #172033;
            border-color: #475569;
        }

        .dark-mode .about-info-item,
        .dark-mode .about-feature-item {
            background: #202d40;
            border-color: #475569;
        }

        .dark-mode .about-feature-icon {
            background: #37336b;
            color: #ddd6fe;
        }

        .dark-mode .input-box,
        .dark-mode .theme-select {
            color: #f8fafc;
            background: #172033;
            border-color: #64748b;
        }

        .dark-mode .theme-select option {
            color: #f8fafc;
            background: #172033;
        }

        .dark-mode .theme-status.success { color: #6ee7b7; }
        .dark-mode .theme-status.error { color: #fca5a5; }


        /* RESPONSIVE MOBILE: sidebar tetap sama di desktop, menjadi off-canvas di HP */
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
                padding: 20px 14px 26px;
            }

            .panel {
                padding: 18px;
            }

            .theme-select {
                width: 100%;
                max-width: none;
            }

            .about-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .content {
                padding: 18px 12px 24px;
            }

            .panel {
                padding: 16px;
                border-radius: 13px;
            }

            .about-info-grid {
                grid-template-columns: 1fr;
            }

            .about-intro {
                gap: 12px;
            }

            .about-app-icon {
                width: 42px;
                height: 42px;
                flex-basis: 42px;
                font-size: 20px;
            }

            .invitation-code {
                font-size: 20px;
                letter-spacing: 3px;
                overflow-wrap: anywhere;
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

<body class="{{ $settings->theme === 'dark' ? 'dark-mode' : '' }}">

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

            <a href="{{ route('settings.index') }}" class="active">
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

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="header">
            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1>Pengaturan</h1>
                <p class="header-description">
                    Kelola tampilan aplikasi dan informasi toko Anda.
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
        <h2 class="section-title">Pengaturan Aplikasi</h2>

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KODE UNDANGAN KHUSUS ADMIN -->
        @if (auth()->user()->isAdmin() && $invitationCode)

            <section class="panel">

                <div class="panel-heading">
                    <i class="bi bi-person-plus"></i>
                    <h3>Undang Anggota Toko</h3>
                </div>

                <p class="panel-description">
                    Bagikan kode undangan ini kepada anggota yang ingin bergabung
                    ke toko kamu. Anggota dapat menggunakan kode tersebut saat
                    melakukan pendaftaran akun.
                </p>

                <div class="invitation-box">

                    <div>
                        <div class="setting-label">Kode Undangan Toko</div>

                        <div class="invitation-code" id="invitationCode">
                            {{ $invitationCode }}
                        </div>

                        <div class="setting-help">
                            Bagikan kode ini hanya kepada anggota toko yang kamu izinkan.
                        </div>
                    </div>

                    <button
                        type="button"
                        class="button"
                        id="copyButton"
                        onclick="copyInvitationCode()"
                    >
                        <i class="bi bi-clipboard"></i>
                        Salin Kode
                    </button>

                </div>

            </section>

        @endif

        <!-- TAMPILAN APLIKASI -->
        <section class="panel">

            <div class="panel-heading">
                    <i class="bi bi-palette"></i>
                    <h3>Tampilan Aplikasi</h3>
                </div>

            <p class="panel-description">
                Pilih tampilan yang nyaman digunakan saat mengakses aplikasi.
                Perubahan tema akan langsung diterapkan.
            </p>

            <label for="theme" class="setting-label">
                Mode Tampilan
            </label>

            <select
                class="theme-select"
                id="theme"
                name="theme"
            >
                <option
                    value="light"
                    {{ $settings->theme === 'light' ? 'selected' : '' }}
                >
                    Mode Terang
                </option>

                <option
                    value="dark"
                    {{ $settings->theme === 'dark' ? 'selected' : '' }}
                >
                    Mode Gelap
                </option>
            </select>

            <div class="setting-help">
                Tema akan diterapkan langsung dan disimpan secara otomatis.
            </div>

            <div id="themeStatus" class="theme-status" aria-live="polite">
                <i class="bi bi-check-circle"></i>
                <span>Tema saat ini tersimpan.</span>
            </div>

        </section>

        <!-- TENTANG APLIKASI -->
        <section class="panel">

            <div class="panel-heading">
                <i class="bi bi-info-circle"></i>
                <h3>Tentang Aplikasi</h3>
            </div>

            <p class="panel-description">
                Informasi mengenai aplikasi, teknologi yang digunakan, dan fitur yang tersedia.
            </p>

            <div class="about-intro">
                <div class="about-app-icon">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </div>
                <div>
                    <div class="about-app-name">Analisis Transaksi</div>
                    <p class="about-text">
                        Aplikasi berbasis web yang dirancang untuk membantu pengelolaan data produk,
                        pencatatan transaksi penjualan, serta analisis pola pembelian berdasarkan data transaksi.
                    </p>
                </div>
            </div>

            <h4 class="about-section-title">
                <i class="bi bi-app-indicator"></i>
                Informasi Aplikasi
            </h4>

            <div class="about-info-grid">
                <div class="about-info-item">
                    <i class="bi bi-window"></i>
                    <span>Jenis Aplikasi</span>
                    <strong>Aplikasi Web</strong>
                </div>
                <div class="about-info-item">
                    <i class="bi bi-layers"></i>
                    <span>Framework</span>
                    <strong>Laravel</strong>
                </div>
                <div class="about-info-item">
                    <i class="bi bi-code-slash"></i>
                    <span>Bahasa Pemrograman</span>
                    <strong>PHP</strong>
                </div>
                <div class="about-info-item">
                    <i class="bi bi-database"></i>
                    <span>Database</span>
                    <strong>MySQL</strong>
                </div>
                <div class="about-info-item">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Fungsi Utama</span>
                    <strong>Pengelolaan dan Analisis Transaksi</strong>
                </div>
                <div class="about-info-item">
                    <i class="bi bi-tag"></i>
                    <span>Nama Aplikasi</span>
                    <strong>Analisis Transaksi</strong>
                </div>
            </div>

            <h4 class="about-section-title">
                <i class="bi bi-stars"></i>
                Fitur Utama
            </h4>

            <div class="about-feature-grid">
                <div class="about-feature-item">
                    <div class="about-feature-icon"><i class="bi bi-grid-1x2"></i></div>
                    <div>
                        <strong>Dashboard</strong>
                        <p>Menampilkan ringkasan transaksi, penjualan, grafik, dan insight bisnis.</p>
                    </div>
                </div>
                <div class="about-feature-item">
                    <div class="about-feature-icon"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <strong>Produk</strong>
                        <p>Mengelola data produk dan stok.</p>
                    </div>
                </div>
                <div class="about-feature-item">
                    <div class="about-feature-icon"><i class="bi bi-receipt"></i></div>
                    <div>
                        <strong>Transaksi</strong>
                        <p>Mencatat dan mengelola transaksi penjualan.</p>
                    </div>
                </div>
                <div class="about-feature-item">
                    <div class="about-feature-icon"><i class="bi bi-search"></i></div>
                    <div>
                        <strong>Explore Pola</strong>
                        <p>Menganalisis hubungan pembelian antarproduk menggunakan Support dan Confidence.</p>
                    </div>
                </div>
                <div class="about-feature-item">
                    <div class="about-feature-icon"><i class="bi bi-gear"></i></div>
                    <div>
                        <strong>Pengaturan</strong>
                        <p>Mengatur tampilan aplikasi dan informasi akun.</p>
                    </div>
                </div>
                <div class="about-feature-item">
                    <div class="about-feature-icon"><i class="bi bi-person-circle"></i></div>
                    <div>
                        <strong>Profil Pengguna</strong>
                        <p>Mengelola informasi akun pengguna.</p>
                    </div>
                </div>
                @if (Auth::user()->isAdmin())
                    <div class="about-feature-item">
                        <div class="about-feature-icon"><i class="bi bi-people"></i></div>
                        <div>
                            <strong>Manajemen Karyawan</strong>
                            <p>Mengelola karyawan yang terhubung dengan toko.</p>
                        </div>
                    </div>
                    <div class="about-feature-item">
                        <div class="about-feature-icon"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <strong>Riwayat Aktivitas</strong>
                            <p>Melihat catatan aktivitas pengguna dalam aplikasi.</p>
                        </div>
                    </div>
                @endif
            </div>

            <h4 class="about-section-title">
                <i class="bi bi-bullseye"></i>
                Tujuan Aplikasi
            </h4>

            <div class="about-goal">
                <p class="about-text">
                    Membantu pengguna mengelola transaksi penjualan dan memahami pola pembelian produk
                    sehingga informasi yang dihasilkan dapat menjadi bahan pertimbangan dalam pengambilan
                    keputusan bisnis.
                </p>
            </div>

        </section>

        </div>
    </main>

    <script>
        // SALIN KODE UNDANGAN
        function copyInvitationCode() {
            const codeElement = document.getElementById('invitationCode');
            const button = document.getElementById('copyButton');

            if (!codeElement || !button) {
                return;
            }

            const code = codeElement.textContent.trim();

            function showCopied() {
                button.innerHTML =
                    '<i class="bi bi-check2"></i> Tersalin';
            }

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code)
                    .then(showCopied)
                    .catch(function () {
                        fallbackCopy(code, showCopied);
                    });
            } else {
                fallbackCopy(code, showCopied);
            }
        }

        function fallbackCopy(code, callback) {
            const textarea = document.createElement('textarea');

            textarea.value = code;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';

            document.body.appendChild(textarea);
            textarea.select();

            try {
                const copied = document.execCommand('copy');

                if (copied) {
                    callback();
                } else {
                    alert('Silakan salin kode undangan berikut: ' + code);
                }
            } catch (error) {
                alert('Silakan salin kode undangan berikut: ' + code);
            }

            document.body.removeChild(textarea);
        }

        // PENGATURAN TEMA OTOMATIS
        const themeSelect = document.getElementById('theme');
        const themeStatus = document.getElementById('themeStatus');

        function applyTheme(theme) {
            const isDark = theme === 'dark';
            document.body.classList.toggle('dark-mode', isDark);
            document.documentElement.classList.toggle('dark-mode', isDark);
            document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
        }

        function showThemeStatus(type, message) {
            if (!themeStatus) return;

            const icons = {
                loading: 'bi-arrow-repeat',
                success: 'bi-check-circle',
                error: 'bi-exclamation-circle'
            };

            themeStatus.className = 'theme-status';

            if (type === 'success') themeStatus.classList.add('success');
            if (type === 'error') themeStatus.classList.add('error');

            themeStatus.innerHTML = `
                <i class="bi ${icons[type]}"></i>
                <span>${message}</span>
            `;
        }

        if (themeSelect) {
            // Pastikan tampilan awal mengikuti tema yang dikirim server.
            applyTheme(themeSelect.value);

            themeSelect.addEventListener('change', async function () {
                const selectedTheme = this.value;
                const previousTheme = document.body.classList.contains('dark-mode')
                    ? 'dark'
                    : 'light';

                // Terapkan langsung agar perubahan terlihat tanpa menunggu server.
                applyTheme(selectedTheme);
                this.disabled = true;
                showThemeStatus('loading', 'Menyimpan perubahan tema...');

                try {
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    if (!csrfMeta) {
                        throw new Error('Token keamanan tidak ditemukan. Muat ulang halaman.');
                    }

                    const response = await fetch("{{ route('settings.update') }}", {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfMeta.content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ theme: selectedTheme })
                    });

                    const responseText = await response.text();
                    let result = null;

                    try {
                        result = responseText ? JSON.parse(responseText) : null;
                    } catch (parseError) {
                        result = null;
                    }

                    if (!response.ok) {
                        const message = result && result.message
                            ? result.message
                            : `Server gagal menyimpan tema (HTTP ${response.status}).`;
                        throw new Error(message);
                    }

                    if (!result || result.success !== true) {
                        throw new Error(
                            result && result.message
                                ? result.message
                                : 'Respons server tidak sesuai. Tema belum dapat dipastikan tersimpan.'
                        );
                    }

                    showThemeStatus('success', 'Tema berhasil disimpan.');
                } catch (error) {
                    // Kembalikan pilihan dan tampilan ke tema terakhir yang tersimpan.
                    this.value = previousTheme;
                    applyTheme(previousTheme);
                    showThemeStatus(
                        'error',
                        error.message || 'Gagal menyimpan tema. Silakan coba lagi.'
                    );
                } finally {
                    this.disabled = false;
                }
            });
        }

        // Navigasi sidebar khusus layar HP.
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