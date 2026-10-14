<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        /* Encabezado */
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
            width: 45px;
            height: 45px;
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

        /* Navegación por pestañas */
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

        /* Contenedor Principal */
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

        /* Cards y Tablas */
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
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            max-width: 350px;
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

        /* Grupo de filtros */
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

        /* Badges */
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

        /* Formulario */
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
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
                <img src="assets/logo.png" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=RETlanalapaConToDO&background=691c32&color=fff&size=64'" alt="Logo RETlanalapaConToDO">
                <div class="brand-title">
                    <h1>RETlanalapaConToDO</h1>
                    <p>Estructura Territorial y Militancia</p>
                </div>
            </div>

            <nav class="nav-tabs">
                <!-- AQUÍ ESTÁ EL NÚMERO SUPERIOR QUE AHORA SE ACTUALIZA EN VIVO -->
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

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <input type="file" id="inputSubirExcel" accept=".xlsx, .xls" style="display: none;" onchange="procesarArchivoExcel(event)">
                        <button class="btn btn-sec" onclick="document.getElementById('inputSubirExcel').click()">
                            <i class="fa-solid fa-file-import" style="color: #2563eb;"></i> Subir Excel
                        </button>
                        <button class="btn btn-sec" onclick="exportarExcel()">
                            <i class="fa-solid fa-file-excel" style="color: #16a34a;"></i> Exportar Excel
                        </button>
                        <button class="btn btn-sec" onclick="exportarPDF()">
                            <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> Exportar PDF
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
                            <!-- Datos unificados dinámicos -->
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
                    <div id="listaSecciones" style="display: flex; flex-direction: column; gap: 8px;">
                        <!-- Lista dinámica -->
                    </div>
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

    <!-- TODO EL CÓDIGO JAVASCRIPT VA AQUÍ DENTRO DE LA ETIQUETA SCRIPT -->
    <script>
        const STORAGE_KEY_BASE = 'retlanalapa_base_v5';
        let seccionActualSeleccionada = null;
        let idPersonaDuplicadaEncontrada = null;
        let filtroEstadoActual = 'todos';

        const padronExcelBase = [
            { id: 1, nombre: "ANABEL", apellidoPaterno: "AMBRIZ", apellidoMaterno: "DÁVILA", direccion: "Centro Tlanalapa", telefono: "7911022493", seccion: "1396", localidad: "Tlanalapa", confirmado: false },
            { id: 2, nombre: "ULISES", apellidoPaterno: "JUAREZ", apellidoMaterno: "CONTRERAS", direccion: "Calle Principal #45", telefono: "7716997023", seccion: "1396", localidad: "Tlanalapa", confirmado: false },
            { id: 3, nombre: "DIEGO", apellidoPaterno: "GARCÍA", apellidoMaterno: "CASTILLO", direccion: "Av. Zaragoza #12", telefono: "7751879199", seccion: "1397", localidad: "Tlanalapa", confirmado: false },
            { id: 4, nombre: "IRVING LEONEL", apellidoPaterno: "MARTÍNEZ", apellidoMaterno: "", direccion: "Conocido", telefono: "2223108139", seccion: "1398", localidad: "Tlanalapa", confirmado: false },
            { id: 5, nombre: "MARIA DEL CARMEN", apellidoPaterno: "MARTINEZ", apellidoMaterno: "ORTEGA", direccion: "Calle Morelos #8", telefono: "7751375719", seccion: "1399", localidad: "Tlanalapa", confirmado: false },
            { id: 6, nombre: "FANY", apellidoPaterno: "JUÁREZ", apellidoMaterno: "MUÑOZ", direccion: "Barrio Alto", telefono: "7751302462", seccion: "1396", localidad: "Tlanalapa", confirmado: false },
            { id: 7, nombre: "RICARDO", apellidoPaterno: "OLVERA", apellidoMaterno: "ALONSO", direccion: "Calle Reforma #102", telefono: "7751313682", seccion: "1401", localidad: "Chimalpa", confirmado: false },
            { id: 8, nombre: "ADRIAN DE JESUS", apellidoPaterno: "MENDEZ", apellidoMaterno: "RAMIREZ", direccion: "Av. Juárez #55", telefono: "7712609578", seccion: "1397", localidad: "Tlanalapa", confirmado: false },
            { id: 9, nombre: "EDGAR", apellidoPaterno: "SANCHEZ", apellidoMaterno: "ORTEGA", direccion: "Calle Hidalgo #3", telefono: "7713019218", seccion: "1396", localidad: "Tlanalapa", confirmado: false },
            { id: 10, nombre: "MAYRA", apellidoPaterno: "FLORES", apellidoMaterno: "CAMACHO", direccion: "Calle Mina #15", telefono: "7752367829", seccion: "1396", localidad: "Tlanalapa", confirmado: false }
        ];

        function obtenerDatosBase() {
            const data = localStorage.getItem(STORAGE_KEY_BASE);
            if (!data) {
                const dataV4 = localStorage.getItem('retlanalapa_base_v4');
                if (dataV4) {
                    localStorage.setItem(STORAGE_KEY_BASE, dataV4);
                    return JSON.parse(dataV4);
                }
                localStorage.setItem(STORAGE_KEY_BASE, JSON.stringify(padronExcelBase));
                return padronExcelBase;
            }
            return JSON.parse(data);
        }

        function guardarDatosBase(lista) {
            localStorage.setItem(STORAGE_KEY_BASE, JSON.stringify(lista));
            actualizarContadoresUI(lista);
            renderizarBase();
            renderizarSecciones();
        }

        /* FUNCIÓN QUE ACTUALIZA TODOS LOS NÚMEROS DE LA PÁGINA (INCLUYENDO LA BARRA SUPERIOR) */
        function actualizarContadoresUI(lista) {
            const total = lista.length;
            const confirmados = lista.filter(p => p.confirmado).length;
            const pendientes = total - confirmados;

            // Actualiza el número de la pestaña superior
            const totalBaseCount = document.getElementById('totalBaseCount');
            if (totalBaseCount) {
                totalBaseCount.innerText = total;
            }

            // Actualiza los botones del filtro interno
            const countTodos = document.getElementById('count-todos');
            const countConfirmados = document.getElementById('count-confirmados');
            const countPendientes = document.getElementById('count-pendientes');

            if (countTodos) countTodos.innerText = total;
            if (countConfirmados) countConfirmados.innerText = confirmados;
            if (countPendientes) countPendientes.innerText = pendientes;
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

        function toggleConfirmado(id) {
            let personas = obtenerDatosBase();
            personas = personas.map(p => {
                if (p.id == id) {
                    return { ...p, confirmado: !p.confirmado };
                }
                return p;
            });
            guardarDatosBase(personas);
        }

        function renderizarBase() {
            const personas = obtenerDatosBase();
            actualizarContadoresUI(personas);

            const busqueda = normalizarTexto(document.getElementById('buscarBase').value);
            const tbody = document.getElementById('tablaBase');
            tbody.innerHTML = '';

            const filtradas = personas.filter(p => {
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
                tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: var(--text-muted); padding: 30px;">No se encontraron registros.</td></tr>`;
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
            const personas = obtenerDatosBase();
            const listaDiv = document.getElementById('listaSecciones');
            listaDiv.innerHTML = '';

            const secciones = [...new Set(personas.map(p => (p.seccion || "").toString().trim()).filter(Boolean))].sort((a, b) => a.localeCompare(b, undefined, { numeric: true }));

            if (secciones.length === 0) {
                listaDiv.innerHTML = `<p style="color: var(--text-muted); font-size: 0.85rem;">No hay secciones registradas.</p>`;
                document.getElementById('tablaPorSeccion').innerHTML = `<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Sin datos para mostrar.</td></tr>`;
                return;
            }

            secciones.forEach(sec => {
                const count = personas.filter(p => (p.seccion || "").toString().trim() === sec).length;
                const btn = document.createElement('button');
                btn.className = `btn btn-sec ${seccionActualSeleccionada === sec ? 'seccion-activa' : ''}`;
                btn.style.justify = 'space-between';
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

            const personas = obtenerDatosBase().filter(p => (p.seccion || "").toString().trim() === sec);
            document.getElementById('tituloSeccionSeleccionada').innerText = `Integrantes de Sección ${sec} (${personas.length})`;
            const tbody = document.getElementById('tablaPorSeccion');
            tbody.innerHTML = '';

            if (personas.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">Sin datos en esta sección</td></tr>`;
                return;
            }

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
            const personas = obtenerDatosBase();

            [inputNom, inputPat, inputMat, inputTel].forEach(i => i.classList.remove('field-duplicate'));

            if (nombreCompletoNorm.length < 5 && tel.length < 7) {
                ocultarAlertaDuplicado();
                return;
            }

            const duplicado = personas.find(p => {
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

        function guardarPersona(e) {
            e.preventDefault();
            let id = document.getElementById('personaId').value;

            if (!id && idPersonaDuplicadaEncontrada) {
                id = idPersonaDuplicadaEncontrada;
            }

            const nombre = document.getElementById('nombre').value.trim();
            const apellidoPaterno = document.getElementById('apellidoPaterno').value.trim();
            const apellidoMaterno = document.getElementById('apellidoMaterno').value.trim();
            const direccion = document.getElementById('direccion').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const seccion = document.getElementById('seccion').value.trim();
            const localidad = document.getElementById('localidad').value.trim();

            let personas = obtenerDatosBase();

            if (id) {
                id = Number(id);
                personas = personas.map(p => p.id == id ? { id, nombre, apellidoPaterno, apellidoMaterno, direccion, telefono, seccion, localidad, confirmado: true } : p);
            } else {
                id = Date.now();
                personas.push({ id, nombre, apellidoPaterno, apellidoMaterno, direccion, telefono, seccion, localidad, confirmado: true });
            }

            seccionActualSeleccionada = seccion;

            guardarDatosBase(personas);
            limpiarFormulario();

            Swal.fire({
                icon: 'success',
                title: id ? '¡Registro Actualizado!' : '¡Registro Guardado!',
                text: 'La persona se ha guardado y marcado como confirmada.',
                confirmButtonColor: '#691c32',
                timer: 2000,
                showConfirmButton: false
            });

            cambiarPantalla('pantalla-base', document.querySelectorAll('.tab-btn')[0]);
        }

        function editarPersona(id) {
            const p = obtenerDatosBase().find(item => item.id == id);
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

            const inputs = ['nombre', 'apellidoPaterno', 'apellidoMaterno', 'telefono'];
            inputs.forEach(id => document.getElementById(id).classList.remove('field-duplicate'));

            ocultarAlertaDuplicado();
        }

        function eliminarPersona(id) {
            Swal.fire({
                title: '¿Eliminar registro?',
                text: "Esta acción lo eliminará de la base unificada.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#691c32',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    let personas = obtenerDatosBase().filter(p => p.id != id);
                    guardarDatosBase(personas);
                }
            });
        }

        function procesarArchivoExcel(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (evt) {
                try {
                    const data = new Uint8Array(evt.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheetName = workbook.SheetNames[0];
                    const worksheet = workbook.Sheets[firstSheetName];
                    const jsonDatos = XLSX.utils.sheet_to_json(worksheet, { defval: "" });

                    if (jsonDatos.length === 0) {
                        Swal.fire('Atención', 'El archivo Excel está vacío o no tiene el formato correcto.', 'warning');
                        return;
                    }

                    let baseActual = obtenerDatosBase();
                    let agregados = 0;
                    let actualizados = 0;

                    jsonDatos.forEach(row => {
                        let normalizedRow = {};
                        Object.keys(row).forEach(key => {
                            let cleanKey = key.trim().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                            normalizedRow[cleanKey] = row[key];
                        });

                        const nombre = normalizedRow['nombre'] || normalizedRow['nombres'] || normalizedRow['nombre(s)'] || '';
                        const apPat = normalizedRow['apellido paterno'] || normalizedRow['paterno'] || normalizedRow['apellidopaterno'] || '';
                        const apMat = normalizedRow['apellido materno'] || normalizedRow['materno'] || normalizedRow['apellidomaterno'] || '';
                        const dir = normalizedRow['direccion'] || normalizedRow['domicilio'] || normalizedRow['calle'] || '';
                        const tel = String(normalizedRow['telefono'] || normalizedRow['celular'] || normalizedRow['tel'] || '').trim();
                        const sec = String(normalizedRow['seccion'] || normalizedRow['sec'] || '').trim();
                        const loc = normalizedRow['localidad'] || normalizedRow['municipio'] || '';

                        const nombreCompletoNorm = normalizarTexto(`${nombre} ${apPat} ${apMat}`);

                        if (!nombreCompletoNorm && !tel) return;

                        const indexExistente = baseActual.findIndex(p => {
                            const nombreExistente = normalizarTexto(getNombreCompleto(p));
                            const telExistente = normalizarTexto(p.telefono);

                            const coincideNombre = nombreCompletoNorm !== "" && nombreExistente === nombreCompletoNorm;
                            const coincideTel = tel !== "" && telExistente !== "" && telExistente === tel;

                            return coincideNombre || coincideTel;
                        });

                        if (indexExistente !== -1) {
                            baseActual[indexExistente] = {
                                ...baseActual[indexExistente],
                                direccion: dir || baseActual[indexExistente].direccion,
                                telefono: tel || baseActual[indexExistente].telefono,
                                seccion: sec || baseActual[indexExistente].seccion,
                                localidad: loc || baseActual[indexExistente].localidad,
                                confirmado: true
                            };
                            actualizados++;
                        } else {
                            const nuevoId = Date.now() + Math.floor(Math.random() * 10000);
                            baseActual.push({
                                id: nuevoId,
                                nombre: String(nombre).trim(),
                                apellidoPaterno: String(apPat).trim(),
                                apellidoMaterno: String(apMat).trim(),
                                direccion: String(dir).trim(),
                                telefono: tel,
                                seccion: sec,
                                localidad: String(loc).trim(),
                                confirmado: true
                            });
                            agregados++;
                        }
                    });

                    guardarDatosBase(baseActual);
                    document.getElementById('inputSubirExcel').value = '';

                    Swal.fire({
                        icon: 'success',
                        title: 'Importación Exitosa',
                        html: `
                            <p style="margin-bottom: 8px;"><b style="color: #16a34a;">Nuevos registros cargados:</b> ${agregados}</p>
                            <p><b style="color: #d97706;">Registros enlazados y actualizados:</b> ${actualizados}</p>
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

        function exportarExcel() {
            const personas = obtenerDatosBase().map(p => ({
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

            const personas = obtenerDatosBase();

            doc.setFontSize(16);
            doc.setTextColor(105, 28, 50);
            doc.text("RETlanalapaConToDO - Reporte de Base Unificada", 14, 18);

            doc.setFontSize(10);
            doc.setTextColor(100);
            doc.text(`Total de registros: ${personas.length}`, 14, 25);

            const tableColumn = ["#", "Nombre", "Ap. Paterno", "Ap. Materno", "Dirección", "Teléfono", "Sección", "Localidad", "Estado"];
            const tableRows = [];

            personas.forEach((p, index) => {
                const rowData = [
                    index + 1,
                    p.nombre || '-',
                    p.apellidoPaterno || '-',
                    p.apellidoMaterno || '-',
                    p.direccion || '-',
                    p.telefono || '-',
                    p.seccion ? `Sec. ${p.seccion}` : 'Sin Sección',
                    p.localidad || '-',
                    p.confirmado ? 'Confirmado' : 'Pendiente'
                ];
                tableRows.push(rowData);
            });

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
            renderizarBase();
            renderizarSecciones();
        });
    </script>
</body>

</html>