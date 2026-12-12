
@extends('layouts.app')

@section('content')

<style>
    .horario-container {
        max-width: 850px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .horario-card {
        background: #fff;
        border: 1px solid #E8DDE1;
        border-radius: 12px;
        padding: 32px 36px;
        box-shadow: 0 4px 16px rgba(70,20,38,.08);
    }

    .horario-title {
        font-size: 28px;
        font-weight: 700;
        color: #7B1E3A;
        margin-bottom: 8px;
    }

    .horario-description {
        color: #62565B;
        margin-bottom: 26px;
        line-height: 1.6;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #7B1E3A;
        border-bottom: 1px solid #E8DDE1;
        padding-bottom: 8px;
        margin: 24px 0 18px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #49202E;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #D8C8CE;
        border-radius: 7px;
        font-size: 15px;
        color: #30252A;
        background: #fff;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #7B1E3A;
        box-shadow: 0 0 0 3px rgba(123,30,58,.12);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .required-note {
        font-size: 13px;
        color: #75666C;
        margin-top: 5px;
        line-height: 1.5;
    }

    .buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .btn {
        border: 0;
        border-radius: 7px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-primary {
        background: #7B1E3A;
        color: #fff;
    }

    .btn-primary:hover {
        background: #5F152C;
        color: #fff;
    }

    .btn-secondary {
        background: #F8F4F5;
        color: #7B1E3A;
        border: 1px solid #D8C8CE;
    }

    .btn-secondary:hover {
        background: #EFE3E7;
        color: #5F152C;
    }

    .error-box {
        background: #FFF1F2;
        border: 1px solid #E9AAB7;
        color: #8A1835;
        padding: 14px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .info-box {
        background: #F8F4F5;
        border: 1px solid #D8C8CE;
        color: #5F152C;
        padding: 12px 14px;
        border-radius: 7px;
        margin: 0 0 20px;
        font-size: 14px;
        line-height: 1.6;
    }

    @media(max-width:700px) {
        .horario-card {
            padding: 24px 18px;
        }

        .horario-title {
            font-size: 24px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

@php
    $asignacionActualId = old(
        'asignacion_materia_id',
        $horario->asignacion_materia_id
    );
@endphp

<div class="horario-container">
    <div class="horario-card">

        <div class="horario-title">
            Editar horario
        </div>

        <div class="horario-description">
            Modifica la asignación, el día o la duración de la clase.
            El sistema comprobará que no existan conflictos con otros horarios registrados.
        </div>

        @if ($errors->any())
            <div class="error-box" role="alert">
                <strong>No se pudo actualizar el horario:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="info-box">
            <strong>Periodo escolar:</strong>

            {{ $horario->asignacionMateria->cicloEscolar->nombre ?? 'Periodo activo' }}

            <br>

            Solo se muestran asignaciones del periodo escolar activo.
            Los horarios de periodos anteriores son de consulta.
        </div>

        <form
            method="POST"
            action="{{ route('horarios.update', $horario->id) }}"
        >
            @csrf
            @method('PUT')

            <div class="section-title">
                Datos de la asignación
            </div>

            <div class="form-group">
                <label for="asignacion_materia_id">
                    Docente, materia y grupo
                </label>

                <select
                    name="asignacion_materia_id"
                    id="asignacion_materia_id"
                    class="form-control"
                    required
                >
                    <option value="">
                        Selecciona una asignación
                    </option>

                    @foreach ($asignaciones as $asignacion)
                        <option
                            value="{{ $asignacion->id }}"
                            @selected((string) $asignacionActualId === (string) $asignacion->id)
                        >
                            {{ $asignacion->docente->apellidos ?? '' }},
                            {{ $asignacion->docente->nombres ?? 'Sin docente' }}

                            —
                            {{ $asignacion->materia->nombre ?? 'Sin materia' }}

                            —
                            {{ $asignacion->materia->semestre ?? '?' }}° semestre

                            —
                            {{ $asignacion->grupo->grado ?? '' }}°
                            {{ $asignacion->grupo->nombre ?? 'Sin grupo' }}
                        </option>
                    @endforeach
                </select>

                <div class="required-note">
                    La lista contiene las asignaciones registradas para el periodo activo.
                </div>
            </div>

            <div class="section-title">
                Día y duración de la clase
            </div>

            <div class="form-group">
                <label for="dia">Día</label>

                <select
                    name="dia"
                    id="dia"
                    class="form-control"
                    required
                >
                    <option value="">
                        Selecciona un día
                    </option>

                    @foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'] as $dia)
                        <option
                            value="{{ $dia }}"
                            @selected(old('dia', $horario->dia) === $dia)
                        >
                            {{ $dia }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="hora_inicio">
                        Hora de inicio
                    </label>

                    <input
                        type="time"
                        name="hora_inicio"
                        id="hora_inicio"
                        class="form-control"
                        value="{{ old('hora_inicio', \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="hora_fin">
                        Hora de fin
                    </label>

                    <input
                        type="time"
                        name="hora_fin"
                        id="hora_fin"
                        class="form-control"
                        value="{{ old('hora_fin', \Carbon\Carbon::parse($horario->hora_fin)->format('H:i')) }}"
                        required
                    >
                </div>

            </div>

            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Guardar cambios
                </button>

                <a
                    href="{{ route('horarios.index') }}"
                    class="btn btn-secondary"
                >
                    Cancelar
                </a>

            </div>

        </form>
    </div>
</div>

@endsection
