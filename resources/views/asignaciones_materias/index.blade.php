
<x-app-layout>
    @php
        if ($cicloSeleccionado) {
            $cicloFiltro = $ciclosEscolares->firstWhere(
                'id',
                $cicloSeleccionado
            );

            $semestresFiltro = $cicloFiltro?->semestres ?? [];
        } else {
            $semestresFiltro = $ciclosEscolares
                ->flatMap(fn ($ciclo) => $ciclo->semestres ?? [])
                ->unique()
                ->sort()
                ->values()
                ->all();
        }

        $semestresFiltro = collect($semestresFiltro)
            ->map(fn ($semestre) => (int) $semestre)
            ->filter(fn ($semestre) => $semestre >= 1 && $semestre <= 6)
            ->unique()
            ->sort()
            ->values();

        $totalAsignaciones = $asignaciones->total();
    @endphp

    <style>
        :root {
            --vino: #7B1E3A;
            --vino-oscuro: #5D142B;
            --vino-claro: #F8F4F5;
            --borde: #E9E0E3;
            --texto: #33262B;
            --muted: #786A70;
            --fondo: #FCFAFB;
        }

        .asignaciones-container {
            max-width: 1450px;
            margin: auto;
            padding: 28px 22px 45px;
            color: var(--texto);
        }

        /* ENCABEZADO */

        .encabezado {
            background: white;
            border: 1px solid var(--borde);
            border-top: 5px solid var(--vino);
            border-radius: 12px;
            padding: 23px 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(65, 18, 36, .04);
        }

        .encabezado h1 {
            margin: 0;
            color: var(--vino);
            font-size: 25px;
            font-weight: 800;
        }

        .encabezado p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* MENSAJES */

        .mensaje {
            padding: 13px 16px;
            margin-bottom: 17px;
            border-radius: 8px;
            background: var(--vino-claro);
            border: 1px solid var(--borde);
            color: var(--vino);
            font-size: 13px;
        }

        .mensaje-error {
            background: #FFF4F4;
            border-color: #F1CACA;
            color: #842029;
        }

        /* PANEL PRINCIPAL */

        .panel {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 23px;
            box-shadow: 0 3px 12px rgba(65, 18, 36, .04);
        }

        .barra-acciones {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .boton {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 7px;
            border: 1px solid var(--vino);
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .boton-vino {
            background: var(--vino);
            color: white;
        }

        .boton-vino:hover {
            background: var(--vino-oscuro);
            color: white;
        }

        .boton-outline {
            background: white;
            color: var(--vino);
        }

        .boton-outline:hover {
            background: var(--vino-claro);
            color: var(--vino);
        }

        /* TITULOS */

        .titulo-seccion {
            color: var(--vino);
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        .descripcion {
            color: var(--muted);
            font-size: 12px;
            margin: 6px 0 20px;
        }

        /* RESUMEN */

        .resumen {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 13px 15px;
            background: var(--vino-claro);
            border: 1px solid var(--borde);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .resumen strong {
            color: var(--vino);
            font-size: 14px;
        }

        .resumen span {
            color: var(--muted);
            font-size: 12px;
        }

        /* FILTROS */

        .filtros {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.3fr;
            gap: 14px;
            padding: 17px;
            background: var(--fondo);
            border: 1px solid var(--borde);
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .campo-filtro {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .campo-filtro label {
            color: var(--texto);
            font-size: 12px;
            font-weight: 800;
        }

        .campo-filtro input,
        .campo-filtro select {
            width: 100%;
            min-height: 41px;
            padding: 9px 11px;
            border: 1px solid #D8C8CE;
            border-radius: 7px;
            background: white;
            color: var(--texto);
            font-size: 12px;
            box-sizing: border-box;
        }

        .campo-filtro input:focus,
        .campo-filtro select:focus {
            outline: 2px solid #E8C8D3;
            border-color: var(--vino);
        }

        .acciones-filtro {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
        }

        /* TABLA */

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--borde);
            border-radius: 9px;
        }

        .tabla-asignaciones {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        .tabla-asignaciones th {
            padding: 14px 13px;
            background: var(--vino);
            color: white;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .tabla-asignaciones td {
            padding: 14px 13px;
            border-bottom: 1px solid #EFE5E8;
            font-size: 12px;
            vertical-align: middle;
        }

        .tabla-asignaciones tbody tr:nth-child(even) {
            background: #FCFAFB;
        }

        .tabla-asignaciones tbody tr:hover {
            background: var(--vino-claro);
        }

        .tabla-asignaciones tbody tr:last-child td {
            border-bottom: none;
        }

        .docente-nombre {
            font-weight: 800;
            color: var(--texto);
            min-width: 145px;
        }

        .materia-nombre {
            font-weight: 600;
            color: var(--texto);
            min-width: 190px;
            max-width: 310px;
        }

        .grupo-texto {
            font-weight: 800;
            color: var(--vino);
            white-space: nowrap;
        }

        .etiqueta {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: var(--vino-claro);
            border: 1px solid var(--borde);
            color: var(--vino);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .etiqueta-historica {
            background: #F1F1F1;
            border-color: #DDDDDD;
            color: #666;
        }

        /* ACCIONES */

        .acciones {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .accion {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border-radius: 6px;
            border: 1px solid var(--borde);
            text-decoration: none;
            cursor: pointer;
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
        }

        .accion-ver {
            background: var(--vino-claro);
            color: var(--vino);
        }

        .accion-ver:hover {
            background: #F0E3E8;
            color: var(--vino-oscuro);
        }

        .accion-editar {
            background: white;
            color: var(--vino);
            border-color: var(--vino);
        }

        .accion-editar:hover {
            background: var(--vino-claro);
        }

        .accion-eliminar {
            background: var(--vino);
            color: white;
            border-color: var(--vino);
        }

        .accion-eliminar:hover {
            background: var(--vino-oscuro);
        }

        .acciones form {
            margin: 0;
        }

        /* PAGINACION */

        .paginacion {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 22px;
        }

        .paginacion-info {
            color: var(--muted);
            font-size: 12px;
        }

        .paginacion-links {
            min-width: 0;
        }

        /* SIN RESULTADOS */

        .sin-resultados {
            padding: 38px 15px;
            text-align: center;
            color: var(--muted);
            background: var(--fondo);
            border: 1px dashed var(--borde);
            border-radius: 9px;
        }

        .sin-resultados strong {
            display: block;
            color: var(--vino);
            font-size: 15px;
            margin-bottom: 7px;
        }

        .sin-resultados p {
            margin: 0;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .filtros {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            .asignaciones-container {
                padding: 15px 10px 25px;
            }

            .encabezado {
                padding: 18px;
            }

            .encabezado h1 {
                font-size: 21px;
            }

            .panel {
                padding: 14px;
            }

            .barra-acciones {
                flex-direction: column;
                align-items: stretch;
            }

            .barra-acciones .boton {
                width: 100%;
            }

            .filtros {
                grid-template-columns: 1fr;
                padding: 13px;
            }

            .acciones-filtro {
                flex-direction: column;
            }

            .acciones-filtro .boton {
                width: 100%;
            }

            .paginacion {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="asignaciones-container">

        {{-- ENCABEZADO --}}
        <header class="encabezado">
            <h1>Asignaciones de materias</h1>

            <p>
                Consulta y administra las materias asignadas a los docentes,
                sus semestres y grupos.
            </p>
        </header>

        {{-- MENSAJES --}}
        @if(session('success'))
            <div class="mensaje">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mensaje mensaje-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mensaje mensaje-error">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="panel">

            {{-- BOTONES PRINCIPALES --}}
            <div class="barra-acciones">

                <a href="{{ route('horarios.index') }}"
                   class="boton boton-outline">
                    ← Regresar a horarios
                </a>

                <a href="{{ route('asignaciones_materias.create') }}"
                   class="boton boton-vino">
                    + Registrar asignación
                </a>

            </div>

            {{-- TITULO --}}
            <h2 class="titulo-seccion">
                Todas las asignaciones
            </h2>

            <p class="descripcion">
                Busca y filtra las asignaciones por docente, materia,
                semestre, grupo o periodo escolar.
            </p>

            {{-- RESUMEN --}}
            <div class="resumen">
                <strong>
                    {{ $totalAsignaciones }}
                    {{ $totalAsignaciones === 1 ? 'asignación registrada' : 'asignaciones registradas' }}
                </strong>

                <span>
                    @if($cicloSeleccionado)
                        Periodo seleccionado:
                        {{ $ciclosEscolares->firstWhere('id', $cicloSeleccionado)?->nombre ?? 'No identificado' }}
                    @else
                        Consulta de todos los periodos escolares
                    @endif
                </span>
            </div>

            {{-- FILTROS --}}
            <form method="GET"
      action="{{ route('asignaciones_materias.index') }}"
      class="filtros"
      id="formularioFiltros">   

                <div class="campo-filtro">
                    <label for="buscarAsignacion">
                        Buscar docente o materia
                    </label>

                    <input
                        type="search"
                        id="buscarAsignacion"
                        name="buscar"
                        value="{{ request('buscar') }}"
                        placeholder="Escribe un nombre o materia..."
                    >
                </div>

                <div class="campo-filtro">
                    <label for="filtroSemestre">
                        Semestre
                    </label>

                    <select id="filtroSemestre" name="semestre">
                        <option value="">
                            Todos los semestres
                        </option>

                        @foreach($semestresFiltro as $semestre)
                            <option
                                value="{{ $semestre }}"
                                @selected(request('semestre') == $semestre)
                            >
                                {{ $semestre }}° semestre
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo-filtro">
                    <label for="filtroGrupo">
                        Grupo
                    </label>

                    <select id="filtroGrupo" name="grupo">
                        <option value="">
                            Todos los grupos
                        </option>

                        @foreach($grupos as $grupo)
                            <option
                                value="{{ $grupo->nombre }}"
                                @selected(request('grupo') == $grupo->nombre)
                            >
                                {{ $grupo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="campo-filtro">
                    <label for="ciclo_escolar_id">
                        Periodo escolar
                    </label>

                    <select
                        name="ciclo_escolar_id"
                        id="ciclo_escolar_id"
                    >
                        <option value="">
                            Todos los periodos
                        </option>

                        @foreach($ciclosEscolares as $ciclo)
                            <option
                                value="{{ $ciclo->id }}"
                                @selected(
                                    (string) $cicloSeleccionado ===
                                    (string) $ciclo->id
                                )
                            >
                                {{ $ciclo->nombre }}

                                @if($ciclo->activo)
                                    (Activo)
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="acciones-filtro">

                    <a href="{{ route('asignaciones_materias.index') }}"
                       class="boton boton-outline">
                        Limpiar filtros
                    </a>

                    <button type="submit"
                            class="boton boton-vino">
                        Buscar asignaciones
                    </button>

                </div>

            </form>

            {{-- TABLA --}}
            @if($asignaciones->count() > 0)

                <div class="tabla-contenedor">

                    <table class="tabla-asignaciones">

                        <thead>
                            <tr>
                                <th>Docente</th>
                                <th>Materia</th>
                                <th>Grupo</th>
                                <th>Semestre</th>
                                <th>Periodo escolar</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($asignaciones as $asignacion)

                                @php
                                    $nombreDocente = trim(
                                        ($asignacion->docente->nombres ?? '') . ' ' .
                                        ($asignacion->docente->apellidos ?? '')
                                    );

                                    $nombreMateria =
                                        $asignacion->materia->nombre ?? 'Sin materia';

                                    $nombreGrupo =
                                        $asignacion->grupo->nombre ?? 'Sin grupo';

                                    $semestre =
                                        $asignacion->materia->semestre ?? null;

                                    $esPeriodoActivo =
                                        $asignacion->cicloEscolar &&
                                        $asignacion->cicloEscolar->activo;
                                @endphp

                                <tr>

                                    {{-- DOCENTE --}}
                                    <td>
                                        <div class="docente-nombre">
                                            {{ $nombreDocente ?: 'Sin docente' }}
                                        </div>
                                    </td>

                                    {{-- MATERIA --}}
                                    <td>
                                        <div class="materia-nombre">
                                            {{ $nombreMateria }}
                                        </div>
                                    </td>

                                    {{-- GRUPO --}}
                                    <td>
                                        <span class="grupo-texto">
                                            {{ $nombreGrupo }}
                                        </span>
                                    </td>

                                    {{-- SEMESTRE --}}
                                    <td>
                                        @if($semestre)
                                            <span class="etiqueta">
                                                {{ $semestre }}° semestre
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    {{-- PERIODO --}}
                                    <td>
                                        {{ $asignacion->cicloEscolar->nombre ?? 'Sin periodo' }}
                                    </td>

                                    {{-- ESTADO --}}
                                    <td>
                                        @if($esPeriodoActivo)
                                            <span class="etiqueta">
                                                Activo
                                            </span>
                                        @else
                                            <span class="etiqueta etiqueta-historica">
                                                Histórico
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACCIONES --}}
                                    <td>
                                        <div class="acciones">

                                            <a
                                                href="{{ route('asignaciones_materias.show', $asignacion->id) }}"
                                                class="accion accion-ver"
                                                title="Consultar asignación"
                                            >
                                                Ver
                                            </a>

                                            @if($esPeriodoActivo)

                                                <a
                                                    href="{{ route('asignaciones_materias.edit', $asignacion->id) }}"
                                                    class="accion accion-editar"
                                                    title="Editar asignación"
                                                >
                                                    Editar
                                                </a>

                                                <form
                                                    action="{{ route('asignaciones_materias.destroy', $asignacion->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Deseas eliminar esta asignación?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="accion accion-eliminar"
                                                        title="Eliminar asignación"
                                                    >
                                                        Eliminar
                                                    </button>
                                                </form>

                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- PAGINACIÓN --}}
                <div class="paginacion">

                    <div class="paginacion-info">
                        Mostrando
                        {{ $asignaciones->firstItem() }}
                        a
                        {{ $asignaciones->lastItem() }}
                        de
                        {{ $asignaciones->total() }}
                        asignaciones.
                    </div>

                    <div class="paginacion-links">
                        {{ $asignaciones->links() }}
                    </div>

                </div>

            @else

                {{-- SIN RESULTADOS --}}
                <div class="sin-resultados">

                    <strong>
                        No se encontraron asignaciones
                    </strong>

                    @if($totalAsignaciones > 0)
                        <p>
                            Intenta cambiar los filtros de búsqueda
                            para encontrar otros registros.
                        </p>
                    @else
                        <p>
                            Todavía no hay asignaciones registradas
                            para los criterios seleccionados.
                        </p>
                    @endif

                </div>

            @endif

        </section>

    </div>
</x-app-layout>
