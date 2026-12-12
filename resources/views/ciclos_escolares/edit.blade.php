
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar periodo escolar | COBAY</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f3f4;
            color: #333;
        }

        .contenedor {
            max-width: 850px;
            margin: auto;
            padding: 35px 20px;
        }

        .encabezado { margin-bottom: 25px; }

        h1 { color: #751f35; margin: 0; }

        .subtitulo { color: #777; margin-top: 8px; }

        .tarjeta {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .campo { margin-bottom: 22px; }

        .campo label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
            color: #444;
        }

        .campo input,
        .campo select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        .campo input:focus,
        .campo select:focus {
            outline: none;
            border-color: #751f35;
            box-shadow: 0 0 0 2px rgba(117,31,53,.1);
        }

        .campo input[readonly] {
            background: #f3f4f6;
            color: #555;
            cursor: not-allowed;
        }

        .ayuda {
            color: #888;
            font-size: 13px;
            margin-top: 7px;
        }

        .semestres {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 12px;
        }

        .opcion-semestre {
            border: 1px solid #e5d5da;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #faf7f8;
        }

        .opcion-semestre input {
            width: 18px;
            height: 18px;
            accent-color: #751f35;
            margin: 0;
        }

        .opcion-semestre span {
            font-weight: bold;
            color: #751f35;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
            margin-top: 6px;
        }

        .alerta {
            background: #fdf2f4;
            border-left: 4px solid #751f35;
            color: #751f35;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .resumen {
            display: none;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 22px;
            color: #555;
            font-size: 14px;
        }

        .resumen strong { color: #751f35; }

        .acciones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 12px 20px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-guardar {
            background: #751f35;
            color: white;
        }

        .btn-guardar:hover { background: #5e182a; }

        .btn-cancelar {
            background: #e5e7eb;
            color: #374151;
        }

        @media(max-width: 600px) {
            .semestres { grid-template-columns: repeat(2, 1fr); }
            .tarjeta { padding: 20px; }
        }
    </style>
</head>

<body>

@php
    $nombreActual = old('nombre', $cicloEscolar->nombre);

    $tipoActual = preg_match('/^\d{4}([AB])$/', $nombreActual, $coincidencia)
        ? $coincidencia[1]
        : '';
@endphp

<div class="contenedor">

    <div class="encabezado">
        <h1>Editar periodo escolar</h1>
        <p class="subtitulo">
            Modifica los datos del periodo escolar respetando su calendario.
        </p>
    </div>

    <div class="tarjeta">

        <div class="alerta">
            Estás modificando el periodo
            <strong>{{ $cicloEscolar->nombre }}</strong>.

            <br><br>

            <strong>Periodo B:</strong> agosto a enero, semestres 1, 3 y 5.
            <br>
            <strong>Periodo A:</strong> febrero a julio, semestres 2, 4 y 6.

            <br><br>

            Si el periodo ya tiene grupos o información relacionada,
            evita cambiar su estructura. El controlador debe validar
            y proteger esos registros.
        </div>

        @if($errors->any())
            <div class="error" style="margin-bottom:20px;">
                <strong>Revisa los siguientes errores:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('ciclos-escolares.update', $cicloEscolar->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="campo">
                <label for="ciclo_anual_id">Ciclo anual</label>

                <select id="ciclo_anual_id" name="ciclo_anual_id" required>
                    <option value="">Selecciona un ciclo anual</option>

                    @foreach($ciclosAnuales as $ciclo)
                        <option
                            value="{{ $ciclo->id }}"
                            data-nombre="{{ $ciclo->nombre }}"
                            {{ old('ciclo_anual_id', $cicloEscolar->ciclo_anual_id) == $ciclo->id ? 'selected' : '' }}
                        >
                            {{ $ciclo->nombre }}
                        </option>
                    @endforeach
                </select>

                <p class="ayuda">
                    Selecciona el ciclo anual al que pertenece este periodo.
                </p>

                @error('ciclo_anual_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label for="tipo_periodo">Periodo escolar</label>

                <select id="tipo_periodo" required>
                    <option value="">Selecciona el periodo</option>
                    <option value="B" {{ $tipoActual === 'B' ? 'selected' : '' }}>
                        Periodo B (agosto - enero)
                    </option>
                    <option value="A" {{ $tipoActual === 'A' ? 'selected' : '' }}>
                        Periodo A (febrero - julio)
                    </option>
                </select>

                <p class="ayuda">
                    Selecciona el tipo de periodo que corresponde.
                </p>
            </div>

            <div class="campo">
                <label for="nombre">Nombre del periodo escolar</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ $nombreActual }}"
                    placeholder="Ejemplo: 2026B"
                    readonly
                    required
                >

                <p class="ayuda">
                    La clave se genera automáticamente según el ciclo anual y el periodo.
                </p>

                @error('nombre')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label for="fecha_inicio">Fecha de inicio</label>

                <input
                    type="date"
                    id="fecha_inicio"
                    name="fecha_inicio"
                    value="{{ old('fecha_inicio', $cicloEscolar->fecha_inicio?->format('Y-m-d')) }}"
                    readonly
                    required
                >

                @error('fecha_inicio')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label for="fecha_fin">Fecha de finalización</label>

                <input
                    type="date"
                    id="fecha_fin"
                    name="fecha_fin"
                    value="{{ old('fecha_fin', $cicloEscolar->fecha_fin?->format('Y-m-d')) }}"
                    readonly
                    required
                >

                @error('fecha_fin')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="campo">
                <label>Semestres disponibles</label>

                <p class="ayuda" id="ayudaSemestres">
                    Los semestres se determinan automáticamente según el periodo.
                </p>

                <div class="semestres">
                    @for($i = 1; $i <= 6; $i++)
                        <label class="opcion-semestre">
                            <input
                                type="checkbox"
                                id="semestre_{{ $i }}"
                                value="{{ $i }}"
                                disabled
                            >

                            <span>{{ $i }}° semestre</span>
                        </label>
                    @endfor
                </div>

                <div id="semestresHidden"></div>

                @error('semestres')
                    <div class="error">{{ $message }}</div>
                @enderror

                @error('semestres.*')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="resumen" id="resumen">
                <strong>Resumen del periodo escolar</strong>
                <p id="resumenContenido"></p>
            </div>

            <div class="acciones">
                <a
                    href="{{ route('ciclos-escolares.index') }}"
                    class="btn btn-cancelar"
                >
                    Cancelar
                </a>

                <button type="submit" class="btn btn-guardar">
                    Guardar cambios
                </button>
            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const cicloSelect = document.getElementById('ciclo_anual_id');
    const tipoSelect = document.getElementById('tipo_periodo');
    const nombreInput = document.getElementById('nombre');
    const fechaInicio = document.getElementById('fecha_inicio');
    const fechaFin = document.getElementById('fecha_fin');
    const semestresHidden = document.getElementById('semestresHidden');
    const ayudaSemestres = document.getElementById('ayudaSemestres');
    const resumen = document.getElementById('resumen');
    const resumenContenido = document.getElementById('resumenContenido');

    const semestresPorPeriodo = {
        B: [1, 3, 5],
        A: [2, 4, 6]
    };

    function actualizarPeriodo() {

        const opcionCiclo = cicloSelect.options[cicloSelect.selectedIndex];
        const nombreCiclo = opcionCiclo?.dataset.nombre;
        const tipo = tipoSelect.value;

        semestresHidden.innerHTML = '';

        for (let i = 1; i <= 6; i++) {
            document.getElementById(`semestre_${i}`).checked = false;
        }

        resumen.style.display = 'none';

        if (!nombreCiclo || !tipo) {
            nombreInput.value = '';
            fechaInicio.value = '';
            fechaFin.value = '';

            ayudaSemestres.textContent =
                'Selecciona un ciclo anual y un periodo para mostrar los semestres correspondientes.';
            return;
        }

        const coincidencia = nombreCiclo.match(/^(\d{4})-(\d{4})$/);

        if (!coincidencia) {
            nombreInput.value = '';
            fechaInicio.value = '';
            fechaFin.value = '';

            ayudaSemestres.textContent =
                'El ciclo anual seleccionado no tiene un formato válido.';
            return;
        }

        const primerAnio = parseInt(coincidencia[1], 10);
        const segundoAnio = parseInt(coincidencia[2], 10);

        if (segundoAnio !== primerAnio + 1) {
            nombreInput.value = '';
            fechaInicio.value = '';
            fechaFin.value = '';

            ayudaSemestres.textContent =
                'El ciclo anual debe contener dos años consecutivos.';
            return;
        }

        let anio;
        let inicio;
        let fin;

        if (tipo === 'B') {
            anio = primerAnio;
            inicio = `${primerAnio}-08-01`;
            fin = `${segundoAnio}-01-31`;
        } else {
            anio = segundoAnio;
            inicio = `${segundoAnio}-02-01`;
            fin = `${segundoAnio}-07-31`;
        }

        nombreInput.value = `${anio}${tipo}`;
        fechaInicio.value = inicio;
        fechaFin.value = fin;

        const semestres = semestresPorPeriodo[tipo];

        semestres.forEach(function (semestre) {

            document.getElementById(`semestre_${semestre}`).checked = true;

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'semestres[]';
            hidden.value = semestre;

            semestresHidden.appendChild(hidden);
        });

        ayudaSemestres.textContent =
            `Este periodo incluye los semestres ${semestres.join(', ')}.`;

        resumenContenido.textContent =
            `${nombreInput.value}: del ${inicio} al ${fin}. Semestres: ${semestres.join(', ')}.`;

        resumen.style.display = 'block';
    }

    cicloSelect.addEventListener('change', actualizarPeriodo);
    tipoSelect.addEventListener('change', actualizarPeriodo);

    actualizarPeriodo();

});
</script>

</body>
</html>
