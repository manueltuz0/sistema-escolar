
@extends('layouts.app')

@section('content')

<style>
    .historial-container {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 30px 25px 45px;
        color: #333;
    }

    /* ENCABEZADO */

    .historial-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .historial-header h2 {
        color: #701c3b;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .btn-regresar {
        background: #701c3b;
        color: white;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: .2s;
    }

    .btn-regresar:hover {
        background: #50132a;
        color: white;
        text-decoration: none;
    }

    /* AVISO */

    .aviso-consulta {
        background: #f9edf2;
        border: 1px solid #efd5df;
        border-left: 4px solid #701c3b;
        color: #701c3b;
        border-radius: 8px;
        padding: 13px 17px;
        margin-bottom: 22px;
        font-size: 14px;
    }

    /* TARJETAS */

    .seccion-card {
        background: #fff;
        border: 1px solid #e8dce1;
        border-radius: 11px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(0,0,0,.045);
    }

    .seccion-titulo {
        color: #701c3b;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 22px;
        padding-bottom: 13px;
        border-bottom: 1px solid #f0e5e9;
    }

    /* DATOS DEL ALUMNO */

    .datos-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px 30px;
    }

    .dato {
        min-width: 0;
    }

    .dato-label {
        display: block;
        color: #888;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .dato-valor {
        display: block;
        color: #333;
        font-size: 15px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    /* TABLA */

    .tabla-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .tabla-historial {
        width: 100%;
        min-width: 1050px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .tabla-historial thead th {
        background: #701c3b;
        color: #fff;
        padding: 14px 12px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
        border-right: 1px solid rgba(255,255,255,.12);
    }

    .tabla-historial thead th:first-child {
        border-radius: 7px 0 0 0;
    }

    .tabla-historial thead th:last-child {
        border-radius: 0 7px 0 0;
        border-right: none;
    }

    .tabla-historial tbody td {
        padding: 15px 12px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
        text-align: center;
        vertical-align: middle;
    }

    .tabla-historial tbody tr:hover {
        background: #fff8fa;
    }

    .tabla-historial tbody tr:last-child td {
        border-bottom: none;
    }

    .materia-nombre {
        text-align: left !important;
        min-width: 240px;
        font-weight: 500;
    }

    .calificacion {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    /* ESTADOS */

    .estado {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .estado-aprobada {
        background: #d9f2e3;
        color: #176b39;
    }

    .estado-pendiente {
        background: #fff0c2;
        color: #805d00;
    }

    .estado-reprobada {
        background: #f8d7da;
        color: #842029;
    }

    .sin-datos {
        color: #999;
        padding: 25px !important;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .datos-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .historial-container {
            padding: 18px 12px 30px;
        }

        .historial-header {
            align-items: flex-start;
        }

        .historial-header h2 {
            font-size: 20px;
        }

        .datos-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .seccion-card {
            padding: 16px;
        }

        .btn-regresar {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="historial-container">

    {{-- ENCABEZADO --}}

    <div class="historial-header">

        <h2>Historial de Recuperación y Ordinario</h2>

        <a href="{{ route('recuperacion-ordinario.historial') }}"
           class="btn-regresar">
            Regresar al historial
        </a>

    </div>

    {{-- AVISO --}}

    <div class="aviso-consulta">
        <strong>Consulta histórica:</strong>
        Esta información es únicamente de consulta. Los resultados registrados
        se conservan como parte del historial académico.
    </div>

    {{-- INFORMACIÓN DEL ALUMNO --}}

    <div class="seccion-card">

        <h4 class="seccion-titulo">
            Información del alumno
        </h4>

        <div class="datos-grid">

            <div class="dato">
                <span class="dato-label">Matrícula</span>
                <span class="dato-valor">
                    {{ $inscripcion->alumno->matricula ?? '—' }}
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
                <span class="dato-label">Grado</span>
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
                    {{ $inscripcion->cicloEscolar->nombre ?? '—' }}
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

    {{-- RESULTADOS DE LAS MATERIAS --}}

    <div class="seccion-card">

        <h4 class="seccion-titulo">
            Resultados de las materias
        </h4>

        <div class="tabla-scroll">

            <table class="tabla-historial">

                <thead>
                    <tr>
                        <th>Clave</th>
                        <th>Materia</th>
                        <th>Calificación original</th>
                        <th>Recuperación</th>
                        <th>Fecha de recuperación</th>
                        <th>Ordinario</th>
                        <th>Fecha de ordinario</th>
                        <th>Estado final</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($inscripcion->materias as $materiaRecuperacion)

                        @php
                            $estado = $materiaRecuperacion->estado;

                            $claseEstado = match($estado) {
                                'aprobada_recuperacion',
                                'aprobada_ordinario' => 'estado-aprobada',

                                'reprobada' => 'estado-reprobada',

                                default => 'estado-pendiente',
                            };

                            $nombreEstado = match($estado) {
                                'pendiente' => 'Pendiente de recuperación',
                                'aprobada_recuperacion' => 'Aprobada en recuperación',
                                'pendiente_ordinario' => 'Pendiente de ordinario',
                                'aprobada_ordinario' => 'Aprobada en ordinario',
                                'reprobada' => 'Reprobada',
                                default => 'Sin estado',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $materiaRecuperacion->asignacionMateria->materia->clave ?? '—' }}
                            </td>

                            <td class="materia-nombre">
                                {{ $materiaRecuperacion->asignacionMateria->materia->nombre ?? 'Materia no disponible' }}
                            </td>

                            <td class="calificacion">
                                {{ $materiaRecuperacion->calificacion_original ?? '—' }}
                            </td>

                            <td class="calificacion">
                                {{ $materiaRecuperacion->calificacion_recuperacion ?? '—' }}
                            </td>

                            <td>
                                {{ $materiaRecuperacion->fecha_recuperacion?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="calificacion">
                                {{ $materiaRecuperacion->calificacion_ordinario ?? '—' }}
                            </td>

                            <td>
                                {{ $materiaRecuperacion->fecha_ordinario?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td>
                                <span class="estado {{ $claseEstado }}">
                                    {{ $nombreEstado }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="sin-datos">
                                No hay materias registradas en esta inscripción.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
