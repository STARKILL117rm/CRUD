<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RETlanalapaConToDO • Base de Datos MySQL</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('LogoTlanalapa.jpeg') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --guinda: #691C32;
            --guinda-dark: #4e1324;
            --guinda-light: #8a2542;
            --guinda-soft: #fdf2f4;
            --guinda-border: #f3d0d7;
            --dorado: #BC955C;
            --dorado-dark: #9f7a44;
            --dorado-soft: rgba(188, 149, 92, 0.16);
            --bg-body: #f4f5f7;
            --bg-card: #ffffff;
            --bg-subtle: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow-sm: 0 2px 10px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 10px 25px rgba(15, 23, 42, 0.08);
            --green: #16a34a;
            --green-dark: #15803d;
            --green-soft: #dcfce7;
            --amber: #d97706;
            --amber-soft: #fef3c7;
            --blue: #0284c7;
            --blue-soft: #e0f2fe;
        }

        body.dark-mode {
            --bg-body: #0b0f17;
            --bg-card: #131926;
            --bg-subtle: #192132;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border-color: #263044;
            --guinda-soft: rgba(105, 28, 50, 0.28);
            --guinda-border: rgba(188, 149, 92, 0.28);
            --dorado-soft: rgba(188, 149, 92, 0.15);
            --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.35);
            --shadow-md: 0 12px 28px rgba(0, 0, 0, 0.5);
            --green-soft: rgba(22, 163, 74, 0.22);
            --amber-soft: rgba(217, 119, 6, 0.22);
            --blue-soft: rgba(2, 132, 199, 0.22);
        }

        /* ANIMACIÓN VIEW TRANSITION PARA CAMBIO DE TEMA */
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* HEADER INSTITUCIONAL */
        header {
            background: var(--bg-card);
            border-bottom: 2px solid var(--dorado);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 60;
        }

        .header-content {
            max-width: 1380px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 10px;
            padding: 2px;
            border: 1.5px solid var(--guinda);
        }

        .brand-text h1 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--guinda);
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        body.dark-mode .brand-text h1 {
            color: #ffffff;
        }

        .brand-text span {
            font-size: 0.76rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        body.dark-mode .brand-text span {
            color: var(--dorado);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-tabs {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .tab-btn {
            background: var(--bg-subtle);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.2s ease;
        }

        .tab-btn:hover {
            border-color: var(--guinda);
            color: var(--guinda);
        }

        body.dark-mode .tab-btn:hover {
            border-color: var(--dorado);
            color: var(--dorado);
        }

        .tab-btn.active {
            background: var(--guinda);
            border-color: var(--guinda);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(105, 28, 50, 0.28);
        }

        .tab-badge {
            background: rgba(255, 255, 255, 0.22);
            padding: 1px 7px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .tab-btn:not(.active) .tab-badge {
            background: var(--border-color);
            color: var(--text-main);
        }

        .btn-theme-toggle {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--guinda);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        body.dark-mode .btn-theme-toggle {
            color: var(--dorado);
        }

        .btn-theme-toggle:hover {
            border-color: var(--dorado);
            transform: scale(1.06);
        }

        /* CONTENEDOR */
        .container {
            max-width: 1380px;
            margin: 22px auto;
            padding: 0 24px 44px;
        }

        .view-section {
            display: none;
            animation: fadeIn 0.25s ease;
        }

        .view-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* KPI CARDS */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 3px solid var(--guinda);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }

        .kpi-card:nth-child(2) {
            border-top-color: var(--dorado);
        }

        .kpi-card.clickable-kpi {
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .kpi-card.clickable-kpi:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: var(--dorado);
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .kpi-title {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
        }

        .kpi-icon-box {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .kpi-icon-green { background: var(--green-soft); color: var(--green); }
        .kpi-icon-amber { background: var(--dorado-soft); color: var(--dorado); }
        .kpi-icon-guinda { background: var(--guinda-soft); color: var(--guinda); }

        body.dark-mode .kpi-icon-guinda {
            color: var(--dorado);
        }

        .kpi-main-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 10px;
        }

        .kpi-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1.1;
        }

        .kpi-sub {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .kpi-pill-ok {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--green);
        }

        .kpi-pill-warn {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--amber);
        }

        .kpi-progress {
            width: 100%;
            height: 6px;
            background: var(--bg-subtle);
            border-radius: 999px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .kpi-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--guinda), var(--dorado));
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        /* PANEL PRINCIPAL */
        .panel-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
        }

        .toolbar-wrapper {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .toolbar-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .search-and-section {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            flex: 1;
            min-width: 280px;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 240px;
            max-width: 420px;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .search-box input {
            width: 100%;
            padding: 9px 12px 9px 34px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--text-main);
            font-size: 0.85rem;
            outline: none;
            transition: all 0.2s ease;
        }

        .search-box input:focus {
            background: var(--bg-card);
            border-color: var(--guinda);
            box-shadow: 0 0 0 3px var(--guinda-soft);
        }

        /* SELECTOR PERSONALIZADO DE SECCIÓN */
        .custom-select-wrapper {
            position: relative;
            min-width: 205px;
        }

        .custom-select-trigger {
            width: 100%;
            padding: 9px 13px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--text-main);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .custom-select-trigger:hover,
        .custom-select-wrapper.open .custom-select-trigger {
            background: var(--bg-card);
            border-color: var(--dorado);
            box-shadow: 0 0 0 3px var(--dorado-soft);
        }

        .custom-select-trigger .trigger-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .custom-select-trigger .chevron {
            font-size: 0.75rem;
            color: var(--text-muted);
            transition: transform 0.2s ease;
        }

        .custom-select-wrapper.open .chevron {
            transform: rotate(180deg);
            color: var(--dorado);
        }

        .custom-select-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            min-width: 245px;
            background: var(--bg-card);
            border: 1px solid var(--dorado);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            z-index: 80;
            display: none;
            overflow: hidden;
            animation: dropDown 0.16s ease;
        }

        .custom-select-wrapper.open .custom-select-menu {
            display: block;
        }

        @keyframes dropDown {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .custom-select-search {
            padding: 8px;
            border-bottom: 1px solid var(--border-color);
            background: var(--bg-subtle);
        }

        .custom-select-search input {
            width: 100%;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            font-size: 0.8rem;
            outline: none;
        }

        .custom-select-options {
            max-height: 230px;
            overflow-y: auto;
            padding: 5px;
        }

        .custom-option {
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.15s ease;
        }

        .custom-option:hover {
            background: var(--bg-subtle);
        }

        .custom-option.selected {
            background: var(--guinda);
            color: #ffffff;
        }

        .custom-option .opt-count {
            font-size: 0.74rem;
            padding: 2px 7px;
            border-radius: 999px;
            background: var(--bg-subtle);
            color: var(--text-muted);
            border: 1px solid var(--border-color);
        }

        .custom-option.selected .opt-count {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-color: transparent;
        }

        /* PÍLDORAS DE ESTADO */
        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .pill-btn {
            padding: 7px 13px;
            border-radius: 999px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .pill-btn:hover {
            border-color: var(--guinda);
            color: var(--text-main);
        }

        .pill-btn.active {
            background: var(--guinda-soft);
            border-color: var(--guinda);
            color: var(--guinda);
            font-weight: 700;
        }

        body.dark-mode .pill-btn.active {
            border-color: var(--dorado);
            color: var(--dorado);
        }

        /* BOTONES DE EXPORTACIÓN Y RESPALDO */
        .action-tools-left, .action-tools-right {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .tool-btn {
            padding: 7px 13px;
            border-radius: 9px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .tool-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .tool-btn:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        .tool-btn.excel {
            background: var(--green-soft);
            border-color: rgba(22, 163, 74, 0.3);
            color: var(--green);
        }

        .tool-btn.pdf {
            background: var(--guinda-soft);
            border-color: var(--guinda-border);
            color: var(--guinda);
        }

        body.dark-mode .tool-btn.pdf {
            color: #fda4af;
        }

        .tool-btn.backup {
            background: var(--blue-soft);
            border-color: rgba(2, 132, 199, 0.3);
            color: var(--blue);
        }

        /* PAGINACIÓN SUPERIOR ALINEADA A LA DERECHA */
        .pagination-bar {
            padding: 10px 20px;
            background: var(--bg-subtle);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 16px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .pagination-right-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
        }

        .pagination-right-group select {
            padding: 4px 8px;
            border-radius: 7px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .pagination-controls {
            display: flex;
            gap: 4px;
            align-items: center;
        }

        .page-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 7px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .page-btn.active {
            background: var(--guinda);
            border-color: var(--guinda);
            color: #ffffff;
        }

        .page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        /* TABLA */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.84rem;
        }

        thead th {
            background: var(--guinda-soft);
            color: var(--guinda);
            font-weight: 800;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 14px;
            border-bottom: 1px solid var(--guinda-border);
            white-space: nowrap;
        }

        body.dark-mode thead th {
            color: var(--dorado);
        }

        tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: var(--bg-subtle);
        }

        .td-direccion {
            white-space: normal;
            min-width: 150px;
            color: var(--text-muted);
        }

        .phone-cell {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .btn-whatsapp {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--green-soft);
            color: var(--green);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.85rem;
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .btn-whatsapp:hover {
            background: var(--green);
            color: #ffffff;
            transform: scale(1.1);
        }

        .badge-seccion {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--guinda-soft);
            border: 1px solid var(--guinda-border);
            color: var(--guinda);
            font-weight: 700;
            font-size: 0.75rem;
        }

        body.dark-mode .badge-seccion {
            color: var(--dorado);
        }

        /* ACCIONES Y CHECK CIRCULAR CON ANIMACIÓN ELÁSTICA EN UN CLIC */
        .row-actions {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-editar-pill {
            padding: 5px 11px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .btn-editar-pill:hover {
            border-color: var(--dorado);
            color: var(--guinda);
        }

        body.dark-mode .btn-editar-pill:hover {
            color: var(--dorado);
        }

        .btn-eliminar-sq {
            width: 29px;
            height: 29px;
            border-radius: 8px;
            border: none;
            background: var(--guinda);
            color: #ffffff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .btn-eliminar-sq:hover {
            background: var(--guinda-dark);
            transform: scale(1.05);
        }

        .btn-check-circle {
            position: relative;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            background: transparent;
            color: #cbd5e1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
                        background-color 0.25s ease,
                        border-color 0.25s ease,
                        color 0.25s ease,
                        box-shadow 0.25s ease;
        }

        .btn-check-circle::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            border: 2px solid var(--green);
            opacity: 0;
            transform: scale(0.75);
            pointer-events: none;
        }

        .btn-check-circle i {
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-check-circle:not(.confirmado):hover:not(:disabled) {
            border-color: var(--green);
            color: var(--green);
            transform: scale(1.12);
        }

        .btn-check-circle.confirmado {
            background: var(--green);
            border-color: var(--green);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(22, 163, 74, 0.38);
        }

        .btn-check-circle.confirmado:hover:not(:disabled) {
            background: var(--green-dark);
            border-color: var(--green-dark);
            color: #ffffff;
            transform: scale(1.12);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.5);
        }

        .btn-check-circle:active:not(:disabled) {
            transform: scale(0.9);
        }

        .btn-check-circle.animar-confirmado {
            animation: confirmPop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-check-circle.animar-confirmado::after {
            animation: confirmRipple 0.55s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-check-circle.animar-confirmado i {
            animation: checkIconSpin 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-check-circle.animar-desconfirmado {
            animation: unconfirmShake 0.32s ease;
        }

        .btn-check-circle.is-loading {
            pointer-events: none;
            border-color: var(--dorado);
            color: var(--dorado);
            animation: pulseLoading 0.7s infinite alternate ease-in-out;
        }

        @keyframes confirmPop {
            0%   { transform: scale(0.8); }
            45%  { transform: scale(1.28); }
            75%  { transform: scale(0.94); }
            100% { transform: scale(1); }
        }

        @keyframes confirmRipple {
            0%   { opacity: 0.75; transform: scale(0.85); }
            100% { opacity: 0; transform: scale(1.75); }
        }

        @keyframes checkIconSpin {
            0%   { transform: scale(0.4) rotate(-35deg); }
            70%  { transform: scale(1.2) rotate(8deg); }
            100% { transform: scale(1) rotate(0deg); }
        }

        @keyframes unconfirmShake {
            0%, 100% { transform: translateX(0) scale(1); }
            30%      { transform: translateX(-3px) scale(0.94); }
            70%      { transform: translateX(3px) scale(0.94); }
        }

        @keyframes pulseLoading {
            from { transform: scale(0.94); opacity: 0.65; }
            to   { transform: scale(1.06); opacity: 1; }
        }

        /* GRÁFICAS ESTILO PIPELINE + ANIMACIÓN AL ENTRAR AL APARTADO */
        .pipeline-chart-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 3px solid var(--dorado);
            border-radius: 16px;
            padding: 24px 26px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 22px;
        }

        .pipeline-chart-card.chart-enter {
            animation: chartCardRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .pipeline-subcharts-grid .pipeline-chart-card.chart-enter:nth-child(1) {
            animation-delay: 0.08s;
        }

        .pipeline-subcharts-grid .pipeline-chart-card.chart-enter:nth-child(2) {
            animation-delay: 0.16s;
        }

        @keyframes chartCardRise {
            from {
                opacity: 0;
                transform: translateY(18px) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .pipeline-chart-header {
            text-align: center;
            margin-bottom: 16px;
            position: relative;
        }

        .live-sync-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--green);
            background: var(--green-soft);
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 6px;
        }

        .live-sync-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            animation: liveBlink 1.5s infinite ease-in-out;
        }

        @keyframes liveBlink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.35; transform: scale(0.8); }
        }

        .pipeline-chart-header h2 {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.01em;
        }

        .pipeline-chart-header p {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .pipeline-canvas-wrap {
            position: relative;
            width: 100%;
            height: 350px;
        }

        .pipeline-subcharts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(440px, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .pipeline-subcharts-grid .pipeline-chart-card {
            margin-bottom: 0;
        }

        .pipeline-subcharts-grid .pipeline-canvas-wrap {
            height: 270px;
        }

        @media (max-width: 600px) {
            .pipeline-subcharts-grid {
                grid-template-columns: 1fr;
            }
        }

        .secciones-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .seccion-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 3px solid var(--guinda);
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* FORMULARIO */
        .form-card {
            max-width: 780px;
            margin: 0 auto;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 3px solid var(--guinda);
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--shadow-sm);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            margin-top: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .input-control {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            color: var(--text-main);
            font-size: 0.88rem;
            outline: none;
        }

        .input-control:focus {
            background: var(--bg-card);
            border-color: var(--guinda);
            box-shadow: 0 0 0 3px var(--guinda-soft);
        }

        .checkbox-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--bg-subtle);
            cursor: pointer;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .checkbox-card input {
            width: 17px;
            height: 17px;
            accent-color: var(--guinda);
        }

        .form-actions {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-primary {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            background: var(--guinda);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: var(--guinda-dark);
        }

        /* TOAST */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast {
            padding: 12px 16px;
            border-radius: 12px;
            background: #131926;
            color: #ffffff;
            font-size: 0.84rem;
            font-weight: 600;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid var(--dorado);
        }

        .toast.success { border-left-color: #22c55e; }
        .toast.error { border-left-color: #ef4444; }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="brand">
                <img src="{{ asset('LogoTlanalapa.jpeg') }}" alt="Logo Tlanalapa">
                <div class="brand-text">
                    <h1>RETlanalapaConToDO</h1>
                    <span>Base de Datos MySQL • Control Territorial</span>
                </div>
            </div>

            <div class="header-right">
                <nav class="nav-tabs">
                    <button type="button" class="tab-btn active" data-target="pantalla-base" onclick="cambiarPantalla('pantalla-base', this)">
                        <i class="fa-solid fa-table-columns"></i>
                        <span>Base Unificada</span>
                        <span class="tab-badge" id="badgeTotalTab">0</span>
                    </button>
                    <button type="button" class="tab-btn" data-target="pantalla-secciones" onclick="cambiarPantalla('pantalla-secciones', this)">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Por Sección</span>
                    </button>
                    <button type="button" class="tab-btn" data-target="pantalla-registro" onclick="prepararNuevoRegistro(this)">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Registrar / Editar</span>
                    </button>
                </nav>

                <button type="button" id="btnThemeToggle" class="btn-theme-toggle" onclick="alternarTemaAnimado(event)" title="Cambiar tema">
                    <i class="fa-solid fa-moon" id="iconThemeToggle"></i>
                </button>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- PANTALLA 1: BASE UNIFICADA -->
        <section id="pantalla-base" class="view-section active">
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-title">Avance de Confirmación</span>
                        <div class="kpi-icon-box kpi-icon-green"><i class="fa-solid fa-chart-line"></i></div>
                    </div>
                    <div class="kpi-main-row">
                        <span class="kpi-value" id="kpiAvancePct">0%</span>
                        <span class="kpi-sub" id="kpiAvanceDetalle">0 de 0 confirmados</span>
                    </div>
                    <div class="kpi-progress">
                        <div class="kpi-progress-bar" id="kpiAvanceBar" style="width: 0%;"></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-title">Datos Incompletos</span>
                        <div class="kpi-icon-box kpi-icon-amber"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    </div>
                    <div class="kpi-main-row">
                        <span class="kpi-value" id="kpiIncompletos">0</span>
                        <span class="kpi-pill-ok" id="kpiIncompletosBadge">✓ Al 100%</span>
                    </div>
                    <span class="kpi-sub">Padrón completo en sección y teléfono</span>
                </div>

                <div class="kpi-card clickable-kpi" onclick="abrirGraficasSecciones()" title="Haz clic para ver las gráficas comparativas por sección">
                    <div class="kpi-top">
                        <span class="kpi-title">Sección Más Fuerte</span>
                        <div class="kpi-icon-box kpi-icon-guinda"><i class="fa-solid fa-trophy"></i></div>
                    </div>
                    <div class="kpi-main-row">
                        <span class="kpi-value" id="kpiSeccionFuerte">—</span>
                        <span class="kpi-sub" id="kpiSeccionesActivas">0 secciones activas</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                        <span class="kpi-sub" id="kpiSeccionFuerteDetalle">0 confirmados de 0 registrados</span>
                        <span style="font-size:0.74rem; font-weight:700; color:var(--dorado);">Ver gráficas →</span>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <div class="toolbar-wrapper">
                    <!-- FILA 1: BUSCADOR + SELECTOR DE SECCIÓN + PÍLDORAS -->
                    <div class="toolbar-row">
                        <div class="search-and-section">
                            <div class="search-box">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" id="buscadorRapido" oninput="aplicarFiltros(true)"
                                    placeholder="Buscar por nombre, sección, localidad o teléfono...">
                            </div>

                            <!-- SELECTOR PERSONALIZADO DE SECCIÓN -->
                            <div class="custom-select-wrapper" id="customSeccionDropdown">
                                <button type="button" class="custom-select-trigger" onclick="toggleSeccionMenu(event)">
                                    <span class="trigger-label">
                                        <i class="fa-solid fa-map-pin" style="color: var(--dorado);"></i>
                                        <span id="seccionSeleccionadaLabel">Todas las secciones</span>
                                    </span>
                                    <i class="fa-solid fa-chevron-down chevron"></i>
                                </button>
                                <div class="custom-select-menu" onclick="event.stopPropagation()">
                                    <div class="custom-select-search">
                                        <input type="text" id="buscadorSeccionMenu" oninput="filtrarOpcionesSeccion()" placeholder="Filtrar sección...">
                                    </div>
                                    <div class="custom-select-options" id="listaOpcionesSeccion"></div>
                                </div>
                            </div>
                        </div>

                        <div class="filter-pills">
                            <button type="button" class="pill-btn active" data-estado="todos" onclick="seleccionarEstado('todos', this)">
                                Todos ( <span id="countTodos">0</span> )
                            </button>
                            <button type="button" class="pill-btn" data-estado="confirmados" onclick="seleccionarEstado('confirmados', this)">
                                <i class="fa-solid fa-circle-check" style="color: var(--green);"></i>
                                Confirmados ( <span id="countConfirmados">0</span> )
                            </button>
                            <button type="button" class="pill-btn" data-estado="pendientes" onclick="seleccionarEstado('pendientes', this)">
                                Pendientes ( <span id="countPendientes">0</span> )
                            </button>
                            <button type="button" class="pill-btn" data-estado="incompletos" onclick="seleccionarEstado('incompletos', this)">
                                <i class="fa-solid fa-triangle-exclamation" style="color: var(--amber);"></i>
                                Incompletos ( <span id="countIncompletos">0</span> )
                            </button>
                        </div>
                    </div>

                    <!-- FILA 2: EXCEL, PDF, RESPALDAR Y RESTAURAR -->
                    <div class="toolbar-row">
                        <div class="action-tools-left">
                            <input type="file" id="inputImportarExcel" accept=".csv,.xlsx,.xls" style="display:none;" onchange="importarArchivoExcel(event)">
                            <button type="button" id="btnSubirExcel" class="tool-btn" onclick="document.getElementById('inputImportarExcel').click()">
                                <i class="fa-solid fa-file-arrow-up" style="color: var(--blue);"></i> Subir Excel
                            </button>
                            <button type="button" class="tool-btn excel" onclick="exportarExcel()">
                                <i class="fa-solid fa-file-excel"></i> Excel ( <span id="countExportExcel">0</span> )
                            </button>
                            <button type="button" class="tool-btn pdf" onclick="exportarPDF()">
                                <i class="fa-solid fa-file-pdf"></i> PDF ( <span id="countExportPdf">0</span> )
                            </button>
                        </div>

                        <div class="action-tools-right">
                            <input type="file" id="inputRestaurarJson" accept=".json" style="display:none;" onchange="restaurarRespaldoJson(event)">
                            <button type="button" class="tool-btn backup" onclick="descargarRespaldoJson()">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Respaldar
                            </button>
                            <button type="button" class="tool-btn" onclick="document.getElementById('inputRestaurarJson').click()">
                                <i class="fa-solid fa-cloud-arrow-up" style="color: var(--guinda);"></i> Restaurar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PAGINACIÓN SUPERIOR ALINEADA A LA DERECHA -->
                <div class="pagination-bar">
                    <div class="pagination-right-group">
                        <span id="infoPaginacion">Mostrando 0–0 de 0 registros</span>
                        <label style="display:inline-flex; align-items:center; gap:5px;">
                            <span>Filas:</span>
                            <select id="itemsPorPaginaSelect" onchange="cambiarItemsPorPagina()">
                                <option value="15" selected>15</option>
                                <option value="30">30</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </label>
                        <div class="pagination-controls" id="controlesPaginacion"></div>
                    </div>
                </div>

                <!-- TABLA PRINCIPAL -->
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>Dirección</th>
                                <th>Teléfono / WhatsApp</th>
                                <th>Sección</th>
                                <th>Localidad</th>
                                <th>Acciones / Confirmado</th>
                            </tr>
                        </thead>
                        <tbody id="tablaUsuariosBody">
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                    <p>Cargando padrón...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- PANTALLA 2: POR SECCIÓN Y GRÁFICAS COMPARATIVAS -->
        <section id="pantalla-secciones" class="view-section">
            <!-- GRÁFICA PRINCIPAL: CADA COLOR ES UNA SECCIÓN ELECTORAL -->
            <div class="pipeline-chart-card">
                <div class="pipeline-chart-header">
                    <span class="live-sync-badge"><span class="live-sync-dot"></span> En vivo • MySQL</span>
                    <h2>Registrados por Sección Electoral</h2>
                    <p>Cada color representa una sección y su curva asciende según el número de personas registradas</p>
                </div>
                <div class="pipeline-canvas-wrap">
                    <canvas id="graficaPrincipalSecciones"></canvas>
                </div>
            </div>

            <!-- GRÁFICAS SECUNDARIAS CON EL MISMO ESTILO -->
            <div class="pipeline-subcharts-grid">
                <div class="pipeline-chart-card">
                    <div class="pipeline-chart-header">
                        <h2>Avance de Confirmación por Sección</h2>
                        <p>Porcentaje de efectividad (%) frente al total registrado en cada sección</p>
                    </div>
                    <div class="pipeline-canvas-wrap">
                        <canvas id="graficaAvanceConfirmacion"></canvas>
                    </div>
                </div>

                <div class="pipeline-chart-card">
                    <div class="pipeline-chart-header">
                        <h2>Calidad de Datos por Sección</h2>
                        <p>Registros con teléfono completo (10 dígitos) vs. incompletos</p>
                    </div>
                    <div class="pipeline-canvas-wrap">
                        <canvas id="graficaCalidadDatos"></canvas>
                    </div>
                </div>
            </div>

            <!-- TARJETAS INDIVIDUALES POR SECCIÓN -->
            <div class="secciones-grid" id="contenedorSecciones"></div>
        </section>

        <!-- PANTALLA 3: REGISTRAR / EDITAR -->
        <section id="pantalla-registro" class="view-section">
            <div class="form-card">
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color); padding-bottom:14px;">
                    <h2 style="font-size:1.05rem; font-weight:800; color:var(--guinda);" id="tituloFormulario">
                        Registrar Nuevo Ciudadano
                    </h2>
                    <button type="button" class="tool-btn" onclick="cancelarEdicion()">
                        <i class="fa-solid fa-arrow-left"></i> Volver
                    </button>
                </div>

                <form id="formUsuario" onsubmit="guardarUsuario(event)">
                    <input type="hidden" id="usuarioId" value="">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nombre">Nombre(s) *</label>
                            <input type="text" id="nombre" class="input-control" required placeholder="Ej. ANABEL">
                        </div>

                        <div class="form-group">
                            <label for="apellidoPaterno">Apellido Paterno *</label>
                            <input type="text" id="apellidoPaterno" class="input-control" required placeholder="Ej. AMBRIZ">
                        </div>

                        <div class="form-group">
                            <label for="apellidoMaterno">Apellido Materno</label>
                            <input type="text" id="apellidoMaterno" class="input-control" placeholder="Ej. DÁVILA">
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono / WhatsApp (10 dígitos)</label>
                            <input type="tel" id="telefono" class="input-control" maxlength="15" placeholder="Ej. 7911022493">
                        </div>

                        <div class="form-group">
                            <label for="seccion">Sección *</label>
                            <input type="text" id="seccion" class="input-control" required placeholder="Ej. 1396">
                        </div>

                        <div class="form-group">
                            <label for="localidad">Localidad *</label>
                            <input type="text" id="localidad" class="input-control" required value="Tlanalapa">
                        </div>

                        <div class="form-group full-width">
                            <label for="direccion">Dirección</label>
                            <input type="text" id="direccion" class="input-control" placeholder="Ej. Centro Tlanalapa">
                        </div>

                        <div class="form-group full-width">
                            <label class="checkbox-card">
                                <input type="checkbox" id="confirmado">
                                <span>Marcar ciudadano como Confirmado</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" class="tool-btn" onclick="cancelarEdicion()">Cancelar</button>
                        <button type="submit" id="btnGuardarUsuario" class="btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> <span id="textoBtnGuardar">Guardar Registro</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    <script>
        let usuariosData = [];
        let usuariosFiltrados = [];
        let estadoFiltroActual = 'todos';
        let seccionFiltroActual = '';
        let paginaActual = 1;
        let itemsPorPagina = 15;
        let animacionFila = null;

        let chartPrincipal = null;
        let chartAvance = null;
        let chartCalidad = null;
        let ultimaFirmaDatos = '';

        /* Catálogo base completo de secciones electorales de Tlanalapa */
        const SECCIONES_BASE_TLANALAPA = ['1396', '1397', '1398', '1399', '1400', '1401'];

        /* Paleta de colores distintivos por sección electoral */
        const PALETA_SECCIONES = [
            { border: '#4f86f7', top: 'rgba(79, 134, 247, 0.32)', bottom: 'rgba(79, 134, 247, 0.02)' },   // Azul
            { border: '#4ade80', top: 'rgba(74, 222, 128, 0.32)', bottom: 'rgba(74, 222, 128, 0.02)' },   // Verde
            { border: '#BC955C', top: 'rgba(188, 149, 92, 0.32)', bottom: 'rgba(188, 149, 92, 0.02)' },   // Dorado
            { border: '#f43f5e', top: 'rgba(244, 63, 94, 0.30)',  bottom: 'rgba(244, 63, 94, 0.02)' },    // Guinda / Coral
            { border: '#a855f7', top: 'rgba(168, 85, 247, 0.30)', bottom: 'rgba(168, 85, 247, 0.02)' },   // Púrpura
            { border: '#06b6d4', top: 'rgba(6, 182, 212, 0.30)',  bottom: 'rgba(6, 182, 212, 0.02)' },    // Cian
            { border: '#f97316', top: 'rgba(249, 115, 22, 0.30)', bottom: 'rgba(249, 115, 22, 0.02)' },   // Naranja
            { border: '#eab308', top: 'rgba(234, 179, 8, 0.30)',  bottom: 'rgba(234, 179, 8, 0.02)' }     // Ámbar
        ];

        const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

        /* HELPERS DE CAMPOS (SOPORTA CAMELCASE Y SNAKE_CASE) */
        const getPaterno = (u) => String(u.apellidoPaterno ?? u.apellido_paterno ?? '').trim();
        const getMaterno = (u) => String(u.apellidoMaterno ?? u.apellido_materno ?? '').trim();

        document.addEventListener('DOMContentLoaded', () => {
            inicializarTema();
            cargarUsuarios();

            /* Sincronización automática en tiempo real cada 8 segundos */
            setInterval(() => {
                if (!document.hidden) {
                    cargarUsuarios(true);
                }
            }, 8000);

            document.addEventListener('click', () => {
                document.getElementById('customSeccionDropdown')?.classList.remove('open');
            });
        });

        /* TEMA CON ANIMACIÓN CIRCULAR EXPANSIVA */
        function inicializarTema() {
            if (localStorage.getItem('retlanalapa_theme') === 'dark') {
                document.body.classList.add('dark-mode');
                document.getElementById('iconThemeToggle').className = 'fa-solid fa-sun';
            }
        }

        function aplicarCambioDeClaseTema() {
            const dark = document.body.classList.toggle('dark-mode');
            localStorage.setItem('retlanalapa_theme', dark ? 'dark' : 'light');
            document.getElementById('iconThemeToggle').className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            if (document.getElementById('pantalla-secciones')?.classList.contains('active')) {
                actualizarGraficasEnTiempoReal(true);
            }
        }

        function alternarTemaAnimado(event) {
            if (!document.startViewTransition || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                aplicarCambioDeClaseTema();
                return;
            }

            const x = event?.clientX ?? window.innerWidth - 40;
            const y = event?.clientY ?? 30;
            const endRadius = Math.hypot(
                Math.max(x, window.innerWidth - x),
                Math.max(y, window.innerHeight - y)
            );

            const transition = document.startViewTransition(() => {
                aplicarCambioDeClaseTema();
            });

            transition.ready.then(() => {
                document.documentElement.animate(
                    {
                        clipPath: [
                            `circle(0px at ${x}px ${y}px)`,
                            `circle(${endRadius}px at ${x}px ${y}px)`
                        ]
                    },
                    {
                        duration: 450,
                        easing: 'ease-in-out',
                        pseudoElement: '::view-transition-new(root)'
                    }
                );
            });
        }

        /* NAVEGACIÓN */
        function cambiarPantalla(idPantalla, btnElement = null) {
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
            document.getElementById(idPantalla)?.classList.add('active');

            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            if (btnElement) {
                btnElement.classList.add('active');
            } else {
                document.querySelector(`.tab-btn[data-target="${idPantalla}"]`)?.classList.add('active');
            }

            if (idPantalla === 'pantalla-secciones') {
                animarEntradaSecciones();
            }
        }

        function abrirGraficasSecciones() {
            cambiarPantalla('pantalla-secciones');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function animarEntradaSecciones() {
            renderizarSecciones();

            document.querySelectorAll('#pantalla-secciones .pipeline-chart-card').forEach(card => {
                card.classList.remove('chart-enter');
                void card.offsetWidth;
                card.classList.add('chart-enter');
            });

            requestAnimationFrame(() => {
                actualizarGraficasEnTiempoReal(true);
            });
        }

        /* CARGA Y SINCRONIZACIÓN DE DATOS */
        async function cargarUsuarios(silencioso = false) {
            try {
                const res = await fetch('/usuarios', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('Error al cargar usuarios');
                const data = await res.json();
                const nuevosDatos = Array.isArray(data) ? data : (data.data || []);

                const nuevaFirma = JSON.stringify(nuevosDatos);
                if (silencioso && nuevaFirma === ultimaFirmaDatos) {
                    return;
                }

                usuariosData = nuevosDatos;
                ultimaFirmaDatos = nuevaFirma;
                refrescarTodaLaVista();
            } catch (error) {
                console.error(error);
                if (!silencioso) {
                    mostrarToast('No se pudieron cargar los datos de MySQL.', 'error');
                }
            }
        }

        function refrescarTodaLaVista() {
            ultimaFirmaDatos = JSON.stringify(usuariosData);
            actualizarKPIsYContadores();
            renderizarOpcionesSeccion();
            aplicarFiltros(false);
            renderizarSecciones();
            actualizarGraficasEnTiempoReal(false);
        }

        function esIncompleto(u) {
            const sec = String(u.seccion || '').trim();
            const tel = String(u.telefono || '').replace(/\D+/g, '');
            return sec === '' || tel.length < 10;
        }

        function obtenerResumenPorTodasLasSecciones() {
            const mapaSec = {};

            /* Inicializar siempre todas las secciones base de Tlanalapa */
            SECCIONES_BASE_TLANALAPA.forEach(sec => {
                mapaSec[sec] = {
                    seccion: sec,
                    total: 0,
                    confirmados: 0,
                    pendientes: 0,
                    completos: 0,
                    incompletos: 0,
                    porcentajeAvance: 0
                };
            });

            usuariosData.forEach(u => {
                const s = String(u.seccion || 'Sin sec.').trim();
                if (!mapaSec[s]) {
                    mapaSec[s] = {
                        seccion: s,
                        total: 0,
                        confirmados: 0,
                        pendientes: 0,
                        completos: 0,
                        incompletos: 0,
                        porcentajeAvance: 0
                    };
                }
                mapaSec[s].total++;
                if (u.confirmado) mapaSec[s].confirmados++;
                else mapaSec[s].pendientes++;

                if (esIncompleto(u)) mapaSec[s].incompletos++;
                else mapaSec[s].completos++;
            });

            Object.values(mapaSec).forEach(item => {
                item.porcentajeAvance = item.total > 0
                    ? Math.round((item.confirmados / item.total) * 100)
                    : 0;
            });

            return Object.values(mapaSec).sort((a, b) =>
                a.seccion.localeCompare(b.seccion, undefined, { numeric: true })
            );
        }

        function actualizarKPIsYContadores() {
            const total = usuariosData.length;
            const confirmados = usuariosData.filter(u => Boolean(u.confirmado)).length;
            const pendientes = total - confirmados;
            const incompletos = usuariosData.filter(esIncompleto).length;

            document.getElementById('badgeTotalTab').textContent = total;
            document.getElementById('countTodos').textContent = total;
            document.getElementById('countConfirmados').textContent = confirmados;
            document.getElementById('countPendientes').textContent = pendientes;
            document.getElementById('countIncompletos').textContent = incompletos;

            const pct = total > 0 ? Math.round((confirmados / total) * 100) : 0;
            document.getElementById('kpiAvancePct').textContent = `${pct}%`;
            document.getElementById('kpiAvanceDetalle').textContent = `${confirmados} de ${total} confirmados`;
            document.getElementById('kpiAvanceBar').style.width = `${pct}%`;

            document.getElementById('kpiIncompletos').textContent = incompletos;
            const badgeInc = document.getElementById('kpiIncompletosBadge');
            if (incompletos === 0) {
                badgeInc.className = 'kpi-pill-ok';
                badgeInc.textContent = '✓ Al 100%';
            } else {
                badgeInc.className = 'kpi-pill-warn';
                badgeInc.textContent = `${incompletos} por revisar`;
            }

            const todasLasSecciones = obtenerResumenPorTodasLasSecciones();
            const activas = todasLasSecciones.filter(s => s.total > 0);
            const ordenadasPorFuerza = [...activas].sort((a, b) =>
                (b.confirmados - a.confirmados) || (b.total - a.total) || a.seccion.localeCompare(b.seccion, undefined, { numeric: true })
            );

            document.getElementById('kpiSeccionesActivas').textContent = `${activas.length} de ${todasLasSecciones.length} secciones`;

            if (ordenadasPorFuerza.length > 0) {
                const top = ordenadasPorFuerza[0];
                document.getElementById('kpiSeccionFuerte').textContent = `Sec. ${top.seccion}`;
                document.getElementById('kpiSeccionFuerteDetalle').textContent =
                    `${top.confirmados} confirmados de ${top.total} registrados`;
            } else {
                document.getElementById('kpiSeccionFuerte').textContent = '—';
                document.getElementById('kpiSeccionFuerteDetalle').textContent = 'Sin secciones registradas';
            }
        }

        /* SELECTOR PERSONALIZADO DE SECCIÓN */
        function toggleSeccionMenu(event) {
            event.stopPropagation();
            const wrapper = document.getElementById('customSeccionDropdown');
            wrapper.classList.toggle('open');
            if (wrapper.classList.contains('open')) {
                const input = document.getElementById('buscadorSeccionMenu');
                input.value = '';
                filtrarOpcionesSeccion();
                setTimeout(() => input.focus(), 50);
            }
        }

        function renderizarOpcionesSeccion() {
            const listaSec = obtenerResumenPorTodasLasSecciones();
            const contenedor = document.getElementById('listaOpcionesSeccion');

            let html = `
                <div class="custom-option ${seccionFiltroActual === '' ? 'selected' : ''}"
                     data-label="todas" onclick="seleccionarSeccionFiltro('')">
                    <span>Todas las secciones</span>
                    <span class="opt-count">${usuariosData.length}</span>
                </div>
            `;

            html += listaSec.map(item => `
                <div class="custom-option ${seccionFiltroActual === item.seccion ? 'selected' : ''}"
                     data-label="sec ${escapeHtml(item.seccion.toLowerCase())}" onclick="seleccionarSeccionFiltro('${escapeHtml(item.seccion)}')">
                    <span>Sec. ${escapeHtml(item.seccion)}</span>
                    <span class="opt-count">${item.total}</span>
                </div>
            `).join('');

            contenedor.innerHTML = html;
        }

        function filtrarOpcionesSeccion() {
            const q = normalizarTexto(document.getElementById('buscadorSeccionMenu').value);
            document.querySelectorAll('#listaOpcionesSeccion .custom-option').forEach(opt => {
                const lbl = opt.getAttribute('data-label') || '';
                opt.style.display = lbl.includes(q) ? 'flex' : 'none';
            });
        }

        function seleccionarSeccionFiltro(seccion) {
            seccionFiltroActual = seccion;
            document.getElementById('seccionSeleccionadaLabel').textContent =
                seccion ? `Sección ${seccion}` : 'Todas las secciones';
            document.getElementById('customSeccionDropdown').classList.remove('open');
            renderizarOpcionesSeccion();
            aplicarFiltros(true);
        }

        /* FILTROS Y PÍLDORAS */
        function seleccionarEstado(estado, btn) {
            estadoFiltroActual = estado;
            document.querySelectorAll('.pill-btn').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            aplicarFiltros(true);
        }

        function aplicarFiltros(resetPagina = true) {
            const q = normalizarTexto(document.getElementById('buscadorRapido').value);

            usuariosFiltrados = usuariosData.filter(u => {
                if (seccionFiltroActual && String(u.seccion || '').trim() !== seccionFiltroActual) {
                    return false;
                }

                const conf = Boolean(u.confirmado);
                if (estadoFiltroActual === 'confirmados' && !conf) return false;
                if (estadoFiltroActual === 'pendientes' && conf) return false;
                if (estadoFiltroActual === 'incompletos' && !esIncompleto(u)) return false;

                if (!q) return true;

                const textoFila = normalizarTexto([
                    u.nombre,
                    getPaterno(u),
                    getMaterno(u),
                    u.direccion,
                    u.telefono,
                    u.seccion,
                    u.localidad
                ].join(' '));

                return textoFila.includes(q);
            });

            document.getElementById('countExportExcel').textContent = usuariosFiltrados.length;
            document.getElementById('countExportPdf').textContent = usuariosFiltrados.length;

            if (resetPagina) paginaActual = 1;
            renderizarTabla();
        }

        /* PAGINACIÓN Y TABLA */
        function cambiarItemsPorPagina() {
            itemsPorPagina = parseInt(document.getElementById('itemsPorPaginaSelect').value, 10) || 15;
            paginaActual = 1;
            renderizarTabla();
        }

        function irAPagina(p) {
            const totalPaginas = Math.max(1, Math.ceil(usuariosFiltrados.length / itemsPorPagina));
            paginaActual = Math.min(Math.max(1, p), totalPaginas);
            renderizarTabla();
        }

        function renderizarTabla() {
            const tbody = document.getElementById('tablaUsuariosBody');
            const total = usuariosFiltrados.length;
            const totalPaginas = Math.max(1, Math.ceil(total / itemsPorPagina));

            if (paginaActual > totalPaginas) paginaActual = totalPaginas;

            const inicio = (paginaActual - 1) * itemsPorPagina;
            const fin = Math.min(inicio + itemsPorPagina, total);
            const items = usuariosFiltrados.slice(inicio, fin);

            document.getElementById('infoPaginacion').textContent = total === 0
                ? 'Mostrando 0–0 de 0 registros'
                : `Mostrando ${inicio + 1}–${fin} de ${total} registros`;

            renderizarControlesPaginacion(totalPaginas);

            if (items.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="fa-solid fa-folder-open" style="font-size:1.8rem; margin-bottom:8px;"></i>
                            <p>No hay registros que coincidan con el filtro seleccionado.</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = items.map(u => {
                const paterno = getPaterno(u);
                const materno = getMaterno(u);
                const telLimpio = String(u.telefono || '').replace(/\D+/g, '');
                const waLink = telLimpio.length >= 10
                    ? `<a href="https://wa.me/52${telLimpio}" target="_blank" rel="noopener" class="btn-whatsapp" title="Enviar WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>`
                    : '';
                const conf = Boolean(u.confirmado);
                const animClass = (animacionFila && animacionFila.id === u.id)
                    ? (animacionFila.estado ? 'animar-confirmado' : 'animar-desconfirmado')
                    : '';

                return `
                    <tr>
                        <td style="font-weight:700;">${escapeHtml(u.nombre || '')}</td>
                        <td>${paterno ? escapeHtml(paterno) : '-'}</td>
                        <td>${materno ? escapeHtml(materno) : '-'}</td>
                        <td class="td-direccion">${escapeHtml(u.direccion || '')}</td>
                        <td>
                            <div class="phone-cell">
                                <span>${telLimpio ? escapeHtml(telLimpio) : '<span style="color:var(--text-muted);font-weight:400;">Sin teléfono</span>'}</span>
                                ${waLink}
                            </div>
                        </td>
                        <td><span class="badge-seccion">Sec. ${escapeHtml(u.seccion || 'N/A')}</span></td>
                        <td>${escapeHtml(u.localidad || '')}</td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn-editar-pill" onclick="editarUsuario(${u.id})">
                                    <i class="fa-solid fa-pen"></i> Editar
                                </button>
                                <button type="button" class="btn-eliminar-sq" title="Eliminar" onclick="eliminarUsuario(${u.id})">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                                <button type="button"
                                    class="btn-check-circle ${conf ? 'confirmado' : ''} ${animClass}"
                                    title="${conf ? 'Confirmado (clic para quitar)' : 'Marcar como confirmado'}"
                                    onclick="toggleConfirmado(${u.id}, this)">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function renderizarControlesPaginacion(totalPaginas) {
            const cont = document.getElementById('controlesPaginacion');
            if (totalPaginas <= 1) {
                cont.innerHTML = '';
                return;
            }

            let html = `<button type="button" class="page-btn" ${paginaActual === 1 ? 'disabled' : ''} onclick="irAPagina(${paginaActual - 1})"><i class="fa-solid fa-chevron-left"></i></button>`;
            const inicio = Math.max(1, paginaActual - 2);
            const fin = Math.min(totalPaginas, paginaActual + 2);

            for (let i = inicio; i <= fin; i++) {
                html += `<button type="button" class="page-btn ${i === paginaActual ? 'active' : ''}" onclick="irAPagina(${i})">${i}</button>`;
            }

            html += `<button type="button" class="page-btn" ${paginaActual === totalPaginas ? 'disabled' : ''} onclick="irAPagina(${paginaActual + 1})"><i class="fa-solid fa-chevron-right"></i></button>`;
            cont.innerHTML = html;
        }

        /* CAMBIO RÁPIDO DE CONFIRMADO EN UN CLIC CON ANIMACIÓN */
        async function toggleConfirmado(id, btn) {
            btn.disabled = true;
            btn.classList.add('is-loading');

            try {
                const res = await fetch(`/usuarios/${id}/toggle-confirmado`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept': 'application/json'
                    }
                });

                if (!res.ok) throw new Error('Error al confirmar');
                const data = await res.json();

                if (data.ok) {
                    const item = usuariosData.find(u => u.id === id);
                    if (item) item.confirmado = data.confirmado;

                    animacionFila = { id, estado: Boolean(data.confirmado) };
                    refrescarTodaLaVista();
                    setTimeout(() => { animacionFila = null; }, 600);

                    mostrarToast(
                        data.confirmado ? 'Ciudadano confirmado correctamente' : 'Confirmación retirada',
                        'success'
                    );
                }
            } catch (error) {
                console.error(error);
                btn.classList.remove('is-loading');
                btn.disabled = false;
                mostrarToast('No se pudo cambiar el estado.', 'error');
            }
        }

        /* GRÁFICAS ESTILO PIPELINE: CADA SECCIÓN CON SU COLOR Y ANIMACIÓN AL ABRIR */
        const etiquetasExtremosPlugin = {
            id: 'etiquetasExtremosPipeline',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                const isDark = document.body.classList.contains('dark-mode');
                const sufijo = chart.options?.plugins?.etiquetasExtremosPipeline?.sufijo || '';
                const soloFinal = chart.options?.plugins?.etiquetasExtremosPipeline?.soloFinal || false;

                ctx.save();
                ctx.font = '700 12px "Segoe UI", sans-serif';
                ctx.fillStyle = isDark ? '#f8fafc' : '#1e293b';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';

                const posicionesUsadas = [];

                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    const meta = chart.getDatasetMeta(datasetIndex);
                    if (meta.hidden || !meta.data.length) return;

                    const puntos = meta.data;
                    const indicesAMostrar = soloFinal
                        ? [puntos.length - 1]
                        : (puntos.length === 1 ? [0] : [0, puntos.length - 1]);

                    indicesAMostrar.forEach((idx) => {
                        const punto = puntos[idx];
                        const valor = dataset.data[idx];
                        if (punto && valor !== null && valor !== undefined) {
                            let yPos = punto.y - 8;
                            while (posicionesUsadas.some(p => Math.abs(p.x - punto.x) < 18 && Math.abs(p.y - yPos) < 13)) {
                                yPos -= 13;
                            }
                            posicionesUsadas.push({ x: punto.x, y: yPos });
                            ctx.fillText(`${valor}${sufijo}`, punto.x, yPos);
                        }
                    });
                });

                ctx.restore();
            }
        };

        function crearGradienteArea(ctx, chartArea, colorRgbaTop, colorRgbaBottom) {
            if (!chartArea) return colorRgbaTop;
            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
            gradient.addColorStop(0, colorRgbaTop);
            gradient.addColorStop(1, colorRgbaBottom);
            return gradient;
        }

        function crearConfigPipeline(labels, seriesConfig, opcionesExtra = {}) {
            const isDark = document.body.classList.contains('dark-mode');
            const textColor = isDark ? '#e2e8f0' : '#334155';
            const mutedColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(15, 23, 42, 0.12)';
            const sufijo = opcionesExtra.sufijo || '';
            const unidadTooltip = opcionesExtra.unidadTooltip || 'personas';
            const soloFinal = Boolean(opcionesExtra.soloFinal);

            return {
                type: 'line',
                data: {
                    labels,
                    datasets: seriesConfig.map(s => ({
                        label: s.label,
                        data: s.data,
                        borderColor: s.borderColor,
                        borderWidth: 2.8,
                        borderDash: s.borderDash || [],
                        tension: 0,
                        fill: 'origin',
                        backgroundColor: (context) => {
                            const { ctx, chartArea } = context.chart;
                            return crearGradienteArea(ctx, chartArea, s.fillTop, s.fillBottom);
                        },
                        pointRadius: (ctx) => {
                            const last = ctx.dataset.data.length - 1;
                            if (soloFinal) return ctx.dataIndex === last ? 4 : 0;
                            return (ctx.dataIndex === 0 || ctx.dataIndex === last) ? 3.5 : 0;
                        },
                        pointHoverRadius: 6,
                        pointBackgroundColor: s.borderColor,
                        pointBorderColor: isDark ? '#131926' : '#ffffff',
                        pointBorderWidth: 1.5
                    }))
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 950,
                        easing: 'easeOutQuart'
                    },
                    animations: {
                        y: {
                            from: (ctx) => {
                                if (ctx.type === 'data' && ctx.mode === 'default') {
                                    const yScale = ctx.chart.scales.y;
                                    return yScale ? yScale.getPixelForValue(0) : 0;
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    layout: {
                        padding: { top: 30, right: 20, left: 6, bottom: 4 }
                    },
                    plugins: {
                        etiquetasExtremosPipeline: { sufijo, soloFinal },
                        legend: {
                            display: true,
                            position: 'right',
                            align: 'center',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 10,
                                boxHeight: 10,
                                padding: 16,
                                color: textColor,
                                font: {
                                    size: 12,
                                    weight: '600',
                                    family: "'Segoe UI', sans-serif"
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#0f172a' : '#1e293b',
                            titleColor: '#ffffff',
                            bodyColor: '#f1f5f9',
                            borderColor: '#BC955C',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.y}${sufijo} ${unidadTooltip}`.trim()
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
                                color: textColor,
                                font: {
                                    size: 12,
                                    weight: '600'
                                },
                                padding: 8
                            }
                        },
                        y: {
                            beginAtZero: true,
                            max: opcionesExtra.maxY || undefined,
                            grace: opcionesExtra.maxY ? undefined : '18%',
                            border: {
                                display: false,
                                dash: [3, 4]
                            },
                            grid: {
                                color: gridColor,
                                tickBorderDash: [3, 4]
                            },
                            ticks: {
                                precision: 0,
                                color: mutedColor,
                                callback: (val) => `${val}${sufijo}`,
                                font: {
                                    size: 11,
                                    weight: '600'
                                },
                                padding: 10
                            }
                        }
                    }
                },
                plugins: [etiquetasExtremosPlugin]
            };
        }

        function actualizarGraficasEnTiempoReal(forzarReconstruccion = false) {
            if (typeof Chart === 'undefined') return;

            const listaSec = obtenerResumenPorTodasLasSecciones();
            const etiquetasSec = listaSec.map(x => `Sec. ${x.seccion}`);

            /* Series individuales por sección (cada sección = 1 color, sube de 0 hasta sus registrados) */
            const etapasSeccion = ['Base (0)', 'Confirmados', 'Total Registrados'];
            const seriesPorSeccion = listaSec.map((secItem, idx) => {
                const color = PALETA_SECCIONES[idx % PALETA_SECCIONES.length];
                return {
                    label: `Sec. ${secItem.seccion}`,
                    data: [0, secItem.confirmados, secItem.total],
                    borderColor: color.border,
                    fillTop: color.top,
                    fillBottom: color.bottom
                };
            });

            const datosAvancePct = listaSec.map(x => x.porcentajeAvance);
            const datosCompletos = listaSec.map(x => x.completos);
            const datosIncompletos = listaSec.map(x => x.incompletos);

            if (forzarReconstruccion) {
                if (chartPrincipal) { chartPrincipal.destroy(); chartPrincipal = null; }
                if (chartAvance) { chartAvance.destroy(); chartAvance = null; }
                if (chartCalidad) { chartCalidad.destroy(); chartCalidad = null; }
            }

            /* 1. GRÁFICA PRINCIPAL: CADA COLOR REPRESENTA UNA SECCIÓN ELECTORAL */
            const ctxPrincipal = document.getElementById('graficaPrincipalSecciones')?.getContext('2d');
            if (ctxPrincipal) {
                if (chartPrincipal && chartPrincipal.data.datasets.length === seriesPorSeccion.length) {
                    seriesPorSeccion.forEach((s, idx) => {
                        chartPrincipal.data.datasets[idx].label = s.label;
                        chartPrincipal.data.datasets[idx].data = s.data;
                    });
                    chartPrincipal.update();
                } else {
                    if (chartPrincipal) chartPrincipal.destroy();
                    chartPrincipal = new Chart(
                        ctxPrincipal,
                        crearConfigPipeline(etapasSeccion, seriesPorSeccion, {
                            unidadTooltip: 'personas',
                            soloFinal: true
                        })
                    );
                }
            }

            /* 2. GRÁFICA INFERIOR IZQUIERDA: AVANCE DE CONFIRMACIÓN (%) POR SECCIÓN */
            const ctxAvance = document.getElementById('graficaAvanceConfirmacion')?.getContext('2d');
            if (ctxAvance) {
                if (chartAvance) {
                    chartAvance.data.labels = etiquetasSec;
                    chartAvance.data.datasets[0].data = datosAvancePct;
                    chartAvance.update();
                } else {
                    chartAvance = new Chart(ctxAvance, crearConfigPipeline(
                        etiquetasSec,
                        [
                            {
                                label: '% Confirmado',
                                data: datosAvancePct,
                                borderColor: '#38bdf8',
                                fillTop: 'rgba(56, 189, 248, 0.34)',
                                fillBottom: 'rgba(56, 189, 248, 0.02)'
                            }
                        ],
                        { sufijo: '%', unidadTooltip: 'de avance', maxY: 100 }
                    ));
                }
            }

            /* 3. GRÁFICA INFERIOR DERECHA: CALIDAD DE DATOS POR SECCIÓN */
            const ctxCalidad = document.getElementById('graficaCalidadDatos')?.getContext('2d');
            if (ctxCalidad) {
                if (chartCalidad) {
                    chartCalidad.data.labels = etiquetasSec;
                    chartCalidad.data.datasets[0].data = datosCompletos;
                    chartCalidad.data.datasets[1].data = datosIncompletos;
                    chartCalidad.update();
                } else {
                    chartCalidad = new Chart(ctxCalidad, crearConfigPipeline(
                        etiquetasSec,
                        [
                            {
                                label: 'Datos Completos',
                                data: datosCompletos,
                                borderColor: '#22c55e',
                                fillTop: 'rgba(34, 197, 94, 0.32)',
                                fillBottom: 'rgba(34, 197, 94, 0.02)'
                            },
                            {
                                label: 'Incompletos',
                                data: datosIncompletos,
                                borderColor: '#f59e0b',
                                fillTop: 'rgba(245, 158, 11, 0.30)',
                                fillBottom: 'rgba(245, 158, 11, 0.02)'
                            }
                        ]
                    ));
                }
            }
        }

        /* VISTA POR SECCIÓN (TARJETAS CON EL COLOR DE SU SECCIÓN) */
        function renderizarSecciones() {
            const cont = document.getElementById('contenedorSecciones');
            const lista = obtenerResumenPorTodasLasSecciones();

            cont.innerHTML = lista.map((item, idx) => {
                const color = PALETA_SECCIONES[idx % PALETA_SECCIONES.length];
                return `
                    <div class="seccion-card" style="border-top-color: ${color.border};">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <strong style="font-size:1.05rem; color:var(--text-main); display:inline-flex; align-items:center; gap:8px;">
                                <span style="width:10px; height:10px; border-radius:50%; background:${color.border}; display:inline-block;"></span>
                                Sección ${escapeHtml(item.seccion)}
                            </strong>
                            <span class="badge-seccion">${item.total} reg.</span>
                        </div>
                        <div class="kpi-progress">
                            <div class="kpi-progress-bar" style="width:${item.porcentajeAvance}%; background:${color.border};"></div>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:0.8rem; color:var(--text-muted);">
                            <span>✓ ${item.confirmados} confirmados</span>
                            <span>${item.porcentajeAvance}% avance</span>
                        </div>
                        <button type="button" class="tool-btn" style="justify-content:center;" onclick="verSeccionEnBase('${escapeHtml(item.seccion)}')">
                            <i class="fa-solid fa-eye"></i> Filtrar esta sección
                        </button>
                    </div>
                `;
            }).join('');
        }

        function verSeccionEnBase(seccion) {
            seleccionarSeccionFiltro(seccion);
            cambiarPantalla('pantalla-base');
        }

        /* CREAR, EDITAR Y ELIMINAR */
        function prepararNuevoRegistro(btn = null) {
            document.getElementById('formUsuario').reset();
            document.getElementById('usuarioId').value = '';
            document.getElementById('localidad').value = 'Tlanalapa';
            document.getElementById('tituloFormulario').textContent = 'Registrar Nuevo Ciudadano';
            document.getElementById('textoBtnGuardar').textContent = 'Guardar Registro';
            cambiarPantalla('pantalla-registro', btn);
        }

        function editarUsuario(id) {
            const u = usuariosData.find(x => x.id === id);
            if (!u) return;

            document.getElementById('usuarioId').value = u.id;
            document.getElementById('nombre').value = u.nombre || '';
            document.getElementById('apellidoPaterno').value = getPaterno(u);
            document.getElementById('apellidoMaterno').value = getMaterno(u);
            document.getElementById('telefono').value = u.telefono || '';
            document.getElementById('seccion').value = u.seccion || '';
            document.getElementById('localidad').value = u.localidad || 'Tlanalapa';
            document.getElementById('direccion').value = u.direccion || '';
            document.getElementById('confirmado').checked = Boolean(u.confirmado);

            document.getElementById('tituloFormulario').textContent = `Editando Registro #${u.id}`;
            document.getElementById('textoBtnGuardar').textContent = 'Actualizar Registro';
            cambiarPantalla('pantalla-registro');
        }

        function cancelarEdicion() {
            document.getElementById('formUsuario').reset();
            document.getElementById('usuarioId').value = '';
            cambiarPantalla('pantalla-base');
        }

        async function guardarUsuario(event, forzarDuplicado = false) {
            if (event) event.preventDefault();

            const id = document.getElementById('usuarioId').value;
            const esEdicion = Boolean(id);
            const btn = document.getElementById('btnGuardarUsuario');

            const payload = {
                nombre: document.getElementById('nombre').value.trim().toUpperCase(),
                apellidoPaterno: document.getElementById('apellidoPaterno').value.trim().toUpperCase(),
                apellidoMaterno: document.getElementById('apellidoMaterno').value.trim().toUpperCase(),
                telefono: document.getElementById('telefono').value.replace(/\D+/g, ''),
                seccion: document.getElementById('seccion').value.trim(),
                localidad: document.getElementById('localidad').value.trim(),
                direccion: document.getElementById('direccion').value.trim(),
                confirmado: document.getElementById('confirmado').checked,
                forzar_duplicado: forzarDuplicado
            };

            btn.disabled = true;

            try {
                const res = await fetch(esEdicion ? `/usuarios/${id}` : '/usuarios', {
                    method: esEdicion ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                if (res.status === 409) {
                    const info = await res.json();
                    btn.disabled = false;
                    if (confirm(`${info.message}\n\n¿Deseas registrarlo de todas formas?`)) {
                        return guardarUsuario(null, true);
                    }
                    return;
                }

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'Error al guardar');
                }

                await cargarUsuarios();
                cancelarEdicion();
                mostrarToast(esEdicion ? 'Registro actualizado' : 'Registro guardado en MySQL', 'success');
            } catch (error) {
                console.error(error);
                mostrarToast(error.message || 'Error al guardar el registro.', 'error');
            } finally {
                btn.disabled = false;
            }
        }

        async function eliminarUsuario(id) {
            const u = usuariosData.find(x => x.id === id);
            const nombre = u ? `${u.nombre} ${getPaterno(u)}` : `#${id}`;
            if (!confirm(`¿Eliminar a ${nombre} del padrón?`)) return;

            try {
                const res = await fetch(`/usuarios/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) throw new Error('Error al eliminar');

                usuariosData = usuariosData.filter(x => x.id !== id);
                refrescarTodaLaVista();
                mostrarToast('Registro eliminado.', 'success');
            } catch (error) {
                mostrarToast('No se pudo eliminar el registro.', 'error');
            }
        }

        /* EXPORTACIÓN EXCEL (.XLSX PLANO SIN ESTILIZADO) */
        function exportarExcel() {
            if (usuariosFiltrados.length === 0) {
                mostrarToast('No hay registros para exportar.', 'error');
                return;
            }

            if (typeof XLSX === 'undefined') {
                mostrarToast('No se cargó la librería de Excel. Revisa tu conexión.', 'error');
                return;
            }

            const encabezados = [
                'Nombre',
                'Apellido Paterno',
                'Apellido Materno',
                'Dirección',
                'Teléfono',
                'Sección',
                'Localidad',
                'Confirmado'
            ];

            const filas = usuariosFiltrados.map(u => [
                u.nombre || '',
                getPaterno(u),
                getMaterno(u),
                u.direccion || '',
                u.telefono || '',
                u.seccion || '',
                u.localidad || '',
                u.confirmado ? 'SÍ' : 'NO'
            ]);

            const hoja = XLSX.utils.aoa_to_sheet([encabezados, ...filas]);
            const libro = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(libro, hoja, 'Padron');

            const sufijoSeccion = seccionFiltroActual ? `_Sec${seccionFiltroActual}` : '';
            const fecha = new Date().toISOString().slice(0, 10);
            XLSX.writeFile(libro, `RETlanalapa_Padron${sufijoSeccion}_${fecha}.xlsx`);

            mostrarToast(`Excel descargado (${usuariosFiltrados.length} registros).`, 'success');
        }

        /* IMPORTACIÓN MASIVA DESDE EXCEL (.XLSX / .XLS / .CSV) */
        async function importarArchivoExcel(event) {
            const file = event.target.files?.[0];
            if (!file) return;

            if (typeof XLSX === 'undefined') {
                mostrarToast('No se cargó el lector de Excel. Revisa tu conexión.', 'error');
                event.target.value = '';
                return;
            }

            const btnSubir = document.getElementById('btnSubirExcel');
            const textoOriginal = btnSubir.innerHTML;
            btnSubir.disabled = true;
            btnSubir.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Procesando...';

            try {
                const buffer = await file.arrayBuffer();
                const workbook = XLSX.read(buffer, { type: 'array' });
                const primeraHoja = workbook.Sheets[workbook.SheetNames[0]];
                const filasCrudas = XLSX.utils.sheet_to_json(primeraHoja, { defval: '' });

                if (filasCrudas.length === 0) {
                    throw new Error('El archivo está vacío.');
                }

                const registrosNormalizados = filasCrudas.map(fila => {
                    const mapa = {};
                    Object.keys(fila).forEach(k => {
                        mapa[normalizarTexto(k)] = fila[k];
                    });

                    const rawConf = normalizarTexto(mapa['confirmado'] ?? mapa['estado'] ?? '');
                    const confirmado = ['si', '1', 'true', 'confirmado', 'x'].includes(rawConf);

                    return {
                        nombre: String(mapa['nombre'] ?? mapa['nombres'] ?? '').trim(),
                        apellidoPaterno: String(mapa['apellido paterno'] ?? mapa['apellidopaterno'] ?? mapa['paterno'] ?? '').trim(),
                        apellidoMaterno: String(mapa['apellido materno'] ?? mapa['apellidomaterno'] ?? mapa['materno'] ?? '').trim(),
                        direccion: String(mapa['direccion'] ?? mapa['domicilio'] ?? mapa['calle'] ?? '').trim(),
                        telefono: String(mapa['telefono'] ?? mapa['celular'] ?? mapa['whatsapp'] ?? '').trim(),
                        seccion: String(mapa['seccion'] ?? mapa['seccion electoral'] ?? '').trim(),
                        localidad: String(mapa['localidad'] ?? mapa['comunidad'] ?? mapa['colonia'] ?? 'Tlanalapa').trim(),
                        confirmado
                    };
                });

                const res = await fetch('/api/usuarios/importar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ registros: registrosNormalizados })
                });

                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Error al importar los registros.');
                }

                await cargarUsuarios();
                mostrarToast(
                    `Carga lista: ${data.insertados} nuevos • ${data.duplicados} duplicados • ${data.omitidos} incompletos.`,
                    'success'
                );
            } catch (error) {
                console.error(error);
                mostrarToast(error.message || 'No se pudo procesar el archivo Excel.', 'error');
            } finally {
                btnSubir.disabled = false;
                btnSubir.innerHTML = textoOriginal;
                event.target.value = '';
            }
        }

        function exportarPDF() {
            if (usuariosFiltrados.length === 0) {
                mostrarToast('No hay registros para imprimir en PDF.', 'error');
                return;
            }

            const ventana = window.open('', '_blank');
            const filasHtml = usuariosFiltrados.map((u, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${escapeHtml(u.nombre || '')} ${escapeHtml(getPaterno(u))} ${escapeHtml(getMaterno(u))}</td>
                    <td>${escapeHtml(u.direccion || '')}</td>
                    <td>${escapeHtml(u.telefono || '')}</td>
                    <td>Sec. ${escapeHtml(u.seccion || '')}</td>
                    <td>${escapeHtml(u.localidad || '')}</td>
                    <td>${u.confirmado ? 'Confirmado' : 'Pendiente'}</td>
                </tr>
            `).join('');

            ventana.document.write(`
                <html>
                <head>
                    <title>Reporte RETlanalapaConToDO</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; color: #1e293b; }
                        h2 { color: #691C32; margin-bottom: 4px; }
                        p { font-size: 12px; color: #64748b; margin-bottom: 16px; }
                        table { width: 100%; border-collapse: collapse; font-size: 11px; }
                        th { background: #691C32; color: #fff; padding: 8px; text-align: left; }
                        td { border-bottom: 1px solid #e2e8f0; padding: 7px 8px; }
                    </style>
                </head>
                <body>
                    <h2>RETlanalapaConToDO • Reporte de Padrón Territorial</h2>
                    <p>Total exportado: ${usuariosFiltrados.length} registros • Fecha: ${new Date().toLocaleDateString('es-MX')}</p>
                    <table>
                        <thead>
                            <tr><th>#</th><th>Nombre Completo</th><th>Dirección</th><th>Teléfono</th><th>Sección</th><th>Localidad</th><th>Estado</th></tr>
                        </thead>
                        <tbody>${filasHtml}</tbody>
                    </table>
                    <script>window.onload = () => { window.print(); };<\/script>
                </body>
                </html>
            `);
            ventana.document.close();
        }

        function descargarRespaldoJson() {
            const blob = new Blob([JSON.stringify(usuariosData, null, 2)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `Respaldo_RETlanalapa_${new Date().toISOString().slice(0, 10)}.json`;
            a.click();
            URL.revokeObjectURL(url);
            mostrarToast('Respaldo JSON generado.', 'success');
        }

        async function restaurarRespaldoJson(event) {
            const file = event.target.files?.[0];
            if (!file) return;

            try {
                const texto = await file.text();
                const registros = JSON.parse(texto);
                if (!Array.isArray(registros)) throw new Error('Formato inválido');

                let creados = 0;
                for (const r of registros) {
                    const res = await fetch('/usuarios', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken(),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            nombre: r.nombre || '',
                            apellidoPaterno: getPaterno(r),
                            apellidoMaterno: getMaterno(r),
                            telefono: r.telefono || '',
                            seccion: String(r.seccion || ''),
                            localidad: r.localidad || 'Tlanalapa',
                            direccion: r.direccion || '',
                            confirmado: Boolean(r.confirmado)
                        })
                    });
                    if (res.ok) creados++;
                }

                await cargarUsuarios();
                mostrarToast(`Restauración completada (${creados} registros nuevos).`, 'success');
            } catch (error) {
                mostrarToast('Error al leer o restaurar el archivo JSON.', 'error');
            } finally {
                event.target.value = '';
            }
        }

        /* UTILIDADES */
        function normalizarTexto(str) {
            return String(str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function mostrarToast(mensaje, tipo = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast ${tipo}`;
            toast.innerHTML = `
                <i class="fa-solid ${tipo === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}"></i>
                <span>${escapeHtml(mensaje)}</span>
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.25s ease';
                setTimeout(() => toast.remove(), 250);
            }, 3500);
        }
    </script>
</body>
</html>