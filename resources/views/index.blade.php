<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RETlanalapaConToDO - Control Territorial MORENA</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- SheetJS para leer y exportar a Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <!-- jsPDF y AutoTable para exportar a PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <style>
        :root {
            --morena-guinda: #691c32;
            --morena-guinda-dark: #4a1323;
            --morena-guinda-light: #fbebee;
            --morena-gold: #b38e5d;
            --bg-light: #f8f9fa;
            --card-light: #ffffff;
            --surface-muted: #f1f5f9;
            --surface-btn: #f8fafc;
            --surface-btn-hover: #eef2f6;
            --input-bg: #ffffff;
            --border-color: #e5e7eb;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --row-hover: #fcf4f6;
            --shadow-card: rgba(0, 0, 0, 0.03);
            --warning-yellow: #fef08a;
            --warning-border: #facc15;
            --warning-text: #854d0e;
            --backup-bg: #eff6ff;
            --backup-text: #1d4ed8;
            --backup-border: #bfdbfe;
            --backup-hover: #dbeafe;
        }

        [data-theme="dark"] {
            --morena-guinda: #a62c4e;
            --morena-guinda-dark: #87203d;
            --morena-guinda-light: rgba(166, 44, 78, 0.22);
            --morena-gold: #d4af7a;
            --bg-light: #0d1015;
            --card-light: #161b22;
            --surface-muted: #1f2630;
            --surface-btn: #212834;
            --surface-btn-hover: #2c3545;
            --input-bg: #11151c;
            --border-color: #2b3340;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --row-hover: rgba(166, 44, 78, 0.12);
            --shadow-card: rgba(0, 0, 0, 0.35);
            --warning-yellow: #422006;
            --warning-border: #ca8a04;
            --warning-text: #fef08a;
            --backup-bg: rgba(37, 99, 235, 0.16);
            --backup-text: #93c5fd;
            --backup-border: rgba(59, 130, 246, 0.35);
            --backup-hover: rgba(37, 99, 235, 0.28);
        }

        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }
        ::view-transition-old(root) { z-index: 1; }
        ::view-transition-new(root) { z-index: 9999; }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-main);
            min-height: 100vh;
            padding-bottom: 40px;
        }

        header {
            background: var(--card-light);
            border-bottom: 3px solid var(--morena-guinda);
            box-shadow: 0 4px 12px var(--shadow-card);
        }

        .header-content {
            padding: 15px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            max-width: 1300px;
            margin: 0 auto;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo img {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            border: 2px solid var(--morena-gold);
            object-fit: cover;
        }

        .brand-title h1 {
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--morena-guinda);
            letter-spacing: -0.5px;
        }

        [data-theme="dark"] .brand-title h1 { color: #f47296; }

        .brand-title p {
            font-size: 0.8rem;
            color: var(--morena-gold);
            font-weight: 600;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-tabs {
            display: flex;
            gap: 6px;
            background: var(--surface-muted);
            padding: 5px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .tab-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 9px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.84rem;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .tab-btn:hover { color: var(--text-main); }

        .tab-btn.active {
            background: var(--morena-guinda);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(105, 28, 50, 0.3);
        }

        /* Perfil de usuario Google + Salir */
        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            padding: 4px 10px 4px 6px;
            border-radius: 12px;
            height: 44px;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--morena-gold);
        }

        .user-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-main);
            max-width: 115px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .btn-logout {
            background: transparent;
            border: none;
            color: #dc2626;
            cursor: pointer;
            font-size: 0.95rem;
            padding: 4px 6px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: rgba(220, 38, 38, 0.12);
        }

        .btn-theme-toggle {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            color: var(--morena-guinda);
            font-size: 1.15rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s ease, border-color 0.25s ease;
            flex-shrink: 0;
        }

        [data-theme="dark"] .btn-theme-toggle { color: #fbbf24; }
        .btn-theme-toggle:hover { transform: scale(1.07); border-color: var(--morena-gold); }
        .btn-theme-toggle:active { transform: scale(0.94); }

        .container {
            max-width: 1300px;
            margin: 24px auto;
            padding: 0 24px;
        }

        .view-section { display: none; animation: fadeIn 0.35s ease; }
        .view-section.active { display: block; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* KPIs */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 20px;
        }

        .kpi-card {
            background: var(--card-light);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 12px var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card.interactive { cursor: pointer; }
        .kpi-card.interactive:hover {
            border-color: #f59e0b;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.14);
        }

        .kpi-card.interactive.kpi-active {
            background: #fffbeb;
            border: 2px solid #d97706;
        }

        [data-theme="dark"] .kpi-card.interactive.kpi-active {
            background: rgba(217, 119, 6, 0.16);
            border: 2px solid #f59e0b;
        }

        .kpi-header { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .kpi-label { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: var(--text-muted); }
        .kpi-icon { width: 34px; height: 34px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.95rem; flex-shrink: 0; }
        .kpi-icon-green { background: rgba(22, 163, 74, 0.15); color: #16a34a; }
        [data-theme="dark"] .kpi-icon-green { color: #4ade80; }
        .kpi-icon-amber { background: rgba(217, 119, 6, 0.16); color: #d97706; }
        [data-theme="dark"] .kpi-icon-amber { color: #fbbf24; }
        .kpi-icon-guinda { background: var(--morena-guinda-light); color: var(--morena-guinda); }
        [data-theme="dark"] .kpi-icon-guinda { color: #f47296; }

        .kpi-main-row { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; }
        .kpi-value { font-size: 1.65rem; font-weight: 800; color: var(--text-main); line-height: 1.1; font-variant-numeric: tabular-nums; }
        .kpi-subtext { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }
        .progress-track { width: 100%; height: 8px; background: var(--surface-muted); border-radius: 99px; overflow: hidden; }
        .progress-fill { height: 100%; width: 0%; background: linear-gradient(90deg, var(--morena-guinda) 0%, #16a34a 100%); border-radius: 99px; transition: width 0.45s ease; }
        .kpi-action-tag { display: inline-flex; align-items: center; gap: 5px; font-size: 0.75rem; font-weight: 700; color: #b45309; }
        [data-theme="dark"] .kpi-action-tag { color: #fbbf24; }

        .card-panel {
            background: var(--card-light);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 4px 15px var(--shadow-card);
            margin-bottom: 20px;
        }

        .toolbar-wrapper {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 14px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-color);
        }

        .toolbar-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .search-box { position: relative; flex: 1; min-width: 280px; max-width: 480px; }
        .search-box input {
            width: 100%; height: 40px; padding: 0 15px 0 40px;
            background: var(--input-bg); border: 1px solid var(--border-color);
            border-radius: 10px; color: var(--text-main); font-size: 0.88rem;
            outline: none; font-weight: 500;
        }
        .search-box input:focus { border-color: var(--morena-guinda); box-shadow: 0 0 0 3px rgba(105, 28, 50, 0.15); }
        .search-box i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.9rem; }

        .filter-group {
            display: inline-flex; align-items: center; background: var(--surface-muted);
            padding: 4px; border-radius: 10px; border: 1px solid var(--border-color);
            gap: 4px; height: 40px; flex-wrap: wrap;
        }

        .btn-filter {
            background: transparent; border: none; height: 30px; padding: 0 14px;
            border-radius: 7px; font-size: 0.82rem; font-weight: 600; color: var(--text-muted);
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
            transition: all 0.2s ease; white-space: nowrap;
        }
        .btn-filter.active { background: var(--card-light); color: var(--text-main); box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15); }
        .btn-filter.filter-incompletos.active { background: #fef3c7; color: #92400e; }
        [data-theme="dark"] .btn-filter.filter-incompletos.active { background: rgba(217, 119, 6, 0.28); color: #fde68a; }

        .action-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        /* Barra de Paginación Superior */
        .pagination-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
            padding: 8px 12px;
            background: var(--surface-muted);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.82rem;
        }

        .pagination-info {
            color: var(--text-muted);
            font-weight: 500;
            font-variant-numeric: tabular-nums;
        }

        .pagination-controls {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .page-size-select {
            height: 32px;
            padding: 0 10px;
            border-radius: 7px;
            border: 1px solid var(--border-color);
            background: var(--card-light);
            color: var(--text-main);
            font-size: 0.8rem;
            font-weight: 600;
            outline: none;
            cursor: pointer;
        }

        .btn-page {
            height: 32px;
            padding: 0 11px;
            border-radius: 7px;
            border: 1px solid var(--border-color);
            background: var(--card-light);
            color: var(--text-main);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-page:hover:not(:disabled) {
            border-color: var(--morena-guinda);
            color: var(--morena-guinda);
        }

        .btn-page:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .page-indicator {
            font-weight: 700;
            color: var(--text-main);
            padding: 0 6px;
            font-variant-numeric: tabular-nums;
        }

        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem; }
        th {
            background: var(--morena-guinda-light); padding: 13px 12px; color: var(--morena-guinda);
            text-transform: uppercase; font-size: 0.73rem; font-weight: 700; letter-spacing: 0.3px;
            border-bottom: 2px solid rgba(105, 28, 50, 0.16); white-space: nowrap;
        }
        [data-theme="dark"] th { color: #f47296; border-bottom-color: rgba(244, 114, 150, 0.2); }
        td { padding: 12px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        tbody tr:hover { background: var(--row-hover); }
        .col-center { text-align: center; }
        .col-right { text-align: right; }

        .badge-seccion {
            display: inline-block; background: var(--morena-guinda-light); color: var(--morena-guinda);
            border: 1px solid rgba(105, 28, 50, 0.22); padding: 4px 12px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 700; white-space: nowrap;
        }
        [data-theme="dark"] .badge-seccion { color: #f9a8be; border-color: rgba(244, 114, 150, 0.3); }

        .badge-no-seccion {
            display: inline-block; background: #fef3c7; color: #92400e;
            border: 1px solid #fde68a; padding: 4px 12px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 600; white-space: nowrap;
        }
        [data-theme="dark"] .badge-no-seccion { background: rgba(217, 119, 6, 0.2); color: #fcd34d; border-color: rgba(245, 158, 11, 0.35); }

        .badge-tel-faltante {
            display: inline-block; background: #fee2e2; color: #b91c1c;
            border: 1px solid #fecaca; padding: 3px 10px; border-radius: 16px;
            font-size: 0.76rem; font-weight: 600;
        }
        [data-theme="dark"] .badge-tel-faltante { background: rgba(220, 38, 38, 0.2); color: #fca5a5; border-color: rgba(239, 68, 68, 0.35); }

        .tel-cell {
            display: inline-flex; align-items: center; justify-content: space-between;
            min-width: 132px; gap: 10px; white-space: nowrap;
            font-variant-numeric: tabular-nums; font-weight: 500;
        }

        .btn-whatsapp {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; border-radius: 50%;
            background-color: rgba(22, 163, 74, 0.16); color: #16a34a;
            border: 1px solid rgba(22, 163, 74, 0.35); text-decoration: none;
            font-size: 0.95rem; flex-shrink: 0; transition: all 0.2s ease;
        }
        [data-theme="dark"] .btn-whatsapp { color: #4ade80; }
        .btn-whatsapp:hover { background-color: #16a34a; color: #ffffff; transform: scale(1.08); }

        .row-actions { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; white-space: nowrap; }
        .btn-row {
            height: 32px; padding: 0 11px; border: none; border-radius: 7px;
            font-weight: 600; font-size: 0.8rem; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        }
        .btn-row-icon { width: 32px; padding: 0; }
        .btn-confirm-check {
            width: 32px; height: 32px; border: none; background: transparent; cursor: pointer;
            font-size: 1.2rem; display: inline-flex; align-items: center; justify-content: center;
            transition: transform 0.2s ease; outline: none;
        }
        .btn-confirm-check:hover { transform: scale(1.2); }
        .icon-confirmado { color: #16a34a; }
        [data-theme="dark"] .icon-confirmado { color: #4ade80; }
        .icon-no-confirmado { color: #94a3b8; opacity: 0.5; }

        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; }
        .form-group input {
            padding: 10px 12px; background: var(--input-bg); border: 1px solid var(--border-color);
            border-radius: 8px; color: var(--text-main); outline: none;
        }
        .form-group input:focus { border-color: var(--morena-guinda); box-shadow: 0 0 0 3px rgba(105, 28, 50, 0.15); }
        .field-duplicate { background-color: var(--warning-yellow) !important; border-color: var(--warning-border) !important; color: var(--warning-text) !important; font-weight: bold; }

        .banner-alerta {
            display: none; background-color: var(--warning-yellow); border: 1px solid var(--warning-border);
            color: var(--warning-text); padding: 14px 18px; border-radius: 10px;
            margin-bottom: 20px; font-size: 0.9rem; align-items: center; justify-content: space-between; gap: 10px;
        }
        .banner-alerta.visible { display: flex; }

        .btn {
            height: 38px; padding: 0 14px; border: none; border-radius: 8px;
            font-weight: 600; font-size: 0.82rem; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 7px; white-space: nowrap;
        }
        .btn-morena { background: var(--morena-guinda); color: white; }
        .btn-morena:hover { background: var(--morena-guinda-dark); }
        .btn-update { background: #d97706; color: white; }
        .btn-update:hover { background: #b45309; }
        .btn-sec { background: var(--surface-btn); color: var(--text-main); border: 1px solid var(--border-color); }
        .btn-sec:hover { background: var(--surface-btn-hover); }
        .btn-backup { background: var(--backup-bg); color: var(--backup-text); border: 1px solid var(--backup-border); }
        .btn-backup:hover { background: var(--backup-hover); }
        .btn-sec.seccion-activa { background: var(--morena-guinda-light); border-color: var(--morena-guinda); color: var(--morena-guinda); font-weight: 700; }
        [data-theme="dark"] .btn-sec.seccion-activa { color: #f9a8be; }

        .grid-2col { display: grid; grid-template-columns: 270px 1fr; gap: 20px; align-items: start; }
        .seccion-header-bar {
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
            gap: 10px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid var(--border-color);
        }
        .section-heading { color: var(--morena-guinda); }
        [data-theme="dark"] .section-heading { color: #f47296; }

        @media (max-width: 960px) {
            .kpi-grid { grid-template-columns: 1fr; }
            .grid-2col { grid-template-columns: 1fr; }
            .header-content { flex-direction: column; align-items: flex-start; }
            .header-right { width: 100%; justify-content: space-between; }
            .toolbar-row { flex-direction: column; align-items: stretch; }
            .search-box { max-width: 100%; }
            .filter-group { height: auto; justify-content: space-between; }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-content">
            <div class="brand-logo">
                <img src="{{ asset('LogoTlanalapa.jpeg') }}" onerror="this.onerror=null; this.src='{{ asset('logo.png') }}'" alt="Logo RETlanalapaConToDO">
                <div class="brand-title">
                    <h1>RETlanalapaConToDO</h1>
                    <p>Base de Datos MySQL • Control Territorial</p>
                </div>
            </div>

            <div class="header-right">
                <nav class="nav-tabs">
                    <button class="tab-btn active" onclick="cambiarPantalla('pantalla-base', this)">
                        <i class="fa-solid fa-database"></i> Base Unificada ( <span id="totalBaseCount">0</span> )
                    </button>
                    <button class="tab-btn" onclick="cambiarPantalla('pantalla-secciones', this)">
                        <i class="fa-solid fa-layer-group"></i> Por Sección
                    </button>
                    <button class="tab-btn" onclick="cambiarPantalla('pantalla-registro', this)">
                        <i class="fa-solid fa-user-plus"></i> Registrar / Editar
                    </button>
                </nav>

                @auth
                <div class="user-pill" title="{{ Auth::user()->email }}">
                    <img src="{{ Auth::user()->avatar ?: 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=691c32&color=fff' }}" alt="Avatar" class="user-avatar">
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout" title="Cerrar sesión">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
                @endauth

                <button type="button" id="btnThemeToggle" class="btn-theme-toggle" onclick="alternarTemaAnimado(event)" title="Cambiar a modo oscuro">
                    <i class="fa-solid fa-moon" id="iconThemeToggle"></i>
                </button>
            </div>
        </div>
    </header>

    <div class="container">

        <!-- PANTALLA 1: BASE DE DATOS UNIFICADA -->
        <section id="pantalla-base" class="view-section active">

            <!-- PANEL DE 3 INDICADORES EJECUTIVOS -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-label">Avance de Confirmación</span>
                        <span class="kpi-icon kpi-icon-green"><i class="fa-solid fa-chart-line"></i></span>
                    </div>
                    <div class="kpi-main-row">
                        <span class="kpi-value" id="kpiPorcentaje">0%</span>
                        <span class="kpi-subtext" id="kpiDetalleConfirmados">0 de 0 confirmados</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" id="kpiBarraProgreso"></div>
                    </div>
                </div>

                <div class="kpi-card interactive" id="kpiCardIncompletos" onclick="alternarFiltroIncompletos()" title="Haz clic para filtrar los registros que requieren completar sección o teléfono">
                    <div class="kpi-header">
                        <span class="kpi-label">Datos Incompletos</span>
                        <span class="kpi-icon kpi-icon-amber"><i class="fa-solid fa-triangle-exclamation"></i></span>
                    </div>
                    <div class="kpi-main-row">
                        <span class="kpi-value" id="kpiIncompletosCount">0</span>
                        <span class="kpi-action-tag" id="kpiIncompletosTag">
                            <i class="fa-solid fa-filter"></i> Clic para depurar
                        </span>
                    </div>
                    <div class="kpi-subtext" id="kpiIncompletosDetalle">Sin sección o teléfono faltante</div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-label">Sección más Fuerte</span>
                        <span class="kpi-icon kpi-icon-guinda"><i class="fa-solid fa-trophy"></i></span>
                    </div>
                    <div class="kpi-main-row">
                        <span class="kpi-value" id="kpiSeccionLider">-</span>
                        <span class="kpi-subtext" id="kpiSeccionesActivas">0 secciones activas</span>
                    </div>
                    <div class="kpi-subtext" id="kpiSeccionLiderDetalle">Sin registros por sección aún</div>
                </div>
            </div>

            <div class="card-panel">
                <div class="toolbar-wrapper">
                    <div class="toolbar-row">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="buscarBase" onkeyup="alCambiarBusqueda()" placeholder="Buscar por nombre, sección, localidad o teléfono...">
                        </div>

                        <div class="filter-group">
                            <button class="btn-filter active" id="filter-todos" onclick="setFiltroEstado('todos')">Todos (<span id="count-todos">0</span>)</button>
                            <button class="btn-filter" id="filter-confirmados" onclick="setFiltroEstado('confirmados')"><i class="fa-solid fa-circle-check" style="color:#16a34a;"></i> Confirmados (<span id="count-confirmados">0</span>)</button>
                            <button class="btn-filter" id="filter-pendientes" onclick="setFiltroEstado('pendientes')">Pendientes (<span id="count-pendientes">0</span>)</button>
                            <button class="btn-filter filter-incompletos" id="filter-incompletos" onclick="setFiltroEstado('incompletos')"><i class="fa-solid fa-triangle-exclamation" style="color:#d97706;"></i> Incompletos (<span id="count-incompletos">0</span>)</button>
                        </div>
                    </div>

                    <div class="toolbar-row">
                        <div class="action-group">
                            <input type="file" id="inputSubirExcel" accept=".xlsx, .xls" style="display: none;" onchange="procesarArchivoExcel(event)">
                            <button class="btn btn-sec" onclick="document.getElementById('inputSubirExcel').click()">
                                <i class="fa-solid fa-file-import" style="color: #2563eb;"></i> Subir Excel
                            </button>
                            <button class="btn btn-sec" onclick="exportarExcel()" title="Exportar exactamente los registros filtrados">
                                <i class="fa-solid fa-file-excel" style="color: #16a34a;"></i> Excel (<span id="exportCountExcel">0</span>)
                            </button>
                            <button class="btn btn-sec" onclick="exportarPDF()" title="Generar PDF con los registros filtrados">
                                <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> PDF (<span id="exportCountPDF">0</span>)
                            </button>
                        </div>

                        <div class="action-group">
                            <input type="file" id="inputRestaurarJSON" accept=".json" style="display: none;" onchange="restaurarRespaldoJSON(event)">
                            <button class="btn btn-backup" onclick="descargarRespaldoJSON()" title="Descargar copia de seguridad completa de MySQL">
                                <i class="fa-solid fa-shield-halved"></i> Respaldar
                            </button>
                            <button class="btn btn-backup" onclick="document.getElementById('inputRestaurarJSON').click()" title="Subir respaldo .json directo a MySQL">
                                <i class="fa-solid fa-upload"></i> Restaurar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BARRA DE PAGINACIÓN ARRIBA DE LA TABLA -->
                <div class="pagination-bar" id="paginationBar">
                    <div class="pagination-info" id="paginationInfo">Mostrando 0 - 0 de 0 registros</div>
                    <div class="pagination-controls">
                        <label for="pageSizeSelect" style="color: var(--text-muted); font-weight: 600;">Por página:</label>
                        <select id="pageSizeSelect" class="page-size-select" onchange="cambiarTamanoPagina(this.value)">
                            <option value="15">15</option>
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>

                        <button type="button" class="btn-page" id="btnPrevPage" onclick="cambiarPagina(-1)">
                            <i class="fa-solid fa-chevron-left"></i> Anterior
                        </button>
                        <span class="page-indicator" id="pageIndicator">Página 1 de 1</span>
                        <button type="button" class="btn-page" id="btnNextPage" onclick="cambiarPagina(1)">
                            Siguiente <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>Dirección</th>
                                <th>Teléfono / WhatsApp</th>
                                <th class="col-center">Sección</th>
                                <th>Localidad</th>
                                <th class="col-right">Acciones / Confirmado</th>
                            </tr>
                        </thead>
                        <tbody id="tablaBase">
                            <tr><td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">Cargando datos desde MySQL...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- PANTALLA 2: VISTA UNIFICADA POR SECCIÓN -->
        <section id="pantalla-secciones" class="view-section">
            <div class="grid-2col">
                <div class="card-panel">
                    <h3 class="section-heading" style="margin-bottom: 15px; font-size: 1.05rem;"><i class="fa-solid fa-list-ol"></i> Secciones Activas</h3>
                    <div id="listaSecciones" style="display: flex; flex-direction: column; gap: 8px;"></div>
                </div>

                <div class="card-panel">
                    <div class="seccion-header-bar">
                        <h3 id="tituloSeccionSeleccionada" class="section-heading" style="margin: 0; font-size: 1.1rem;">Selecciona una sección</h3>
                        <div id="accionesExportarSeccion" style="display: none; gap: 8px;">
                            <button class="btn btn-sec" onclick="exportarSeccionExcel()">
                                <i class="fa-solid fa-file-excel" style="color: #16a34a;"></i> Excel Sección
                            </button>
                            <button class="btn btn-sec" onclick="exportarSeccionPDF()">
                                <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> PDF Sección
                            </button>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Apellido Paterno</th>
                                    <th>Apellido Materno</th>
                                    <th>Dirección</th>
                                    <th>Teléfono / WhatsApp</th>
                                    <th>Localidad</th>
                                    <th class="col-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaPorSeccion">
                                <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Selecciona una sección a la izquierda</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- PANTALLA 3: FORMULARIO REGISTRO/EDICIÓN -->
        <section id="pantalla-registro" class="view-section">
            <div class="card-panel" style="max-width: 720px; margin: 0 auto;">
                <h2 id="tituloFormulario" class="section-heading" style="margin-bottom: 18px; font-size: 1.25rem;"><i class="fa-solid fa-user-plus"></i> Registrar Persona</h2>

                <div id="bannerAlerta" class="banner-alerta">
                    <div>
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.2rem; color: #d97706; margin-right: 8px;"></i>
                        <span id="bannerTexto"><strong>Atención:</strong> Esta persona ya se encuentra registrada en la base.</span>
                    </div>
                    <button type="button" id="btnCargarDuplicado" class="btn btn-update" style="height: 32px; padding: 0 12px; font-size: 0.8rem;">
                        <i class="fa-solid fa-pen-to-square"></i> Cargar y Editar
                    </button>
                </div>
                
                <form id="formPersona" onsubmit="guardarPersona(event)" class="form-grid">
                    <input type="hidden" id="personaId">
                    
                    <div class="form-group">
                        <label>Nombre(s) *</label>
                        <input type="text" id="nombre" required placeholder="Ej. MARÍA GUADALUPE" oninput="validarDuplicadoEnPantalla()">
                    </div>

                    <div class="form-group">
                        <label>Apellido Paterno *</label>
                        <input type="text" id="apellidoPaterno" required placeholder="Ej. PÉREZ" oninput="validarDuplicadoEnPantalla()">
                    </div>

                    <div class="form-group">
                        <label>Apellido Materno *</label>
                        <input type="text" id="apellidoMaterno" required placeholder="Ej. GÓMEZ" oninput="validarDuplicadoEnPantalla()">
                    </div>

                    <div class="form-group">
                        <label>Teléfono *</label>
                        <input type="tel" id="telefono" required placeholder="Ej. 7751234567" oninput="validarDuplicadoEnPantalla()">
                    </div>

                    <div class="form-group">
                        <label>Sección Electoral *</label>
                        <input type="text" id="seccion" required placeholder="Ej. 1396">
                    </div>

                    <div class="form-group">
                        <label>Localidad *</label>
                        <input type="text" id="localidad" required placeholder="Ej. Tlanalapa">
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Dirección *</label>
                        <input type="text" id="direccion" required placeholder="Ej. Av. Hidalgo #12, Col. Centro">
                    </div>

                    <div style="grid-column: 1 / -1; display: flex; gap: 10px; margin-top: 10px;">
                        <button type="submit" id="btnSubmitForm" class="btn btn-morena" style="flex: 1; height: 42px;">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Registro
                        </button>
                        <button type="button" class="btn btn-sec" style="height: 42px; padding: 0 20px;" onclick="limpiarFormulario()">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </section>

    </div>

    <script>
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let baseCache = [];
        let seccionActualSeleccionada = null;
        let idPersonaDuplicadaEncontrada = null;
        let filtroEstadoActual = 'todos';

        // Estado de Paginación Superior
        let paginaActual = 1;
        let registrosPorPagina = 25;

        function aplicarTemaDom(tema) {
            const html = document.documentElement;
            const icon = document.getElementById('iconThemeToggle');
            const btn = document.getElementById('btnThemeToggle');

            if (tema === 'dark') {
                html.setAttribute('data-theme', 'dark');
                if (icon) icon.className = 'fa-solid fa-sun';
                if (btn) btn.title = 'Cambiar a modo claro';
            } else {
                html.removeAttribute('data-theme');
                if (icon) icon.className = 'fa-solid fa-moon';
                if (btn) btn.title = 'Cambiar a modo oscuro';
            }
            localStorage.setItem('retlanalapa_theme', tema);
        }

        function alternarTemaAnimado(event) {
            const esOscuroActual = document.documentElement.getAttribute('data-theme') === 'dark';
            const nuevoTema = esOscuroActual ? 'light' : 'dark';

            if (!document.startViewTransition) {
                aplicarTemaDom(nuevoTema);
                return;
            }

            const btn = event.currentTarget;
            const rect = btn.getBoundingClientRect();
            const x = rect.left + rect.width / 2;
            const y = rect.top + rect.height / 2;

            const maxRadius = Math.hypot(
                Math.max(x, window.innerWidth - x),
                Math.max(y, window.innerHeight - y)
            );

            const transition = document.startViewTransition(() => {
                aplicarTemaDom(nuevoTema);
            });

            transition.ready.then(() => {
                document.documentElement.animate(
                    {
                        clipPath: [
                            `circle(0px at ${x}px ${y}px)`,
                            `circle(${maxRadius}px at ${x}px ${y}px)`
                        ]
                    },
                    {
                        duration: 550,
                        easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                        pseudoElement: '::view-transition-new(root)'
                    }
                );
            });
        }

        (function initTemaGuardado() {
            const guardado = localStorage.getItem('retlanalapa_theme') || 'light';
            aplicarTemaDom(guardado);
        })();

        function esRegistroIncompleto(p) {
            const sec = (p.seccion || '').toString().trim();
            const telDigitos = (p.telefono || '').toString().replace(/\D/g, '');
            return sec === '' || telDigitos.length < 10;
        }

        async function cargarDatosDesdeServidor() {
            try {
                const res = await fetch('/api/usuarios', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }
                if (!res.ok) throw new Error('Error HTTP ' + res.status);
                baseCache = await res.json();
                actualizarIndicadoresYContadores(baseCache);
                renderizarBase();
                renderizarSecciones();
            } catch (error) {
                console.error('Error al cargar datos:', error);
                Swal.fire('Error de conexión', 'No se pudo conectar con la base de datos MySQL.', 'error');
            }
        }

        function actualizarIndicadoresYContadores(lista) {
            const total = lista.length;
            const confirmados = lista.filter(p => p.confirmado).length;
            const pendientes = total - confirmados;
            const incompletos = lista.filter(esRegistroIncompleto).length;

            document.getElementById('totalBaseCount').innerText = total;
            document.getElementById('count-todos').innerText = total;
            document.getElementById('count-confirmados').innerText = confirmados;
            document.getElementById('count-pendientes').innerText = pendientes;
            document.getElementById('count-incompletos').innerText = incompletos;

            const porcentaje = total > 0 ? Math.round((confirmados / total) * 100) : 0;
            document.getElementById('kpiPorcentaje').innerText = `${porcentaje}%`;
            document.getElementById('kpiDetalleConfirmados').innerText = `${confirmados} de ${total} confirmados`;
            document.getElementById('kpiBarraProgreso').style.width = `${porcentaje}%`;

            const sinSeccion = lista.filter(p => (p.seccion || '').toString().trim() === '').length;
            const sinTel = lista.filter(p => (p.telefono || '').toString().replace(/\D/g, '').length < 10).length;
            document.getElementById('kpiIncompletosCount').innerText = incompletos;

            if (incompletos === 0) {
                document.getElementById('kpiIncompletosDetalle').innerText = 'Padrón completo en sección y teléfono';
                document.getElementById('kpiIncompletosTag').innerHTML = '<i class="fa-solid fa-check" style="color:#16a34a;"></i> <span style="color:#16a34a;">Al 100%</span>';
            } else {
                document.getElementById('kpiIncompletosDetalle').innerText = `${sinSeccion} sin sección • ${sinTel} sin teléfono válido`;
                document.getElementById('kpiIncompletosTag').innerHTML = filtroEstadoActual === 'incompletos'
                    ? '<i class="fa-solid fa-xmark"></i> Quitar filtro'
                    : '<i class="fa-solid fa-filter"></i> Clic para depurar';
            }

            const mapaSecciones = {};
            lista.forEach(p => {
                const sec = (p.seccion || '').toString().trim();
                if (!sec) return;
                if (!mapaSecciones[sec]) {
                    mapaSecciones[sec] = { total: 0, confirmados: 0 };
                }
                mapaSecciones[sec].total++;
                if (p.confirmado) mapaSecciones[sec].confirmados++;
            });

            const seccionesKeys = Object.keys(mapaSecciones);
            document.getElementById('kpiSeccionesActivas').innerText = `${seccionesKeys.length} ${seccionesKeys.length === 1 ? 'sección activa' : 'secciones activas'}`;

            if (seccionesKeys.length === 0) {
                document.getElementById('kpiSeccionLider').innerText = '-';
                document.getElementById('kpiSeccionLiderDetalle').innerText = 'Sin secciones asignadas aún';
            } else {
                seccionesKeys.sort((a, b) => {
                    if (mapaSecciones[b].confirmados !== mapaSecciones[a].confirmados) {
                        return mapaSecciones[b].confirmados - mapaSecciones[a].confirmados;
                    }
                    return mapaSecciones[b].total - mapaSecciones[a].total;
                });

                const lider = seccionesKeys[0];
                const stats = mapaSecciones[lider];
                document.getElementById('kpiSeccionLider').innerText = `Sec. ${lider}`;
                document.getElementById('kpiSeccionLiderDetalle').innerText = `${stats.confirmados} confirmados de ${stats.total} registrados`;
            }
        }

        function cambiarPantalla(pantallaId, btn) {
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));

            document.getElementById(pantallaId).classList.add('active');
            if (btn) btn.classList.add('active');

            if (pantallaId === 'pantalla-base') renderizarBase();
            if (pantallaId === 'pantalla-secciones') renderizarSecciones();
        }

        function alCambiarBusqueda() {
            paginaActual = 1;
            renderizarBase();
        }

        function setFiltroEstado(estado) {
            filtroEstadoActual = estado;
            paginaActual = 1;
            document.getElementById('filter-todos').classList.toggle('active', estado === 'todos');
            document.getElementById('filter-confirmados').classList.toggle('active', estado === 'confirmados');
            document.getElementById('filter-pendientes').classList.toggle('active', estado === 'pendientes');
            document.getElementById('filter-incompletos').classList.toggle('active', estado === 'incompletos');

            const cardIncompletos = document.getElementById('kpiCardIncompletos');
            cardIncompletos.classList.toggle('kpi-active', estado === 'incompletos');

            actualizarIndicadoresYContadores(baseCache);
            renderizarBase();
        }

        function alternarFiltroIncompletos() {
            if (filtroEstadoActual === 'incompletos') {
                setFiltroEstado('todos');
            } else {
                setFiltroEstado('incompletos');
            }
        }

        function cambiarTamanoPagina(nuevoTamano) {
            registrosPorPagina = parseInt(nuevoTamano, 10) || 25;
            paginaActual = 1;
            renderizarBase();
        }

        function cambiarPagina(delta) {
            paginaActual += delta;
            renderizarBase();
        }

        function normalizarTexto(txt) {
            return (txt || "").toString().normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
        }

        function getNombreCompleto(p) {
            return `${p.nombre || ''} ${p.apellidoPaterno || ''} ${p.apellidoMaterno || ''}`.replace(/\s+/g, ' ').trim();
        }

        function renderizarTelefonoWhatsApp(p) {
            const telRaw = (p.telefono || '').toString().trim();
            if (!telRaw) return `<span class="badge-tel-faltante">Sin teléfono</span>`;

            const soloDigitos = telRaw.replace(/\D/g, '');
            if (soloDigitos.length < 10) {
                return `<span class="badge-tel-faltante" title="Número incompleto">${telRaw}</span>`;
            }

            const numeroWhats = soloDigitos.length === 10 ? `52${soloDigitos}` : soloDigitos;
            const nombreSaludo = (p.nombre || 'compañero(a)').trim();
            const seccionTexto = p.seccion ? ` de la sección ${p.seccion}` : '';
            const mensaje = encodeURIComponent(`Hola ${nombreSaludo}, te saludamos del equipo territorial de Tlanalapa${seccionTexto}.`);

            return `
                <div class="tel-cell">
                    <span>${telRaw}</span>
                    <a href="https://wa.me/${numeroWhats}?text=${mensaje}" target="_blank" rel="noopener noreferrer" class="btn-whatsapp" title="Enviar mensaje por WhatsApp a ${nombreSaludo}">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            `;
        }

        function obtenerRegistrosFiltrados() {
            const busqueda = normalizarTexto(document.getElementById('buscarBase').value);

            return baseCache.filter(p => {
                if (filtroEstadoActual === 'confirmados' && !p.confirmado) return false;
                if (filtroEstadoActual === 'pendientes' && p.confirmado) return false;
                if (filtroEstadoActual === 'incompletos' && !esRegistroIncompleto(p)) return false;

                const nomCompleto = normalizarTexto(getNombreCompleto(p));
                const dir = normalizarTexto(p.direccion);
                const tel = normalizarTexto(p.telefono);
                const sec = normalizarTexto(p.seccion);
                const loc = normalizarTexto(p.localidad);

                return nomCompleto.includes(busqueda) || dir.includes(busqueda) || tel.includes(busqueda) || sec.includes(busqueda) || loc.includes(busqueda);
            });
        }

        function obtenerDescripcionFiltroActual() {
            const busqueda = document.getElementById('buscarBase').value.trim();
            const mapaEtiquetas = {
                todos: 'Base Completa',
                confirmados: 'Confirmados',
                pendientes: 'Pendientes',
                incompletos: 'Registros Incompletos'
            };
            const etiquetaEstado = mapaEtiquetas[filtroEstadoActual] || 'Base Completa';

            return busqueda ? `${etiquetaEstado} (Filtro: "${busqueda}")` : etiquetaEstado;
        }

        async function toggleConfirmado(id) {
            try {
                const res = await fetch(`/api/usuarios/${id}/confirmar`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    baseCache = baseCache.map(p => p.id == id ? { ...p, confirmado: data.confirmado } : p);
                    actualizarIndicadoresYContadores(baseCache);
                    renderizarBase();
                    renderizarSecciones();
                }
            } catch (err) {
                console.error(err);
            }
        }

        function renderizarBase() {
            const filtradas = obtenerRegistrosFiltrados();
            const totalFiltradas = filtradas.length;

            // Los botones de Excel/PDF reflejan el total filtrado
            document.getElementById('exportCountExcel').innerText = totalFiltradas;
            document.getElementById('exportCountPDF').innerText = totalFiltradas;

            // Cálculo de paginación superior
            const totalPaginas = Math.max(1, Math.ceil(totalFiltradas / registrosPorPagina));
            if (paginaActual > totalPaginas) paginaActual = totalPaginas;
            if (paginaActual < 1) paginaActual = 1;

            const inicioIdx = (paginaActual - 1) * registrosPorPagina;
            const finIdx = Math.min(inicioIdx + registrosPorPagina, totalFiltradas);
            const paginaItems = filtradas.slice(inicioIdx, finIdx);

            // Actualizar controles superiores
            document.getElementById('paginationInfo').innerText = totalFiltradas === 0
                ? 'Mostrando 0 de 0 registros'
                : `Mostrando ${inicioIdx + 1} - ${finIdx} de ${totalFiltradas} registros`;
            document.getElementById('pageIndicator').innerText = `Página ${paginaActual} de ${totalPaginas}`;
            document.getElementById('btnPrevPage').disabled = paginaActual <= 1;
            document.getElementById('btnNextPage').disabled = paginaActual >= totalPaginas;

            const tbody = document.getElementById('tablaBase');
            tbody.innerHTML = '';

            if (paginaItems.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 30px;">No se encontraron registros con el filtro actual.</td></tr>`;
                return;
            }

            paginaItems.forEach(p => {
                const tr = document.createElement('tr');
                const badge = p.seccion 
                    ? `<span class="badge-seccion">Sec. ${p.seccion}</span>`
                    : `<span class="badge-no-seccion">Sin Sección</span>`;

                const iconClass = p.confirmado ? 'fa-solid fa-circle-check icon-confirmado' : 'fa-regular fa-circle-check icon-no-confirmado';
                const iconTitle = p.confirmado ? 'Confirmado (Clic para desmarcar)' : 'Sin confirmar (Clic para marcar)';

                tr.innerHTML = `
                    <td style="font-weight: 600;">${p.nombre || '-'}</td>
                    <td style="font-weight: 600;">${p.apellidoPaterno || '-'}</td>
                    <td style="font-weight: 600;">${p.apellidoMaterno || '-'}</td>
                    <td style="color: var(--text-muted);">${p.direccion || '-'}</td>
                    <td>${renderizarTelefonoWhatsApp(p)}</td>
                    <td class="col-center">${badge}</td>
                    <td>${p.localidad || '-'}</td>
                    <td class="col-right">
                        <div class="row-actions">
                            <button class="btn-row btn-sec" onclick="editarPersona(${p.id})"><i class="fa-solid fa-pen"></i> Editar</button>
                            <button class="btn-row btn-row-icon btn-morena" title="Eliminar" onclick="eliminarPersona(${p.id})"><i class="fa-solid fa-trash"></i></button>
                            <button class="btn-confirm-check" title="${iconTitle}" onclick="toggleConfirmado(${p.id})">
                                <i class="${iconClass}"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function renderizarSecciones() {
            const listaDiv = document.getElementById('listaSecciones');
            listaDiv.innerHTML = '';

            const secciones = [...new Set(baseCache.map(p => (p.seccion || "").toString().trim()).filter(Boolean))].sort((a, b) => a.localeCompare(b, undefined, { numeric: true }));

            if (secciones.length === 0) {
                listaDiv.innerHTML = `<p style="color: var(--text-muted); font-size: 0.85rem;">No hay secciones registradas.</p>`;
                document.getElementById('tablaPorSeccion').innerHTML = `<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Sin datos para mostrar.</td></tr>`;
                document.getElementById('accionesExportarSeccion').style.display = 'none';
                return;
            }

            secciones.forEach(sec => {
                const count = baseCache.filter(p => (p.seccion || "").toString().trim() === sec).length;
                const btn = document.createElement('button');
                btn.className = `btn btn-sec ${seccionActualSeleccionada === sec ? 'seccion-activa' : ''}`;
                btn.style.justifyContent = 'space-between';
                btn.style.width = '100%';
                btn.innerHTML = `<span>Sección ${sec}</span> <span class="badge-seccion">${count}</span>`;
                btn.onclick = () => mostrarDetalleSeccion(sec);
                listaDiv.appendChild(btn);
            });

            if (seccionActualSeleccionada && secciones.includes(seccionActualSeleccionada)) {
                mostrarDetalleSeccion(seccionActualSeleccionada);
            } else if (secciones.length > 0) {
                mostrarDetalleSeccion(secciones[0]);
            }
        }

        function mostrarDetalleSeccion(sec) {
            seccionActualSeleccionada = sec;
            
            document.querySelectorAll('#listaSecciones button').forEach(btn => {
                if (btn.innerText.includes(`Sección ${sec}`)) {
                    btn.classList.add('seccion-activa');
                } else {
                    btn.classList.remove('seccion-activa');
                }
            });

            const personas = baseCache.filter(p => (p.seccion || "").toString().trim() === sec);
            document.getElementById('tituloSeccionSeleccionada').innerText = `Integrantes de Sección ${sec} (${personas.length})`;
            document.getElementById('accionesExportarSeccion').style.display = personas.length > 0 ? 'flex' : 'none';

            const tbody = document.getElementById('tablaPorSeccion');
            tbody.innerHTML = '';

            personas.forEach(p => {
                const tr = document.createElement('tr');
                const iconClass = p.confirmado ? 'fa-solid fa-circle-check icon-confirmado' : 'fa-regular fa-circle-check icon-no-confirmado';

                tr.innerHTML = `
                    <td style="font-weight: 600;">${p.nombre || '-'}</td>
                    <td style="font-weight: 600;">${p.apellidoPaterno || '-'}</td>
                    <td style="font-weight: 600;">${p.apellidoMaterno || '-'}</td>
                    <td style="color: var(--text-muted);">${p.direccion || '-'}</td>
                    <td>${renderizarTelefonoWhatsApp(p)}</td>
                    <td>${p.localidad || '-'}</td>
                    <td class="col-right">
                        <div class="row-actions">
                            <button class="btn-row btn-sec" onclick="editarPersona(${p.id})">
                                <i class="fa-solid fa-pen"></i> Editar
                            </button>
                            <button class="btn-confirm-check" onclick="toggleConfirmado(${p.id})">
                                <i class="${iconClass}"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function validarDuplicadoEnPantalla() {
            const currentId = document.getElementById('personaId').value;
            if (currentId) return;

            const nombre = document.getElementById('nombre').value;
            const apPat = document.getElementById('apellidoPaterno').value;
            const apMat = document.getElementById('apellidoMaterno').value;
            const tel = document.getElementById('telefono').value.trim();

            const inputNom = document.getElementById('nombre');
            const inputPat = document.getElementById('apellidoPaterno');
            const inputMat = document.getElementById('apellidoMaterno');
            const inputTel = document.getElementById('telefono');

            const nombreCompletoNorm = normalizarTexto(`${nombre} ${apPat} ${apMat}`);

            [inputNom, inputPat, inputMat, inputTel].forEach(i => i.classList.remove('field-duplicate'));

            if (nombreCompletoNorm.length < 5 && tel.length < 7) {
                ocultarAlertaDuplicado();
                return;
            }

            const duplicado = baseCache.find(p => {
                const nombreExistente = normalizarTexto(getNombreCompleto(p));
                const telExistente = normalizarTexto(p.telefono);
                const coincideNombre = (nombre.length > 1 && apPat.length > 1) && (nombreExistente === nombreCompletoNorm);
                const coincideTel = tel.length >= 7 && telExistente !== "" && telExistente === tel;
                return coincideNombre || coincideTel;
            });

            if (duplicado) {
                idPersonaDuplicadaEncontrada = duplicado.id;
                if (normalizarTexto(getNombreCompleto(duplicado)) === nombreCompletoNorm) {
                    inputNom.classList.add('field-duplicate');
                    inputPat.classList.add('field-duplicate');
                    inputMat.classList.add('field-duplicate');
                }
                if (tel.length >= 7 && normalizarTexto(duplicado.telefono) === tel) {
                    inputTel.classList.add('field-duplicate');
                }
                mostrarAlertaDuplicado(duplicado);
            } else {
                ocultarAlertaDuplicado();
            }
        }

        function mostrarAlertaDuplicado(persona) {
            const banner = document.getElementById('bannerAlerta');
            const bannerTexto = document.getElementById('bannerTexto');
            const btnCargar = document.getElementById('btnCargarDuplicado');
            const btnSubmit = document.getElementById('btnSubmitForm');

            bannerTexto.innerHTML = `<strong>Aviso en pantalla:</strong> <b>${getNombreCompleto(persona)}</b> ya existe en la base.`;
            banner.classList.add('visible');

            btnSubmit.className = "btn btn-update";
            btnSubmit.innerHTML = `<i class="fa-solid fa-pen-to-square"></i> Actualizar Persona Existente`;
            btnCargar.onclick = () => editarPersona(persona.id);
        }

        function ocultarAlertaDuplicado() {
            const banner = document.getElementById('bannerAlerta');
            const btnSubmit = document.getElementById('btnSubmitForm');
            banner.classList.remove('visible');
            idPersonaDuplicadaEncontrada = null;

            if (!document.getElementById('personaId').value) {
                btnSubmit.className = "btn btn-morena";
                btnSubmit.innerHTML = `<i class="fa-solid fa-floppy-disk"></i> Guardar Registro`;
            }
        }

        async function guardarPersona(e) {
            e.preventDefault();
            let id = document.getElementById('personaId').value;
            if (!id && idPersonaDuplicadaEncontrada) {
                id = idPersonaDuplicadaEncontrada;
            }

            const payload = {
                nombre: document.getElementById('nombre').value.trim(),
                apellidoPaterno: document.getElementById('apellidoPaterno').value.trim(),
                apellidoMaterno: document.getElementById('apellidoMaterno').value.trim(),
                direccion: document.getElementById('direccion').value.trim(),
                telefono: document.getElementById('telefono').value.trim(),
                seccion: document.getElementById('seccion').value.trim(),
                localidad: document.getElementById('localidad').value.trim(),
            };

            const url = id ? `/api/usuarios/${id}` : '/api/usuarios';
            const method = id ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                if (!res.ok) throw new Error('Error al guardar');

                seccionActualSeleccionada = payload.seccion;
                await cargarDatosDesdeServidor();
                limpiarFormulario();

                Swal.fire({
                    icon: 'success',
                    title: id ? '¡Registro Actualizado!' : '¡Registro Guardado en MySQL!',
                    text: 'La persona se ha guardado y marcado como confirmada.',
                    confirmButtonColor: '#691c32',
                    timer: 2000,
                    showConfirmButton: false
                });

                cambiarPantalla('pantalla-base', document.querySelectorAll('.tab-btn')[0]);
            } catch (err) {
                Swal.fire('Error', 'No se pudo guardar el registro en MySQL.', 'error');
            }
        }

        function editarPersona(id) {
            const p = baseCache.find(item => item.id == id);
            if (!p) return;

            limpiarFormulario();

            document.getElementById('personaId').value = p.id;
            document.getElementById('nombre').value = p.nombre || '';
            document.getElementById('apellidoPaterno').value = p.apellidoPaterno || '';
            document.getElementById('apellidoMaterno').value = p.apellidoMaterno || '';
            document.getElementById('direccion').value = p.direccion || '';
            document.getElementById('telefono').value = p.telefono || '';
            document.getElementById('seccion').value = p.seccion || '';
            document.getElementById('localidad').value = p.localidad || '';

            document.getElementById('tituloFormulario').innerHTML = '<i class="fa-solid fa-user-pen"></i> Editar Registro Existente';
            const btnSubmit = document.getElementById('btnSubmitForm');
            btnSubmit.className = "btn btn-update";
            btnSubmit.innerHTML = `<i class="fa-solid fa-pen-to-square"></i> Actualizar Persona`;

            cambiarPantalla('pantalla-registro', document.querySelectorAll('.tab-btn')[2]);
        }

        function limpiarFormulario() {
            document.getElementById('formPersona').reset();
            document.getElementById('personaId').value = '';
            document.getElementById('tituloFormulario').innerHTML = '<i class="fa-solid fa-user-plus"></i> Registrar Persona';
            
            const btnSubmit = document.getElementById('btnSubmitForm');
            btnSubmit.className = "btn btn-morena";
            btnSubmit.innerHTML = `<i class="fa-solid fa-floppy-disk"></i> Guardar Registro`;

            ['nombre', 'apellidoPaterno', 'apellidoMaterno', 'telefono'].forEach(id => {
                document.getElementById(id).classList.remove('field-duplicate');
            });
            ocultarAlertaDuplicado();
        }

        function eliminarPersona(id) {
            Swal.fire({
                title: '¿Eliminar registro?',
                text: "Se borrará permanentemente de la base de datos MySQL.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#691c32',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await fetch(`/api/usuarios/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        }
                    });
                    await cargarDatosDesdeServidor();
                }
            });
        }

        function procesarArchivoExcel(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = async function (evt) {
                try {
                    const data = new Uint8Array(evt.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const worksheet = workbook.Sheets[workbook.SheetNames[0]];
                    const jsonDatos = XLSX.utils.sheet_to_json(worksheet, { defval: "" });

                    if (jsonDatos.length === 0) {
                        Swal.fire('Atención', 'El archivo Excel está vacío.', 'warning');
                        return;
                    }

                    const registros = jsonDatos.map(row => {
                        let normalizedRow = {};
                        Object.keys(row).forEach(key => {
                            let cleanKey = key.trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                            normalizedRow[cleanKey] = row[key];
                        });

                        return {
                            nombre: normalizedRow['nombre'] || normalizedRow['nombres'] || normalizedRow['nombre(s)'] || '',
                            apellidoPaterno: normalizedRow['apellido paterno'] || normalizedRow['paterno'] || normalizedRow['apellidopaterno'] || '',
                            apellidoMaterno: normalizedRow['apellido materno'] || normalizedRow['materno'] || normalizedRow['apellidomaterno'] || '',
                            direccion: normalizedRow['direccion'] || normalizedRow['domicilio'] || normalizedRow['calle'] || '',
                            telefono: String(normalizedRow['telefono'] || normalizedRow['celular'] || normalizedRow['tel'] || '').trim(),
                            seccion: String(normalizedRow['seccion'] || normalizedRow['sec'] || '').trim(),
                            localidad: normalizedRow['localidad'] || normalizedRow['municipio'] || '',
                            confirmado: true
                        };
                    });

                    const res = await fetch('/api/usuarios/importar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ registros, reemplazar: false })
                    });

                    if (!res.ok) throw new Error('Error HTTP ' + res.status);
                    const result = await res.json();
                    await cargarDatosDesdeServidor();
                    document.getElementById('inputSubirExcel').value = '';

                    Swal.fire({
                        icon: 'success',
                        title: 'Importación a MySQL Exitosa',
                        html: `
                            <p style="margin-bottom: 8px;"><b style="color: #16a34a;">Nuevos registros cargados:</b> ${result.agregados}</p>
                            <p><b style="color: #d97706;">Registros actualizados:</b> ${result.actualizados}</p>
                        `,
                        confirmButtonColor: '#691c32'
                    });
                } catch (error) {
                    console.error(error);
                    Swal.fire('Error', 'Hubo un problema al procesar el archivo Excel.', 'error');
                }
            };
            reader.readAsArrayBuffer(file);
        }

        function descargarRespaldoJSON() {
            const fecha = new Date().toISOString().slice(0, 10);
            const blob = new Blob([JSON.stringify(baseCache, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            
            const a = document.createElement('a');
            a.href = url;
            a.download = `Respaldo_RETlanalapa_${fecha}.json`;
            a.click();
            URL.revokeObjectURL(url);
        }

        function restaurarRespaldoJSON(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(evt) {
                try {
                    const datosImportados = JSON.parse(evt.target.result);
                    if (!Array.isArray(datosImportados)) throw new Error('Formato inválido');

                    Swal.fire({
                        title: '¿Cargar respaldo a MySQL?',
                        text: `Se subirán ${datosImportados.length} registros a la base de datos.`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#691c32',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Sí, cargar en MySQL',
                        cancelButtonText: 'Cancelar'
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            const res = await fetch('/api/usuarios/importar', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': CSRF_TOKEN,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ registros: datosImportados, reemplazar: true })
                            });

                            if (!res.ok) {
                                const errText = await res.text();
                                console.error('Error servidor:', errText);
                                Swal.fire('Error en servidor', 'Revisa la consola (F12) para ver el detalle.', 'error');
                                return;
                            }

                            await cargarDatosDesdeServidor();

                            Swal.fire({
                                icon: 'success',
                                title: '¡Datos Guardados en MySQL!',
                                text: `Se cargaron ${datosImportados.length} registros correctamente.`,
                                confirmButtonColor: '#691c32',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                        document.getElementById('inputRestaurarJSON').value = '';
                    });
                } catch (err) {
                    Swal.fire('Error', 'El archivo seleccionado no es un respaldo válido.', 'error');
                    document.getElementById('inputRestaurarJSON').value = '';
                }
            };
            reader.readAsText(file);
        }

        function generarArchivoExcel(lista, nombreHoja, nombreArchivo) {
            if (lista.length === 0) {
                Swal.fire('Sin datos', 'No hay registros en pantalla para exportar.', 'info');
                return;
            }

            const datosFormateados = lista.map(p => ({
                "Nombre": p.nombre || "",
                "Apellido Paterno": p.apellidoPaterno || "",
                "Apellido Materno": p.apellidoMaterno || "",
                "Dirección": p.direccion || "",
                "Teléfono": p.telefono || "",
                "Sección": p.seccion || "",
                "Localidad": p.localidad || "",
                "Confirmado": p.confirmado ? "SÍ" : "NO"
            }));

            const ws = XLSX.utils.json_to_sheet(datosFormateados);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, nombreHoja);
            XLSX.writeFile(wb, nombreArchivo);
        }

        function generarArchivoPDF(lista, tituloReporte, nombreArchivo) {
            if (lista.length === 0) {
                Swal.fire('Sin datos', 'No hay registros en pantalla para generar PDF.', 'info');
                return;
            }

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('landscape');
            const fechaHoy = new Date().toLocaleDateString('es-MX');

            doc.setFontSize(16);
            doc.setTextColor(105, 28, 50);
            doc.text(`RETlanalapaConToDO - ${tituloReporte}`, 14, 18);

            doc.setFontSize(10);
            doc.setTextColor(100);
            doc.text(`Total de registros en este listado: ${lista.length}   |   Fecha de emisión: ${fechaHoy}`, 14, 25);

            const tableColumn = ["#", "Nombre", "Ap. Paterno", "Ap. Materno", "Dirección", "Teléfono", "Sección", "Localidad", "Estado"];
            const tableRows = lista.map((p, index) => [
                index + 1,
                p.nombre || '-',
                p.apellidoPaterno || '-',
                p.apellidoMaterno || '-',
                p.direccion || '-',
                p.telefono || '-',
                p.seccion ? `Sec. ${p.seccion}` : 'Sin Sección',
                p.localidad || '-',
                p.confirmado ? 'Confirmado' : 'Pendiente'
            ]);

            doc.autoTable({
                head: [tableColumn],
                body: tableRows,
                startY: 30,
                headStyles: { fillColor: [105, 28, 50], textColor: [255, 255, 255] },
                alternateRowStyles: { fillColor: [250, 250, 250] },
                styles: { fontSize: 8 }
            });

            doc.save(nombreArchivo);
        }

        function exportarExcel() {
            const filtradas = obtenerRegistrosFiltrados();
            const sufijo = filtroEstadoActual === 'todos' ? 'Unificada' : filtroEstadoActual.charAt(0).toUpperCase() + filtroEstadoActual.slice(1);
            generarArchivoExcel(filtradas, "Listado Filtrado", `RETlanalapa_${sufijo}.xlsx`);
        }

        function exportarPDF() {
            const filtradas = obtenerRegistrosFiltrados();
            const descripcion = obtenerDescripcionFiltroActual();
            const sufijo = filtroEstadoActual === 'todos' ? 'Unificada' : filtroEstadoActual.charAt(0).toUpperCase() + filtroEstadoActual.slice(1);
            generarArchivoPDF(filtradas, descripcion, `RETlanalapa_${sufijo}.pdf`);
        }

        function exportarSeccionExcel() {
            if (!seccionActualSeleccionada) return;
            const personas = baseCache.filter(p => (p.seccion || "").toString().trim() === seccionActualSeleccionada);
            generarArchivoExcel(personas, `Seccion ${seccionActualSeleccionada}`, `RETlanalapa_Seccion_${seccionActualSeleccionada}.xlsx`);
        }

        function exportarSeccionPDF() {
            if (!seccionActualSeleccionada) return;
            const personas = baseCache.filter(p => (p.seccion || "").toString().trim() === seccionActualSeleccionada);
            generarArchivoPDF(personas, `Padrón Sección ${seccionActualSeleccionada}`, `RETlanalapa_Seccion_${seccionActualSeleccionada}.pdf`);
        }

        document.addEventListener('DOMContentLoaded', () => {
            cargarDatosDesdeServidor();
        });
    </script>S
</body>

</html>