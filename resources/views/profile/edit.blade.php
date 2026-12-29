<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil - Analisis Transaksi</title>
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

        .card,
        .panel {
            min-width: 0;
            border: 1px solid #e7e9f2;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 22px rgba(35,40,90,.035);
        }

        .panel {
            width: 100%;
            min-width: 0;
            padding: 24px;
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

        .panel { margin-bottom: 22px; }

        /* HALAMAN PROFIL */
        .profile-layout {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            align-items: start;
            gap: 22px;
        }

        html { scroll-behavior: smooth; }
        .identity { position: sticky; top: 22px; }
        .panel.identity-card { margin-bottom: 0; overflow: hidden; text-align: center; }

        .identity-cover {
            height: 92px;
            margin: -24px -24px 0;
            background: linear-gradient(115deg, #7654f6 0%, #535ce8 52%, #3189ed 100%);
        }

        .identity-avatar {
            position: relative;
            display: grid;
            place-items: center;
            width: 86px;
            height: 86px;
            margin: -43px auto 14px;
            border: 5px solid white;
            border-radius: 50%;
            background: #ede9fe;
            color: #5146e5;
            font-size: 34px;
            font-weight: bold;
        }

        .identity-name { margin-bottom: 6px; font-size: 18px; }
        .identity-email { color: #64748b; font-size: 13px; }
        .identity .user-role { margin-top: 12px; }
        .identity-since { margin-top: 14px; color: #64748b; font-size: 12px; }

        .identity-nav {
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid #eef0f6;
            text-align: left;
        }

        .identity-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 9px;
            color: inherit;
            font-size: 13px;
            text-decoration: none;
        }

        .identity-nav a i { color: #6d5ce7; font-size: 16px; }
        .identity-nav a:hover { background: #f5f3ff; }
        .identity-nav a.danger-link, .identity-nav a.danger-link i { color: #dc2626; }
        .identity-nav a.danger-link:hover { background: #fee2e2; }

        .profile-sections { min-width: 0; }
        .profile-sections .panel { scroll-margin-top: 22px; }

        .section-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .section-head h3 { margin-bottom: 5px; font-size: 18px; }
        .section-head p { color: #64748b; font-size: 13px; line-height: 1.6; }

        .section-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #ede9fe;
            color: #7c3aed;
            font-size: 21px;
        }

        .section-icon.icon-blue { background: #dbeafe; color: #2563eb; }
        .section-icon.icon-red { background: #fee2e2; color: #dc2626; }

        /* FORMULIR */
        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 18px;
        }

        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: bold; }

        .input-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 14px;
            border: 1px solid #dfe4ef;
            border-radius: 12px;
            background: #fbfcff;
            transition: border-color .2s, box-shadow .2s;
        }

        .input-box:focus-within { border-color: #8170ed; box-shadow: 0 0 0 3px #8170ed20; }
        .input-box > i { color: #94a3b8; font-size: 17px; }

        .input-box input {
            flex: 1;
            min-width: 0;
            height: 46px;
            border: 0;
            outline: none;
            background: transparent;
            color: inherit;
            font-family: inherit;
            font-size: 14px;
        }

        .peek { border: 0; background: transparent; color: #94a3b8; font-size: 17px; cursor: pointer; }

        .strength { height: 6px; margin-top: 9px; overflow: hidden; border-radius: 9px; background: #eef0f6; }
        .strength span { display: block; width: 0; height: 100%; transition: width .2s, background .2s; }
        .strength[data-level="1"] span { width: 25%; background: #ef4444; }
        .strength[data-level="2"] span { width: 50%; background: #f59e0b; }
        .strength[data-level="3"] span { width: 75%; background: #3b82f6; }
        .strength[data-level="4"] span { width: 100%; background: #10b981; }

        .field-hint { margin-top: 6px; color: #64748b; font-size: 12px; }
        .field-hint.ok { color: #047857; }
        .field-hint.bad { color: #b91c1c; }
        .field-error { margin-top: 6px; color: #dc2626; font-size: 12px; }

        .form-actions { display: flex; justify-content: flex-end; }
        .form-actions .button { margin-top: 4px; }

        button.button { border: 0; font-family: inherit; cursor: pointer; }
        .button-danger, .button-danger:hover { background: #dc2626; }
        .button-danger:hover { background: #b91c1c; }
        .button-muted, .button-muted:hover { background: #e5e7eb; color: #1e293b; }

        .verify-box {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
            padding: 13px 15px;
            border-radius: 12px;
            background: #fef3c7;
            color: #92400e;
            font-size: 13px;
        }

        .link-button { border: 0; background: none; color: #92400e; font: inherit; font-weight: bold; text-decoration: underline; cursor: pointer; }

        .panel.danger-zone {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            border-color: #fecaca;
        }

        .danger-zone .section-head { margin-bottom: 0; }
        .danger-zone .button { margin-top: 0; }

        .alert { margin-bottom: 20px; padding: 14px 18px; border: 1px solid; border-radius: 13px; font-size: 13px; }
        .alert-success { border-color: #a7f3d0; background: #d1fae5; color: #047857; }

        /* JENDELA KONFIRMASI */
        .modal {
            width: min(420px, calc(100% - 32px));
            margin: auto;
            padding: 26px;
            border: 0;
            border-radius: 16px;
            background: white;
            color: #1e293b;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .3);
        }

        .modal::backdrop { background: rgba(15, 23, 42, .6); }
        .modal h3 { margin: 16px 0 8px; font-size: 18px; }
        .modal form > p { margin-bottom: 18px; color: #64748b; font-size: 13px; line-height: 1.7; }
        .modal-actions { display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 10px; }
        .modal-actions .button { margin-top: 0; }

        /* TABLET */
        @media (max-width: 1100px) {
            .sidebar { width: 200px; }
            .main { margin-left: 200px; }
            .header { align-items: flex-start; flex-direction: column; }
            .header-right { width: 100%; justify-content: space-between; }
            .content, .header { padding: 24px; }
            .panel { padding: 19px; }
            .identity-cover { margin: -19px -19px 0; }
            .profile-layout { grid-template-columns: minmax(0, 1fr); }
            .identity { position: static; }
        }

        /* HP */
        @media (max-width: 750px) {
            .sidebar { position: relative; width: 100%; height: auto; }
            .main { margin-left: 0; }
            .content, .header { padding: 20px 16px; }
            .header-right { align-items: flex-start; flex-direction: column; }
            .user-profile { width: 100%; }
            .panel { padding: 18px; }
            .field-grid { grid-template-columns: minmax(0, 1fr); }
            .identity-cover { margin: -18px -18px 0; }
            .form-actions .button { width: 100%; }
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

        .dark-mode .panel,
        .dark-mode .modal {
            background: #1f2937;
            border-color: #374151;
            color: #f9fafb;
        }

        .dark-mode .panel.danger-zone { border-color: #7f1d1d; }
        .dark-mode .identity-avatar { border-color: #1f2937; }

        .dark-mode .identity-email,
        .dark-mode .identity-since,
        .dark-mode .section-head p,
        .dark-mode .field-hint,
        .dark-mode .modal form > p { color: #9ca3af; }

        .dark-mode .field-hint.ok { color: #34d399; }
        .dark-mode .field-hint.bad,
        .dark-mode .field-error { color: #f87171; }

        .dark-mode .identity-nav { border-color: #374151; }
        .dark-mode .identity-nav a:hover { background: #172033; }

        .dark-mode .input-box,
        .dark-mode .strength {
            background: #172033;
            border-color: #374151;
        }


        /* PENYESUAIAN TIPOGRAFI DAN KONTRAS DARK MODE */
        body,
        body * {
            font-family: Arial, Helvetica, sans-serif;
        }

        body.dark-mode {
            color: #f8fafc;
        }

        body.dark-mode .content,
        body.dark-mode .profile-sections,
        body.dark-mode .profile-sections .panel {
            color: #f8fafc;
        }

        body.dark-mode .section-title,
        body.dark-mode .panel-heading h3,
        body.dark-mode .identity-name,
        body.dark-mode .section-head h3,
        body.dark-mode .field label,
        body.dark-mode .modal h3 {
            color: #f8fafc;
        }

        body.dark-mode .panel-description,
        body.dark-mode .identity-email,
        body.dark-mode .identity-since,
        body.dark-mode .section-head p,
        body.dark-mode .field-hint,
        body.dark-mode .modal form > p {
            color: #cbd5e1;
        }

        body.dark-mode .identity-nav a {
            color: #e2e8f0;
        }

        body.dark-mode .identity-nav a i {
            color: #a5b4fc;
        }

        body.dark-mode .identity-nav a:hover {
            background: #334155;
            color: #ffffff;
        }

        body.dark-mode .identity-nav a.danger-link,
        body.dark-mode .identity-nav a.danger-link i {
            color: #fca5a5;
        }

        body.dark-mode .identity-nav a.danger-link:hover {
            background: #4c2632;
        }

        body.dark-mode .input-box {
            background: #172033;
            border-color: #64748b;
        }

        body.dark-mode .input-box:focus-within {
            border-color: #a5b4fc;
            box-shadow: 0 0 0 3px rgba(165, 180, 252, .2);
        }

        body.dark-mode .input-box > i,
        body.dark-mode .peek {
            color: #cbd5e1;
        }

        body.dark-mode .input-box input {
            color: #f8fafc;
            caret-color: #ffffff;
        }

        body.dark-mode .input-box input::placeholder {
            color: #aebbd0;
            opacity: 1;
        }

        body.dark-mode .strength {
            background: #475569;
        }

        body.dark-mode .field-hint.ok {
            color: #6ee7b7;
        }

        body.dark-mode .field-hint.bad,
        body.dark-mode .field-error {
            color: #fca5a5;
        }

        body.dark-mode .verify-box {
            background: #422f12;
            color: #fde68a;
        }

        body.dark-mode .link-button {
            color: #fcd34d;
        }

        body.dark-mode .alert-success {
            border-color: #166534;
            background: #123329;
            color: #bbf7d0;
        }

        body.dark-mode .button-muted,
        body.dark-mode .button-muted:hover {
            background: #475569;
            color: #f8fafc;
        }

        body.dark-mode .modal {
            background: #1f2937;
            border-color: #475569;
            color: #f8fafc;
        }

        body.dark-mode .modal .field label {
            color: #f8fafc;
        }

        body.dark-mode .user-role {
            background: #ffffff;
            color: #4338ca;
            border-color: #ddd6fe;
        }

        body.dark-mode .user-role::before {
            background: #4f46e5;
        }

        body.dark-mode .field-error {
            color: #fca5a5;
        }



        /* RESPONSIVE MOBILE: desktop dipertahankan, sidebar HP menggunakan off-canvas */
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

        .sidebar-overlay { display: none; }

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

            .sidebar.is-open { transform: translateX(0); }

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

            .sidebar-toggle { display: inline-flex; }

            .header > div:first-of-type {
                flex: 1 1 calc(100% - 54px);
                min-width: 0;
            }

            .header h1 {
                margin-bottom: 6px;
                font-size: clamp(21px, 5vw, 25px);
                line-height: 1.25;
            }

            .header-description { font-size: 13px; }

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

            .user-information { flex: 1; }

            .content { padding: 20px 14px 26px; }

            .profile-layout {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .identity { position: static; }

            .panel { padding: 18px; }

            .identity-cover { margin: -18px -18px 0; }

            .field-grid { grid-template-columns: minmax(0, 1fr); }

            .form-actions .button { width: 100%; }

            .danger-zone {
                align-items: stretch;
                flex-direction: column;
            }

            .danger-zone .section-head { margin-bottom: 0; }

            .danger-zone > .button { width: 100%; }

            .modal {
                max-height: calc(100dvh - 32px);
                overflow-y: auto;
            }
        }

        @media (max-width: 480px) {
            .content { padding: 18px 12px 24px; }

            .panel {
                padding: 16px;
                border-radius: 13px;
            }

            .identity-cover { margin: -16px -16px 0; }

            .section-head {
                align-items: flex-start;
                gap: 11px;
                margin-bottom: 18px;
            }

            .section-icon {
                width: 40px;
                height: 40px;
                font-size: 19px;
            }

            .section-head h3 { font-size: 16px; }

            .section-head p { font-size: 12px; }

            .input-box { padding: 0 11px; }

            .input-box input { font-size: 16px; }

            .modal { padding: 20px; }

            .modal-actions {
                flex-direction: column-reverse;
            }

            .modal-actions .button { width: 100%; }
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

                <a href="{{ route('activity-logs.index') }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Aktivitas</span>
                </a>
            @endif

            <div class="menu-title">Pengaturan</div>

            <a href="{{ route('profile.edit') }}" class="active">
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

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">
        <header class="header">
            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1>Pengaturan Profil</h1>
                <p class="header-description">
                    Kelola informasi akun dan keamanan Anda.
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
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success" role="status">
                    <i class="bi bi-check-circle-fill"></i> Informasi profil berhasil disimpan.
                </div>
            @elseif (session('status') === 'password-updated')
                <div class="alert alert-success" role="status">
                    <i class="bi bi-check-circle-fill"></i> Kata sandi berhasil diperbarui.
                </div>
            @elseif (session('status') === 'verification-link-sent')
                <div class="alert alert-success" role="status">
                    <i class="bi bi-envelope-check-fill"></i> Tautan verifikasi baru sudah dikirim ke email Anda.
                </div>
            @endif

            <div class="profile-layout">
                {{-- KARTU IDENTITAS --}}
                <aside class="identity">
                    <div class="panel identity-card">
                        <div class="identity-cover"></div>
                        <div class="identity-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
                        <h2 class="identity-name">{{ Auth::user()->name }}</h2>
                        <p class="identity-email">{{ Auth::user()->email }}</p>
                        <span class="user-role">{{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}</span>

                        @if (Auth::user()->created_at)
                            <p class="identity-since">
                                <i class="bi bi-calendar3"></i>
                                Bergabung {{ Auth::user()->created_at->format('d/m/Y') }}
                            </p>
                        @endif

                        <nav class="identity-nav" aria-label="Bagian pengaturan akun">
                            <a href="#informasi"><i class="bi bi-person-lines-fill"></i> Informasi Profil</a>
                            <a href="#keamanan"><i class="bi bi-shield-lock"></i> Keamanan Akun</a>
                            <a href="#hapus" class="danger-link"><i class="bi bi-trash3"></i> Hapus Akun</a>
                        </nav>
                    </div>
                </aside>

                <div class="profile-sections">
                    {{-- INFORMASI PROFIL --}}
                    <section class="panel" id="informasi">
                        <div class="section-head">
                            <div class="section-icon"><i class="bi bi-person-lines-fill"></i></div>
                            <div>
                                <h3>Informasi Profil</h3>
                                <p>Nama dan email yang dipakai di akun Anda.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="field-grid">
                                <div class="field">
                                    <label for="name">Nama Lengkap</label>
                                    <div class="input-box">
                                        <i class="bi bi-person"></i>
                                        <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required autocomplete="name">
                                    </div>
                                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="field">
                                    <label for="email">Alamat Email</label>
                                    <div class="input-box">
                                        <i class="bi bi-envelope"></i>
                                        <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required autocomplete="username">
                                    </div>
                                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="button"><i class="bi bi-check2"></i> Simpan Perubahan</button>
                            </div>
                        </form>

                        @if (Auth::user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! Auth::user()->hasVerifiedEmail())
                            <form method="POST" action="{{ route('verification.send') }}" class="verify-box">
                                @csrf
                                <span>Email Anda belum diverifikasi.</span>
                                <button type="submit" class="link-button">Kirim ulang tautan verifikasi</button>
                            </form>
                        @endif
                    </section>

                    {{-- KEAMANAN --}}
                    <section class="panel" id="keamanan">
                        <div class="section-head">
                            <div class="section-icon icon-blue"><i class="bi bi-shield-lock"></i></div>
                            <div>
                                <h3>Keamanan Akun</h3>
                                <p>Gunakan minimal 8 karakter yang sulit ditebak.</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="field">
                                <label for="current_password">Kata Sandi Saat Ini</label>
                                <div class="input-box">
                                    <i class="bi bi-key"></i>
                                    <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
                                    <button type="button" class="peek" data-target="current_password" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                                </div>
                                @error('current_password', 'updatePassword') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="field-grid">
                                <div class="field">
                                    <label for="password">Kata Sandi Baru</label>
                                    <div class="input-box">
                                        <i class="bi bi-lock"></i>
                                        <input type="password" id="password" name="password" required autocomplete="new-password">
                                        <button type="button" class="peek" data-target="password" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                                    </div>
                                    <div class="strength" id="strength"><span></span></div>
                                    <p class="field-hint" id="strengthText">Kekuatan kata sandi</p>
                                    @error('password', 'updatePassword') <p class="field-error">{{ $message }}</p> @enderror
                                </div>

                                <div class="field">
                                    <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                                    <div class="input-box">
                                        <i class="bi bi-lock-fill"></i>
                                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                                        <button type="button" class="peek" data-target="password_confirmation" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                                    </div>
                                    <p class="field-hint" id="matchText"></p>
                                    @error('password_confirmation', 'updatePassword') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="button"><i class="bi bi-shield-check"></i> Perbarui Kata Sandi</button>
                            </div>
                        </form>
                    </section>

                    {{-- HAPUS AKUN --}}
                    <section class="panel danger-zone" id="hapus">
                        <div class="section-head">
                            <div class="section-icon icon-red"><i class="bi bi-exclamation-triangle"></i></div>
                            <div>
                                <h3>Hapus Akun</h3>
                                <p>Akun yang sudah dihapus tidak bisa dikembalikan.</p>
                            </div>
                        </div>
                        <button type="button" class="button button-danger" id="openDelete"><i class="bi bi-trash3"></i> Hapus Akun Saya</button>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <dialog class="modal" id="deleteModal" aria-labelledby="deleteTitle">
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <div class="section-icon icon-red"><i class="bi bi-trash3"></i></div>
            <h3 id="deleteTitle">Yakin ingin menghapus akun?</h3>
            <p>Masukkan kata sandi Anda untuk memastikan. Tindakan ini tidak bisa dibatalkan.</p>

            <div class="field">
                <label for="delete_password">Kata Sandi</label>
                <div class="input-box">
                    <i class="bi bi-key"></i>
                    <input type="password" id="delete_password" name="password" required autocomplete="current-password">
                </div>
                @error('password', 'userDeletion') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="button button-muted" id="cancelDelete">Batal</button>
                <button type="submit" class="button button-danger">Ya, Hapus Akun</button>
            </div>
        </form>
    </dialog>

    <script>
        // Tampilkan / sembunyikan kata sandi
        document.querySelectorAll('.peek').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.target);
                const show = input.type === 'password';

                input.type = show ? 'text' : 'password';
                button.innerHTML = `<i class="bi ${show ? 'bi-eye-slash' : 'bi-eye'}"></i>`;
                button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });

        // Indikator kekuatan dan kecocokan kata sandi
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');

        function checkPassword() {
            const value = password.value;
            const score = [
                value.length >= 8,
                /[a-z]/.test(value) && /[A-Z]/.test(value),
                /\d/.test(value),
                /[^A-Za-z0-9]/.test(value)
            ].filter(Boolean).length;

            const level = !value ? 0 : value.length < 8 ? 1 : Math.max(score, 1);
            const labels = ['Kekuatan kata sandi', 'Lemah', 'Cukup', 'Baik', 'Kuat'];

            document.getElementById('strength').dataset.level = level;
            document.getElementById('strengthText').textContent = labels[level];

            const match = document.getElementById('matchText');
            const same = value === confirmation.value;

            match.textContent = !confirmation.value ? '' : same ? 'Kata sandi cocok.' : 'Kata sandi belum sama.';
            match.className = 'field-hint ' + (same ? 'ok' : 'bad');
        }

        password.addEventListener('input', checkPassword);
        confirmation.addEventListener('input', checkPassword);

        // Jendela konfirmasi hapus akun
        const modal = document.getElementById('deleteModal');

        document.getElementById('openDelete').addEventListener('click', () => modal.showModal());
        document.getElementById('cancelDelete').addEventListener('click', () => modal.close());

        @if ($errors->userDeletion->isNotEmpty())
            modal.showModal();
        @else
            // Gulir ke kolom yang bermasalah
            document.querySelector('.field-error')?.scrollIntoView({ block: 'center' });
        @endif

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