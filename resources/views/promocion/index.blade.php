
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Promoción de alumnos</title>

    <style>
        :root {
            --vino: #641D32;
            --vino-oscuro: #4D1426;
            --vino-claro: #F7EDF0;
            --fondo: #F8F6F6;
            --blanco: #FFFFFF;
            --texto: #30272B;
            --gris: #777078;
            --borde: #E8DDE1;
            --verde: #198754;
            --verde-claro: #EAF7EF;
            --naranja: #A96C16;
            --naranja-claro: #FFF5E3;
            --azul: #315B9B;
            --azul-claro: #EAF0FA;
            --rojo: #B42318;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--fondo);
            color: var(--texto);
        }

        .contenedor {
            max-width: 1550px;
            margin: auto;
            padding: 25px;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .encabezado h1 {
            margin: 0;
            color: var(--vino);
            font-size: 29px;
        }

        .encabezado p {
            color: var(--gris);
            margin: 8px 0 0;
            font-size: 14px;
        }

        .card {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(50,20,30,.04);
        }

        .card h2 {
            margin: 0 0 20px;
            color: var(--vino);
            font-size: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-weight: bold;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-vino {
            color: white;
            background: var(--vino);
        }

        .btn-vino:hover {
            background: var(--vino-oscuro);
        }

        .btn-gris {
            color: var(--vino);
            background: #EEE8EA;
        }

        .btn-verde {
            color: white;
            background: var(--verde);
        }

        .btn-verde:hover {
            background: #146C43;
        }

        .btn-naranja {
            color: white;
            background: var(--naranja);
        }

        .btn-outline {
            color: var(--vino);
            background: white;
            border: 1px solid var(--vino);
        }

        .btn-outline:hover {
            background: var(--vino-claro);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .campo label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .campo select,
        .busqueda {
            width: 100%;
            padding: 13px;
            border: 1px solid #D8C9CE;
            border-radius: 8px;
            background: white;
            color: var(--texto);
            font-size: 14px;
        }

        .acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .aviso {
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .aviso-info {
            background: var(--vino-claro);
            color: var(--vino);
            border-left: 4px solid var(--vino);
        }

        .aviso-atencion {
            background: var(--naranja-claro);
            color: #805A14;
            border-left: 4px solid var(--naranja);
        }

        .aviso-ok {
            background: var(--verde-claro);
            color: #17663A;
            border-left: 4px solid var(--verde);
        }

        .aviso-error {
            background: #FDECEC;
            color: #8B1E1E;
            border-left: 4px solid var(--rojo);
        }

        .estadisticas {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 22px;
        }

        .estadistica {
            background: white;
            padding: 20px;
            border: 1px solid var(--borde);
            border-left: 5px solid var(--vino);
            border-radius: 11px;
        }

        .estadistica span {
            display: block;
            color: var(--gris);
            font-size: 13px;
            margin-bottom: 9px;
        }

        .estadistica strong {
            color: var(--vino);
            font-size: 27px;
        }

        .grupos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(115px, 1fr));
            gap: 13px;
        }

        .grupo-card {
            display: block;
            padding: 17px 12px;
            border: 1px solid var(--borde);
            border-radius: 10px;
            background: white;
            color: var(--vino);
            text-decoration: none;
            text-align: center;
            transition: .2s;
        }

        .grupo-card:hover {
            border-color: var(--vino);
            background: var(--vino-claro);
            transform: translateY(-2px);
        }

        .grupo-card.activo {
            background: var(--vino);
            color: white;
            border-color: var(--vino);
        }

        .grupo-card strong {
            display: block;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .grupo-card span {
            display: block;
            font-size: 12px;
        }

        .grupo-card small {
            display: block;
            margin-top: 7px;
            font-size: 11px;
            opacity: .8;
        }

        .barra-grupo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .barra-grupo h3 {
            margin: 0;
            font-size: 20px;
            color: var(--vino);
        }

        .herramientas {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .busqueda {
            margin-bottom: 0;
            flex: 1;
            min-width: 220px;
        }

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
        }

        thead th {
            background: var(--vino);
            color: white;
            padding: 14px 12px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--borde);
            font-size: 13px;
        }

        tbody tr:hover {
            background: #FBF7F8;
        }

        .matricula {
            color: var(--vino);
            font-weight: bold;
        }

        .nombre-alumno {
            font-weight: bold;
        }

        .etiqueta-grupo {
            display: inline-block;
            padding: 6px 11px;
            background: var(--vino-claro);
            color: var(--vino);
            border-radius: 6px;
            font-weight: bold;
        }

        .select-decision {
            min-width: 145px;
            padding: 9px;
            border: 1px solid #D8C9CE;
            border-radius: 7px;
            background: white;
            color: var(--texto);
        }

        .select-decision.promover {
            border-color: var(--verde);
            color: var(--verde);
            font-weight: bold;
        }

        .contador {
            color: var(--gris);
            font-size: 13px;
            font-weight: bold;
        }

        .progreso {
            height: 9px;
            width: 100%;
            background: #EEE8EA;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progreso-barra {
            height: 100%;
            width: 0;
            background: var(--verde);
            transition: width .2s;
        }

        .pie-acciones {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .estado {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }

        .estado-ok {
            background: var(--verde-claro);
            color: #17663A;
        }

        .estado-pendiente {
            background: var(--naranja-claro);
            color: #805A14;
        }

        .estado-egreso {
            background: var(--azul-claro);
            color: var(--azul);
        }

        .resumen-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            margin: 18px 0;
        }

        .resumen-item {
            padding: 16px;
            border: 1px solid var(--borde);
            border-radius: 9px;
            background: white;
        }

        .resumen-item span {
            display: block;
            color: var(--gris);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .resumen-item strong {
            color: var(--vino);
            font-size: 24px;
        }

        .sin-datos {
            text-align: center;
            padding: 35px 15px;
            color: var(--gris);
        }

        .oculto {
            display: none !important;
        }

        @media(max-width: 750px) {
            .contenedor {
                padding: 15px 10px;
            }

            .card {
                padding: 17px;
            }

            .form-grid,
            .estadisticas,
            .resumen-grid {
                grid-template-columns: 1fr;
            }

            .encabezado h1 {
                font-size: 24px;
            }

            .pie-acciones {
                align-items: stretch;
            }

            .pie-acciones .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    {{-- ENCABEZADO --}}
    <header class="encabezado">

        <div>
            <h1>Promoción de alumnos</h1>

            <p>
                Administra el avance de semestre y el egreso de los alumnos.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-vino">
            ← Regresar al panel
        </a>

    </header>


    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="aviso aviso-ok">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="aviso aviso-error">

            <strong>No se pudo completar la operación:</strong>

            <ul style="margin:8px 0 0;padding-left:20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- 1. PERIODOS AUTOMÁTICOS --}}
    <section class="card">
        <h2>1. Periodo de promoción</h2>

        @if($periodoOrigen)
            <div class="form-grid">
                <div class="resumen-item">
                    <span>Periodo de origen (activo)</span>
                    <strong style="font-size:22px">{{ $periodoOrigen->nombre }}</strong>
                </div>
                <div class="resumen-item">
                    <span>Periodo de destino (siguiente)</span>
                    <strong style="font-size:22px">
                        {{ $periodoDestino?->nombre ?? 'No disponible' }}
                    </strong>
                </div>
            </div>
            <div class="aviso aviso-info" style="margin:18px 0 0">
                El periodo de origen se obtiene automáticamente del periodo escolar activo.
                El destino corresponde al siguiente periodo registrado cronológicamente.
                No es necesario seleccionar periodos manualmente.
            </div>
        @else
            <div class="aviso aviso-atencion">
                No hay un periodo escolar activo. Activa un periodo escolar antes de realizar promociones.
            </div>
        @endif
    </section>

    {{-- INFORMACIÓN DEL PERIODO --}}
    @if($periodoOrigen)
@if($periodoDestino && $periodoCompletado)

    <div class="aviso aviso-ok">
        <strong>¡Promoción del periodo completada!</strong>

        <p>
            Todos los alumnos del periodo {{ $periodoOrigen->nombre }}
            ya fueron procesados para el periodo {{ $periodoDestino->nombre }}.
        </p>

        <p>
            El siguiente paso es trabajar con los grupos del nuevo periodo.
        </p>
    </div>

@endif
        <div class="estadisticas">

            <div class="estadistica">

                <span>Alumnos activos del periodo</span>

                <strong>
                    {{ $totalAlumnosPeriodo }}
                </strong>

            </div>


            <div class="estadistica">

                <span>Grupos disponibles</span>

                <strong>
                    {{ $totalGrupos }}
                </strong>

            </div>


            <div class="estadistica">

                <span>Periodo de origen</span>

                <strong style="font-size:22px">
                    {{ $periodoOrigen->nombre }}
                </strong>

            </div>

        </div>


        @if(!$periodoDestino)

            <div class="aviso aviso-info">

                Selecciona un periodo de destino para comenzar a procesar
                los grupos y alumnos.

            </div>

        @else

            <div class="aviso aviso-info">

                <strong>Periodo de origen:</strong>
                {{ $periodoOrigen->nombre }}

                &nbsp; | &nbsp;

                <strong>Periodo de destino:</strong>
                {{ $periodoDestino->nombre }}

                <br>

                Selecciona un grupo para trabajar solamente con sus alumnos.
                El sistema avanzará a cada alumno al siguiente semestre correspondiente. Confirma la promoción individualmente o utiliza la opción para marcar a todo el grupo.

            </div>

        @endif


        {{-- 2. SELECCIONAR GRUPO --}}
        <section class="card">

            <h2>2. Seleccionar grupo</h2>

            @if($grupos->isEmpty())

                <div class="sin-datos">
                    No hay grupos registrados en el periodo de origen.
                </div>

            @else

                <div class="grupos-grid">

                    @foreach($grupos as $grupo)

                        <a
                            href="{{ route('promocion.index', [
                                'periodo_origen' => $periodoOrigen->id,
                                'periodo_destino' => $periodoDestino?->id,
                                'grupo_id' => $grupo->id
                            ]) }}"
                            class="grupo-card {{ (string)$grupoSeleccionadoId === (string)$grupo->id ? 'activo' : '' }}"
                        >

                            <strong>
                                {{ $grupo->nombre }}
                            </strong>

                            <span>
                                {{ $grupo->grado }}° semestre
                            </span>

                            <small>
                                {{ $grupo->alumnos_activos_count }} alumnos
                            </small>

                        </a>

                    @endforeach

                </div>

            @endif

        </section>


        {{-- 3. ALUMNOS DEL GRUPO --}}
        @if($grupoSeleccionado)
            @if(!$periodoDestino)

                <div class="aviso aviso-atencion">
