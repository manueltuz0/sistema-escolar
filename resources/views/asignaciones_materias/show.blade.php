<x-app-layout>
    <style>
        :root {
            --vino: #7B1E3A;
            --vino-oscuro: #5D142B;
            --vino-claro: #F8F4F5;
            --borde: #E7D9DE;
            --texto: #33262B;
            --muted: #786A70;
        }

        .contenedor {
            max-width: 850px;
            margin: auto;
            padding: 25px 20px 40px;
            color: var(--texto);
        }

        .panel {
            background: white;
            border: 1px solid var(--borde);
            border-top: 5px solid var(--vino);
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(65, 18, 36, .05);
            padding: 24px;
        }

        h1 {
            margin: 0 0 7px;
            color: var(--vino);
            font-size: 24px;
            font-weight: 800;
        }

        .descripcion {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 13px;
        }

        .estado {
            display: inline-block;
            margin-bottom: 16px;
            padding: 6px 10px;
            border: 1px solid var(--borde);
            border-radius: 20px;
            background: var(--vino-claro);
            color: var(--vino);
            font-size: 11px;
            font-weight: 800;
        }

        .datos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .dato {
            padding: 14px;
            border: 1px solid var(--borde);
            border-radius: 8px;
            background: #FCFAFB;
        }

        .dato.completo {
            grid-column: 1 / -1;
        }

        .dato strong {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .dato span {
            color: var(--texto);
            font-size: 14px;
            font-weight: 700;
        }

        .nota {
            margin-top: 17px;
            padding: 12px 14px;
            border: 1px solid var(--borde);
            border-radius: 8px;
            background: var(--vino-claro);
            color: var(--vino);
            font-size: 12px;
        }

        .botones {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 22px;
        }

        .boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: 1px solid var(--vino);
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .regresar {
            background: white;
            color: var(--vino);
        }

        .editar {
            background: var(--vino);
            color: white;
        }

        .editar:hover {
            background: var(--vino-oscuro);
        }

        @media (max-width: 600px) {
            .datos {
                grid-template-columns: 1fr;
            }

            .dato.completo {
                grid-column: auto;
            }

            .panel {
                padding: 17px;
            }

            .boton {
                width: 100%;
            }
        }
    </style>

    <div class="contenedor">

        <section class="panel">

            <h1>Detalles de la asignación</h1>

            <p class="descripcion">
                Consulta la información de la materia asignada al docente y al grupo.
            </p>

            @if($asignacion->cicloEscolar && $asignacion->cicloEscolar->activo)

                <span class="estado">
                    Periodo activo
                </span>

            @else

                <span class="estado">
                    Consulta histórica
                </span>

            @endif

            <div class="datos">

                <div class="dato">
                    <strong>ID de asignación</strong>
                    <span>{{ $asignacion->id }}</span>
                </div>

                <div class="dato">
                    <strong>Periodo escolar</strong>
                    <span>
                        {{ $asignacion->cicloEscolar->nombre ?? 'Sin periodo' }}
                    </span>
                </div>

                <div class="dato completo">
                    <strong>Docente</strong>
                    <span>
                        {{ $asignacion->docente->nombres ?? 'Sin docente' }}
                        {{ $asignacion->docente->apellidos ?? '' }}
                    </span>
                </div>

                <div class="dato completo">
                    <strong>Materia</strong>
                    <span>
                        {{ $asignacion->materia->clave ?? '' }}

                        @if($asignacion->materia)
                            — {{ $asignacion->materia->nombre }}
                        @else
                            Sin materia
                        @endif
                    </span>
                </div>

                <div class="dato">
                    <strong>Grupo</strong>
                    <span>
                        {{ $asignacion->grupo->grado ?? '—' }}°
                        {{ $asignacion->grupo->nombre ?? 'Sin grupo' }}
                    </span>
                </div>

                <div class="dato">
                    <strong>Especialidad</strong>
                    <span>
                        {{ $asignacion->grupo->especialidad ?? 'Sin especialidad' }}
                    </span>
                </div>

                <div class="dato">
                    <strong>Semestre</strong>
                    <span>
                        {{ $asignacion->materia->semestre
                            ? $asignacion->materia->semestre . '° semestre'
                            : 'Sin semestre' }}
                    </span>
                </div>

                <div class="dato">
                    <strong>Fechas del periodo</strong>
                    <span>
                        @if($asignacion->cicloEscolar)

                            {{ $asignacion->cicloEscolar->fecha_inicio?->format('d/m/Y') ?? '—' }}
                            al
                            {{ $asignacion->cicloEscolar->fecha_fin?->format('d/m/Y') ?? '—' }}

                        @else

                            Sin fechas

                        @endif
                    </span>
                </div>

            </div>

            @if($asignacion->cicloEscolar && $asignacion->cicloEscolar->activo)

                <div class="botones">

                    <a
                        href="{{ route('asignaciones_materias.edit', $asignacion->id) }}"
                        class="boton editar"
                    >
                        Editar asignación
                    </a>

                    <a
                        href="{{ route('asignaciones_materias.index', [
                            'ciclo_escolar_id' => $asignacion->ciclo_escolar_id
                        ]) }}"
                        class="boton regresar"
                    >
                        Regresar
                    </a>

                </div>

            @else

                <div class="nota">
                    Este registro pertenece a un periodo anterior.
                    Puedes consultar sus datos, pero no editarlo ni eliminarlo.
                </div>

                <div class="botones">

                    <a
                        href="{{ route('asignaciones_materias.index', [
                            'ciclo_escolar_id' => $asignacion->ciclo_escolar_id
                        ]) }}"
                        class="boton regresar"
                    >
                        Regresar a las asignaciones
                    </a>

                </div>

            @endif

        </section>

    </div>

</x-app-layout>