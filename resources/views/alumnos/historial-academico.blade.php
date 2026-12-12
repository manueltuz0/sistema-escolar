
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trayectoria Académica</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f5f1f2;
            color: #33252a;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #eadde1;
            box-shadow: 0 6px 22px rgba(85, 18, 37, .09);
        }

        h1 {
            margin: 0;
            color: #551225;
            font-size: 27px;
        }

        .subtitulo {
            margin-top: 8px;
            color: #765f67;
            font-size: 14px;
        }

        .seccion {
            margin-top: 25px;
            padding: 22px;
            background: #fff;
            border: 1px solid #eadde1;
            border-radius: 11px;
        }

        .seccion h2 {
            margin: 0 0 18px;
            font-size: 19px;
            color: #741b32;
        }

        .datos {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .dato {
            min-width: 0;
            padding: 14px;
            background: #faf7f8;
            border: 1px solid #f0e6e9;
            border-radius: 8px;
        }

        .dato strong {
            display: block;
            margin-bottom: 7px;
            color: #7b626a;
            font-size: 13px;
        }

        .dato span {
            overflow-wrap: anywhere;
            font-size: 15px;
            font-weight: 600;
        }

        .estado {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .estado-activo {
            background: #e3f5e9;
            color: #237a48;
        }

        .estado-egresado {
            background: #e8edf9;
            color: #36558c;
        }

        .periodo {
            margin-top: 18px;
            overflow: hidden;
            border: 1px solid #eadde1;
            border-radius: 10px;
        }

        .periodo-header {
            padding: 17px 20px;
            background: #741b32;
            color: #fff;
        }

        .periodo-header h3 {
            margin: 0 0 7px;
            font-size: 17px;
        }

        .periodo-header p {
            margin: 5px 0 0;
            font-size: 13px;
            opacity: .95;
        }

        .periodo-contenido {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            padding: 17px;
        }

        .dato-periodo {
            padding: 13px;
            background: #faf7f8;
            border: 1px solid #f0e6e9;
            border-radius: 8px;
        }

        .dato-periodo strong {
            display: block;
            margin-bottom: 6px;
            color: #7b626a;
            font-size: 12px;
        }

        .dato-periodo span {
            color: #551225;
            font-size: 14px;
            font-weight: bold;
        }

        .movimiento {
            position: relative;
            margin-bottom: 13px;
            padding: 16px;
            background: #faf7f8;
            border: 1px solid #eadde1;
            border-radius: 9px;
        }

        .movimiento:last-child {
            margin-bottom: 0;
        }

        .movimiento strong {
            color: #741b32;
            font-size: 15px;
        }

        .movimiento p {
            margin: 8px 0 0;
            color: #765f67;
            font-size: 13px;
            line-height: 1.5;
        }

        .vacio {
            margin: 0;
            padding: 16px;
            color: #765f67;
            background: #faf7f8;
            border: 1px dashed #d9c2ca;
            border-radius: 8px;
            font-size: 14px;
        }

        .acciones {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-regresar {
            background: #f0e6e9;
            color: #551225;
        }

        .btn-regresar:hover {
            background: #e6d5db;
        }

        @media (max-width: 650px) {
            body {
                padding: 18px 10px;
            }

            .contenedor {
                padding: 18px;
            }

            .seccion {
                padding: 15px;
            }

            .datos,
            .periodo-contenido {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Trayectoria Académica</h1>

    <p class="subtitulo">
        Consulta del recorrido escolar, periodos cursados y movimientos registrados del alumno.
    </p>

    {{-- DATOS DEL ALUMNO --}}
    <div class="seccion">

        <h2>Datos del alumno</h2>

        <div class="datos">

            <div class="dato">
                <strong>Matrícula</strong>
                <span>{{ $alumno->matricula }}</span>
            </div>

            <div class="dato">
                <strong>Nombre completo</strong>
                <span>{{ $alumno->nombres }} {{ $alumno->apellidos }}</span>
            </div>

            <div class="dato">
                <strong>Estado del alumno</strong>
                <span>
                    @if ($alumno->estado === 'Egresado')
                        <span class="estado estado-egresado">Egresado</span>
                    @else
                        <span class="estado estado-activo">Activo</span>
                    @endif
                </span>
            </div>

            <div class="dato">
                <strong>Grupo actual</strong>
                <span>{{ $alumno->grupo->nombre ?? 'Sin asignar' }}</span>
            </div>

            <div class="dato">
                <strong>Semestre actual</strong>
                <span>
                    {{ $alumno->grupo->grado ?? 'No disponible' }}
                </span>
            </div>

            <div class="dato">
                <strong>Periodos registrados</strong>
                <span>{{ $historial->count() }}</span>
            </div>

        </div>

    </div>

    {{-- TRAYECTORIA ESCOLAR --}}
    <div class="seccion">

        <h2>Recorrido escolar</h2>

        @forelse ($historial as $inscripcion)

            @php
                $grupo = $inscripcion->grupo;
                $ciclo = $inscripcion->cicloEscolar;
            @endphp

            <div class="periodo">

                <div class="periodo-header">

                    <h3>
                        {{ $ciclo->nombre ?? 'Periodo escolar no disponible' }}
                    </h3>

                    <p>
                        @if ($ciclo && $ciclo->fecha_inicio)
                            {{ \Carbon\Carbon::parse($ciclo->fecha_inicio)->format('d/m/Y') }}
                        @else
                            Fecha de inicio no disponible
                        @endif

                        -

                        @if ($ciclo && $ciclo->fecha_fin)
                            {{ \Carbon\Carbon::parse($ciclo->fecha_fin)->format('d/m/Y') }}
                        @else
                            Fecha de término no disponible
                        @endif
                    </p>

                </div>

                <div class="periodo-contenido">

                    <div class="dato-periodo">
                        <strong>Semestre cursado</strong>
                        <span>
                            {{ $grupo->grado ?? 'No disponible' }}
                            @if ($grupo && $grupo->grado)
                                {{ $grupo->grado == 1 ? '° semestre' : '° semestre' }}
                            @endif
                        </span>
                    </div>

                    <div class="dato-periodo">
                        <strong>Grupo</strong>
                        <span>
                            {{ $grupo->nombre ?? 'No disponible' }}
                        </span>
                    </div>

                    <div class="dato-periodo">
                        <strong>Estado de inscripción</strong>
                        <span>
                            {{ $inscripcion->estado ?? 'No disponible' }}
                        </span>
                    </div>

                </div>

            </div>

        @empty

            <p class="vacio">
                El alumno todavía no tiene inscripciones registradas.
            </p>

        @endforelse

    </div>

    {{-- MOVIMIENTOS ESCOLARES --}}
    <div class="seccion">

        <h2>Movimientos escolares</h2>

        @forelse ($movimientos as $movimiento)

            <div class="movimiento">

                <strong>
                    {{
    match ($movimiento->tipo_movimiento) {
        'ingreso' => 'Ingreso inicial',
        'avanza' => 'Promoción',
        'egreso' => 'Egreso',
        'cambio_manual' => 'Cambio de grupo',
        default => ucfirst(str_replace('_', ' ', $movimiento->tipo_movimiento)),
    }
}}
                </strong>

                <p>
                    <strong>Fecha:</strong>

                    {{ $movimiento->fecha_movimiento
                        ? $movimiento->fecha_movimiento->format('d/m/Y H:i')
                        : 'No disponible' }}
                </p>

                <p>
                    <strong>Grupo anterior:</strong>
                    {{ $movimiento->grupoAnterior->nombre ?? 'Sin registro' }}
                </p>

                <p>
                    <strong>Grupo nuevo:</strong>
                    {{ $movimiento->grupoNuevo->nombre ?? 'Sin registro' }}
                </p>

                <p>
                    <strong>Periodo anterior:</strong>
                    {{ $movimiento->periodoAnterior->nombre ?? 'Sin registro' }}
                </p>

                <p>
                    <strong>Periodo nuevo:</strong>
                    {{ $movimiento->periodoNuevo->nombre ?? 'Sin registro' }}
                </p>

                @if ($movimiento->observaciones)

                    <p>
                        <strong>Observaciones:</strong>
                        {{ $movimiento->observaciones }}
                    </p>

                @endif

            </div>

        @empty

            <p class="vacio">
                No hay movimientos escolares registrados para este alumno.
            </p>

        @endforelse

    </div>

    {{-- BOTÓN REGRESAR --}}
    <div class="acciones">

        <a href="{{ route('alumnos.show', $alumno->id) }}"
           class="btn btn-regresar">
            Regresar al expediente
        </a>

    </div>

</div>

</body>
</html>
