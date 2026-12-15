
<x-app-layout>
    <style>
        .recuperacion-container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #35111d;
        }

        .recuperacion-header {
            background: linear-gradient(120deg, #5b1729, #8b2942);
            color: white;
            padding: 28px 30px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .recuperacion-header h1 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .recuperacion-header p {
            color: #f5dfe5;
            font-size: 14px;
        }

        .acciones-header {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-vino {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            background: white;
            color: #751f35;
            padding: 11px 18px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: .2s;
        }

        .btn-vino:hover {
            background: #f8e9ed;
            transform: translateY(-1px);
        }

        .btn-deshabilitado {
            opacity: .5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .recuperacion-card {
            background: white;
            border: 1px solid #eadde1;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(53, 17, 29, .04);
        }

        .recuperacion-card h2 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #5b1729;
        }

        .periodo-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .periodo-etiqueta {
            background: #f8e9ed;
            color: #751f35;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .estado-activo {
            color: #166534;
            background: #dcfce7;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        .tabla-recuperacion {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .tabla-recuperacion thead {
            background: #751f35;
            color: white;
        }

        .tabla-recuperacion th {
            padding: 13px 15px;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .tabla-recuperacion td {
            padding: 14px 15px;
            border-bottom: 1px solid #eadde1;
            font-size: 14px;
        }

        .tabla-recuperacion tbody tr:hover {
            background: #fff8fa;
        }

        .acciones-tabla {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .btn-accion {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-detalles {
            background: #f8e9ed;
            color: #751f35;
        }

        .btn-detalles:hover {
            background: #efd5dd;
        }

        .btn-editar {
            background: #dbeafe;
            color: #1e40af;
        }

        .btn-editar:hover {
            background: #bfdbfe;
        }

        .btn-eliminar {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-eliminar:hover {
            background: #fecaca;
        }

        .form-eliminar {
            display: inline;
            margin: 0;
        }

        .estado-vacio {
            text-align: center;
            padding: 45px 20px;
            color: #795965;
        }

        .estado-vacio strong {
            display: block;
            color: #5b1729;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .mensaje {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
        }

        @media (max-width: 640px) {
            .recuperacion-container {
                padding: 18px 12px;
            }

            .recuperacion-header {
                padding: 22px 18px;
            }

            .recuperacion-header h1 {
                font-size: 21px;
            }

            .recuperacion-card {
                padding: 17px;
            }

            .acciones-header {
                width: 100%;
                flex-direction: column;
            }

            .btn-vino {
                width: 100%;
            }
        }
    </style>

    <div class="recuperacion-container">

        {{-- ENCABEZADO --}}
        <div class="recuperacion-header">

            <div>
                <h1>Recuperación y Ordinario</h1>

                <p>
                    Administración de alumnos inscritos, materias adeudadas
                    y resultados de las oportunidades de evaluación.
                </p>
            </div>

            <div class="acciones-header">

                <a href="{{ route('dashboard') }}"
                   class="btn-vino">
                    ← Regresar
                </a>

                {{-- NUEVO BOTÓN DE HISTORIAL --}}
                <a href="{{ route('recuperacion-ordinario.historial') }}"
                   class="btn-vino">
                    Historial
                </a>

                <a href="{{ route('recuperacion-ordinario.crear') }}"
                   class="btn-vino {{ !$periodoActivo ? 'btn-deshabilitado' : '' }}"
                   @if(!$periodoActivo)
                       aria-disabled="true"
                       title="No hay un periodo escolar activo"
                   @endif>
                    + Registrar alumno
                </a>

            </div>
        </div>

        {{-- MENSAJES DEL SISTEMA --}}
        @if(session('success'))
            <div class="mensaje mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mensaje mensaje-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- ERRORES DE VALIDACIÓN --}}
        @if($errors->any())
            <div class="mensaje mensaje-error">
                <strong>Se encontraron los siguientes errores:</strong>

                <ul style="margin-top: 8px; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PERIODO ESCOLAR --}}
        <div class="recuperacion-card">

            <h2>Periodo escolar de trabajo</h2>

            @if($periodoActivo)

                <div class="periodo-info">

                    <span class="periodo-etiqueta">
                        {{ $periodoActivo->nombre }}
                    </span>

                    <span class="estado-activo">
                        Periodo activo
                    </span>

                </div>

                <p style="font-size: 13px; color: #795965; margin-top: 12px;">
                    El módulo utilizará este periodo para registrar y
                    consultar las inscripciones de Recuperación y Ordinario.
                </p>

            @else

                <div class="mensaje mensaje-error" style="margin: 0;">
                    No hay un periodo escolar activo. Para registrar alumnos,
                    primero debe activarse un periodo escolar.
                </div>

            @endif

        </div>

        {{-- LISTADO DE INSCRIPCIONES --}}
        <div class="recuperacion-card">

            <div style="display: flex; justify-content: space-between;
                        align-items: center; gap: 12px; flex-wrap: wrap;
                        margin-bottom: 15px;">

                <h2 style="margin: 0;">
                    Inscripciones registradas
                </h2>

                <span class="periodo-etiqueta">
                    Recuperación / Ordinario
                </span>

            </div>

            <div class="tabla-contenedor">

                <table class="tabla-recuperacion">

                    <thead>
                        <tr>
                            <th>Matrícula</th>
                            <th>Alumno</th>
                            <th>Semestre</th>
                            <th>Grupo</th>
                            <th>Materias inscritas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($inscripciones as $inscripcion)

                            <tr>

                                <td>
                                    {{ $inscripcion->alumno->matricula ?? 'Sin matrícula' }}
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
                                    {{ $inscripcion->materias->count() }}
                                </td>

                                <td>

                                    <div class="acciones-tabla">

                                        {{-- VER DETALLES --}}
                                        <a
                                            href="{{ route('recuperacion-ordinario.mostrar', $inscripcion->id) }}"
                                            class="btn-accion btn-detalles"
                                        >
                                            Ver detalles
                                        </a>

                                        {{-- EDITAR INSCRIPCIÓN --}}
                                        <a
                                            href="{{ route('recuperacion-ordinario.editar', $inscripcion->id) }}"
                                            class="btn-accion btn-editar"
                                        >
                                            Editar
                                        </a>

                                        {{-- ELIMINAR INSCRIPCIÓN --}}
                                        <form
                                            action="{{ route('recuperacion-ordinario.eliminar-inscripcion', $inscripcion->id) }}"
                                            method="POST"
                                            class="form-eliminar"
                                            onsubmit="return confirm('¿Estás seguro de eliminar esta inscripción? También se eliminarán todas las materias registradas y sus calificaciones de Recuperación y Ordinario. Esta acción no se puede deshacer.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-accion btn-eliminar"
                                            >
                                                Eliminar
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">

                                    <div class="estado-vacio">

                                        <strong>
                                            No hay inscripciones para mostrar
                                        </strong>

                                        <p>
                                            Cuando registres alumnos en este
                                            módulo, sus inscripciones aparecerán aquí.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</x-app-layout>
