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
            margin: 0 0 22px;
            color: var(--muted);
            font-size: 13px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .campo.completo {
            grid-column: 1 / -1;
        }

        label {
            font-size: 12px;
            font-weight: 800;
        }

        select {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #D8C8CE;
            border-radius: 7px;
            background: white;
            color: var(--texto);
            font-size: 13px;
            box-sizing: border-box;
        }

        select:focus {
            outline: 2px solid #E8C8D3;
            border-color: var(--vino);
        }

        .ayuda {
            color: var(--muted);
            font-size: 11px;
        }

        .periodo {
            padding: 12px 14px;
            border: 1px solid var(--borde);
            border-radius: 8px;
            background: var(--vino-claro);
            color: var(--vino);
            font-size: 13px;
            font-weight: 800;
        }

        .errores {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #F1BFC5;
            border-radius: 8px;
            background: #FDECEF;
            color: #842029;
            font-size: 13px;
        }

        .errores ul {
            margin: 0;
            padding-left: 20px;
        }

        .botones {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 24px;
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
            cursor: pointer;
        }

        .guardar {
            background: var(--vino);
            color: white;
        }

        .guardar:hover {
            background: var(--vino-oscuro);
        }

        .regresar {
            background: white;
            color: var(--vino);
        }

        @media (max-width: 650px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .campo.completo {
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

            <h1>Editar asignación de materia</h1>

            <p class="descripcion">
                Modifica los datos de la asignación correspondiente al periodo activo.
            </p>

            @if($errors->any())
                <div class="errores">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('asignaciones_materias.update', $asignacion->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="grid">

                    <div class="campo completo">

                        <label>Periodo escolar</label>

                        <div class="periodo">
                            {{ $ciclo->nombre }}

                            <span style="font-weight: normal;">
                                — {{ $ciclo->fecha_inicio?->format('d/m/Y') }}
                                al {{ $ciclo->fecha_fin?->format('d/m/Y') }}
                            </span>
                        </div>

                        <span class="ayuda">
                            El periodo no se puede cambiar desde la edición de una asignación.
                        </span>

                    </div>

                    <div class="campo">

                        <label for="docente_id">Docente</label>

                        <select
                            name="docente_id"
                            id="docente_id"
                            required
                        >
                            <option value="">Selecciona un docente</option>

                            @foreach($docentes as $docente)

                                <option
                                    value="{{ $docente->id }}"
                                    @selected(
                                        (string) old('docente_id', $asignacion->docente_id)
                                        === (string) $docente->id
                                    )
                                >
                                    {{ $docente->apellidos }},
                                    {{ $docente->nombres }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="campo">

                        <label for="materia_id">Materia</label>

                        <select
                            name="materia_id"
                            id="materia_id"
                            required
                        >
                            <option value="">Selecciona una materia</option>

                            @foreach($materias as $materia)

                                <option
                                    value="{{ $materia->id }}"
                                    data-semestre="{{ $materia->semestre }}"
                                    @selected(
                                        (string) old('materia_id', $asignacion->materia_id)
                                        === (string) $materia->id
                                    )
                                >
                                    {{ $materia->clave }} -
                                    {{ $materia->nombre }}
                                    ({{ $materia->semestre }}°)
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="campo completo">

                        <label for="grupo_id">Grupo</label>

                        <select
                            name="grupo_id"
                            id="grupo_id"
                            required
                        >
                            <option value="">Selecciona un grupo</option>

                            @foreach($grupos as $grupo)

                                <option
                                    value="{{ $grupo->id }}"
                                    data-semestre="{{ $grupo->grado }}"
                                    @selected(
                                        (string) old('grupo_id', $asignacion->grupo_id)
                                        === (string) $grupo->id
                                    )
                                >
                                    {{ $grupo->grado }}° {{ $grupo->nombre }}

                                    @if($grupo->especialidad)
                                        - {{ $grupo->especialidad }}
                                    @endif
                                </option>

                            @endforeach

                        </select>

                        <span class="ayuda">
                            Solo aparecen grupos del periodo de esta asignación
                            y de semestres permitidos.
                        </span>

                    </div>

                </div>

                <div class="botones">

                    <button type="submit" class="boton guardar">
                        Guardar cambios
                    </button>

                    <a
                        href="{{ route('asignaciones_materias.index', [
                            'ciclo_escolar_id' => $asignacion->ciclo_escolar_id
                        ]) }}"
                        class="boton regresar"
                    >
                        Cancelar
                    </a>

                </div>

            </form>

        </section>

    </div>

</x-app-layout>