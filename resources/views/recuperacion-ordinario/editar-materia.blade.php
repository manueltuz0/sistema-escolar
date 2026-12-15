
@extends('layouts.app')

@section('content')

<style>
    .editar-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 30px 20px 45px;
        color: #333;
    }

    .editar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .editar-header h2 {
        color: #701c3b;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .btn-regresar {
        background: #701c3b;
        color: white;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-regresar:hover {
        background: #50132a;
        color: white;
    }

    .editar-card {
        background: white;
        border: 1px solid #ead5dd;
        border-radius: 11px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
    }

    .editar-card h4 {
        color: #701c3b;
        font-size: 18px;
        font-weight: 700;
        padding-bottom: 13px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f0e5e9;
    }

    .datos-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .dato-label {
        display: block;
        color: #888;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .dato-valor {
        display: block;
        font-weight: 600;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #444;
    }

    .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d8cbd0;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
        background: #fff;
    }

    .form-control:focus {
        border-color: #701c3b;
        box-shadow: 0 0 0 3px rgba(112,28,59,.10);
    }

    .ayuda {
        display: block;
        color: #888;
        font-size: 12px;
        margin-top: 6px;
    }

    .alerta {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alerta-info {
        background: #f9edf2;
        border: 1px solid #efd5df;
        color: #701c3b;
    }

    .alerta-error {
        background: #f8d7da;
        color: #842029;
    }

    .estado {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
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

    .acciones {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .btn-guardar {
        background: #701c3b;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 12px 23px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-guardar:hover {
        background: #50132a;
    }

    .btn-cancelar {
        background: #eee;
        color: #444;
        border-radius: 7px;
        padding: 12px 23px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-cancelar:hover {
        background: #ddd;
        color: #333;
    }

    @media(max-width: 750px) {
        .datos-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    @media(max-width: 500px) {
        .editar-container {
            padding: 18px 12px 30px;
        }

        .datos-grid {
            grid-template-columns: 1fr;
        }

        .editar-card {
            padding: 17px;
        }

        .editar-header h2 {
            font-size: 20px;
        }

        .acciones {
            flex-direction: column;
        }

        .acciones a,
        .acciones button {
            width: 100%;
            text-align: center;
        }
    }
</style>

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

<div class="editar-container">

    {{-- ENCABEZADO --}}

    <div class="editar-header">

        <h2>Editar materia inscrita</h2>

        <a href="{{ route('recuperacion-ordinario.mostrar', $inscripcion->id) }}"
           class="btn-regresar">
            Regresar a la inscripción
        </a>

    </div>

    {{-- MENSAJES --}}

    @if(session('error'))
        <div class="alerta alerta-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alerta alerta-error">
            <strong>Revisa los siguientes errores:</strong>
            <ul style="margin: 8px 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="alerta alerta-info">
        <strong>Importante:</strong>
        Puedes corregir los datos y resultados de esta materia.
        El estado se actualizará de acuerdo con las calificaciones registradas.
    </div>

    {{-- DATOS DEL ALUMNO Y MATERIA --}}

    <div class="editar-card">

        <h4>Información del alumno y materia</h4>

        <div class="datos-grid">

            <div>
                <span class="dato-label">Matrícula</span>
                <span class="dato-valor">
                    {{ $inscripcion->alumno->matricula ?? '—' }}
                </span>
            </div>

            <div>
                <span class="dato-label">Alumno</span>
                <span class="dato-valor">
                    {{ $inscripcion->alumno->nombres ?? '' }}
                    {{ $inscripcion->alumno->apellidos ?? '' }}
                </span>
            </div>

            <div>
                <span class="dato-label">Grupo</span>
                <span class="dato-valor">
                    {{ $inscripcion->alumno->grupo->nombre ?? '—' }}
                </span>
            </div>

            <div>
                <span class="dato-label">Periodo escolar</span>
                <span class="dato-valor">
                    {{ $inscripcion->cicloEscolar->nombre ?? '—' }}
                </span>
            </div>

            <div>
                <span class="dato-label">Clave de materia</span>
                <span class="dato-valor">
                    {{ $materiaRecuperacion->asignacionMateria->materia->clave ?? '—' }}
                </span>
            </div>

            <div>
                <span class="dato-label">Materia</span>
                <span class="dato-valor">
                    {{ $materiaRecuperacion->asignacionMateria->materia->nombre ?? '—' }}
                </span>
            </div>

        </div>

    </div>

    {{-- ESTADO ACTUAL --}}

    <div class="editar-card">

        <h4>Estado actual</h4>

        <span class="estado {{ $claseEstado }}">
            {{ $nombreEstado }}
        </span>

    </div>

    {{-- FORMULARIO --}}

    <form
        action="{{ route('recuperacion-ordinario.actualizar-materia', $materiaRecuperacion->id) }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        {{-- CALIFICACIÓN ORIGINAL --}}

        <div class="editar-card">

            <h4>Calificación original</h4>

            <div class="form-group">

                <label for="calificacion_original">
                    Calificación original
                </label>

                <input
                    type="number"
                    id="calificacion_original"
                    name="calificacion_original"
                    class="form-control"
                    min="0"
                    max="69"
                    step="0.01"
                    value="{{ old('calificacion_original', $materiaRecuperacion->calificacion_original) }}"
                    required
                >

                <span class="ayuda">
                    La calificación original debe estar entre 0 y 69.
                </span>

            </div>

        </div>

        {{-- RECUPERACIÓN --}}

        <div class="editar-card">

            <h4>Examen de Recuperación</h4>

            <div class="form-grid">

                <div class="form-group">

                    <label for="calificacion_recuperacion">
                        Calificación de Recuperación
                    </label>

                    <input
                        type="number"
                        id="calificacion_recuperacion"
                        name="calificacion_recuperacion"
                        class="form-control"
                        min="0"
                        max="100"
                        step="0.01"
                        value="{{ old('calificacion_recuperacion', $materiaRecuperacion->calificacion_recuperacion) }}"
                    >

                    <span class="ayuda">
                        Deja vacío si todavía no se ha presentado.
                    </span>

                </div>

                <div class="form-group">

                    <label for="fecha_recuperacion">
                        Fecha de presentación
                    </label>

                    <input
                        type="date"
                        id="fecha_recuperacion"
                        name="fecha_recuperacion"
                        class="form-control"
                        value="{{ old('fecha_recuperacion', $materiaRecuperacion->fecha_recuperacion?->format('Y-m-d')) }}"
                    >

                </div>

            </div>

        </div>

        {{-- ORDINARIO --}}

        <div class="editar-card">

            <h4>Examen Ordinario</h4>

            <div class="form-grid">

                <div class="form-group">

                    <label for="calificacion_ordinario">
                        Calificación de Ordinario
                    </label>

                    <input
                        type="number"
                        id="calificacion_ordinario"
                        name="calificacion_ordinario"
                        class="form-control"
                        min="0"
                        max="100"
                        step="0.01"
                        value="{{ old('calificacion_ordinario', $materiaRecuperacion->calificacion_ordinario) }}"
                    >

                    <span class="ayuda">
                        Solo corresponde cuando Recuperación es menor de 70.
                    </span>

                </div>

                <div class="form-group">

                    <label for="fecha_ordinario">
                        Fecha de presentación
                    </label>

                    <input
                        type="date"
                        id="fecha_ordinario"
                        name="fecha_ordinario"
                        class="form-control"
                        value="{{ old('fecha_ordinario', $materiaRecuperacion->fecha_ordinario?->format('Y-m-d')) }}"
                    >

                </div>

            </div>

        </div>

        {{-- BOTONES --}}

        <div class="acciones">

            <a href="{{ route('recuperacion-ordinario.mostrar', $inscripcion->id) }}"
               class="btn-cancelar">
                Cancelar
            </a>

            <button type="submit" class="btn-guardar">
                Guardar cambios
            </button>

        </div>

    </form>

</div>

@endsection
