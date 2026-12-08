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
            --border-color: #e5e7eb;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --row-hover: #fcf4f6;
            --warning-yellow: #fef08a;
            --warning-border: #facc15;
            --warning-text: #854d0e;
        }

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
            background: #ffffff;
            border-bottom: 3px solid var(--morena-guinda);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .header-content {
            padding: 15px 30px;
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
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--morena-guinda);
            letter-spacing: -0.5px;
        }

        .brand-title p {
            font-size: 0.8rem;
            color: var(--morena-gold);
            font-weight: 600;
        }

        .nav-tabs {
            display: flex;
            gap: 8px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .tab-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tab-btn.active {
            background: var(--morena-guinda);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(105, 28, 50, 0.25);
        }

        .container {
            max-width: 1250px;
            margin: 25px auto;
            padding: 0 20px;
        }

        .view-section {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .view-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-panel {
            background: var(--card-light);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            margin-bottom: 20px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            min-width: 240px;
            max-width: 320px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-main);
            outline: none;
            font-weight: 500;
        }

        .search-box input:focus {
            border-color: var(--morena-guinda);
            box-shadow: 0 0 0 3px rgba(105, 28, 50, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .filter-group {
            display: flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            gap: 4px;
        }

        .btn-filter {
            background: transparent;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-filter.active {
            background: #ffffff;
            color: var(--text-main);
            box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.88rem;
        }

        th {
            background: var(--morena-guinda-light);
            padding: 12px 10px;
            color: var(--morena-guinda);
            text-transform: uppercase;
            font-size: 0.72rem;
            font-weight: 700;
            border-bottom: 2px solid rgba(105, 28, 50, 0.1);
            white-space: nowrap;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border-color);
        }

        tbody tr:hover {
            background: var(--row-hover);
        }

        .badge-seccion {
            background: var(--morena-guinda-light);
            color: var(--morena-guinda);
            border: 1px solid rgba(105, 28, 50, 0.2);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .badge-no-seccion {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .form-group input {
            padding: 10px;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-main);
            outline: none;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: var(--morena-guinda);
            box-shadow: 0 0 0 3px rgba(105, 28, 50, 0.1);
        }

        .field-duplicate {
            background-color: var(--warning-yellow) !important;
            border-color: var(--warning-border) !important;
            color: var(--warning-text) !important;
            font-weight: bold;
        }

        .banner-alerta {
            display: none;
            background-color: #fef9c3;
            border: 1px solid #fde047;
            color: #854d0e;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            animation: fadeIn 0.3s ease;
        }

        .banner-alerta.visible {
            display: flex;
        }

        .btn {
            padding: 9px 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .btn-morena {
            background: var(--morena-guinda);
            color: white;
        }

        .btn-morena:hover {
            background: var(--morena-guinda-dark);
        }

        .btn-update {
            background: #d97706;
            color: white;
        }

        .btn-update:hover {
            background: #b45309;
        }

        .btn-sec {
            background: #f1f5f9;
            color: var(--text-main);
            border: 1px solid var(--border-color);
        }

        .btn-sec:hover {
            background: #e2e8f0;
        }

        .btn-backup {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .btn-backup:hover {
            background: #dbeafe;
        }

        .btn-sec.seccion-activa {
            background: var(--morena-guinda-light);
            border-color: var(--morena-guinda);
            color: var(--morena-guinda);
            font-weight: 700;
        }

        .grid-2col {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
        }

        .btn-confirm-check {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 1.1rem;
            margin-left: 8px;
            vertical-align: middle;
            transition: transform 0.2s ease;
            outline: none;
        }

        .btn-confirm-check:hover {
            transform: scale(1.25);
        }

        .icon-confirmado {
            color: #16a34a;
        }

        .icon-no-confirmado {
            color: #cbd5e1;
        }

        @media (max-width: 900px) {
            .grid-2col { grid-template-columns: 1fr; }
            .header-content { flex-direction: column; align-items: flex-start; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .search-box { max-width: 100%; }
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
        </div>
    </header>

    <div class="container">

        <!-- PANTALLA 1: BASE DE DATOS UNIFICADA -->
        <section id="pantalla-base" class="view-section active">
            <div class="card-panel">
                <div class="toolbar">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="buscarBase" onkeyup="renderizarBase()" placeholder="Buscar por nombre, dirección, teléfono...">
                    </div>

                    <div class="filter-group">
                        <button class="btn-filter active" id="filter-todos" onclick="setFiltroEstado('todos')">Todos (<span id="count-todos">0</span>)</button>
                        <button class="btn-filter" id="filter-confirmados" onclick="setFiltroEstado('confirmados')"><i class="fa-solid fa-circle-check" style="color:#16a34a;"></i> Confirmados (<span id="count-confirmados">0</span>)</button>
                        <button class="btn-filter" id="filter-pendientes" onclick="setFiltroEstado('pendientes')">Pendientes (<span id="count-pendientes">0</span>)</button>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <input type="file" id="inputSubirExcel" accept=".xlsx, .xls" style="display: none;" onchange="procesarArchivoExcel(event)">
                        <input type="file" id="inputRestaurarJSON" accept=".json" style="display: none;" onchange="restaurarRespaldoJSON(event)">
                        
                        <button class="btn btn-sec" onclick="document.getElementById('inputSubirExcel').click()">
                            <i class="fa-solid fa-file-import" style="color: #2563eb;"></i> Subir Excel
                        </button>
                        <button class="btn btn-sec" onclick="exportarExcel()">
                            <i class="fa-solid fa-file-excel" style="color: #16a34a;"></i> Excel
                        </button>
                        <button class="btn btn-sec" onclick="exportarPDF()">
                            <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> PDF
                        </button>
                        <button class="btn btn-backup" onclick="descargarRespaldoJSON()" title="Descargar copia de seguridad de MySQL">
                            <i class="fa-solid fa-shield-halved"></i> Respaldar
                        </button>
                        <button class="btn btn-backup" onclick="document.getElementById('inputRestaurarJSON').click()" title="Subir respaldo .json directo a MySQL">
                            <i class="fa-solid fa-upload"></i> Restaurar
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
                                <th>Teléfono</th>
                                <th>Sección</th>
                                <th>Localidad</th>
                                <th style="text-align: right;">Acciones / Confirmado</th>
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
                    <h3 style="margin-bottom: 15px; color: var(--morena-guinda);"><i class="fa-solid fa-list-ol"></i> Secciones Activas</h3>
                    <div id="listaSecciones" style="display: flex; flex-direction: column; gap: 8px;"></div>
                </div>

                <div class="card-panel">
                    <h3 id="tituloSeccionSeleccionada" style="margin-bottom: 15px; color: var(--morena-guinda);">Selecciona una sección</h3>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Apellido Paterno</th>
                                    <th>Apellido Materno</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th>Localidad</th>
                                    <th style="text-align: right;">Acciones</th>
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
            <div class="card-panel" style="max-width: 680px; margin: 0 auto;">
                <h2 id="tituloFormulario" style="margin-bottom: 15px; color: var(--morena-guinda);"><i class="fa-solid fa-user-plus"></i> Registrar Persona</h2>

                <div id="bannerAlerta" class="banner-alerta">
                    <div>
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.2rem; color: #d97706; margin-right: 8px;"></i>
                        <span id="bannerTexto"><strong>Atención:</strong> Esta persona ya se encuentra registrada en la base.</span>
                    </div>
                    <button type="button" id="btnCargarDuplicado" class="btn btn-update" style="padding: 6px 12px; font-size: 0.8rem;">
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
                        <button type="submit" id="btnSubmitForm" class="btn btn-morena" style="flex: 1;">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Registro
                        </button>
                        <button type="button" class="btn btn-sec" onclick="limpiarFormulario()">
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

        async function cargarDatosDesdeServidor() {
            try {
                const res = await fetch('/api/usuarios', {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Error HTTP ' + res.status);
                baseCache = await res.json();
                actualizarContadoresUI(baseCache);
                renderizarBase();
                renderizarSecciones();
            } catch (error) {
                console.error('Error al cargar datos:', error);
                Swal.fire('Error de conexión', 'No se pudo conectar con la base de datos MySQL.', 'error');
            }
        }

        function actualizarContadoresUI(lista) {
            const total = lista.length;
            const confirmados = lista.filter(p => p.confirmado).length;
            const pendientes = total - confirmados;

            document.getElementById('totalBaseCount').innerText = total;
            document.getElementById('count-todos').innerText = total;
            document.getElementById('count-confirmados').innerText = confirmados;
            document.getElementById('count-pendientes').innerText = pendientes;
        }

        function cambiarPantalla(pantallaId, btn) {
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));

            document.getElementById(pantallaId).classList.add('active');
            if (btn) btn.classList.add('active');

            if (pantallaId === 'pantalla-base') renderizarBase();
            if (pantallaId === 'pantalla-secciones') renderizarSecciones();
        }

        function setFiltroEstado(estado) {
            filtroEstadoActual = estado;
            document.getElementById('filter-todos').classList.toggle('active', estado === 'todos');
            document.getElementById('filter-confirmados').classList.toggle('active', estado === 'confirmados');
            document.getElementById('filter-pendientes').classList.toggle('active', estado === 'pendientes');
            renderizarBase();
        }

        function normalizarTexto(txt) {
            return (txt || "").toString().normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
        }

        function getNombreCompleto(p) {
            return `${p.nombre || ''} ${p.apellidoPaterno || ''} ${p.apellidoMaterno || ''}`.replace(/\s+/g, ' ').trim();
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
                    actualizarContadoresUI(baseCache);
                    renderizarBase();
                    renderizarSecciones();
                }
            } catch (err) {
                console.error(err);
            }
        }

        function renderizarBase() {
            const busqueda = normalizarTexto(document.getElementById('buscarBase').value);
            const tbody = document.getElementById('tablaBase');
            tbody.innerHTML = '';

            const filtradas = baseCache.filter(p => {
                if (filtroEstadoActual === 'confirmados' && !p.confirmado) return false;
                if (filtroEstadoActual === 'pendientes' && p.confirmado) return false;

                const nomCompleto = normalizarTexto(getNombreCompleto(p));
                const dir = normalizarTexto(p.direccion);
                const tel = normalizarTexto(p.telefono);
                const sec = normalizarTexto(p.seccion);
                const loc = normalizarTexto(p.localidad);

                return nomCompleto.includes(busqueda) || dir.includes(busqueda) || tel.includes(busqueda) || sec.includes(busqueda) || loc.includes(busqueda);
            });

            if (filtradas.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 30px;">No se encontraron registros. (Usa el botón "Restaurar" para subir tu respaldo .json a MySQL)</td></tr>`;
                return;
            }

            filtradas.forEach(p => {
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
                    <td>${p.telefono || '-'}</td>
                    <td>${badge}</td>
                    <td>${p.localidad || '-'}</td>
                    <td style="text-align: right; white-space: nowrap;">
                        <button class="btn btn-sec" style="padding: 5px 10px; font-size: 0.8rem;" onclick="editarPersona(${p.id})"><i class="fa-solid fa-pen"></i> Editar</button>
                        <button class="btn btn-morena" style="padding: 5px 10px; font-size: 0.8rem;" onclick="eliminarPersona(${p.id})"><i class="fa-solid fa-trash"></i></button>
                        <button class="btn-confirm-check" title="${iconTitle}" onclick="toggleConfirmado(${p.id})">
                            <i class="${iconClass}"></i>
                        </button>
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
                    <td>${p.telefono || '-'}</td>
                    <td>${p.localidad || '-'}</td>
                    <td style="text-align: right; white-space: nowrap;">
                        <button class="btn btn-sec" style="padding: 4px 8px; font-size: 0.8rem;" onclick="editarPersona(${p.id})">
                            <i class="fa-solid fa-pen"></i> Editar
                        </button>
                        <button class="btn-confirm-check" onclick="toggleConfirmado(${p.id})">
                            <i class="${iconClass}"></i>
                        </button>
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

        function exportarExcel() {
            const personas = baseCache.map(p => ({
                "Nombre": p.nombre || "",
                "Apellido Paterno": p.apellidoPaterno || "",
                "Apellido Materno": p.apellidoMaterno || "",
                "Dirección": p.direccion || "",
                "Teléfono": p.telefono || "",
                "Sección": p.seccion || "",
                "Localidad": p.localidad || "",
                "Confirmado": p.confirmado ? "SÍ" : "NO"
            }));

            const ws = XLSX.utils.json_to_sheet(personas);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Base Unificada");
            XLSX.writeFile(wb, "RETlanalapa_BaseUnificada.xlsx");
        }

        function exportarPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('landscape');

            doc.setFontSize(16);
            doc.setTextColor(105, 28, 50);
            doc.text("RETlanalapaConToDO - Reporte de Base Unificada", 14, 18);

            doc.setFontSize(10);
            doc.setTextColor(100);
            doc.text(`Total de registros: ${baseCache.length}`, 14, 25);

            const tableColumn = ["#", "Nombre", "Ap. Paterno", "Ap. Materno", "Dirección", "Teléfono", "Sección", "Localidad", "Estado"];
            const tableRows = baseCache.map((p, index) => [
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

            doc.save("RETlanalapa_BaseUnificada.pdf");
        }

        document.addEventListener('DOMContentLoaded', () => {
            cargarDatosDesdeServidor();
        });
    </script>
</body>

</html>