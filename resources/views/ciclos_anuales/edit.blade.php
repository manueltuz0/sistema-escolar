<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar ciclo anual | COBAY</title>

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

        .campo input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        .campo input:focus {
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

        .vista-previa {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 22px;
            font-size: 14px;
            color: #555;
            display: none;
        }

        .vista-previa strong {
            color: #751f35;
        }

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

        .btn-guardar { background: #751f35; color: white; }
        .btn-guardar:hover { background: #5e182a; }

        .btn-cancelar { background: #e5e7eb; color: #374151; }

        @media(max-width: 600px) {
            .tarjeta { padding: 20px; }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <div class="encabezado">
        <h1>Editar ciclo anual</h1>
        <p class="subtitulo">
            Modifica los datos del ciclo anual respetando su estructura escolar.
        </p>
    </div>

    <div class="tarjeta">

        <div class="alerta">
            Estás modificando el ciclo anual
            <strong>{{ $cicloAnual->nombre }}</strong>.

            <br><br>

            Cada ciclo comprende del 1 de agosto al 31 de julio del año siguiente.
            Si ya existen periodos escolares relacionados, los cambios que los
            dejen fuera de las fechas del ciclo serán rechazados por el sistema.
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
            action="{{ route('ciclos-anuales.update', $cicloAnual->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="campo">
                <label for="nombre">Nombre del ciclo anual</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $cicloAnual->nombre) }}"
                    placeholder="Ejemplo: 2026-2027"
                    maxlength="9"
                    pattern="[0-9]{4}-[0-9]{4}"
                    title="Utiliza el formato AAAA-AAAA, por ejemplo 2026-2027"
                    autocomplete="off"
                    required
                >

                <p class="ayuda">
                    Utiliza dos años consecutivos separados por un guion.
                    Ejemplo: 2026-2027.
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
                    value="{{ old('fecha_inicio', $cicloAnual->fecha_inicio?->format('Y-m-d')) }}"
                    readonly
                    required
                >

                <p class="ayuda">
                    Se establece automáticamente al 1 de agosto del primer año.
                </p>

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
                    value="{{ old('fecha_fin', $cicloAnual->fecha_fin?->format('Y-m-d')) }}"
                    readonly
                    required
                >

                <p class="ayuda">
                    Se establece automáticamente al 31 de julio del segundo año.
                </p>

                @error('fecha_fin')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="vista-previa" id="vistaPrevia">
                <strong>Resumen del ciclo anual</strong>
                <p id="resumenFechas"></p>
            </div>

            <div class="acciones">
                <a
                    href="{{ route('ciclos-anuales.index') }}"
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

        const nombre = document.getElementById('nombre');
        const fechaInicio = document.getElementById('fecha_inicio');
        const fechaFin = document.getElementById('fecha_fin');
        const vistaPrevia = document.getElementById('vistaPrevia');
        const resumenFechas = document.getElementById('resumenFechas');

        function actualizarFechas() {

            const valor = nombre.value.trim();
            const coincidencia = valor.match(/^(\d{4})-(\d{4})$/);

            if (!coincidencia) {
                fechaInicio.value = '';
                fechaFin.value = '';
                vistaPrevia.style.display = 'none';
                return;
            }

            const primerAnio = parseInt(coincidencia[1], 10);
            const segundoAnio = parseInt(coincidencia[2], 10);

            if (segundoAnio !== primerAnio + 1) {
                fechaInicio.value = '';
                fechaFin.value = '';
                vistaPrevia.style.display = 'none';
                return;
            }

            fechaInicio.value = `${primerAnio}-08-01`;
            fechaFin.value = `${segundoAnio}-07-31`;

            resumenFechas.textContent =
                `Del 1 de agosto de ${primerAnio} al 31 de julio de ${segundoAnio}.`;

            vistaPrevia.style.display = 'block';
        }

        nombre.addEventListener('input', actualizarFechas);

        actualizarFechas();
    });
</script>

</body>
</html>
