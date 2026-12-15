
<x-app-layout>
    <style>
        .historial-container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #35111d;
        }

        .historial-header {
            background: linear-gradient(120deg, #5b1729, #8b2942);
            color: white;
            padding: 26px 30px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 24px;
        }

        .historial-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .historial-header p {
            color: #f5dfe5;
            font-size: 14px;
        }

        .btn-regresar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #751f35;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .historial-card {
            background: white;
            border: 1px solid #eadde1;
            border-radius: 14px;
            padding: 23px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(53, 17, 29, .04);
        }

        .historial-card h2 {
            color: #5b1729;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .busqueda-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .busqueda-input {
            flex: 1;
            min-width: 220px;
            border: 1px solid #ddcbd1;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 14px;
        }

        .btn-buscar {
            background: #751f35;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-limpiar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f1edef;
            color: #5b1729;
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
        }

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        .tabla-historial {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .tabla-historial thead {
            background: #751f35;
            color: white;
        }

        .tabla-historial th {
            padding: 13px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        .tabla-historial td {
            padding: 14px 13px;
            border-bottom: 1px solid #eadde1;
            font-size: 13px;
            vertical-align: middle;
        }

        .tabla-historial tbody tr:hover {
            background: #fff8fa;
        }

        .periodo {
            display: inline-block;
            background: #f8e9ed;
            color: #751f35;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-detalles {
            display: inline-flex;
            background: #f8e9ed;
            color: #751f35;
            padding: 8px 12px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 700;
            font-size: 12px;
            white-space: nowrap;
        }

        .estado-vacio {
            text-align: center;
            padding: 40px 20px;
            color: #795965;
        }

        .estado-vacio strong {
            display: block;
            color: #5b1729;
            font-size: 16px;
            margin-bottom: 7px;
        }

        .paginacion {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .historial-container {
                padding: 18px 12px;
            }

            .historial-header {
                padding: 22px 18px;
            }

            .historial-header h1 {
                font-size: 21px;
            }

            .btn-regresar {
                width: 100%;
            }

            .busqueda-form {
                flex-direction: column;
            }

            .busqueda-input,
            .btn-buscar,
            .btn-limpiar {
                width: 100%;
            }

            .historial-card {
                padding: 17px;
            }
        }
    </style>

    <div class="historial-container">

        {{-- ENCABEZADO --}}
        <div class="historial-header">
            <div>
                <h1>Historial de Recuperación y Ordinario</h1>
                <p>
                    Consulta las inscripciones y resultados de los alumnos
                    en los diferentes periodos escolares.
                </p>
            </div>

            <a href="{{ route('recuperacion-ordinario.index') }}"
               class="btn-regresar">
                ← Regresar al módulo
            </a>
        </div>

        {{-- BUSCADOR --}}
        <div class="historial-card">
            <h2>Buscar alumno</h2>

            <form
                action="{{ route('recuperacion-ordinario.historial') }}"
                method="GET"
                class="busqueda-form"
            >
                <input
                    type="text"
                    name="buscar"
                    class="busqueda-input"
                    placeholder="Matrícula, nombre o apellidos..."
                    value="{{ $buscar }}"
                >

                <button type="submit" class="btn-buscar">
                    Buscar
                </button>

                <a
                    href="{{ route('recuperacion-ordinario.historial') }}"
                    class="btn-limpiar"
                >
                    Limpiar
                </a>
            </form>
        </div>

        {{-- RESULTADOS --}}
        <div class="historial-card">

            <div style="display:flex; justify-content:space-between;
                        align-items:center; gap:12px; flex-wrap:wrap;
                        margin-bottom:18px;">

                <h2 style="margin:0;">Inscripciones históricas</h2>

                <span class="periodo">
                    {{ $inscripciones->total() }} registros
                </span>

            </div>

            <div class="tabla-contenedor">

                <table class="tabla-historial">

                    <thead>
                        <tr>
                            <th>Matrícula</th>
                            <th>Alumno</th>
                            <th>Semestre</th>
                            <th>Grupo</th>
                            <th>Periodo escolar</th>
                            <th>Materias</th>
                            <th>Fecha de inscripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($inscripciones as $inscripcion)

                            <tr>
                                <td>
                                    {{ $inscripcion->alumno->matricula ?? '—' }}
                                </td>

                                <td>
                                    {{ $inscripcion->alumno->nombres ?? '' }}
                                    {{ $inscripcion->alumno->apellidos ?? '' }}
                                </td>

                                <td>
                                    {{ $inscripcion->alumno->grupo->grado ?? '—' }}
                                </td>

                                <td>
                                    {{ $inscripcion->alumno->grupo->nombre ?? '—' }}
                                </td>

                                <td>
                                    <span class="periodo">
                                        {{ $inscripcion->cicloEscolar->nombre ?? '—' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $inscripcion->materias->count() }}
                                </td>

                                <td>
                                    {{ $inscripcion->created_at?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('recuperacion-ordinario.historial-detalle', $inscripcion->id) }}"
                                        class="btn-detalles"
                                    >
                                        Consultar historial
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="estado-vacio">
                                        <strong>No se encontraron inscripciones</strong>
                                        <p>
                                            No existen registros históricos
                                            para la búsqueda realizada.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="paginacion">
                {{ $inscripciones->links() }}
            </div>

        </div>

    </div>
</x-app-layout>
