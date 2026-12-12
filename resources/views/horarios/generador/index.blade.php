
<x-app-layout>
    <style>
        :root {
            --vino: #7B1E3A;
            --vino-oscuro: #5D142B;
            --vino-claro: #F8F4F5;
            --borde: #E7D9DE;
            --texto: #33262B;
            --muted: #786A70;
            --blanco: #FFFFFF;
        }

        .generador-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 25px 20px 40px;
            color: var(--texto);
        }

        .page-header,
        .panel {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(65, 18, 36, .04);
            margin-bottom: 18px;
        }

        .page-header {
            padding: 22px;
            border-top: 5px solid var(--vino);
        }

        .page-header h1 {
            margin: 0;
            color: var(--vino);
            font-size: 25px;
            font-weight: 800;
        }

        .page-header p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .panel {
            padding: 20px;
        }

        .section-title {
            color: var(--vino);
            font-size: 17px;
            font-weight: 800;
            margin: 0 0 7px;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin: 0 0 17px;
        }

        .periodo-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 800;
        }

        .form-group select {
            width: 100%;
            min-height: 42px;
            padding: 9px;
            border: 1px solid #D8C8CE;
            border-radius: 7px;
            background: white;
            color: var(--texto);
            font-size: 13px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 40px;
            padding: 9px 15px;
            border: 1px solid var(--vino);
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-primary {
            background: var(--vino);
            color: white;
        }

        .btn-primary:hover {
            background: var(--vino-oscuro);
        }

        .btn-outline {
            background: white;
            color: var(--vino);
        }

        .btn-outline:hover {
            background: var(--vino-claro);
        }

        .btn-secondary {
            background: #6B5960;
            border-color: #6B5960;
            color: white;
        }

        .btn-secondary:hover {
            background: #514249;
        }

        .btn-success {
            background: #18794E;
            border-color: #18794E;
            color: white;
        }

        .btn-success:hover {
            background: #12613E;
        }

        .btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .periodo-info {
            margin-top: 16px;
            padding: 13px;
            background: var(--vino-claro);
            border: 1px solid var(--borde);
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.7;
        }

        .periodo-info strong {
            color: var(--vino);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 13px;
        }

        .info-card {
            padding: 17px;
            background: #FCFAFB;
            border: 1px solid var(--borde);
            border-radius: 9px;
        }

        .info-card span {
            display: block;
            color: var(--muted);
            font-size: 11px;
        }

        .info-card strong {
            display: block;
            margin-top: 6px;
            color: var(--vino);
            font-size: 19px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .propuestas-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .propuestas-table th {
            padding: 11px;
            background: var(--vino);
            color: white;
            text-align: left;
            font-size: 11px;
        }

        .propuestas-table td {
            padding: 11px;
            border-bottom: 1px solid #EFE5E8;
            font-size: 12px;
            vertical-align: middle;
        }

        .propuestas-table tbody tr:nth-child(even) {
            background: #FCFAFB;
        }

        .empty-message {
            padding: 28px 15px;
            text-align: center;
            color: var(--muted);
            background: #FCFAFB;
            border: 1px dashed var(--borde);
            border-radius: 8px;
            font-size: 13px;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            color: #17633F;
            background: #EFFAF3;
            border: 1px solid #B8E4C8;
        }

        .alert-error {
            color: #9B2525;
            background: #FFF1F1;
            border: 1px solid #F0C5C5;
        }

        .alert-warning {
            padding: 13px;
            margin-top: 15px;
            color: #805A16;
            background: #FFF9E9;
            border: 1px solid #EAD9AC;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-info {
            color: #365477;
            background: #F1F6FC;
            border: 1px solid #C8D9ED;
        }

        .estado {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .estado-completa {
            color: #17633F;
            background: #E5F5EB;
        }

        .estado-parcial {
            color: #805A16;
            background: #FFF2D2;
        }

        .estado-aplicada {
            color: #365477;
            background: #E6F0FC;
        }

        .estado-otro {
            color: #66545B;
            background: #F0EAED;
        }

        .acciones-generacion {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .acciones-generacion form,
        .acciones-tabla form {
            margin: 0;
        }

        .acciones-tabla {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .pendientes-lista {
            margin: 10px 0 0;
            padding-left: 20px;
        }

        .pendientes-lista li {
            margin-bottom: 7px;
        }

        .subtitulo {
            color: var(--vino);
            font-size: 14px;
            font-weight: 800;
            margin: 20px 0 10px;
        }

        @media(max-width: 700px) {
            .periodo-form,
            .info-grid {
                grid-template-columns: 1fr;
            }

            .periodo-form .btn,
            .acciones-generacion .btn {
                width: 100%;
            }

            .generador-container {
                padding: 15px 10px 25px;
            }
        }
    </style>

    <div class="generador-container">

        {{-- MENSAJES DEL SISTEMA --}}

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>No fue posible completar la operación:</strong>

                <ul style="margin:8px 0 0; padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ENCABEZADO --}}

        <header class="page-header">
            <h1>Generador automático de horarios</h1>

            <p>
                Organiza la distribución semanal de materias, docentes y grupos
                mediante propuestas automáticas que podrás revisar antes de aplicarlas.
            </p>
        </header>

        {{-- 1. SELECCIÓN DEL PERIODO --}}

        <section class="panel">

            <h2 class="section-title">
                1. Seleccionar periodo escolar
            </h2>

            <p class="section-description">
    El generador trabaja exclusivamente con el periodo escolar
    que se encuentra activo en la administración del sistema.
</p>

            @if($cicloActivo)

    <div class="periodo-info">

        <strong>Periodo de trabajo del sistema:</strong>
        {{ $cicloActivo->nombre }}

        <br>

        <strong>Fecha de inicio:</strong>
        {{ $cicloActivo->fecha_inicio?->format('d/m/Y') }}

        <br>

        <strong>Fecha de finalización:</strong>
        {{ $cicloActivo->fecha_fin?->format('d/m/Y') }}

        <br>

        <strong>Semestres correspondientes:</strong>
        {{ collect($cicloActivo->semestres ?? [])->implode(', ') }}

        <br>

        <strong>Estado:</strong>
        Activo

    </div>

@else

    <div class="alert alert-warning">
        No hay periodos escolares activos.
        Activa un periodo desde la administración para utilizar el generador.
    </div>

@endif

            @if($cicloActivo)

            @else

                <div class="alert alert-warning">
                    No hay periodos escolares activos.
                    Registra o activa un periodo para utilizar el generador.
                </div>

            @endif

        </section>

        {{-- 2. ESTADO DEL GENERADOR --}}

        <section class="panel">

            <h2 class="section-title">
                2. Estado del generador
            </h2>

            <p class="section-description">
                El sistema revisa los datos académicos del periodo seleccionado
                antes de permitir la generación de propuestas.
            </p>

            <div class="info-grid">

                <div class="info-card">
    <span>Periodo de trabajo del sistema</span>
    <strong>{{ $cicloActivo ? 'Activo' : 'Sin periodo activo' }}</strong>
</div>

                <div class="info-card">
                    <span>Propuestas guardadas</span>
                    <strong>{{ $propuestas->count() }}</strong>
                </div>

                <div class="info-card">
                    <span>Periodo seleccionado</span>

                    <strong style="font-size:15px;">
                        {{ $cicloSeleccionado?->nombre ?? 'Ninguno' }}
                    </strong>
                </div>

            </div>

            <h3 class="subtitulo">
                Validación de requisitos
            </h3>

            <p class="section-description">
                Estos indicadores muestran si la información necesaria
                está registrada correctamente.
            </p>

            @php
                $nombresRequisitos = [
                    'periodo' => 'Periodo escolar seleccionado',
                    'grupos' => 'Grupos registrados',
                    'asignaciones' => 'Asignaciones de materias',
                    'cargas' => 'Cargas académicas',
                    'distribucion' => 'Distribución completa de horas oficiales',
                    'disponibilidades' => 'Disponibilidad docente registrada',
                ];
            @endphp

            <div style="display:grid; gap:10px;">

                @foreach($nombresRequisitos as $clave => $nombre)

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        gap:12px;
                        padding:12px;
                        border:1px solid var(--borde);
                        border-radius:8px;
                        background:#FCFAFB;
                    ">

                        <span style="font-size:12px; font-weight:700;">
                            {{ $nombre }}
                        </span>

                        @if($requisitos[$clave])

                            <span style="color:#18794E; font-size:11px; font-weight:800;">
                                ✓ Cumplido
                            </span>

                        @else

                            <span style="color:#A16207; font-size:11px; font-weight:800;">
                                ⚠ Pendiente
                            </span>

                        @endif

                    </div>

                @endforeach

            </div>

            {{-- RESUMEN DE HORAS --}}

            <div style="
                display:grid;
                grid-template-columns:repeat(3, minmax(0, 1fr));
                gap:12px;
                margin-top:18px;
            ">

                <div class="info-card">
                    <span>Asignaciones sin distribución</span>
                    <strong>{{ $diagnostico['asignaciones_sin_distribucion'] }}</strong>
                </div>

                <div class="info-card">
                    <span>Horas oficiales</span>
                    <strong>{{ $diagnostico['horas_oficiales'] }}</strong>
                </div>

                <div class="info-card">
                    <span>Horas distribuidas</span>
                    <strong>{{ $diagnostico['horas_distribuidas'] }}</strong>
                </div>

                <div class="info-card">
                    <span>Horas pendientes</span>
                    <strong>{{ $diagnostico['horas_pendientes'] }}</strong>
                </div>

                <div class="info-card">
                    <span>Horas excedidas</span>
                    <strong>{{ $diagnostico['horas_excedidas'] }}</strong>
                </div>

                <div class="info-card">
                    <span>Cargas con total incorrecto</span>
                    <strong>{{ $diagnostico['cargas_con_total_incorrecto'] }}</strong>
                </div>

                <div class="info-card">
                    <span>Distribuciones inconsistentes</span>
                    <strong>{{ $diagnostico['distribuciones_inconsistentes'] }}</strong>
                </div>

            </div>

            {{-- DISPONIBILIDAD DE GENERACIÓN --}}

            @php
                $puedeGenerarParcial = $cicloSeleccionado !== null
                    && $requisitos['periodo']
                    && $requisitos['grupos']
                    && $requisitos['asignaciones']
                    && $requisitos['disponibilidades'];
            @endphp

            @if($puedeGenerar)

                <div class="alert alert-success" style="margin-top:18px;">
                    ✓ Todos los requisitos preliminares están completos.
                    Puedes generar propuestas parciales o completas.
                </div>

            @elseif($puedeGenerarParcial)

                <div class="alert alert-warning">
                    Hay información pendiente en el periodo.
                    Puedes intentar una generación parcial para programar
                    las asignaciones que tengan datos suficientes.
                    La generación completa permanece deshabilitada.
                </div>

            @else

                <div class="alert alert-warning">
                    No se cumplen los requisitos mínimos para generar una propuesta.
                    Verifica que existan grupos, asignaciones y disponibilidades docentes.
                </div>

            @endif

            {{-- BOTONES DE GENERACIÓN --}}

            <h3 class="subtitulo">
                Generar propuestas
            </h3>

            <p class="section-description">
                Las propuestas se guardan para su revisión.
                Ninguno de estos botones modifica los horarios definitivos.
            </p>

            <div class="acciones-generacion">

                {{-- GENERACIÓN PARCIAL --}}

                <form method="POST"
                      action="{{ route('horarios.generador.parcial') }}">

                    @csrf

                    <input type="hidden"
                           name="ciclo_escolar_id"
                           value="{{ $cicloSeleccionadoId }}">

                    <button type="submit"
                            class="btn btn-secondary"
                            {{ !$puedeGenerarParcial ? 'disabled' : '' }}
                            onclick="return confirm('¿Deseas generar una propuesta parcial para este periodo?');">

                        Generar propuesta parcial

                    </button>

                </form>

                {{-- GENERACIÓN COMPLETA --}}

                <form method="POST"
                      action="{{ route('horarios.generador.completa') }}">

                    @csrf

                    <input type="hidden"
                           name="ciclo_escolar_id"
                           value="{{ $cicloSeleccionadoId }}">

                    <button type="submit"
                            class="btn btn-primary"
                            {{ !$puedeGenerar ? 'disabled' : '' }}
                            onclick="return confirm('¿Deseas intentar generar una propuesta completa para este periodo?');">

                        Generar propuesta completa

                    </button>

                </form>

            </div>

        </section>

        {{-- ASIGNACIONES PENDIENTES DE LA ÚLTIMA GENERACIÓN --}}

        @if(session()->has('pendientes_generacion'))

            @php
                $pendientesGeneracion = session('pendientes_generacion', []);
            @endphp

            @if(count($pendientesGeneracion) > 0)

                <section class="panel">

                    <h2 class="section-title">
                        Asignaciones pendientes
                    </h2>

                    <div class="alert alert-warning">
                        Las siguientes asignaciones no pudieron programarse
                        en la última generación.
                    </div>

                    <div class="table-wrap">

                        <table class="propuestas-table">

                            <thead>
                                <tr>
                                    <th>Docente</th>
                                    <th>Materia</th>
                                    <th>Grupo</th>
                                    <th>Horas</th>
                                    <th>Motivo</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($pendientesGeneracion as $pendiente)

                                    <tr>
                                        <td>
                                            {{ $pendiente['docente'] ?? 'Sin docente' }}
                                        </td>

                                        <td>
                                            {{ $pendiente['materia'] ?? 'Sin materia' }}
                                        </td>

                                        <td>
                                            {{ $pendiente['grupo'] ?? 'Sin grupo' }}
                                        </td>

                                        <td>
                                            {{ $pendiente['horas'] ?? 0 }}
                                        </td>

                                        <td>
                                            {{ $pendiente['motivo'] ?? 'No se especificó el motivo' }}
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </section>

            @endif

        @endif

        {{-- 3. PROPUESTAS --}}

        <section class="panel">

            <h2 class="section-title">
                3. Propuestas de horarios
            </h2>

            <p class="section-description">
                Revisa las propuestas generadas para el periodo seleccionado.
                Solo las propuestas completas podrán pasar al proceso de aplicación.
            </p>

            @if($propuestas->isEmpty())

                <div class="empty-message">
                    Todavía no existen propuestas de horarios para este periodo.
                    <br>
                    Utiliza los botones anteriores para generar una propuesta.
                </div>

            @else

                <div class="table-wrap">

                    <table class="propuestas-table">

                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Periodo</th>
                                <th>Estado</th>
                                <th>Bloques asignados</th>
                                <th>Fecha de creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($propuestas as $propuesta)

                                <tr>

                                    <td>
                                        <strong>
                                            {{ $propuesta->nombre }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $propuesta->cicloEscolar->nombre ?? 'Sin periodo' }}
                                    </td>

                                    <td>

                                        @if($propuesta->estado === 'completa')

                                            <span class="estado estado-completa">
                                                Completa
                                            </span>

                                        @elseif($propuesta->estado === 'parcial')

                                            <span class="estado estado-parcial">
                                                Parcial
                                            </span>

                                        @elseif($propuesta->estado === 'aplicada')

                                            <span class="estado estado-aplicada">
                                                Aplicada
                                            </span>

                                        @else

                                            <span class="estado estado-otro">
                                                {{ ucfirst($propuesta->estado) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        <strong>
                                            {{ $propuesta->bloques_asignados }}
                                        </strong>
                                        /
                                        {{ $propuesta->total_bloques }}
                                    </td>

                                    <td>
                                        {{ $propuesta->created_at?->format('d/m/Y H:i') }}
                                    </td>

                                    <td>

                                        <div class="acciones-tabla">

                                            @if(
                                                $propuesta->estado === 'completa'
                                                && (int) $propuesta->bloques_asignados === (int) $propuesta->total_bloques
                                                && $cicloSeleccionado
                                                && (int) $propuesta->ciclo_escolar_id === (int) $cicloSeleccionado->id
                                            )

                                                <form method="POST"
                                                      action="{{ route('horarios.generador.aplicar', $propuesta) }}">

                                                    @csrf

                                                    <button type="submit"
                                                            class="btn btn-success"
                                                            onclick="return confirm('¿Estás seguro de aplicar esta propuesta? Se reemplazarán los horarios definitivos del periodo seleccionado.');">

                                                        Aplicar propuesta

                                                    </button>

                                                </form>

                                            @elseif($propuesta->estado === 'aplicada')

                                                <span style="font-size:11px; color:#365477; font-weight:700;">
                                                    Ya aplicada
                                                </span>

                                            @else

                                                <span style="font-size:11px; color:#786A70;">
                                                    No disponible para aplicar
                                                </span>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                                @if($propuesta->observaciones)

                                    <tr>
                                        <td colspan="6"
                                            style="background:#FCFAFB; color:#786A70;">

                                            <strong>Observaciones:</strong>

                                            <div style="white-space:pre-line; margin-top:5px;">
                                                {{ $propuesta->observaciones }}
                                            </div>

                                        </td>
                                    </tr>

                                @endif

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

        {{-- REGRESAR --}}

        <div style="margin-bottom:18px;">

            <a href="{{ route('horarios.index') }}"
               class="btn btn-outline">

                Volver a horarios escolares

            </a>

        </div>

    </div>
</x-app-layout>
