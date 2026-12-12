<x-app-layout>
    <style>
        .alumnos-page {
            max-width: 1500px;
            margin: 0 auto;
            padding: 30px 24px;
            color: #35111d;
        }

        .alumnos-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 26px 30px;
            margin-bottom: 25px;
            border-radius: 16px;
            color: #fff;
            background: linear-gradient(135deg, #5b1729, #8b2942);
            box-shadow: 0 8px 24px rgba(91, 23, 41, .16);
        }

        .alumnos-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 750;
            line-height: 1.3;
        }

        .alumnos-header p {
            margin: 8px 0 0;
            color: #f7e8ed;
            font-size: 14px;
        }

        .alumnos-header-acciones {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-registrar,
        .btn-exportar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-registrar {
            background: #fff;
            color: #751f35;
        }

        .btn-registrar:hover {
            background: #f8e9ee;
            transform: translateY(-1px);
        }

        .btn-exportar {
            background: #198754;
            color: #fff;
        }

        .btn-exportar:hover {
            background: #146c43;
            color: #fff;
            transform: translateY(-1px);
        }

        .mensaje {
            padding: 14px 18px;
            margin-bottom: 20px;
            border: 1px solid #b7e4c7;
            border-radius: 10px;
            background: #e7f7ed;
            color: #17643a;
        }

        .alumnos-card {
            overflow: hidden;
            border: 1px solid #eadde1;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 5px 20px rgba(40,20,25,.06);
        }

        /* BARRA DEL TÍTULO, BUSCADOR Y FILTRO */
        .alumnos-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 24px;
            border-bottom: 1px solid #eadde1;
        }

        .alumnos-toolbar h2 {
            margin: 0;
            color: #35111d;
            font-size: 19px;
            font-weight: 700;
        }

        .subtitulo-tabla {
            margin: 5px 0 0;
            color: #82747a;
            font-size: 13px;
        }

        /* SELECTOR DE CICLO ESCOLAR */
        .form-ciclo {
            display: flex;
            flex-direction: column;
            gap: 5px;
            width: 245px;
            min-width: 220px;
        }

        .form-ciclo label {
            color: #751f35;
            font-size: 12px;
            font-weight: 700;
        }

        .filtro-ciclo {
            width: 100%;
            height: 42px;
            padding: 0 10px;
            border: 1px solid #ddcbd1;
            border-radius: 9px;
            background: #fff;
            color: #51464a;
            font-size: 12px;
            outline: none;
            cursor: pointer;
            box-sizing: border-box;
        }

        .filtro-ciclo:focus {
            border-color: #8b2942;
            box-shadow: 0 0 0 3px rgba(139,41,66,.12);
        }

        /* BUSCADOR Y FILTRO EN UNA SOLA LÍNEA */
        .controles-alumnos {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            width: min(100%, 850px);
            flex-shrink: 0;
        }

        .buscador {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .buscador input {
            display: block;
            width: 100%;
            height: 42px;
            padding: 10px 12px 10px 38px;
            border: 1px solid #ddcbd1;
            border-radius: 9px;
            background: #fff;
            color: #35111d;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
        }

        .buscador input:focus {
            border-color: #8b2942;
            box-shadow: 0 0 0 3px rgba(139,41,66,.12);
        }

        .icono-busqueda {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b2942;
            pointer-events: none;
        }

        .filtro-estado {
            width: 150px;
            min-width: 150px;
            height: 42px;
            padding: 0 10px;
            border: 1px solid #ddcbd1;
            border-radius: 9px;
            background: #fff;
            color: #51464a;
            font-size: 13px;
            outline: none;
            cursor: pointer;
            box-sizing: border-box;
        }

        .filtro-estado:focus {
            border-color: #8b2942;
            box-shadow: 0 0 0 3px rgba(139,41,66,.12);
        }

        /* TABLA */
        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        .tabla-alumnos {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-alumnos thead {
            background: #751f35;
            color: #fff;
        }

        .tabla-alumnos th {
            padding: 15px 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .035em;
            white-space: nowrap;
        }

        .tabla-alumnos td {
            padding: 15px 14px;
            border-bottom: 1px solid #f0e7ea;
            color: #51464a;
            font-size: 13px;
            vertical-align: middle;
        }

        .tabla-alumnos tbody tr {
            transition: background .15s;
        }

        .tabla-alumnos tbody tr:hover {
            background: #fcf5f7;
        }

        .tabla-alumnos tbody tr:last-child td {
            border-bottom: none;
        }

        .id-alumno {
            color: #8b2942;
            font-weight: 700;
        }

        .matricula {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 6px;
            background: #f7edf0;
            color: #751f35;
            font-weight: 700;
            white-space: nowrap;
        }

        .nombre-alumno {
            color: #35111d;
            font-weight: 700;
        }

        .correo {
            color: #6b6266;
        }

        .etiqueta {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .etiqueta-grado {
            background: #f5e5ea;
            color: #751f35;
        }

        .etiqueta-grupo {
            background: #f1f0f1;
            color: #51464a;
        }

        /* ESTADOS DEL ALUMNO */
.etiqueta-activo {
    background: #d1fae5;
    color: #087443;
}

.etiqueta-egresado {
    background: #dbeafe;
    color: #1d4ed8;
}
        

        .acciones {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-accion {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border: none;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-ver {
            background: #751f35;
        }

        .btn-ver:hover {
            background: #591527;
        }

        .btn-editar {
            background: #a76512;
        }

        .btn-editar:hover {
            background: #85500d;
        }

        .btn-eliminar {
            background: #b42336;
        }

        .btn-eliminar:hover {
            background: #8f1929;
        }

        .form-eliminar {
            display: inline;
            margin: 0;
        }

        .sin-resultados {
            display: none;
            padding: 35px 20px;
            text-align: center;
            color: #82747a;
        }

        .estado-vacio {
            padding: 40px 20px !important;
            text-align: center;
            color: #82747a !important;
        }

        .contador {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 24px;
            border-top: 1px solid #eadde1;
            background: #fdfafb;
            color: #74666c;
            font-size: 13px;
        }

        .contador strong {
            color: #751f35;
        }

        /* IMPORTACIÓN DE EXCEL */
        .importar-card {
            background: #fff;
            border: 1px solid #eadde1;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(40,20,25,.04);
        }

        .importar-card h3 {
            color: #711b32;
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .importar-card p {
            color: #6b6064;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .form-importar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .form-importar input[type="file"] {
            max-width: 100%;
            border: 1px solid #ddd;
            border-radius: 7px;
            padding: 8px;
        }

        .btn-importar {
            background: #711b32;
            color: white;
            border: 0;
            border-radius: 7px;
            padding: 10px 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-importar:hover {
            background: #591527;
        }

        .error-importacion {
            color: #b42335;
            font-size: 13px;
            margin-top: 10px;
        }

        .alerta-importacion {
            background: #fff8e8;
            border: 1px solid #ead39a;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 18px;
        }

        .alerta-importacion strong {
            color: #805500;
        }

        .alerta-importacion ul {
            margin: 10px 0 0 20px;
            list-style: disc;
            color: #684d16;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .alumnos-page {
                padding: 20px 14px;
            }

            .alumnos-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
            }

            .alumnos-header h1 {
                font-size: 24px;
            }

            .alumnos-header-acciones {
                justify-content: flex-start;
                width: 100%;
            }

            .alumnos-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .controles-alumnos {
                width: 100%;
                max-width: none;
            }

            .form-ciclo {
                width: 100%;
                min-width: 0;
            }
        }

        @media (max-width: 480px) {
            .alumnos-header-acciones {
                align-items: stretch;
                flex-direction: column;
            }

            .btn-registrar,
            .btn-exportar {
                width: 100%;
            }

            .controles-alumnos {
                align-items: stretch;
                flex-direction: column;
            }

            .buscador {
                width: 100%;
            }

            .filtro-estado {
                width: 100%;
            }

            .contador {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        .resumen-alumnos {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .resumen-card {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 17px;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            color: #35111d;
            text-align: left;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(40,20,25,.04);
            transition: .2s;
        }

        .resumen-card:hover {
            border-color: #8b2942;
            transform: translateY(-2px);
        }

        .resumen-icono {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 10px;
            background: #f7edf0;
            color: #751f35;
            font-size: 20px;
        }

        .resumen-texto {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .resumen-texto strong { font-size: 13px; }
        .resumen-texto small { color: #82747a; font-size: 11px; }
        .resumen-numero { color: #751f35; font-size: 22px; }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 20px 24px;
        }

        .panel-heading h3 {
            margin: 0;
            color: #35111d;
            font-size: 17px;
            font-weight: 750;
        }

        .panel-heading p {
            margin: 5px 0 0;
            color: #82747a;
            font-size: 12px;
        }

        @media (max-width: 1000px) {
            .resumen-alumnos { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 650px) {
            .resumen-alumnos { grid-template-columns: 1fr; }
            .panel-heading { align-items: stretch; flex-direction: column; }
        }

    </style>

    <div class="alumnos-page">

    @php
        $esConsultaHistorica = $cicloSeleccionado && !$cicloSeleccionado->activo;

        $seccionesAlumnos = [
            'nuevo' => [
                'titulo' => 'Nuevo ingreso',
                'descripcion' => 'Alumnos de primera inscripción en primer semestre.',
                'coleccion' => $alumnosNuevoIngreso,
            ],
            'activos' => [
                'titulo' => 'Alumnos activos',
                'descripcion' => 'Alumnos inscritos en el periodo escolar activo.',
                'coleccion' => $alumnosActivos,
            ],
            'egresados' => [
                'titulo' => 'Egresados',
                'descripcion' => 'Alumnos que concluyeron su trayectoria escolar.',
                'coleccion' => $alumnosEgresados,
            ],
            'historial' => [
                'titulo' => 'Consulta por periodo escolar',
                'descripcion' => 'Consulta los alumnos que estuvieron inscritos en el periodo escolar seleccionado.',
                'coleccion' => $alumnos,
            ],
        ];

        $seccionInicial = request('seccion', $esConsultaHistorica ? 'historial' : 'activos');
        if (!array_key_exists($seccionInicial, $seccionesAlumnos)) {
            $seccionInicial = $esConsultaHistorica ? 'historial' : 'activos';
        }
    @endphp

    {{-- ENCABEZADO --}}
    <header class="alumnos-header">
        <div>
            <h1>Gestión de Alumnos</h1>
            <p>Administra los ingresos, alumnos activos, egresados y consulta la trayectoria escolar.</p>

            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;">
                <span class="etiqueta" style="background:rgba(255,255,255,.16);color:#fff;">
                    Ciclo anual: {{ $cicloAnualActivo?->nombre ?? 'Sin ciclo anual activo' }}
                </span>
                <span class="etiqueta" style="background:rgba(255,255,255,.16);color:#fff;">
                    Periodo: {{ $cicloActivo?->nombre ?? 'Sin periodo activo' }}
                </span>
            </div>
        </div>

        <div class="alumnos-header-acciones">
            <a href="{{ route('promocion.index') }}" class="btn-registrar">
                <span aria-hidden="true">🎓</span> Promoción
            </a>

            <a href="{{ route('ciclos-anuales.index') }}" class="btn-registrar">
                <span aria-hidden="true">📆</span> Ciclos anuales
            </a>

            <a href="{{ route('ciclos-escolares.index') }}" class="btn-registrar">
                <span aria-hidden="true">📅</span> Periodos escolares
            </a>

            <a href="{{ route('alumnos.exportar') }}" class="btn-exportar">
                <span aria-hidden="true">↓</span> Exportar a Excel
            </a>

            <a href="{{ route('alumnos.create') }}" class="btn-registrar">
                <span aria-hidden="true">＋</span> Registrar alumno
            </a>
        </div>
    </header>

    {{-- RESUMEN --}}
    <section class="resumen-alumnos">
        <button type="button" class="resumen-card" data-ir-seccion="nuevo">
            <span class="resumen-icono">＋</span>
            <span class="resumen-texto">
                <strong>Nuevo ingreso</strong>
                <small>Primera inscripción · 1.er semestre</small>
            </span>
            <strong class="resumen-numero">{{ $totalNuevoIngreso }}</strong>
        </button>

        <button type="button" class="resumen-card" data-ir-seccion="activos">
            <span class="resumen-icono">👥</span>
            <span class="resumen-texto">
                <strong>Alumnos activos</strong>
                <small>Inscritos en el periodo actual</small>
            </span>
            <strong class="resumen-numero">{{ $totalActivos }}</strong>
        </button>

        <button type="button" class="resumen-card" data-ir-seccion="egresados">
            <span class="resumen-icono">🎓</span>
            <span class="resumen-texto">
                <strong>Egresados</strong>
                <small>Estado de egreso</small>
            </span>
            <strong class="resumen-numero">{{ $totalEgresados }}</strong>
        </button>

        <button type="button" class="resumen-card" data-ir-seccion="historial">
            <span class="resumen-icono">↺</span>
            <span class="resumen-texto">
                <strong>Consulta por periodo</strong>
<small>Alumnos de un periodo escolar</small>
            </span>
            <strong class="resumen-numero">{{ $totalHistorico }}</strong>
        </button>
    </section>

    {{-- IMPORTAR ALUMNOS DESDE EXCEL --}}
    <div class="importar-card">
        <h3>Importar alumnos desde Excel</h3>
        <p>Selecciona el archivo Excel con los datos de los alumnos y sus responsables. La importación utiliza los grupos y el periodo escolar activo.</p>

        <form action="{{ route('alumnos.importar') }}"
              method="POST"
              enctype="multipart/form-data"
              class="form-importar">
            @csrf
            <input type="file" name="archivo" accept=".xlsx,.xls,.csv" required>
            <button type="submit" class="btn-importar">Importar Excel</button>
        </form>

        @error('archivo')
            <p class="error-importacion">{{ $message }}</p>
        @enderror
    </div>

    {{-- MENSAJES --}}
    @if (session('errores_importacion'))
        <div class="alerta-importacion">
            <strong>Filas que no se importaron:</strong>
            <ul>
                @foreach (session('errores_importacion') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="mensaje" role="status">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alerta-importacion" role="alert">{{ session('error') }}</div>
    @endif

    {{-- SECCIONES --}}
    <section class="alumnos-card">
        <div class="alumnos-toolbar">
            <div>
                <h2>Directorio escolar</h2>
                <p class="subtitulo-tabla">
                    @if ($cicloActivo)
                        Periodo activo: <strong>{{ $cicloActivo->nombre }}</strong>
                        @if ($cicloAnualActivo)
                            · Ciclo anual: <strong>{{ $cicloAnualActivo->nombre }}</strong>
                        @endif
                    @else
                        No hay un periodo escolar activo.
                    @endif
                </p>
            </div>

            <form method="GET" action="{{ route('alumnos.index') }}" class="controles-alumnos">
                <input type="hidden" name="ciclo_escolar_id" value="{{ $cicloSeleccionado?->id }}">
                <input type="hidden" name="seccion" id="seccionFiltro" value="{{ $seccionInicial }}">

                <div class="buscador">
                    <span class="icono-busqueda" aria-hidden="true">⌕</span>
                    <input type="search"
                           name="buscar"
                           id="buscador"
                           value="{{ $busqueda }}"
                           placeholder="Buscar por nombre, matrícula, correo..."
                           autocomplete="off"
                           aria-label="Buscar alumnos">
                </div>

                <select name="grado" id="filtroGrado" class="filtro-estado" aria-label="Filtrar por semestre">
                    <option value="">Todos los semestres</option>
                    @foreach ([1, 2, 3, 4, 5, 6] as $semestre)
                        <option value="{{ $semestre }}" @selected((string) $grado === (string) $semestre)>
                            {{ $semestre }}° semestre
                        </option>
                    @endforeach
                </select>

                <select name="grupo" id="filtroGrupo" class="filtro-estado" aria-label="Filtrar por grupo">
                    <option value="">Todos los grupos</option>
                    @foreach (['A', 'B', 'C'] as $letra)
                        <option value="{{ $letra }}" @selected($grupo === $letra)>Grupo {{ $letra }}</option>
                    @endforeach
                </select>

                <select name="por_pagina" class="filtro-estado" aria-label="Alumnos por página" onchange="this.form.submit()">
                    @foreach ([10, 20, 50, 100] as $cantidad)
                        <option value="{{ $cantidad }}" @selected($porPagina === $cantidad)>
                            {{ $cantidad }} por página
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-importar">Buscar</button>
                <a href="{{ route('alumnos.index', ['ciclo_escolar_id' => $cicloSeleccionado?->id, 'seccion' => $seccionInicial]) }}" class="btn-accion btn-ver">Limpiar</a>
            </form>
        </div>



        @foreach ($seccionesAlumnos as $claveSeccion => $seccion)
            @php
                $coleccionSeccion = $seccion['coleccion'];
                $mostrarPanel = $claveSeccion === $seccionInicial;
            @endphp

            <div class="alumnos-panel {{ $mostrarPanel ? 'activo' : '' }}"
                 data-panel="{{ $claveSeccion }}"
                 style="{{ $mostrarPanel ? '' : 'display:none;' }}">

                <div class="panel-heading">
                    <div>
                        <h3>{{ $seccion['titulo'] }}</h3>
                        <p>{{ $seccion['descripcion'] }}</p>
                    </div>

                    @if ($claveSeccion === 'historial')
                        <form method="GET"
                              action="{{ route('alumnos.index') }}"
                              class="form-ciclo">
                            <input type="hidden" name="buscar" value="{{ $busqueda }}">
                            <input type="hidden" name="grado" value="{{ $grado }}">
                            <input type="hidden" name="grupo" value="{{ $grupo }}">
                            <input type="hidden" name="por_pagina" value="{{ $porPagina }}">
                            <input type="hidden" name="seccion" value="historial">
                            <label for="ciclo_escolar_id">Consultar periodo escolar</label>
                            <select name="ciclo_escolar_id"
                                    id="ciclo_escolar_id"
                                    class="filtro-ciclo"
                                    onchange="this.form.submit()">
                                @forelse ($ciclos as $ciclo)
                                    <option value="{{ $ciclo->id }}"
                                        @selected($cicloSeleccionado && (int) $cicloSeleccionado->id === (int) $ciclo->id)>
                                        {{ $ciclo->nombre }}
                                        ({{ $ciclo->fecha_inicio->format('d/m/Y') }} - {{ $ciclo->fecha_fin->format('d/m/Y') }})
                                        {{ $ciclo->activo ? '· Actual' : '· Anterior' }}
                                    </option>
                                @empty
                                    <option value="">No hay periodos registrados</option>
                                @endforelse
                            </select>
                        </form>
                    @endif
                </div>

                <div class="tabla-contenedor">
                    <table class="tabla-alumnos">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Matrícula</th>
                                <th>Nombre completo</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Semestre</th>
                                <th>Grupo</th>
                                <th>Periodo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($coleccionSeccion as $alumno)
                                @php
                                    $inscripcion = $alumno->inscripciones->first() ?? null;
                                    $inscripcionEgresado = $alumno->inscripcionActual ?? null;

                                    $grupoActual = $alumno->grupo
                                        ?? $inscripcion?->grupo
                                        ?? $inscripcionEgresado?->grupo;

                                    $periodoAlumno = $inscripcion?->cicloEscolar
                                        ?? $inscripcionEgresado?->cicloEscolar;

                                    $estadoAlumno = $alumno->estado ?: 'Activo';
                                    $gradoAlumno = $grupoActual?->grado;
                                    $nombreGrupo = $grupoActual?->nombre;
                                @endphp

                                <tr class="fila-alumno"
                                    data-estado="{{ $estadoAlumno }}"
                                    data-grado="{{ $gradoAlumno ?? '' }}"
                                    data-grupo="{{ mb_strtolower($nombreGrupo ?? '') }}">
                                    <td><span class="id-alumno">{{ $alumno->id }}</span></td>
                                    <td><span class="matricula">{{ $alumno->matricula }}</span></td>
                                    <td><div class="nombre-alumno">{{ $alumno->nombres }} {{ $alumno->apellidos }}</div></td>
                                    <td><span class="correo">{{ $alumno->email }}</span></td>
                                    <td><span class="correo">{{ $alumno->telefono ?: 'No registrado' }}</span></td>
                                    <td>
                                        <span class="etiqueta etiqueta-grado">
                                            {{ $gradoAlumno ? $gradoAlumno . '°' : '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="etiqueta etiqueta-grupo">
                                            {{ $nombreGrupo ?? 'Sin grupo' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="etiqueta etiqueta-grupo">
                                            {{ $periodoAlumno?->nombre ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($estadoAlumno === 'Egresado')
                                            <span class="etiqueta etiqueta-egresado">Egresado</span>
                                        @else
                                            <span class="etiqueta etiqueta-activo">Activo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="acciones">
                                            <a href="{{ route('alumnos.show', $alumno->id) }}"
                                               class="btn-accion btn-ver">Ver</a>

                                            <a href="{{ route('alumnos.historial-academico', $alumno->id) }}"
   class="btn-accion btn-ver">Trayectoria</a>

                                            <a href="{{ route('alumnos.edit', $alumno->id) }}"
                                               class="btn-accion btn-editar">Editar</a>

                                            <form action="{{ route('alumnos.destroy', $alumno->id) }}"
                                                  method="POST"
                                                  class="form-eliminar"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este alumno?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="estado-vacio">
                                        @if ($claveSeccion === 'nuevo')
                                            No hay alumnos clasificados como nuevo ingreso en el periodo actual.
                                        @elseif ($claveSeccion === 'activos')
                                            No hay alumnos activos inscritos en el periodo escolar actual.
                                        @elseif ($claveSeccion === 'egresados')
                                            No hay alumnos registrados como egresados.
                                        @else
                                            @if ($cicloSeleccionado)
                                                No hay alumnos inscritos en el periodo {{ $cicloSeleccionado->nombre }}.
                                            @else
                                                Selecciona un periodo escolar para consultar su historial.
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>

                <div style="padding: 16px 24px;">
                    {{ $coleccionSeccion->appends(['seccion' => $claveSeccion])->links() }}
                </div>

                <footer class="contador">
                    <span>Total de alumnos: <strong>{{ $coleccionSeccion->total() }}</strong></span>
                    <span>Mostrados en esta página: <strong>{{ $coleccionSeccion->count() }}</strong></span>
                </footer>
            </div>
        @endforeach
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const panels = document.querySelectorAll('.alumnos-panel');
    const cards = document.querySelectorAll('[data-ir-seccion]');
    const seccionFiltro = document.getElementById('seccionFiltro');

    function activarSeccion(nombre) {
        panels.forEach(panel => {
            const activa = panel.dataset.panel === nombre;
            panel.classList.toggle('activo', activa);
            panel.style.display = activa ? '' : 'none';
        });

        if (seccionFiltro) {
            seccionFiltro.value = nombre;
        }
    }

    cards.forEach(card => {
        card.addEventListener('click', function () {
            activarSeccion(this.dataset.irSeccion);
        });
    });

    activarSeccion(@json($seccionInicial));
});
</script>

</x-app-layout>