No hay un periodo siguiente registrado. No es posible realizar la promoción hasta que exista un periodo destino.
                </div>

            @else

                @if(!$vistaPrevia)

                    <section class="card">

                        <div class="barra-grupo">

                            <div>

                                <h3>
                                    Grupo {{ $grupoSeleccionado->nombre }}
                                </h3>

                                <span class="contador">
                                    {{ $totalAlumnos }} alumnos encontrados
                                </span>

                            </div>

                        </div>


                       @if($inscripciones->isEmpty())

    <div class="aviso aviso-ok">
        <strong>Grupo procesado.</strong>

        No hay alumnos pendientes de promoción
        para el periodo destino seleccionado.
    </div>

@else

                            <form
                                method="POST"
                                action="{{ route('promocion.previsualizar') }}"
                                id="formDecisiones"
                            >

                                @csrf

                                <input
                                    type="hidden"
                                    name="periodo_origen"
                                    value="{{ $periodoOrigen->id }}"
                                >

                                <input
                                    type="hidden"
                                    name="periodo_destino"
                                    value="{{ $periodoDestino->id }}"
                                >

                                <input
                                    type="hidden"
                                    name="grupo_id"
                                    value="{{ $grupoSeleccionado->id }}"
                                >


                                {{-- HERRAMIENTAS --}}
                                <div class="herramientas">

                                    <input
                                        type="text"
                                        id="busquedaAlumnos"
                                        class="busqueda"
                                        placeholder="Buscar por matrícula, nombre o apellido..."
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-verde"
                                        id="btnPromoverTodos"
                                    >
                                        ✓ Promover a todos
                                    </button>

                                </div>


                                {{-- TABLA --}}
                                <div class="tabla-contenedor">

                                    <table id="tablaAlumnos">

                                        <thead>

                                            <tr>
                                                <th>#</th>
                                                <th>Matrícula</th>
                                                <th>Alumno</th>
                                                <th>Grupo actual</th>
                                                <th>Semestre</th>
                                                <th>Confirmación de promoción</th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($inscripciones as $inscripcion)

                                                <tr class="fila-alumno">

                                                    <td>
                                                        {{ $loop->iteration }}
                                                    </td>

                                                    <td class="matricula">

                                                        {{ $inscripcion->alumno->matricula ?? $inscripcion->alumno->id }}

                                                    </td>

                                                    <td class="nombre-alumno">

                                                        {{ $inscripcion->alumno->apellidos }},
                                                        {{ $inscripcion->alumno->nombres }}

                                                    </td>

                                                    <td>

                                                        <span class="etiqueta-grupo">
                                                            {{ $inscripcion->grupo->nombre }}
                                                        </span>

                                                    </td>

                                                    <td>
                                                        {{ $inscripcion->grupo->grado }}°
                                                    </td>

                                                    <td>

                                                        <select
                                                            class="select-decision decision-alumno"
                                                            name="decisiones[{{ $inscripcion->alumno_id }}]"
                                                            required
                                                        >

                                                            <option value="">
                                                                Seleccionar...
                                                            </option>

                                                            <option value="promover">
                                                                Confirmar promoción
                                                            </option>

                                                        </select>

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>


                                {{-- PROGRESO --}}
                                <div style="margin-top:20px">

                                    <div class="pie-acciones">

                                        <span class="contador" id="contadorDecisiones">
                                            0 de {{ $totalAlumnos }} decisiones seleccionadas
                                        </span>

                                        <span class="contador" id="porcentajeDecisiones">
                                            0%
                                        </span>

                                    </div>

                                    <div class="progreso">

                                        <div
                                            class="progreso-barra"
                                            id="barraProgreso"
                                        ></div>

                                    </div>

                                </div>


                                <div class="pie-acciones">

                                    <a
                                        href="{{ route('promocion.index', [
                                            'periodo_origen' => $periodoOrigen->id,
                                            'periodo_destino' => $periodoDestino->id
                                        ]) }}"
                                        class="btn btn-gris"
                                    >
                                        Cambiar de grupo
                                    </a>


                                    <button
                                        type="submit"
                                        class="btn btn-vino"
                                        id="btnRevisar"
                                        disabled
                                    >
                                        Revisar movimientos →
                                    </button>

                                </div>

                            </form>

                        @endif

                    </section>

                @else

                    {{-- 4. PREVISUALIZACIÓN --}}
                    <section class="card">

                        <div class="barra-grupo">

                            <h3>
                                Revisar movimientos del grupo
                                {{ $grupoSeleccionado->nombre }}
                            </h3>

                            <span class="etiqueta-grupo">
                                {{ $movimientos->count() }} alumnos
                            </span>

                        </div>


                        @php

                            $cantidadAvanzan = $movimientos
                                ->where('tipo', 'avanza')
                                ->count();

                            $cantidadEgresan = $movimientos
                                ->where('tipo', 'egreso')
                                ->count();

                        @endphp


                        <div class="aviso aviso-atencion">

                            Revisa los movimientos antes de confirmarlos.
                            Los alumnos avanzarán al siguiente semestre y se inscribirán
                            en el grupo correspondiente del periodo destino. Los alumnos de sexto
                            semestre serán registrados como egresados, conservando su última inscripción.

                        </div>


                        <div class="resumen-grid">

                            <div class="resumen-item">
                                <span>Promovidos</span>
                                <strong>{{ $cantidadAvanzan }}</strong>
                            </div>

                            <div class="resumen-item">
                                <span>Egresados</span>
                                <strong>{{ $cantidadEgresan }}</strong>
                            </div>

                        </div>


                        {{-- FORMULARIO FINAL --}}
                        <form
                            method="POST"
                            action="{{ route('promocion.guardar') }}"
                            id="formGuardarMovimientos"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="periodo_origen"
                                value="{{ $periodoOrigen->id }}"
                            >

                            <input
                                type="hidden"
                                name="periodo_destino"
                                value="{{ $periodoDestino->id }}"
                            >

                            <input
                                type="hidden"
                                name="grupo_id"
                                value="{{ $grupoSeleccionado->id }}"
                            >


                            {{-- DECISIONES ORIGINALES --}}
                            @foreach($movimientos as $movimiento)

                                @php
                                    $alumnoMovimiento = $movimiento['alumno'];

                                    $decisionMovimiento = 'promover';
                                @endphp

                                <input
                                    type="hidden"
                                    name="decisiones[{{ $alumnoMovimiento->id }}]"
                                    value="{{ $decisionMovimiento }}"
                                >

                            @endforeach


                            <div class="tabla-contenedor">

                                <table>

                                    <thead>

                                        <tr>
                                            <th>#</th>
                                            <th>Alumno</th>
                                            <th>Grupo anterior</th>
                                            <th>Promoción</th>
                                            <th>Grupo destino</th>
                                            <th>Resultado</th>
                                            <th>Observaciones</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($movimientos as $movimiento)

                                            @php
                                                $alumnoMovimiento = $movimiento['alumno'];

                                                $decisionMovimiento = $movimiento['tipo'] === 'egreso' ? 'Egreso' : 'Promover';
                                            @endphp

                                            <tr>

                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td class="nombre-alumno">

                                                    {{ $alumnoMovimiento->apellidos }},
                                                    {{ $alumnoMovimiento->nombres }}

                                                </td>

                                                <td>

                                                    <span class="etiqueta-grupo">
                                                        {{ $movimiento['inscripcion_origen']->grupo->nombre }}
                                                    </span>

                                                </td>

                                                <td>
                                                    {{ $decisionMovimiento }}
                                                </td>

                                                <td>

                                                    @if($movimiento['grupo_destino'])

                                                        <span class="etiqueta-grupo">
                                                            {{ $movimiento['grupo_destino']->nombre }}
                                                        </span>

                                                    @else

                                                        —

                                                    @endif

                                                </td>

                                                <td>

                                                    @if($movimiento['estado'] === 'inscribir')

                                                        <span class="estado estado-ok">
                                                            Se inscribirá
                                                        </span>

                                                    @elseif($movimiento['estado'] === 'egreso')

                                                        <span class="estado estado-egreso">
                                                            Egresado
                                                        </span>

                                                    @endif

                                                </td>

                                                <td>
                                                    {{ $movimiento['observaciones'] }}
                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>


                            <div class="pie-acciones">

                                <a
                                    href="{{ route('promocion.index', [
                                        'periodo_origen' => $periodoOrigen->id,
                                        'periodo_destino' => $periodoDestino->id,
                                        'grupo_id' => $grupoSeleccionado->id
                                    ]) }}"
                                    class="btn btn-gris"
                                >
                                    ← Regresar a las decisiones
                                </a>


                                <button
                                    type="submit"
                                    class="btn btn-verde"
                                >
                                    ✓ Confirmar movimientos
                                </button>

                            </div>

                        </form>

                    </section>

                @endif

            @endif

        @else

            <section class="card sin-datos">

                <h3 style="color:var(--vino)">
                    Selecciona un grupo
                </h3>

                <p>
                    Elige uno de los grupos anteriores para consultar
                    y procesar sus alumnos individualmente.
                </p>

            </section>

        @endif

    @endif

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMENTOS
    |--------------------------------------------------------------------------
    */

    const decisiones = document.querySelectorAll('.decision-alumno');

    const btnPromoverTodos = document.getElementById('btnPromoverTodos');


    const contador = document.getElementById('contadorDecisiones');

    const porcentaje = document.getElementById('porcentajeDecisiones');

    const barra = document.getElementById('barraProgreso');

    const btnRevisar = document.getElementById('btnRevisar');

    const buscador = document.getElementById('busquedaAlumnos');


    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR ESTILOS DE LAS DECISIONES
    |--------------------------------------------------------------------------
    */

    function actualizarEstilo(select) {

        select.classList.remove('promover');

        if (select.value === 'promover') {
            select.classList.add('promover');
        }


    }
 /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR CONTADOR Y PROGRESO
    |--------------------------------------------------------------------------
    */
   function actualizarContador() {

        if (!decisiones.length || !contador) {
            return;
        }

        const total = decisiones.length;

        const seleccionadas = Array.from(decisiones)
            .filter(select => select.value !== '')
            .length;

        const porcentajeActual = total > 0
            ? Math.round((seleccionadas / total) * 100)
            : 0;

        contador.textContent =
            seleccionadas + ' de ' + total + ' decisiones seleccionadas';

        if (porcentaje) {
            porcentaje.textContent = porcentajeActual + '%';
        }

        if (barra) {
            barra.style.width = porcentajeActual + '%';
        }

        if (btnRevisar) {
            btnRevisar.disabled = seleccionadas !== total;
        }

    }
    /*
    |--------------------------------------------------------------------------
    | APLICAR UNA DECISIÓN A TODOS LOS ALUMNOS
    |--------------------------------------------------------------------------
    */
    function aplicarDecisionGeneral(decision) {

        decisiones.forEach(function (select) {

            select.value = decision;

            actualizarEstilo(select);

        });

        actualizarContador();

    }
    if (btnPromoverTodos) {

        btnPromoverTodos.addEventListener('click', function () {

            if (!confirm('¿Deseas marcar a todos los alumnos de este grupo como promovidos? Podrás cambiar individualmente las excepciones.')) {
                return;
            }

            aplicarDecisionGeneral('promover');

        });

    }

    /*
    |--------------------------------------------------------------------------
    | CAMBIOS INDIVIDUALES
    |--------------------------------------------------------------------------
    */
    decisiones.forEach(function (select) {

        actualizarEstilo(select);

        select.addEventListener('change', function () {

            actualizarEstilo(this);

            actualizarContador();

        });

    });
    /*
    |--------------------------------------------------------------------------
    | BUSCADOR
    |--------------------------------------------------------------------------
    */
if (buscador) {

        buscador.addEventListener('input', function () {

            const texto = this.value.toLowerCase().trim();

            document.querySelectorAll('#tablaAlumnos tbody tr')
                .forEach(function (fila) {

                    fila.style.display = fila.innerText
                        .toLowerCase()
                        .includes(texto)
                        ? ''
                        : 'none';

                });

        });

    }
    /*
    |--------------------------------------------------------------------------
    | INICIALIZAR
    |--------------------------------------------------------------------------
    */
    actualizarContador();
    /*
    |--------------------------------------------------------------------------
    | CONFIRMAR FORMULARIO
    |--------------------------------------------------------------------------
    */
    const formularioGuardar = document.getElementById(
        'formGuardarMovimientos'
    );

    if (formularioGuardar) {

        formularioGuardar.addEventListener('submit', function (event) {

            const confirmado = confirm(
                '¿Estás seguro de guardar los movimientos de este grupo?'
            );

            if (!confirmado) {
                event.preventDefault();
            }

        });

    }

});
</script>
</body>
</html>
