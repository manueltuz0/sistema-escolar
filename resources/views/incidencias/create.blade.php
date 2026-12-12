
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar incidencia
        </h2>
    </x-slot>

    <style>
        .incidencia-page {
            --vino: #7B1E3A;
            --vino-oscuro: #5D142B;
            --texto: #33262B;
            --suave: #786A70;
            --borde: #E7D9DE;
            color: var(--texto);
            font-size: 15px;
        }

        .incidencia-page .contenedor {
            max-width: 1000px;
            margin: 0 auto;
        }

        .incidencia-page .encabezado {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .incidencia-page h1 {
            font-size: 1.8rem;
            font-weight: 800;
            margin: 0;
        }

        .incidencia-page .subtitulo {
            color: var(--suave);
            margin-top: 5px;
        }

        .incidencia-page .tarjeta {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(76, 28, 46, .07);
        }

        .incidencia-page .seccion {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--vino);
            margin: 0 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--borde);
        }

        .incidencia-page .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .incidencia-page .campo-completo {
            grid-column: 1 / -1;
        }

        .incidencia-page label {
            display: block;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .incidencia-page input,
        .incidencia-page select,
        .incidencia-page textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #D8C5CD;
            border-radius: 9px;
            background: #fff;
            color: var(--texto);
            font: inherit;
        }

        .incidencia-page textarea {
            min-height: 110px;
            resize: vertical;
        }

        .incidencia-page input:focus,
        .incidencia-page select:focus,
        .incidencia-page textarea:focus {
            outline: none;
            border-color: var(--vino);
            box-shadow: 0 0 0 3px rgba(123, 30, 58, .10);
        }

        .incidencia-page .ayuda {
            display: block;
            color: var(--suave);
            font-size: 12px;
            margin-top: 5px;
        }

        .incidencia-page .error {
            color: #B42318;
            font-size: 13px;
            margin-top: 5px;
        }

        .incidencia-page .alerta {
            background: #FDECEC;
            color: #9B1C1C;
            border: 1px solid #F5C2C2;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        /* BUSCADOR DE ALUMNOS */

        .incidencia-page .resultados-alumnos {
            display: none;
            margin-top: 6px;
            border: 1px solid var(--borde);
            border-radius: 10px;
            background: white;
            max-height: 230px;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
        }

        .incidencia-page .resultado-alumno {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: none;
            border-bottom: 1px solid #F1E8EC;
            background: white;
            text-align: left;
            cursor: pointer;
        }

        .incidencia-page .resultado-alumno:hover {
            background: #F9F0F3;
        }

        .incidencia-page .resultado-alumno strong {
            display: block;
            color: var(--texto);
        }

        .incidencia-page .resultado-alumno small {
            color: var(--suave);
        }

        .incidencia-page .sin-resultados {
            padding: 14px;
            color: var(--suave);
        }

        /* FICHA DEL ALUMNO */

        .incidencia-page .datos-alumno {
            margin-top: 15px;
            padding: 18px;
            border: 1px solid var(--borde);
            border-left: 4px solid var(--vino);
            border-radius: 10px;
            background: #FCF8FA;
        }

        .incidencia-page .datos-alumno-titulo {
            color: var(--vino);
            font-weight: 800;
            margin-bottom: 15px;
        }

        .incidencia-page .datos-alumno-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .incidencia-page .datos-alumno-grid small {
            display: block;
            color: var(--suave);
            margin-bottom: 5px;
        }

        .incidencia-page .datos-alumno-grid strong {
            display: block;
            overflow-wrap: anywhere;
        }

        .incidencia-page .cambiar-alumno {
            margin-top: 15px;
            color: var(--vino);
            font-weight: 700;
            cursor: pointer;
            background: transparent;
            border: none;
        }

        /* BOTONES */

        .incidencia-page .botones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .incidencia-page .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border-radius: 9px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .incidencia-page .btn-vino {
            background: var(--vino);
            color: white;
        }

        .incidencia-page .btn-vino:hover {
            background: var(--vino-oscuro);
        }

        .incidencia-page .btn-cancelar {
            background: #F3EDF0;
            color: var(--vino);
        }

        .incidencia-page .btn-cancelar:hover {
            background: #E9DDE2;
        }

        @media(max-width: 650px) {
            .incidencia-page .grid,
            .incidencia-page .datos-alumno-grid {
                grid-template-columns: 1fr;
            }

            .incidencia-page .tarjeta {
                padding: 18px;
            }

            .incidencia-page .encabezado {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="incidencia-page py-8 px-4">
        <div class="contenedor">

            <div class="encabezado">
                <div>
                    <h1>Registrar incidencia</h1>
                    <p class="subtitulo">
                        Registra una situación relacionada con un alumno.
                    </p>
                </div>
            </div>

            <div class="tarjeta">

                @if ($errors->any())
                    <div class="alerta">
                        <strong>Revisa los siguientes campos:</strong>

                        <ul class="list-disc pl-5 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('incidencias.store') }}" method="POST">
                    @csrf

                    {{-- INFORMACIÓN DEL ALUMNO --}}

                    <h3 class="seccion">Información del alumno</h3>

                    <div class="grid">

                        <div class="campo-completo">

                            <label for="buscarAlumno">
                                Buscar alumno *
                            </label>

                            <input
                                type="text"
                                id="buscarAlumno"
                                placeholder="Escribe nombre, apellido o matrícula..."
                                autocomplete="off"
                                value=""
                            >

                            <input
                                type="hidden"
                                name="alumno_id"
                                id="alumno_id"
                                value="{{ old('alumno_id') }}"
                                required
                            >

                            <div
                                id="resultadosAlumnos"
                                class="resultados-alumnos"
                            ></div>

                            {{-- FICHA DEL ALUMNO SELECCIONADO --}}

                            <div
                                id="datosAlumno"
                                class="datos-alumno"
                                style="display:none;"
                            >

                                <div class="datos-alumno-titulo">
                                    ✓ Alumno seleccionado
                                </div>

                                <div class="datos-alumno-grid">

                                    <div>
                                        <small>Nombre completo</small>
                                        <strong id="datoNombre"></strong>
                                    </div>

                                    <div>
                                        <small>Matrícula</small>
                                        <strong id="datoMatricula"></strong>
                                    </div>

                                    <div>
                                        <small>Grupo</small>
                                        <strong id="datoGrupo"></strong>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    id="cambiarAlumno"
                                    class="cambiar-alumno"
                                >
                                    Cambiar alumno
                                </button>

                            </div>

                            <span class="ayuda">
                                Escribe al menos dos caracteres para buscar al alumno.
                            </span>

                            @error('alumno_id')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    {{-- INFORMACIÓN DE LA INCIDENCIA --}}

                    <h3 class="seccion">
                        Información de la incidencia
                    </h3>

                    <div class="grid">

                        <div>
                            <label for="fecha">
                                Fecha de la incidencia *
                            </label>

                            <input
                                type="date"
                                name="fecha"
                                id="fecha"
                                value="{{ old('fecha', date('Y-m-d')) }}"
                                required
                            >

                            @error('fecha')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="tipo">
                                Tipo de incidencia *
                            </label>

                            <input
                                type="text"
                                name="tipo"
                                id="tipo"
                                value="{{ old('tipo') }}"
                                placeholder="Ej. Académica, conducta, asistencia..."
                                maxlength="100"
                                required
                            >

                            @error('tipo')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="prioridad">
                                Prioridad *
                            </label>

                            <select name="prioridad" id="prioridad" required>
                                <option value="">Selecciona la prioridad</option>

                                <option value="Baja"
                                    {{ old('prioridad') == 'Baja' ? 'selected' : '' }}>
                                    Baja
                                </option>

                                <option value="Media"
                                    {{ old('prioridad') == 'Media' ? 'selected' : '' }}>
                                    Media
                                </option>

                                <option value="Alta"
                                    {{ old('prioridad') == 'Alta' ? 'selected' : '' }}>
                                    Alta
                                </option>
                            </select>

                            @error('prioridad')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="estado">
                                Estado *
                            </label>

                            <select name="estado" id="estado" required>

                                <option value="Pendiente"
                                    {{ old('estado', 'Pendiente') == 'Pendiente' ? 'selected' : '' }}>
                                    Pendiente
                                </option>

                                <option value="En seguimiento"
                                    {{ old('estado') == 'En seguimiento' ? 'selected' : '' }}>
                                    En seguimiento
                                </option>

                                <option value="Atendida"
                                    {{ old('estado') == 'Atendida' ? 'selected' : '' }}>
                                    Atendida
                                </option>

                                <option value="Concluida"
                                    {{ old('estado') == 'Concluida' ? 'selected' : '' }}>
                                    Concluida
                                </option>

                            </select>

                            @error('estado')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="campo-completo">

                            <label for="lugar">
                                Lugar donde ocurrió
                            </label>

                            <input
                                type="text"
                                name="lugar"
                                id="lugar"
                                value="{{ old('lugar') }}"
                                placeholder="Ej. Salón de clases, patio, laboratorio..."
                                maxlength="150"
                            >

                            @error('lugar')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="campo-completo">

                            <label for="descripcion">
                                Descripción de la incidencia *
                            </label>

                            <textarea
                                name="descripcion"
                                id="descripcion"
                                placeholder="Describe detalladamente lo ocurrido..."
                                required
                            >{{ old('descripcion') }}</textarea>

                            @error('descripcion')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    {{-- SEGUIMIENTO Y OBSERVACIONES --}}

                    <h3 class="seccion">
                        Seguimiento y observaciones
                    </h3>

                    <div class="grid">

                        <div class="campo-completo">

                            <label for="acciones_realizadas">
                                Acciones realizadas
                            </label>

                            <textarea
                                name="acciones_realizadas"
                                id="acciones_realizadas"
                                placeholder="Describe las acciones tomadas para atender la incidencia..."
                            >{{ old('acciones_realizadas') }}</textarea>

                            @error('acciones_realizadas')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="campo-completo">

                            <label for="observaciones">
                                Observaciones adicionales
                            </label>

                            <textarea
                                name="observaciones"
                                id="observaciones"
                                placeholder="Agrega información adicional si es necesario..."
                            >{{ old('observaciones') }}</textarea>

                            @error('observaciones')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    {{-- BOTONES --}}

                    <div class="botones">

                        <a
                            href="{{ route('incidencias.index') }}"
                            class="btn btn-cancelar"
                        >
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="btn btn-vino"
                        >
                            Guardar incidencia
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

    {{-- BUSCADOR DE ALUMNOS --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const buscador = document.getElementById('buscarAlumno');
            const resultados = document.getElementById('resultadosAlumnos');
            const alumnoId = document.getElementById('alumno_id');
            const datosAlumno = document.getElementById('datosAlumno');

            /*
            |--------------------------------------------------------------------------
            | DATOS DE LOS ALUMNOS
            |--------------------------------------------------------------------------
            */

            @php
    $alumnosParaBuscador = $alumnos->map(function ($alumno) {
        return [
            'id' => $alumno->id,
            'nombres' => $alumno->nombres,
            'apellidos' => $alumno->apellidos,
            'matricula' => $alumno->idmatricula,
            'grupo' => $alumno->grupo?->nombre ?? 'Sin grupo',
        ];
    })->values();
@endphp

const alumnos = @json($alumnosParaBuscador);

            /*
            |--------------------------------------------------------------------------
            | NORMALIZAR TEXTO
            |--------------------------------------------------------------------------
            | Permite buscar sin importar mayúsculas o acentos.
            |--------------------------------------------------------------------------
            */

            function normalizar(texto) {
                return String(texto ?? '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase()
                    .trim();
            }

            /*
            |--------------------------------------------------------------------------
            | MOSTRAR ALUMNO SELECCIONADO
            |--------------------------------------------------------------------------
            */

            function mostrarAlumno(alumno) {

                alumnoId.value = alumno.id;

                document.getElementById('datoNombre').textContent =
                    alumno.nombres + ' ' + alumno.apellidos;

                document.getElementById('datoMatricula').textContent =
                    alumno.matricula || 'No registrada';

                document.getElementById('datoGrupo').textContent =
                    alumno.grupo;

                datosAlumno.style.display = 'block';

                buscador.style.display = 'none';

                resultados.style.display = 'none';
                resultados.innerHTML = '';
            }

            /*
            |--------------------------------------------------------------------------
            | LIMPIAR SELECCIÓN
            |--------------------------------------------------------------------------
            */

            function limpiarSeleccion() {

                alumnoId.value = '';
                buscador.value = '';

                buscador.style.display = 'block';
                datosAlumno.style.display = 'none';
                resultados.style.display = 'none';

                buscador.focus();
            }

            /*
            |--------------------------------------------------------------------------
            | BUSCAR ALUMNOS
            |--------------------------------------------------------------------------
            */

            buscador.addEventListener('input', function () {

                const texto = normalizar(this.value);

                // Si modifica la búsqueda, quitar la selección anterior.
                alumnoId.value = '';
                datosAlumno.style.display = 'none';
                resultados.innerHTML = '';

                if (texto.length < 2) {
                    resultados.style.display = 'none';
                    return;
                }

                const palabras = texto.split(/\s+/);

                const coincidencias = alumnos.filter(function (alumno) {

                    const nombreCompleto = normalizar(
                        alumno.nombres + ' ' + alumno.apellidos
                    );

                    const matricula = normalizar(alumno.matricula);
                    const grupo = normalizar(alumno.grupo);

                    const iniciales = (
                        alumno.nombres + ' ' + alumno.apellidos
                    )
                        .split(/\s+/)
                        .map(palabra => palabra.charAt(0))
                        .join('')
                        .toLowerCase();

                    const textoAlumno =
                        nombreCompleto + ' ' +
                        matricula + ' ' +
                        grupo + ' ' +
                        iniciales;

                    return palabras.every(function (palabra) {
                        return textoAlumno.includes(palabra);
                    });

                }).slice(0, 15);

                resultados.style.display = 'block';

                if (coincidencias.length === 0) {

                    const mensaje = document.createElement('div');
                    mensaje.className = 'sin-resultados';
                    mensaje.textContent = 'No se encontraron alumnos.';

                    resultados.appendChild(mensaje);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | MOSTRAR RESULTADOS
                |--------------------------------------------------------------------------
                */

                coincidencias.forEach(function (alumno) {

                    const boton = document.createElement('button');

                    boton.type = 'button';
                    boton.className = 'resultado-alumno';

                    const nombre = document.createElement('strong');

                    nombre.textContent =
                        alumno.apellidos + ', ' + alumno.nombres;

                    const detalle = document.createElement('small');

                    detalle.textContent =
                        'Matrícula: ' +
                        (alumno.matricula || 'Sin matrícula') +
                        ' · Grupo: ' + alumno.grupo;

                    boton.appendChild(nombre);
                    boton.appendChild(detalle);

                    boton.addEventListener('click', function () {
                        mostrarAlumno(alumno);
                    });

                    resultados.appendChild(boton);

                });

            });

            /*
            |--------------------------------------------------------------------------
            | CAMBIAR ALUMNO
            |--------------------------------------------------------------------------
            */

            document.getElementById('cambiarAlumno')
                .addEventListener('click', limpiarSeleccion);

            /*
            |--------------------------------------------------------------------------
            | CERRAR RESULTADOS AL HACER CLIC FUERA
            |--------------------------------------------------------------------------
            */

            document.addEventListener('click', function (e) {

                if (
                    !buscador.contains(e.target) &&
                    !resultados.contains(e.target)
                ) {
                    resultados.style.display = 'none';
                }

            });

            /*
            |--------------------------------------------------------------------------
            | RECUPERAR ALUMNO SI EXISTE UN ERROR DE VALIDACIÓN
            |--------------------------------------------------------------------------
            */

            const alumnoAnterior = @json(old('alumno_id'));

            if (alumnoAnterior) {

                const encontrado = alumnos.find(function (alumno) {
                    return String(alumno.id) === String(alumnoAnterior);
                });

                if (encontrado) {
                    mostrarAlumno(encontrado);
                }
            }

        });
    </script>

</x-app-layout>
