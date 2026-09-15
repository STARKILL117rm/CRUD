<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tlanalapa #ConToDO</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="shortcut icon" href="/favicon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --guinda:        #7B1D2E;
            --guinda-dark:   #581423;
            --guinda-light:  #9E2538;
            --guinda-glow:   rgba(123, 29, 46, 0.45);
            --guinda-faint:  rgba(123, 29, 46, 0.12);
            --white:         #FFFFFF;
            --off-white:     #F5F0F1;
            --text-dark:     #3A0D15;
            --text-muted:    #8C5A62;
            --border:        rgba(123, 29, 46, 0.18);
            --danger:        #C0392B;
            --success:       #27AE60;
            --warning:       #D4AC0D;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Outfit', sans-serif; }

        /* ===== BODY & BACKGROUND ===== */
        body {
            background: var(--off-white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--guinda);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px rgba(0,0,0,0.18);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--white);
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            text-decoration: none;
        }

        .nav-brand img.nav-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
            mix-blend-mode: screen;
            transition: opacity 0.2s;
        }

        .nav-brand img.nav-logo:hover {
            opacity: 0.85;
        }

        .nav-stats {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            padding: 6px 16px;
            border-radius: 20px;
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .nav-stats .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4ADE80;
            box-shadow: 0 0 6px #4ADE80;
            animation: blink 2s infinite;
        }

        @keyframes blink {
            0%,100% { opacity: 1; }
            50%      { opacity: 0.4; }
        }

        /* ===== MAIN CONTENT ===== */
        main {
            flex: 1;
            padding: 36px 24px;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-title h1 {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--guinda);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 4px;
            font-weight: 400;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border: none;
            border-radius: 10px;
            font-size: 0.93rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-primary {
            background: var(--guinda);
            color: var(--white);
            box-shadow: 0 4px 14px var(--guinda-glow);
        }

        .btn-primary:hover {
            background: var(--guinda-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px var(--guinda-glow);
        }

        .btn-outline {
            background: var(--white);
            color: var(--guinda);
            border: 1.5px solid var(--guinda);
        }

        .btn-outline:hover {
            background: var(--guinda-faint);
        }

        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background: #a93226;
            transform: translateY(-1px);
        }

        .btn-warning {
            background: var(--warning);
            color: #1a0000;
        }

        .btn-warning:hover {
            background: #b8970c;
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 0.82rem;
        }

        /* ===== TOOLBAR ===== */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
            max-width: 400px;
        }

        .search-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .search-wrap input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.93rem;
            color: var(--text-dark);
            background: var(--white);
            outline: none;
            transition: all 0.2s;
        }

        .search-wrap input:focus {
            border-color: var(--guinda);
            box-shadow: 0 0 0 3px var(--guinda-faint);
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .count-badge {
            background: var(--guinda-faint);
            color: var(--guinda);
            border: 1px solid rgba(123,29,46,0.22);
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 600;
        }

        /* ===== CARD / TABLE ===== */
        .card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(123,29,46,0.07);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .table-wrapper {
            overflow-x: auto;
            max-height: 480px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--guinda-light) #f0e8ea;
        }

        .table-wrapper::-webkit-scrollbar { width: 5px; height: 5px; }
        .table-wrapper::-webkit-scrollbar-track { background: #f0e8ea; }
        .table-wrapper::-webkit-scrollbar-thumb { background: var(--guinda-light); border-radius: 8px; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        thead {
            position: sticky;
            top: 0;
            z-index: 2;
            background: var(--guinda);
        }

        th {
            padding: 14px 20px;
            text-align: left;
            color: rgba(255,255,255,0.85);
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid rgba(123,29,46,0.07);
            transition: background 0.15s;
        }

        tbody tr:last-child { border-bottom: none; }

        tbody tr:hover { background: var(--guinda-faint); }

        td {
            padding: 14px 20px;
            color: var(--text-dark);
            vertical-align: middle;
        }

        td.muted { color: var(--text-muted); font-size: 0.87rem; }

        .actions-cell {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
        }

        .btn-icon.edit:hover {
            background: #FEF9E7;
            color: var(--warning);
            border-color: var(--warning);
        }

        .btn-icon.delete:hover {
            background: #FDEDEC;
            color: var(--danger);
            border-color: var(--danger);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: rgba(123,29,46,0.2);
            margin-bottom: 16px;
            display: block;
        }

        .empty-state p {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .empty-state span {
            font-size: 0.87rem;
            color: var(--text-muted);
            opacity: 0.7;
        }

        /* ===== IMPORT PANEL ===== */
        .import-panel {
            background: var(--white);
            border: 2px dashed rgba(123,29,46,0.25);
            border-radius: 14px;
            padding: 22px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
            transition: border-color 0.2s;
        }

        .import-panel:hover { border-color: var(--guinda); }

        .import-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .import-icon {
            width: 48px;
            height: 48px;
            background: var(--guinda-faint);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--guinda);
            font-size: 1.4rem;
        }

        .import-text h3 { font-size: 0.98rem; font-weight: 700; color: var(--guinda); }
        .import-text p  { font-size: 0.83rem; color: var(--text-muted); margin-top: 2px; }

        /* ===== MODAL ===== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(60,5,12,0.55);
            backdrop-filter: blur(6px);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s;
        }

        .modal-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-card {
            background: var(--white);
            border-radius: 20px;
            padding: 36px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 24px 60px rgba(123,29,46,0.22);
            transform: scale(0.92);
            transition: transform 0.25s cubic-bezier(0.16,1,0.3,1);
        }

        .modal-overlay.open .modal-card { transform: scale(1); }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .modal-header h2 {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--guinda);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 1.3rem;
            cursor: pointer;
            line-height: 1;
        }

        .modal-close:hover { color: var(--guinda); }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }

        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .modal-card input[type="text"] {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.93rem;
            color: var(--text-dark);
            background: var(--off-white);
            outline: none;
            transition: all 0.2s;
        }

        .modal-card input[type="text"]:focus {
            border-color: var(--guinda);
            background: var(--white);
            box-shadow: 0 0 0 3px var(--guinda-faint);
        }

        .field-error {
            display: none;
            font-size: 0.78rem;
            color: var(--danger);
            margin-top: 5px;
            font-weight: 500;
        }

        .field-error.show { display: block; }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            margin-top: 24px;
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 18px;
            background: var(--white);
            border-top: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 0.82rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            main { padding: 20px 14px; }
            .page-header { flex-direction: column; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .search-wrap { max-width: 100%; }
            .toolbar-right { margin-left: 0; }
        }

        /* ===== FADE IN ===== */
        .fade-in {
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-brand">
            <img src="/logo.png" alt="Tlanalapa #ConToDO" class="nav-logo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <span style="display:none;align-items:center;gap:8px;"><i class="fa-solid fa-building-columns"></i> Tlanalapa #ConToDO</span>
        </div>
        <div class="nav-stats">
            <span class="dot"></span>
            <span id="navCount">0 registros</span>
        </div>
    </nav>

    <!-- MAIN -->
    <main class="fade-in">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1><i class="fa-solid fa-address-book"></i> Personas</h1>
                <p>Consulta, registra y administra la información de personas</p>
            </div>
            <button class="btn btn-primary" id="btnNuevo">
                <i class="fa-solid fa-plus"></i> Nueva Persona
            </button>
        </div>

        <!-- Import Panel -->
        <div class="import-panel" id="importPanel">
            <div class="import-info">
                <div class="import-icon">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div class="import-text">
                    <h3>Importar desde Excel</h3>
                    <p>Carga masiva de personas desde un archivo .xlsx</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <button class="btn btn-outline btn-sm" id="btnImport">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Seleccionar archivo .xlsx
                </button>
            </div>
        </div>
        <input type="file" id="excelInput" accept=".xlsx,.xls" style="display:none">

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="Buscar por nombre, teléfono o sección…" autocomplete="off">
            </div>
            <div class="toolbar-right">
                <span class="count-badge" id="countBadge">0 personas</span>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Nombre Completo</th>
                            <th>Teléfono</th>
                            <th>Sección</th>
                            <th style="width:100px;text-align:right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody"></tbody>
                </table>
                <!-- Empty State -->
                <div class="empty-state" id="emptyState" style="display:none">
                    <i class="fa-solid fa-user-slash"></i>
                    <p>No hay personas registradas</p>
                    <span>Agrega la primera persona o importa un archivo Excel</span>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        &copy; {{ date('Y') }} Gestor de Personas &mdash; Laravel &amp; SQLite
    </footer>

    <!-- MODAL: Agregar / Editar -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-card">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fa-solid fa-user-plus"></i> Nueva Persona</h2>
                <button class="modal-close" id="modalClose"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <input type="hidden" id="editId">

            <div class="form-group">
                <label for="inputNombre"><i class="fa-solid fa-user"></i> Nombre Completo</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="inputNombre" placeholder="Ej: Juan Pérez García">
                </div>
                <span class="field-error" id="errNombre"></span>
            </div>

            <div class="form-group">
                <label for="inputTelefono"><i class="fa-solid fa-phone"></i> Teléfono</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" id="inputTelefono" placeholder="Ej: 3310001122">
                </div>
                <span class="field-error" id="errTelefono"></span>
            </div>

            <div class="form-group">
                <label for="inputSeccion"><i class="fa-solid fa-tag"></i> Sección</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-tag"></i>
                    <input type="text" id="inputSeccion" placeholder="Ej: 12">
                </div>
                <span class="field-error" id="errSeccion"></span>
            </div>

            <div class="modal-footer">
                <button class="btn btn-outline" id="btnCancelar">Cancelar</button>
                <button class="btn btn-primary" id="btnGuardar">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar
                </button>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <!-- SheetJS -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
    const CSRF  = document.querySelector('meta[name="csrf-token"]').content;
    const API   = '/usuarios';

    let allPersonas = [];
    let editingId   = null;

    // ── Helpers ────────────────────────────────────────────────────────────
    function csrf() { return { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' }; }

    function toast(icon, title) {
        Swal.mixin({
            toast: true, position: 'top-end',
            showConfirmButton: false, timer: 3000, timerProgressBar: true
        }).fire({ icon, title });
    }

    // ── Load personas ───────────────────────────────────────────────────────
    async function loadPersonas() {
        try {
            const res  = await fetch(API);
            const json = await res.json();
            allPersonas = json.data || [];
            renderTable(allPersonas);
            updateCount(allPersonas.length);
        } catch(e) {
            toast('error', 'No se pudo conectar con el servidor');
        }
    }

    // ── Render table ────────────────────────────────────────────────────────
    function renderTable(list) {
        const tbody     = document.getElementById('tableBody');
        const emptyState = document.getElementById('emptyState');

        if (!list.length) {
            tbody.innerHTML = '';
            emptyState.style.display = 'block';
            return;
        }
        emptyState.style.display = 'none';
        tbody.innerHTML = list.map((p, i) => `
            <tr data-id="${p.id}">
                <td class="muted">${i + 1}</td>
                <td><strong>${escHtml(p.nombre)}</strong></td>
                <td class="muted">${escHtml(p.telefono)}</td>
                <td class="muted">${escHtml(p.seccion)}</td>
                <td>
                    <div class="actions-cell">
                        <button class="btn-icon edit" onclick="openEdit(${p.id})" title="Editar"><i class="fa-solid fa-pen"></i></button>
                        <button class="btn-icon delete" onclick="deletePersona(${p.id})" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function escHtml(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function updateCount(n) {
        document.getElementById('countBadge').textContent = n + ' persona' + (n !== 1 ? 's' : '');
        document.getElementById('navCount').textContent   = n + ' registro' + (n !== 1 ? 's' : '');
    }

    // ── Search ──────────────────────────────────────────────────────────────
    document.getElementById('searchInput').addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        if (!q) { renderTable(allPersonas); updateCount(allPersonas.length); return; }
        const filtered = allPersonas.filter(p =>
            (p.nombre  || '').toLowerCase().includes(q) ||
            (p.telefono|| '').toLowerCase().includes(q) ||
            (p.seccion || '').toLowerCase().includes(q)
        );
        renderTable(filtered);
        updateCount(filtered.length);
    });

    // ── Modal helpers ───────────────────────────────────────────────────────
    function openModal() {
        document.getElementById('modalOverlay').classList.add('open');
        document.getElementById('inputNombre').focus();
    }

    function closeModal() {
        document.getElementById('modalOverlay').classList.remove('open');
        clearForm();
    }

    function clearForm() {
        editingId = null;
        document.getElementById('editId').value       = '';
        document.getElementById('inputNombre').value  = '';
        document.getElementById('inputTelefono').value= '';
        document.getElementById('inputSeccion').value = '';
        clearErrors();
    }

    function clearErrors() {
        ['errNombre','errTelefono','errSeccion'].forEach(id => {
            const el = document.getElementById(id);
            el.textContent = '';
            el.classList.remove('show');
        });
    }

    function showError(id, msg) {
        const el = document.getElementById(id);
        el.textContent = msg;
        el.classList.add('show');
    }

    // ── Open "Nueva persona" ─────────────────────────────────────────────
    document.getElementById('btnNuevo').addEventListener('click', () => {
        editingId = null;
        clearForm();
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-user-plus"></i> Nueva Persona';
        openModal();
    });

    document.getElementById('btnCancelar').addEventListener('click', closeModal);
    document.getElementById('modalClose').addEventListener('click', closeModal);
    document.getElementById('modalOverlay').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });

    // ── Open edit ───────────────────────────────────────────────────────────
    function openEdit(id) {
        const p = allPersonas.find(x => x.id === id);
        if (!p) return;
        editingId = id;
        clearErrors();
        document.getElementById('editId').value        = id;
        document.getElementById('inputNombre').value   = p.nombre;
        document.getElementById('inputTelefono').value = p.telefono;
        document.getElementById('inputSeccion').value  = p.seccion;
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-user-pen"></i> Editar Persona';
        openModal();
    }

    // ── Save (create or update) ─────────────────────────────────────────────
    document.getElementById('btnGuardar').addEventListener('click', async () => {
        clearErrors();

        const nombre   = document.getElementById('inputNombre').value.trim();
        const telefono = document.getElementById('inputTelefono').value.trim();
        const seccion  = document.getElementById('inputSeccion').value.trim();
        let valid = true;

        if (!nombre)   { showError('errNombre',   'El nombre es obligatorio.');   valid = false; }
        if (!telefono) { showError('errTelefono', 'El teléfono es obligatorio.'); valid = false; }
        if (!seccion)  { showError('errSeccion',  'La sección es obligatoria.');  valid = false; }
        if (!valid) return;

        // Duplicate check on client side before sending to server
        const lower = nombre.toLowerCase();
        const isDup = allPersonas.some(p =>
            p.nombre.toLowerCase().trim() === lower && p.id !== editingId
        );
        if (isDup) {
            showError('errNombre', 'Ya existe una persona con ese nombre.');
            return;
        }

        const url    = editingId ? `${API}/${editingId}` : API;
        const method = editingId ? 'PUT' : 'POST';

        try {
            const res  = await fetch(url, { method, headers: csrf(), body: JSON.stringify({ nombre, telefono, seccion }) });
            const json = await res.json();

            if (json.status === 'success') {
                toast('success', editingId ? 'Persona actualizada.' : 'Persona registrada.');
                closeModal();
                loadPersonas();
            } else if (json.status === 'duplicate') {
                showError('errNombre', json.message || 'Este registro ya existe.');
            } else {
                toast('error', json.message || 'Error al guardar.');
            }
        } catch(e) {
            toast('error', 'Error de conexión.');
        }
    });

    // ── Delete ──────────────────────────────────────────────────────────────
    async function deletePersona(id) {
        const p = allPersonas.find(x => x.id === id);
        const { isConfirmed } = await Swal.fire({
            title: '¿Eliminar persona?',
            html: `Se eliminará <strong>${escHtml(p?.nombre)}</strong>. Esta acción no se puede deshacer.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#7B1D2E',
            cancelButtonColor: '#aaa',
            focusCancel: true,
        });
        if (!isConfirmed) return;

        try {
            const res  = await fetch(`${API}/${id}`, { method: 'DELETE', headers: csrf() });
            const json = await res.json();
            if (json.status === 'success') {
                toast('success', 'Persona eliminada.');
                loadPersonas();
            } else {
                toast('error', json.message || 'No se pudo eliminar.');
            }
        } catch(e) {
            toast('error', 'Error de conexión.');
        }
    }

    // ── Excel Import ────────────────────────────────────────────────────────
    document.getElementById('btnImport').addEventListener('click', () => {
        document.getElementById('excelInput').click();
    });

    document.getElementById('excelInput').addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = async function(ev) {
            try {
                const wb   = XLSX.read(ev.target.result, { type: 'array' });
                const ws   = wb.Sheets[wb.SheetNames[0]];
                const rows = XLSX.utils.sheet_to_json(ws);

                if (!rows.length) { toast('warning', 'El archivo está vacío.'); return; }

                const { isConfirmed } = await Swal.fire({
                    title: `Importar ${rows.length} registros`,
                    text: 'Se omitirán los que ya existan (duplicados).',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Importar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#7B1D2E',
                });
                if (!isConfirmed) return;

                const res  = await fetch('/usuarios/import', {
                    method: 'POST',
                    headers: csrf(),
                    body: JSON.stringify({ users: rows })
                });
                const json = await res.json();

                if (json.status === 'success') {
                    Swal.fire({
                        title: 'Importación completa',
                        html: `<b>${json.imported}</b> importados &nbsp;|&nbsp; <b>${json.skipped}</b> omitidos (duplicados)`,
                        icon: 'success',
                        confirmButtonColor: '#7B1D2E',
                    });
                    loadPersonas();
                } else {
                    toast('error', json.message || 'Error al importar.');
                }
            } catch(err) {
                toast('error', 'No se pudo leer el archivo Excel.');
            }
        };
        reader.readAsArrayBuffer(file);
        this.value = '';
    });

    // ── Init ─────────────────────────────────────────────────────────────────
    loadPersonas();
    </script>

</body>
</html>
