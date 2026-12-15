
<x-app-layout>
    <style>
        .crear-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #35111d;
        }

        .crear-header {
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

        .crear-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .crear-header p {
            color: #f5dfe5;
            font-size: 14px;
        }

        .btn-regresar {
            display: inline-flex;
            justify-content: center;
            align-items: center;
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

        .crear-card {
            background: white;
            border: 1px solid #eadde1;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(53, 17, 29, .04);
        }

        .crear-card h2 {
            color: #5b1729;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .campo-label {
            display: block;
            color: #5b1729;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .campo-input {
            width: 100%;
            border: 1px solid #ddcbd1;
            border-radius: 9px;
            padding: 12px 14px;
            color: #35111d;
            font-size: 14px;
            outline: none;
        }

        .campo-input:focus {
            border-color: #8b2942;
            box-shadow: 0 0 0 3px rgba(139, 41, 66, .10);
        }

        .datos-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .dato {
            background: #fff8fa;
            border: 1px solid #f0dfe4;
            border-radius: 10px;
            padding: 15px;
        }

        .dato-label {
            display: block;
            color: #795965;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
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

        .mensaje {
            padding: 13px 16px;
            border-radius: 9px;
            margin-top: 12px;
            font-size: 13px;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .mensaje-info {
            background: #f8e9ed;
            color: #751f35;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
        }

        .seccion-pendiente {
            background: #faf7f8;
            border: 1px dashed #d9bdc6;
            border-radius: 10px;
            padding: 22px;
            text-align: center;
            color: #795965;
        }

        .materia-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            border: 1px solid #eadde1;
            border-radius: 9px;
            background: #fff8fa;
        }

        .materia-item.seleccionada {
            border-color: #8b2942;
            background: #fff0f4;
        }

        .materia-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            accent-color: #751f35;
            cursor: pointer;
        }

        .materia-contenido {
            flex: 1;
            min-width: 0;
        }

        .materia-nombre {
            color: #35111d;
            font-size: 14px;
            font-weight: 600;
        }

        .materia-clave {
            color: #751f35;
            font-weight: 700;
        }

        .materia-calificacion {
            margin-top: 10px;
            max-width: 220px;
        }

        .materia-calificacion label {
            display: block;
            color: #795965;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .materia-calificacion input {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #ddcbd1;
            border-radius: 7px;
            color: #35111d;
            background: white;
        }

        .materia-calificacion input:disabled {
            background: #f1edef;
            cursor: not-allowed;
        }

        .materias-lista {
            display: grid;
            gap: 12px;
        }

        .formulario-acciones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 22px;
            flex-wrap: wrap;
        }

        .btn-registrar {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(120deg, #5b1729, #8b2942);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px 24px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-registrar:hover {
            background: #751f35;
        }

        .btn-registrar:disabled {
            background: #bda6ad;
            cursor: not-allowed;
            opacity: .7;
        }

        .btn-cancelar {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #f1edef;
            color: #5b1729;
            border-radius: 9px;
            padding: 13px 24px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            .crear-container {
                padding: 18px 12px;
            }

            .crear-header {
                padding: 22px 18px;
            }

            .crear-header h1 {
                font-size: 21px;
            }

            .btn-regresar {
                width: 100%;
            }

            .crear-card {
                padding: 18px;
            }

            .datos-grid {
                grid-template-columns: 1fr;
            }

            .formulario-acciones {
                flex-direction: column;
            }

            .btn-registrar,
            .btn-cancelar {
                width: 100%;
            }

            .materia-item {
                align-items: flex-start;
            }
        }
    </style>

    <div class="crear-container">

        {{-- Encabezado --}}
        <div class="crear-header">
            <div>
                <h1>Editar inscripción</h1>
                <p>
                    Modificación de materias y calificaciones originales
                    de Recuperación y Ordinario.
                </p>
            </div>

            <a href="{{ route('recuperacion-ordinario.mostrar', $inscripcion->id) }}"
               class="btn-regresar">
                ← Regresar al detalle
            </a>
        </div>

        {{-- Periodo activo --}}
        <div class="crear-card">
            <h2>Periodo escolar de trabajo</h2>

            <span class="periodo-etiqueta">
                {{ $periodoActivo->nombre }}
            </span>

            <p style="font-size:13px; color:#795965; margin-top:12px;">
                Esta inscripción pertenece al periodo escolar activo.
            </p>
        </div>

        {{-- Datos del alumno --}}
        <div class="crear-card">
            <h2>1. Información del alumno</h2>

            <div class="datos-grid">

                <div class="dato">
                    <span class="dato-label">Matrícula</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->matricula }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Nombre completo</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->nombres }}
                        {{ $inscripcion->alumno->apellidos }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Semestre</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->grupo?->grado ?? '—' }}
                    </span>
                </div>

                <div class="dato">
                    <span class="dato-label">Grupo</span>
                    <span class="dato-valor">
                        {{ $inscripcion->alumno->grupo?->nombre ?? '—' }}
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
                        {{ $inscripcion->created_at?->format('d/m/Y') }}
                    </span>
                </div>

            </div>

            <div class="mensaje mensaje-info">
                El alumno no se cambia desde esta pantalla para evitar
                trasladar calificaciones e historial a otra persona.
            </div>
        </div>

        {{-- Formulario --}}
        <form
            id="formularioInscripcion"
            action="{{ route('recuperacion-ordinario.actualizar-inscripcion', $inscripcion->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <input
                type="hidden"
                name="alumno_id"
                value="{{ $inscripcion->alumno_id }}"
            >

            {{-- Selección de materias --}}
            <div class="crear-card">

                <h2>2. Materias de la inscripción</h2>

                <p style="color:#795965; font-size:13px; margin-bottom:15px;">
                    Las materias registradas aparecen seleccionadas.
                    Puedes agregar otras materias asignadas al grupo e indicar
                    su calificación original.
                </p>

                <div id="contenedorMaterias">
                    <div class="seccion-pendiente">
                        Consultando las materias asignadas al grupo...
                    </div>
                </div>

                <div id="mensajeMaterias"></div>

                <div class="mensaje mensaje-info">
                    Para eliminar una materia ya registrada utiliza la opción
                    de eliminar materia en el detalle de la inscripción.
                    Las calificaciones de Recuperación y Ordinario se conservan.
                </div>

                <div class="formulario-acciones">

                    <a
                        href="{{ route('recuperacion-ordinario.mostrar', $inscripcion->id) }}"
                        class="btn-cancelar"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        id="btnRegistrar"
                        class="btn-registrar"
                        disabled
                    >
                        Guardar cambios
                    </button>

                </div>

            </div>

        </form>

    </div>

    <script>
        const rutaMaterias = @json(
            route('recuperacion-ordinario.buscar-materias')
        );

        const alumnoId = @json($inscripcion->alumno_id);

        const materiasRegistradas = @json(
            $inscripcion->materias->mapWithKeys(function ($materia) {
                return [
                    $materia->asignacion_materia_id => [
                        'id' => $materia->asignacion_materia_id,
                        'calificacion' => $materia->calificacion_original,
                    ]
                ];
            })->values()
        );

        const contenedorMaterias = document.getElementById('contenedorMaterias');
        const mensajeMaterias = document.getElementById('mensajeMaterias');
        const btnRegistrar = document.getElementById('btnRegistrar');
        const formulario = document.getElementById('formularioInscripcion');

        const registradasPorId = {};

        materiasRegistradas.forEach(materia => {
            registradasPorId[String(materia.id)] = materia;
        });

        function mostrarMensaje(texto, tipo = 'mensaje-info') {
            mensajeMaterias.className = 'mensaje ' + tipo;
            mensajeMaterias.textContent = texto;
        }

        function actualizarBotonRegistro() {
            const seleccionadas = contenedorMaterias.querySelectorAll(
                'input[name="materias[]"]:checked'
            );

            let validas = seleccionadas.length > 0;

            seleccionadas.forEach(checkbox => {
                const campo = contenedorMaterias.querySelector(
                    `input[name="calificaciones_originales[${checkbox.value}]"]`
                );

                if (
                    !campo ||
                    campo.value === '' ||
                    Number(campo.value) < 0 ||
                    Number(campo.value) > 69
                ) {
                    validas = false;
                }
            });

            btnRegistrar.disabled = !validas;
        }

        function crearMateria(materia) {
            const id = String(materia.asignacion_materia_id);
            const registrada = registradasPorId[id];

            const elemento = document.createElement('div');
            elemento.className = 'materia-item';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'materias[]';
            checkbox.value = id;
            checkbox.checked = Boolean(registrada);

            const contenido = document.createElement('div');
            contenido.className = 'materia-contenido';

            const nombre = document.createElement('div');
            nombre.className = 'materia-nombre';

            const clave = document.createElement('span');
            clave.className = 'materia-clave';
            clave.textContent = materia.clave
                ? materia.clave + ' - '
                : '';

            nombre.appendChild(clave);
            nombre.appendChild(
                document.createTextNode(materia.nombre)
            );

            const seccionCalificacion = document.createElement('div');
            seccionCalificacion.className = 'materia-calificacion';

            const etiqueta = document.createElement('label');
            etiqueta.textContent = 'Calificación original (0 a 69)';

            const campo = document.createElement('input');
            campo.type = 'number';
            campo.name = `calificaciones_originales[${id}]`;
            campo.min = '0';
            campo.max = '69';
            campo.step = '0.01';
            campo.placeholder = 'Ej. 55';
            campo.required = true;
            campo.disabled = !checkbox.checked;

            if (registrada) {
                campo.value = registrada.calificacion ?? '';
            }

            etiqueta.appendChild(campo);
            seccionCalificacion.appendChild(etiqueta);

            contenido.appendChild(nombre);
            contenido.appendChild(seccionCalificacion);

            if (registrada) {
                elemento.classList.add('seleccionada');
            }

            checkbox.addEventListener('change', function () {
                elemento.classList.toggle('seleccionada', this.checked);
                campo.disabled = !this.checked;

                if (!this.checked) {
                    campo.value = '';
                }

                actualizarBotonRegistro();
            });

            campo.addEventListener('input', actualizarBotonRegistro);

            elemento.appendChild(checkbox);
            elemento.appendChild(contenido);

            return elemento;
        }

        async function cargarMaterias() {
            btnRegistrar.disabled = true;

            try {
                const respuesta = await fetch(
                    rutaMaterias + '?alumno_id=' + encodeURIComponent(alumnoId),
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(
                        datos.mensaje || 'No fue posible consultar las materias.'
                    );
                }

                if (!Array.isArray(datos) || datos.length === 0) {
                    contenedorMaterias.innerHTML = `
                        <div class="seccion-pendiente">
                            <strong>No hay materias disponibles</strong>
                            No se encontraron asignaciones para el grupo
                            en el periodo escolar activo.
                        </div>
                    `;

                    return;
                }

                contenedorMaterias.innerHTML = '';

                const lista = document.createElement('div');
                lista.className = 'materias-lista';

                datos.forEach(materia => {
                    lista.appendChild(crearMateria(materia));
                });

                contenedorMaterias.appendChild(lista);

                const aviso = document.createElement('div');
                aviso.className = 'mensaje mensaje-info';
                aviso.textContent =
                    'Las materias ya registradas aparecen seleccionadas. ' +
                    'Puedes agregar nuevas materias y sus calificaciones originales.';

                contenedorMaterias.appendChild(aviso);

                actualizarBotonRegistro();

            } catch (error) {
                contenedorMaterias.innerHTML = `
                    <div class="mensaje mensaje-error">
                        ${error.message}
                    </div>
                `;

                btnRegistrar.disabled = true;
            }
        }

        formulario.addEventListener('submit', function (evento) {
            const seleccionadas = contenedorMaterias.querySelectorAll(
                'input[name="materias[]"]:checked'
            );

            if (seleccionadas.length === 0) {
                evento.preventDefault();
                alert('Debes conservar o seleccionar al menos una materia.');
                return;
            }

            let validas = true;

            seleccionadas.forEach(checkbox => {
                const campo = contenedorMaterias.querySelector(
                    `input[name="calificaciones_originales[${checkbox.value}]"]`
                );

                if (
                    !campo ||
                    campo.value === '' ||
                    Number(campo.value) < 0 ||
                    Number(campo.value) > 69
                ) {
                    validas = false;
                }
            });

            if (!validas) {
                evento.preventDefault();
                alert(
                    'Cada materia seleccionada necesita una calificación original entre 0 y 69.'
                );
                return;
            }

            btnRegistrar.disabled = true;
            btnRegistrar.textContent = 'Guardando cambios...';
        });

        cargarMaterias();
    </script>
</x-app-layout>
