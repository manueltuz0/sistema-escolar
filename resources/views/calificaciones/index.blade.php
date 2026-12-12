<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captura de Calificaciones</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family:Arial,Helvetica,sans-serif; background:#f3f6fa; color:#1f2937; }
        .contenedor { max-width:1500px; margin:0 auto; padding:30px 24px; }
        .encabezado { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:25px; }
        .encabezado h1 { margin:0; font-size:32px; color:#1e293b; }
        .encabezado p { margin:8px 0 0; color:#64748b; }
        .btn-regresar { background:#374151; color:white; text-decoration:none; padding:11px 18px; border-radius:8px; }
        .card { background:white; border-radius:13px; padding:24px; margin-bottom:22px; box-shadow:0 4px 15px rgba(0,0,0,.07); }
        .card h2 { margin:0 0 20px; color:#1e293b; font-size:22px; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .campo label { display:block; font-weight:bold; margin-bottom:7px; color:#334155; }
        .campo select,.campo input { width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:7px; background:white; font-size:14px; }
        .btn-consultar,.btn-guardar,.btn-volver,.btn-boleta { display:inline-block; border:0; color:white; text-decoration:none; padding:11px 18px; border-radius:7px; cursor:pointer; font-size:14px; }
        .btn-consultar,.btn-volver { background:#991b1b; }
        .btn-consultar { margin-top:20px; }
        .btn-guardar { background:#16a34a; font-weight:bold; }
        .btn-boleta { background:#7c3aed; }
        .mensaje { background:#dcfce7; color:#166534; padding:13px; border-radius:8px; margin-bottom:18px; }
        .error { background:#fee2e2; color:#991b1b; padding:13px; border-radius:8px; margin-bottom:18px; }
        .vacio { text-align:center; color:#64748b; padding:35px 15px; }
        .resumen-captura { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin:18px 0 20px; }
        .indicador { border:1px solid #e2e8f0; border-radius:9px; padding:14px 17px; background:#f8fafc; }
        .indicador span { display:block; color:#64748b; font-size:13px; margin-bottom:6px; }
        .indicador strong { font-size:24px; color:#1e293b; }
        .capturados { border-left:4px solid #16a34a; }
        .pendientes { border-left:4px solid #d97706; }
        .avance { border-left:4px solid #2563eb; }
        .barra { height:9px; background:#e2e8f0; border-radius:20px; overflow:hidden; margin-top:10px; }
        .barra > div { height:100%; background:#16a34a; }
        .tabla-contenedor { overflow:auto; width:100%; }
        .tabla { width:max-content; min-width:100%; border-collapse:separate; border-spacing:0; table-layout:fixed; }
        .tabla th { background:#991b1b; color:white; padding:12px 10px; text-align:left; white-space:normal; line-height:1.25; position:sticky; top:0; z-index:4; }
        .tabla td { padding:10px; border-bottom:1px solid #e5e7eb; vertical-align:middle; background:#fff; }
        .tabla tbody tr:nth-child(even) td { background:#f8fafc; }
        .tabla tbody tr:hover td { background:#f1f5f9; }
        .tabla .col-numero { width:44px; min-width:44px; max-width:44px; }
        .tabla .col-matricula { width:125px; min-width:125px; max-width:125px; }
        .tabla .col-alumno { width:245px; min-width:245px; max-width:245px; text-align:left; }
        .tabla .materia-col { width:145px; min-width:145px; max-width:145px; text-align:center; }
        .tabla .sticky-numero, .tabla .sticky-matricula, .tabla .sticky-alumno { position:sticky; z-index:2; }
        .tabla .sticky-numero { left:0; }
        .tabla .sticky-matricula { left:44px; }
        .tabla .sticky-alumno { left:169px; box-shadow:3px 0 5px rgba(15,23,42,.08); }
        .tabla thead .sticky-numero, .tabla thead .sticky-matricula, .tabla thead .sticky-alumno { z-index:6; background:#991b1b; }
        .tabla .alumno-nombre { text-align:left; white-space:normal; overflow-wrap:anywhere; }
        .tabla .materia-titulo { display:block; font-weight:bold; }
        .input-calificacion { width:88px; padding:8px 6px; border:1px solid #cbd5e1; border-radius:6px; text-align:center; font-size:14px; }
        .input-calificacion:focus { outline:2px solid #93c5fd; border-color:#2563eb; }
        .materia-ayuda { color:#64748b; font-size:13px; margin-top:-8px; margin-bottom:14px; }
        .acciones { display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-top:18px; }
        .busqueda-grid { display:grid; grid-template-columns:1fr auto; gap:14px; align-items:end; }
        .tabla-resultados { width:100%; border-collapse:collapse; margin-top:20px; }
        .tabla-resultados th { background:#334155; color:white; padding:11px; text-align:left; }
        .tabla-resultados td { padding:11px; border-bottom:1px solid #e5e7eb; }
        .nota { color:#64748b; font-size:13px; margin-top:10px; }
        @media(max-width:750px) {
            .contenedor { padding:18px 12px; }
            .encabezado { align-items:flex-start; flex-direction:column; }
            .form-grid,.resumen-captura,.busqueda-grid { grid-template-columns:1fr; }
            .card { padding:18px; }
        }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="encabezado">
        <div>
            <h1>Captura de Calificaciones</h1>
            <p>Registra las calificaciones de todas las materias del grupo y consulta las boletas.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-regresar">← Regresar</a>
    </div>

    @if(session('success'))
        <div class="mensaje">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="error">
            <strong>No se pudieron procesar las calificaciones:</strong>
            <ul style="margin-bottom:0;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>Seleccionar periodo, grupo y parcial</h2>
        <form method="GET" action="{{ route('calificaciones.index') }}">
            <div class="form-grid">
                <div class="campo">
                    <label for="ciclo_escolar_id">Periodo escolar</label>
                    <select name="ciclo_escolar_id" id="ciclo_escolar_id" required onchange="this.form.submit()">
                        <option value="">Selecciona un periodo</option>
                        @foreach($ciclos as $ciclo)
                            <option value="{{ $ciclo->id }}" {{ $cicloId == $ciclo->id ? 'selected' : '' }}>
                                {{ $ciclo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="campo">
                    <label for="grupo_id">Grupo</label>
                    <select name="grupo_id" id="grupo_id" required {{ !$cicloId ? 'disabled' : '' }}>
                        <option value="">Selecciona un grupo</option>
                        @foreach($grupos as $grupo)
                            <option value="{{ $grupo->id }}" {{ $grupoId == $grupo->id ? 'selected' : '' }}>
                                {{ $grupo->grado }}° - {{ $grupo->nombre }}
                                @if($grupo->especialidad) - {{ $grupo->especialidad }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="campo">
                    <label for="periodo_evaluacion_id">Parcial</label>
                    <select name="periodo_evaluacion_id" id="periodo_evaluacion_id" required>
                        <option value="">Selecciona un parcial</option>
                        @foreach($periodos as $periodo)
                            @if(strtolower(trim($periodo->nombre)) !== 'final')
                                <option value="{{ $periodo->id }}" {{ $periodoId == $periodo->id ? 'selected' : '' }}>
                                    {{ $periodo->nombre }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-consultar">Consultar todas las materias</button>
        </form>
    </div>

    @if($grupoId && $cicloId && $periodoId)
        <div class="card">
            <h2>
                Captura general —
                @if($grupoSeleccionado)
                    {{ $grupoSeleccionado->grado }}° {{ $grupoSeleccionado->nombre }}
                @endif
            </h2>
            <p class="materia-ayuda">
                Parcial: <strong>{{ optional($periodos->firstWhere('id', $periodoId))->nombre }}</strong>.
                Captura las calificaciones de todas las materias en esta misma pantalla. Puedes dejar campos vacíos y completarlos después.
            </p>

            @if($asignaciones->count() && $alumnos->count())
                @php
                    $totalCampos = $alumnos->count() * $asignaciones->count();
                    $totalCapturados = 0;
                    foreach ($asignaciones as $asignacionItem) {
                        foreach ($alumnos as $alumnoItem) {
                            $registro = $calificaciones->get($asignacionItem->id)?->get($alumnoItem->id)?->get($periodoId);
                            if ($registro && $registro->calificacion !== null && $registro->calificacion !== '') {
                                $totalCapturados++;
                            }
                        }
                    }
                    $totalPendientes = $totalCampos - $totalCapturados;
                    $porcentajeAvance = $totalCampos ? round(($totalCapturados / $totalCampos) * 100) : 0;
                @endphp

                <div class="resumen-captura">
                    <div class="indicador capturados">
                        <span>Calificaciones capturadas</span>
                        <strong>{{ $totalCapturados }} / {{ $totalCampos }}</strong>
                    </div>
                    <div class="indicador pendientes">
                        <span>Materias pendientes por alumno</span>
                        <strong>{{ $totalPendientes }}</strong>
                    </div>
                    <div class="indicador avance">
                        <span>Avance de captura</span>
                        <strong>{{ $porcentajeAvance }}%</strong>
                        <div class="barra"><div style="width:{{ $porcentajeAvance }}%;"></div></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('calificaciones.store') }}">
                    @csrf
                    <input type="hidden" name="captura_masiva" value="1">
                    <input type="hidden" name="ciclo_escolar_id" value="{{ $cicloId }}">
                    <input type="hidden" name="grupo_id" value="{{ $grupoId }}">
                    <input type="hidden" name="periodo_evaluacion_id" value="{{ $periodoId }}">

                    <div class="tabla-contenedor">
                        <table class="tabla">
                            <thead>
                            <colgroup>
                                <col style="width:44px;">
                                <col style="width:125px;">
                                <col style="width:245px;">
                                @foreach($asignaciones as $asignacionItem)
                                    <col style="width:145px;">
                                @endforeach
                            </colgroup>
                            <tr>
                                <th class="col-numero sticky-numero">#</th>
                                <th class="col-matricula sticky-matricula">Matrícula</th>
                                <th class="col-alumno sticky-alumno">Alumno</th>
                                @foreach($asignaciones as $asignacionItem)
                                    <th class="materia-col">
                                        <span class="materia-titulo">{{ $asignacionItem->materia->nombre ?? 'Materia' }}</span>
                                        @if($asignacionItem->docente)
                                            <div style="font-weight:normal;font-size:11px;margin-top:4px;">
                                                {{ $asignacionItem->docente->nombres }} {{ $asignacionItem->docente->apellidos }}
                                            </div>
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($alumnos as $index => $alumno)
                                <tr>
                                    <td class="col-numero sticky-numero">{{ $index + 1 }}</td>
                                    <td class="col-matricula sticky-matricula">{{ $alumno->matricula }}</td>
                                    <td class="col-alumno sticky-alumno alumno-nombre"><strong>{{ $alumno->apellidos }} {{ $alumno->nombres }}</strong></td>
                                    @foreach($asignaciones as $asignacionItem)
                                        @php
                                            $calificacionActual = $calificaciones
                                                ->get($asignacionItem->id)?->get($alumno->id)?->get($periodoId);
                                        @endphp
                                        <td style="text-align:center;">
                                            <input
                                                type="number"
                                                name="calificaciones[{{ $asignacionItem->id }}][{{ $alumno->id }}]"
                                                class="input-calificacion"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="{{ old('calificaciones.'.$asignacionItem->id.'.'.$alumno->id, $calificacionActual?->calificacion) }}"
                                                placeholder="0-100"
                                                aria-label="Calificación de {{ $alumno->nombres }} en {{ $asignacionItem->materia->nombre ?? 'materia' }}"
                                            >
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="nota">La tabla puede desplazarse horizontalmente si el grupo tiene muchas materias. Solo se guardarán los campos que tengan una calificación.</p>
                    <div class="acciones">
                        <button type="submit" class="btn-guardar">Guardar todas las calificaciones</button>
                    </div>
                </form>
            @elseif(!$asignaciones->count())
                <div class="vacio">No hay materias asignadas a este grupo en el periodo seleccionado.</div>
            @else
                <div class="vacio">No hay alumnos inscritos en este grupo y periodo escolar.</div>
            @endif
        </div>
    @endif

    <div class="card">
        <h2>Consultar Boleta</h2>
        <p style="color:#64748b;margin-top:-10px;margin-bottom:22px;">
            Busca un alumno por matrícula, nombre o apellido para consultar su boleta completa.
        </p>
        <form method="GET" action="{{ route('calificaciones.index') }}">
            <div class="busqueda-grid">
                <div class="campo">
                    <label for="busqueda_alumno">Buscar alumno</label>
                    <input type="text" name="busqueda_alumno" id="busqueda_alumno"
                           value="{{ $busquedaAlumno ?? '' }}" placeholder="Ejemplo: matrícula, nombre o apellido">
                </div>
                <button type="submit" class="btn-consultar" style="margin-top:0;">🔎 Buscar alumno</button>
            </div>
        </form>

        @if(isset($busquedaAlumno) && $busquedaAlumno !== '')
            @if($alumnosBusqueda->count())
                <div class="tabla-contenedor">
                    <table class="tabla-resultados">
                        <thead><tr><th>Matrícula</th><th>Alumno</th><th>Grupo actual</th><th>Acción</th></tr></thead>
                        <tbody>
                        @foreach($alumnosBusqueda as $alumno)
                            <tr>
                                <td>{{ $alumno->matricula }}</td>
                                <td><strong>{{ $alumno->apellidos }} {{ $alumno->nombres }}</strong></td>
                                <td>
                                    @if($alumno->grupo)
                                        {{ $alumno->grupo->grado }}° {{ $alumno->grupo->nombre }}
                                    @else
                                        Sin grupo
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('calificaciones.boleta', $alumno->id) }}" target="_blank" class="btn-boleta">Ver boleta</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="vacio">No se encontró ningún alumno con esa búsqueda.</div>
            @endif
        @endif
    </div>
</div>
</body>
</html>
