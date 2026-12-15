
<x-app-layout>
    <style>
        .detalle-container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #35111d;
        }

        .detalle-header {
            background: linear-gradient(120deg, #5b1729, #8b2942);
            color: white;
            padding: 26px 30px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 24px;
        }

        .detalle-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .detalle-header p {
            color: #f5dfe5;
            font-size: 14px;
        }

        .btn-regresar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: white;
            color: #751f35;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .btn-regresar:hover {
            background: #f8e9ed;
        }

        .detalle-card {
            background: white;
            border: 1px solid #eadde1;
            border-radius: 14px;
            padding: 23px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(53, 17, 29, .04);
        }

        .detalle-card h2 {
            color: #5b1729;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .datos-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .dato {
            background: #fff8fa;
            border: 1px solid #f0dfe4;
            padding: 15px;
            border-radius: 10px;
        }

        .dato-label {
            display: block;
            color: #795965;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .dato-valor {
            color: #35111d;
            font-size: 15px;
            font-weight: 700;
        }

        .periodo-etiqueta {
            display: inline-block;
            background: #f8e9ed;
            color: #751f35;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        /* TABLA */
        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
        }

        .tabla-materias {
            width: 100%;
            min-width: 1350px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .tabla-materias thead {
            background: #751f35;
            color: white;
        }

        .tabla-materias th {
            padding: 14px 10px;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .tabla-materias td {
            padding: 14px 10px;
            border-bottom: 1px solid #eadde1;
            font-size: 13px;
            vertical-align: middle;
            text-align: center;
        }

        .tabla-materias tbody tr:hover {
            background: #fff8fa;
        }

        .tabla-materias td:nth-child(2) {
            text-align: left;
            min-width: 230px;
        }

        .estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .estado-pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .estado-aprobado {
            background: #dcfce7;
            color: #166534;
        }

        .estado-reprobado {
            background: #fee2e2;
            color: #991b1b;
        }

        .estado-ordinario {
            background: #dbeafe;
            color: #1e40af;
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

        /* FORMULARIOS DE CAPTURA */
        .form-calificacion {
            min-width: 180px;
        }

        .form-calificacion input {
            width: 100%;
            padding: 8px;
            border: 1px solid #eadde1;
            border-radius: 7px;
            margin-bottom: 7px;
            color: #35111d;
            font-size: 13px;
        }

        .form-calificacion input:focus {
            outline: none;
            border-color: #8b2942;
            box-shadow: 0 0 0 2px rgba(139, 41, 66, .10);
        }

        .btn-calificacion {
            width: 100%;
            color: white;
            padding: 9px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            border: none;
        }

        .btn-recuperacion {
            background: #751f35;
        }

        .btn-recuperacion:hover {
            background: #5b1729;
        }

        .btn-ordinario {
            background: #1e40af;
        }

        .btn-ordinario:hover {
            background: #1e3a8a;
        }

        .sin-acciones {
            color: #64748b;
            font-size: 12px;
        }

        /* BOTONES DE EDITAR Y ELIMINAR */
        .acciones-materia {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 145px;
            white-space: nowrap;
        }

        .acciones-materia form {
            display: inline-flex;
            margin: 0;
            padding: 0;
        }

        .btn-accion {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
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

        /* MENSAJES */
        .mensaje {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 600;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @media (max-width: 800px) {
            .datos-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .detalle-container {
                padding: 18px 12px;
            }

            .detalle-header {
                padding: 22px 18px;
            }

            .detalle-header h1 {
                font-size: 21px;
            }

            .btn-regresar {
                width: 100%;
            }

            .datos-grid {
                grid-template-columns: 1fr;
            }

            .detalle-card {
                padding: 17px;
            }
        }
    </style>

    <div class="detalle-container">

        {{-- ENCABEZADO --}}
        <div class="detalle-header">
            <div>
                <h1>Detalles de la inscripción</h1>
                <p>
                    Consulta y administración de materias y resultados
                    de Recuperación y Ordinario.
                </p>
            </div>

            <a href="{{ route('recuperacion-ordinario.index') }}"
               class="btn-regresar">
                ← Regresar al listado
            </a>
        </div>

        {{-- MENSAJES --}}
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

        @if($errors->any())
            <div class="mensaje mensaje-error">
                <strong>Se encontraron los siguientes errores:</strong>

                <ul style="list-style:disc; padding-left:20px; margin-top:7px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMACIÓN DEL ALUMNO --}}
        <div class="detalle-card">
            <h2>Información del alumno</h2>

            <div class="datos-grid">

                <div class="dato">
                    <span class="dato-label">Matrícula</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->matricula ?? 'Sin matrícula' }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Nombre completo</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->nombres ?? '' }}
                        {{ $inscripcion->alumno->apellidos ?? '' }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Semestre</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->grupo->grado ?? '—' }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Grupo</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->grupo->nombre ?? '—' }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Periodo escolar</span>
                    <span class="dato-valor">
                        {{ $periodoActivo->nombre }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Fecha de inscripción</span>
                    <span class="dato-valor">
                        {{ $inscripcion->created_at?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>

            </div>
        </div>

        {{-- MATERIAS INSCRITAS --}}
        <div class="detalle-card">

            <div style="display:flex; justify-content:space-between;
                        align-items:center; gap:12px; flex-wrap:wrap;
                        margin-bottom:18px;">

                <h2 style="margin:0;">Materias inscritas</h2>

                <span class="periodo-etiqueta">
                    {{ $inscripcion->materias->count() }} materias
                </span>

            </div>

            <div class="tabla-contenedor">

                <table class="tabla-materias">

                    <thead>
                        <tr>
                            <th>Clave</th>
                            <th>Materia</th>
                            <th>Calificación original</th>
                            <th>Recuperación</th>
                            <th>Fecha</th>
                            <th>Ordinario</th>
                            <th>Fecha</th>
                            <th>Estado actual</th>
                            <th>Captura</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($inscripcion->materias as $materiaRecuperacion)

                            @php
                                $estado = $materiaRecuperacion->estado;

                                $claseEstado = match($estado) {
                                    'aprobada_recuperacion',
                                    'aprobada_ordinario' => 'estado-aprobado',

                                    'pendiente_ordinario' => 'estado-ordinario',

                                    'reprobada' => 'estado-reprobado',

                                    default => 'estado-pendiente',
                                };

                                $textoEstado = match($estado) {
                                    'aprobada_recuperacion' => 'Aprobada en recuperación',
                                    'pendiente_ordinario' => 'Pendiente de ordinario',
                                    'aprobada_ordinario' => 'Aprobada en ordinario',
                                    'reprobada' => 'Reprobada',
                                    default => 'Pendiente',
                                };
                            @endphp

                            <tr>

                                <td>
                                    {{ $materiaRecuperacion->asignacionMateria->materia->clave ?? '—' }}
                                </td>

                                <td>
                                    {{ $materiaRecuperacion->asignacionMateria->materia->nombre ?? 'Materia no disponible' }}
                                </td>

                                <td>
                                    {{ $materiaRecuperacion->calificacion_original ?? '—' }}
                                </td>

                                <td>
                                    {{ $materiaRecuperacion->calificacion_recuperacion ?? 'Sin calificar' }}
                                </td>

                                <td>
                                    {{ $materiaRecuperacion->fecha_recuperacion?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td>
                                    {{ $materiaRecuperacion->calificacion_ordinario ?? 'Sin calificar' }}
                                </td>

                                <td>
                                    {{ $materiaRecuperacion->fecha_ordinario?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td>
                                    <span class="estado {{ $claseEstado }}">
                                        {{ $textoEstado }}
                                    </span>
                                </td>

                                {{-- CAPTURA DE CALIFICACIONES --}}
                                <td>

                                    @if($estado === 'pendiente')

                                        <form
                                            class="form-calificacion"
                                            action="{{ route('recuperacion-ordinario.actualizar-calificacion', $materiaRecuperacion->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="tipo"
                                                   value="recuperacion">

                                            <input type="number"
                                                   name="calificacion"
                                                   min="0"
                                                   max="100"
                                                   step="0.01"
                                                   placeholder="Calificación"
                                                   required>

                                            <input type="date"
                                                   name="fecha"
                                                   required>

                                            <button type="submit"
                                                    class="btn-calificacion btn-recuperacion">
                                                Registrar Recuperación
                                            </button>
                                        </form>

                                    @elseif($estado === 'pendiente_ordinario')

                                        <form
                                            class="form-calificacion"
                                            action="{{ route('recuperacion-ordinario.actualizar-calificacion', $materiaRecuperacion->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="tipo"
                                                   value="ordinario">

                                            <input type="number"
                                                   name="calificacion"
                                                   min="0"
                                                   max="100"
                                                   step="0.01"
                                                   placeholder="Calificación"
                                                   required>

                                            <input type="date"
                                                   name="fecha"
                                                   required>

                                            <button type="submit"
                                                    class="btn-calificacion btn-ordinario">
                                                Registrar Ordinario
                                            </button>
                                        </form>

                                    @else

                                        <span class="sin-acciones">
                                            Sin capturas pendientes
                                        </span>

                                    @endif

                                </td>

                                {{-- ACCIONES DE LA MATERIA --}}
                                <td>
                                    <div class="acciones-materia">

                                        <a
                                            href="{{ route('recuperacion-ordinario.editar-materia', $materiaRecuperacion->id) }}"
                                            class="btn-accion btn-editar"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('recuperacion-ordinario.eliminar-materia', $materiaRecuperacion->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Estás seguro de eliminar esta materia? También se eliminarán sus calificaciones y fechas de Recuperación y Ordinario. Esta acción no se puede deshacer.');"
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
                                <td colspan="10">
                                    <div class="estado-vacio">
                                        <strong>No hay materias registradas</strong>
                                        <p>
                                            Esta inscripción todavía no tiene
                                            materias de Recuperación u Ordinario.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        {{-- REGRESAR --}}
        <div style="display:flex; justify-content:flex-start; margin-bottom:20px;">
            <a href="{{ route('recuperacion-ordinario.index') }}"
               class="btn-regresar"
               style="background:#751f35; color:white;">
                ← Volver a inscripciones
            </a>
        </div>

    </div>

    {{-- POSICIONAR TABLA DESDE LA PRIMERA COLUMNA --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabla = document.querySelector('.tabla-contenedor');

            if (tabla) {
                tabla.scrollLeft = 0;
            }
        });
    </script>

</x-app-layout>
