
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar Alumno</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f1f2;
            color: #2b2025;
        }

        .pagina {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .contenedor {
            width: 100%;
            max-width: 760px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(85, 18, 37, 0.10);
            padding: 36px 40px;
        }

        .encabezado {
            margin-bottom: 30px;
        }

        .encabezado h1 {
            margin: 0 0 8px;
            font-size: 30px;
            color: #741b32;
        }

        .encabezado p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .periodo-activo {
            margin-top: 20px;
            padding: 16px 18px;
            background: #fcf3f5;
            border: 1px solid #ead5dc;
            border-radius: 10px;
        }

        .periodo-activo .titulo {
            color: #741b32;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .periodo-activo .nombre {
            color: #741b32;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .periodo-activo .fechas {
            color: #6b7280;
            font-size: 13px;
        }

        .alerta-periodo {
            margin-top: 20px;
            padding: 15px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #991b1b;
            font-size: 14px;
            line-height: 1.5;
        }

        .campo {
            margin-bottom: 20px;
        }

        .campo label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #741b32;
        }

        .campo input,
        .campo select {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #d9c7cd;
            border-radius: 8px;
            background: #ffffff;
            color: #741b32;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .campo input:focus,
        .campo select:focus {
            border-color: #741b32;
            box-shadow: 0 0 0 3px rgba(116, 27, 50, 0.12);
        }

        .campo select:disabled {
            background: #f8edf0;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .seccion-responsable {
            margin-top: 30px;
            padding: 24px;
            border: 1px solid #eadde1;
            border-radius: 14px;
            background: #fcf8f9;
        }

        .seccion-responsable h2 {
            margin: 0 0 8px;
            font-size: 19px;
            color: #1f2937;
        }

        .seccion-responsable .descripcion {
            margin: 0 0 20px;
            color: #6b7280;
            font-size: 13px;
            line-height: 1.5;
        }

        .seccion-responsable .campo:last-child {
            margin-bottom: 0;
        }

        .errores {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .errores strong {
            display: block;
            margin-bottom: 8px;
        }

        .errores ul {
            margin: 0;
            padding-left: 20px;
        }

        .acciones {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 28px;
        }

        .btn-guardar {
            border: none;
            background: #741b32;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-guardar:hover {
            background: #551225;
        }

        .btn-guardar:active {
            transform: translateY(1px);
        }

        .btn-guardar:disabled {
            background: #b9a4aa;
            cursor: not-allowed;
        }

        .btn-cancelar {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-cancelar:hover {
            background: #f3f4f6;
        }

        .nota {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 13px;
        }

        .ayuda {
            display: block;
            margin-top: 6px;
            color: #82747a;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .pagina {
                padding: 20px 12px;
            }

            .contenedor {
                padding: 28px 22px;
            }

            .encabezado h1 {
                font-size: 25px;
            }

            .acciones {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-guardar,
            .btn-cancelar {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="pagina">

    <div class="contenedor">

        {{-- ENCABEZADO --}}
        <div class="encabezado">
            <h1>Registrar Alumno</h1>

            <p>
                Ingresa los datos del alumno para registrarlo en el sistema escolar.
            </p>

            {{-- PERIODO ESCOLAR ACTIVO --}}
            @if ($cicloActivo)

                <div class="periodo-activo">

                    <div class="titulo">
                        PERIODO ESCOLAR ACTIVO
                    </div>

                    <div class="nombre">
                        {{ $cicloActivo->nombre }}
                    </div>

                    <div class="fechas">
                        {{ \Carbon\Carbon::parse($cicloActivo->fecha_inicio)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
                        –
                        {{ \Carbon\Carbon::parse($cicloActivo->fecha_fin)->locale('es')->translatedFormat('d \d\e F \d\e Y') }}
                    </div>

                </div>

            @else

                <div class="alerta-periodo">
                    No existe un periodo escolar activo.
                    No es posible registrar alumnos hasta que se active un periodo.
                </div>

            @endif

        </div>

        {{-- ERRORES DE VALIDACIÓN --}}
        @if ($errors->any())

            <div class="errores">

                <strong>Se encontraron los siguientes errores:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        <form action="{{ route('alumnos.store') }}" method="POST">

            @csrf

            {{-- MATRÍCULA --}}
            <div class="campo">

                <label for="matricula">Matrícula</label>

                <input
                    type="text"
                    id="matricula"
                    name="matricula"
                    value="{{ old('matricula') }}"
                    placeholder="Ej. 22080109"
                    maxlength="20"
                    required
                >

            </div>

            {{-- NOMBRES --}}
            <div class="campo">

                <label for="nombres">Nombres</label>

                <input
                    type="text"
                    id="nombres"
                    name="nombres"
                    value="{{ old('nombres') }}"
                    placeholder="Ingresa los nombres"
                    maxlength="100"
                    required
                >

            </div>

            {{-- APELLIDOS --}}
            <div class="campo">

                <label for="apellidos">Apellidos</label>

                <input
                    type="text"
                    id="apellidos"
                    name="apellidos"
                    value="{{ old('apellidos') }}"
                    placeholder="Ingresa los apellidos"
                    maxlength="150"
                    required
                >

            </div>

            {{-- TELÉFONO DEL ALUMNO --}}
            <div class="campo">

                <label for="telefono">Teléfono del alumno</label>

                <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    value="{{ old('telefono') }}"
                    placeholder="Número de teléfono"
                    maxlength="20"
                >

                <span class="ayuda">Campo opcional.</span>

            </div>

            {{-- CORREO DEL ALUMNO --}}
            <div class="campo">

                <label for="email">Correo electrónico</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="ejemplo@correo.com"
                    maxlength="150"
                    required
                >

            </div>

            {{-- SEMESTRE --}}
            <div class="campo">

                <label for="grado">Semestre</label>

                <select
                    id="grado"
                    name="grado"
                    required
                    {{ !$cicloActivo || empty($semestresDisponibles) ? 'disabled' : '' }}
                >

                    <option value="">
                        Selecciona un semestre
                    </option>

                    @foreach ($semestresDisponibles as $semestre)

                        <option
                            value="{{ $semestre }}"
                            {{ (string) old('grado') === (string) $semestre ? 'selected' : '' }}
                        >
                            {{ $semestre }}° semestre
                        </option>

                    @endforeach

                </select>

                @if ($cicloActivo && empty($semestresDisponibles))

                    <span class="ayuda">
                        Este periodo no tiene semestres habilitados.
                    </span>

                @endif

            </div>

            {{-- GRUPO --}}
            <div class="campo">

                <label for="grupo_id">Grupo</label>

                <select
                    id="grupo_id"
                    name="grupo_id"
                    required
                    disabled
                >

                    <option value="">
                        Selecciona primero un semestre
                    </option>

                    @foreach ($grupos as $grupo)

                        <option
                            value="{{ $grupo->id }}"
                            data-grado="{{ $grupo->grado }}"
                        >

                            {{ $grupo->nombre }}

                            @if ($grupo->especialidad)
                                - {{ $grupo->especialidad }}
                            @endif

                        </option>

                    @endforeach

                </select>

                <span class="ayuda">
                    Los grupos disponibles dependen del semestre y del periodo activo.
                </span>

            </div>

            {{-- DATOS DEL RESPONSABLE --}}
            <section class="seccion-responsable">

                <h2>Datos de madre, padre o tutor</h2>

                <p class="descripcion">
                    Estos datos son opcionales. Puedes registrarlos ahora o agregarlos posteriormente.
                </p>

                {{-- NOMBRE --}}
                <div class="campo">

                    <label for="responsable_nombre">Nombre completo</label>

                    <input
                        type="text"
                        id="responsable_nombre"
                        name="responsable_nombre"
                        value="{{ old('responsable_nombre') }}"
                        placeholder="Nombre de la madre, padre o tutor"
                        maxlength="150"
                    >

                </div>

                {{-- PARENTESCO --}}
                <div class="campo">

                    <label for="responsable_parentesco">Parentesco</label>

                    <select
                        id="responsable_parentesco"
                        name="responsable_parentesco"
                    >

                        <option value="">Selecciona el parentesco</option>

                        <option
                            value="Madre"
                            {{ old('responsable_parentesco') == 'Madre' ? 'selected' : '' }}
                        >
                            Madre
                        </option>

                        <option
                            value="Padre"
                            {{ old('responsable_parentesco') == 'Padre' ? 'selected' : '' }}
                        >
                            Padre
                        </option>

                        <option
                            value="Tutor"
                            {{ old('responsable_parentesco') == 'Tutor' ? 'selected' : '' }}
                        >
                            Tutor(a)
                        </option>

                        <option
                            value="Otro"
                            {{ old('responsable_parentesco') == 'Otro' ? 'selected' : '' }}
                        >
                            Otro
                        </option>

                    </select>

                </div>

                {{-- TELÉFONO DEL RESPONSABLE --}}
                <div class="campo">

                    <label for="responsable_telefono">Teléfono de contacto</label>

                    <input
                        type="tel"
                        id="responsable_telefono"
                        name="responsable_telefono"
                        value="{{ old('responsable_telefono') }}"
                        placeholder="Número de contacto"
                        maxlength="20"
                    >

                </div>

            </section>

            {{-- BOTONES --}}
            <div class="acciones">

                <button
                    type="submit"
                    class="btn-guardar"
                    {{ !$cicloActivo || empty($semestresDisponibles) ? 'disabled' : '' }}
                >
                    Guardar Alumno
                </button>

                <a
                    href="{{ route('alumnos.index') }}"
                    class="btn-cancelar"
                >
                    Cancelar
                </a>

            </div>

        </form>

        <div class="nota">
            Los datos personales y escolares del alumno son necesarios para completar el registro.
            Los datos del responsable son opcionales.
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const semestreSelect = document.getElementById('grado');
        const grupoSelect = document.getElementById('grupo_id');

        // Guardar las opciones originales de los grupos.
        const todasLasOpciones = Array.from(
            grupoSelect.querySelectorAll('option[data-grado]')
        );

        // Recuperar los valores anteriores si hubo errores de validación.
        const grupoAnterior = @json((string) old('grupo_id', ''));

        function actualizarGrupos() {

            const semestreSeleccionado = semestreSelect.value;

            // Limpiar los grupos anteriores.
            grupoSelect.innerHTML = '';

            const opcionInicial = document.createElement('option');

            opcionInicial.value = '';

            opcionInicial.textContent = semestreSeleccionado
                ? 'Selecciona un grupo'
                : 'Selecciona primero un semestre';

            grupoSelect.appendChild(opcionInicial);

            if (semestreSeleccionado === '') {
                grupoSelect.disabled = true;
                return;
            }

            // Agregar únicamente los grupos del semestre seleccionado.
            let gruposEncontrados = 0;

            todasLasOpciones.forEach(function (opcion) {

                if (opcion.dataset.grado === semestreSeleccionado) {

                    grupoSelect.appendChild(
                        opcion.cloneNode(true)
                    );

                    gruposEncontrados++;
                }

            });

            // Si no existen grupos para el semestre.
            if (gruposEncontrados === 0) {

                opcionInicial.textContent = 'No hay grupos disponibles';

                grupoSelect.disabled = true;

                return;
            }

            grupoSelect.disabled = false;

            // Recuperar el grupo anterior únicamente si sigue disponible.
            if (grupoAnterior !== '') {

                const grupoExiste = Array.from(
                    grupoSelect.options
                ).some(function (opcion) {
                    return opcion.value === grupoAnterior;
                });

                if (grupoExiste) {
                    grupoSelect.value = grupoAnterior;
                }

            }

        }

        // Actualizar grupos cuando cambia el semestre.
        semestreSelect.addEventListener('change', function () {
            actualizarGrupos();
        });

        // Inicializar el selector al cargar la página.
        if (semestreSelect.value !== '') {
            actualizarGrupos();
        }

    });
</script>

</body>
</html>