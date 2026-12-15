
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

        .resultados {
            border: 1px solid #eadde1;
            border-radius: 9px;
            margin-top: 8px;
            overflow: hidden;
            display: none;
        }

        .resultado-item {
            width: 100%;
            padding: 13px 15px;
            border: 0;
            border-bottom: 1px solid #eadde1;
            background: white;
            text-align: left;
            cursor: pointer;
            color: #35111d;
        }

        .resultado-item:last-child {
            border-bottom: 0;
        }

        .resultado-item:hover {
            background: #fff3f6;
        }

        .resultado-item strong {
            display: block;
            color: #751f35;
            font-size: 14px;
        }

        .resultado-item span {
            font-size: 12px;
            color: #795965;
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
            display: none;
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

        .seccion-pendiente strong {
            display: block;
            color: #5b1729;
            margin-bottom: 7px;
        }

        .materia-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            border: 1px solid #eadde1;
            border-radius: 9px;
            background: #fff8fa;
            transition: .2s;
        }

        .materia-item:hover {
            background: #fff0f4;
            border-color: #cdaab5;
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

        .materia-calificacion input:focus {
            outline: none;
            border-color: #8b2942;
            box-shadow: 0 0 0 2px rgba(139, 41, 66, .10);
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
            margin-top: 22px;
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
                justify-content: stretch;
            }

            .btn-registrar {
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
                <h1>Registrar alumno</h1>
                <p>
                    Inscripción de alumnos y selección de materias
                    para Recuperación y Ordinario.
                </p>
            </div>

            <a href="{{ route('recuperacion-ordinario.index') }}"
               class="btn-regresar">
                ← Regresar al listado
            </a>
        </div>

        {{-- Periodo activo --}}
        <div class="crear-card">
            <h2>Periodo escolar de trabajo</h2>

            @if($periodoActivo)
                <span class="periodo-etiqueta">
                    {{ $periodoActivo->nombre }}
                </span>

                <p style="font-size:13px; color:#795965; margin-top:12px;">
                    La inscripción se realizará únicamente en este periodo.
                </p>
            @else
                <div class="mensaje mensaje-error" style="display:block;">
                    No existe un periodo escolar activo. No es posible registrar
                    alumnos en este momento.
                </div>
            @endif
        </div>

        {{-- Búsqueda de alumno --}}
        <div class="crear-card">
            <h2>1. Buscar alumno</h2>

            <label for="buscarAlumno" class="campo-label">
                Matrícula o nombre del alumno
            </label>

            <input
                type="text"
                id="buscarAlumno"
                class="campo-input"
                placeholder="Escribe la matrícula o el nombre..."
                autocomplete="off"
                {{ !$periodoActivo ? 'disabled' : '' }}
            >

            <div id="resultadosAlumnos" class="resultados"></div>

            <div id="mensajeBusqueda" class="mensaje"></div>
        </div>

        {{-- Formulario de inscripción --}}
        <form
            id="formularioInscripcion"
            action="{{ route('recuperacion-ordinario.guardar') }}"
            method="POST"
        >
            @csrf

            <input type="hidden" name="alumno_id" id="alumnoId">

            {{-- Datos del alumno --}}
            <div class="crear-card" id="panelAlumno" style="display:none;">
                <h2>2. Información del alumno seleccionado</h2>

                <div class="datos-grid">

                    <div class="dato">
                        <span class="dato-label">Matrícula</span>
                        <span class="dato-valor" id="datoMatricula">—</span>
                    </div>

                    <div class="dato">
                        <span class="dato-label">Nombre completo</span>
                        <span class="dato-valor" id="datoNombre">—</span>
                    </div>

                    <div class="dato">
                        <span class="dato-label">Semestre</span>
                        <span class="dato-valor" id="datoSemestre">—</span>
                    </div>

                    <div class="dato">
                        <span class="dato-label">Grupo</span>
                        <span class="dato-valor" id="datoGrupo">—</span>
                    </div>

                    <div class="dato">
                        <span class="dato-label">Periodo escolar</span>
                        <span class="dato-valor">
                            {{ $periodoActivo->nombre ?? 'Sin periodo' }}
                        </span>
                    </div>

                </div>
            </div>

            {{-- Selección de materias --}}
            <div class="crear-card" id="panelMaterias" style="display:none;">

                <h2>3. Seleccionar materias adeudadas</h2>

                <p style="color:#795965; font-size:13px; margin-bottom:15px;">
                    Selecciona únicamente las materias que el alumno adeuda
                    e indica la calificación original con la que las reprobó.
                </p>

                <div id="contenedorMaterias">
                    <p style="color:#795965; font-size:14px;">
                        Selecciona un alumno para consultar sus materias disponibles.
                    </p>
                </div>

                <div id="mensajeMaterias" class="mensaje"></div>

                {{-- Botón de registro --}}
                <div class="formulario-acciones">
                    <button
                        type="submit"
                        id="btnRegistrar"
                        class="btn-registrar"
                        disabled
                    >
                        Registrar inscripción
                    </button>
                </div>

            </div>

        </form>

    </div>

    <script>
        const rutaBusqueda = @json(
            route('recuperacion-ordinario.buscar-alumnos')
        );

        const rutaMaterias = @json(
            route('recuperacion-ordinario.buscar-materias')
        );

        const campoBusqueda = document.getElementById('buscarAlumno');
        const resultados = document.getElementById('resultadosAlumnos');
        const mensajeBusqueda = document.getElementById('mensajeBusqueda');

        const contenedorMaterias = document.getElementById('contenedorMaterias');
        const mensajeMaterias = document.getElementById('mensajeMaterias');

        const formulario = document.getElementById('formularioInscripcion');
        const btnRegistrar = document.getElementById('btnRegistrar');

        let temporizadorBusqueda = null;
        let solicitudMaterias = null;

        // Mostrar mensajes de búsqueda.
        function mostrarMensaje(texto, tipo = 'mensaje-info') {
            mensajeBusqueda.textContent = texto;
            mensajeBusqueda.className = 'mensaje ' + tipo;
            mensajeBusqueda.style.display = 'block';
        }

        function ocultarMensaje() {
            mensajeBusqueda.style.display = 'none';
        }

        // Mostrar mensajes de materias.
        function mostrarMensajeMaterias(texto, tipo = 'mensaje-info') {
            mensajeMaterias.textContent = texto;
            mensajeMaterias.className = 'mensaje ' + tipo;
            mensajeMaterias.style.display = 'block';
        }

        // Actualizar el estado del botón.
        function actualizarBotonRegistro() {

            const materiasSeleccionadas = contenedorMaterias.querySelectorAll(
                'input[name="materias[]"]:checked'
            );

            let calificacionesCompletas = true;

            materiasSeleccionadas.forEach(checkbox => {

                const id = checkbox.value;

                const campoCalificacion = contenedorMaterias.querySelector(
                    `input[name="calificaciones_originales[${id}]"]`
                );

                if (
                    !campoCalificacion ||
                    campoCalificacion.value === '' ||
                    Number(campoCalificacion.value) < 0 ||
                    Number(campoCalificacion.value) > 69
                ) {
                    calificacionesCompletas = false;
                }
            });

            btnRegistrar.disabled =
                !document.getElementById('alumnoId').value ||
                materiasSeleccionadas.length === 0 ||
                !calificacionesCompletas;
        }

        // Seleccionar alumno.
        function seleccionarAlumno(alumno) {

            document.getElementById('alumnoId').value = alumno.id;

            document.getElementById('datoMatricula').textContent =
                alumno.matricula ?? 'Sin matrícula';

            document.getElementById('datoNombre').textContent =
                alumno.nombre ?? 'Sin nombre';

            document.getElementById('datoSemestre').textContent =
                alumno.semestre ?? '—';

            document.getElementById('datoGrupo').textContent =
                alumno.grupo ?? '—';

            document.getElementById('panelAlumno').style.display = 'block';
            document.getElementById('panelMaterias').style.display = 'block';

            campoBusqueda.value =
                (alumno.matricula ?? '') + ' - ' + (alumno.nombre ?? '');

            resultados.style.display = 'none';
            ocultarMensaje();

            cargarMaterias(alumno.id);
        }

        // Consultar materias del alumno.
        async function cargarMaterias(alumnoId) {

            btnRegistrar.disabled = true;

            if (solicitudMaterias) {
                solicitudMaterias.abort();
            }

            solicitudMaterias = new AbortController();

            contenedorMaterias.innerHTML = `
                <div class="seccion-pendiente">
                    Consultando las materias asignadas al grupo del alumno...
                </div>
            `;

            mensajeMaterias.style.display = 'none';

            try {

                const respuesta = await fetch(
                    rutaMaterias + '?alumno_id=' + encodeURIComponent(alumnoId),
                    {
                        method: 'GET',
                        signal: solicitudMaterias.signal,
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

                contenedorMaterias.innerHTML = '';

                if (!Array.isArray(datos) || datos.length === 0) {

                    contenedorMaterias.innerHTML = `
                        <div class="seccion-pendiente">
                            <strong>No hay materias disponibles</strong>
                            No se encontraron asignaciones de materias
                            para este grupo en el periodo escolar activo.
                        </div>
                    `;

                    btnRegistrar.disabled = true;

                    return;
                }

                const instrucciones = document.createElement('p');

                instrucciones.style.cssText =
                    'color:#795965; font-size:14px; margin-bottom:15px;';

                instrucciones.textContent =
                    'Selecciona las materias adeudadas e indica su calificación original (0 a 69).';

                contenedorMaterias.appendChild(instrucciones);

                const lista = document.createElement('div');
                lista.className = 'materias-lista';

                datos.forEach(materia => {

                    const etiqueta = document.createElement('div');
                    etiqueta.className = 'materia-item';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.name = 'materias[]';
                    checkbox.value = materia.asignacion_materia_id;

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

                    const etiquetaCalificacion = document.createElement('label');

                    etiquetaCalificacion.textContent =
                        'Calificación original (0 a 69)';

                    const campoCalificacion = document.createElement('input');

                    campoCalificacion.type = 'number';
                    campoCalificacion.name =
                        `calificaciones_originales[${materia.asignacion_materia_id}]`;

                    campoCalificacion.min = '0';
                    campoCalificacion.max = '69';
                    campoCalificacion.step = '0.01';
                    campoCalificacion.placeholder = 'Ej. 55';
                    campoCalificacion.required = true;
                    campoCalificacion.disabled = true;

                    campoCalificacion.addEventListener(
                        'input',
                        actualizarBotonRegistro
                    );

                    etiquetaCalificacion.appendChild(campoCalificacion);

                    seccionCalificacion.appendChild(etiquetaCalificacion);

                    contenido.appendChild(nombre);
                    contenido.appendChild(seccionCalificacion);

                    checkbox.addEventListener('change', function () {

                        etiqueta.classList.toggle(
                            'seleccionada',
                            this.checked
                        );

                        campoCalificacion.disabled = !this.checked;

                        if (!this.checked) {
                            campoCalificacion.value = '';
                        }

                        actualizarBotonRegistro();
                    });

                    etiqueta.appendChild(checkbox);
                    etiqueta.appendChild(contenido);

                    lista.appendChild(etiqueta);
                });

                contenedorMaterias.appendChild(lista);

                const aviso = document.createElement('div');

                aviso.className = 'mensaje mensaje-info';
                aviso.style.display = 'block';

                aviso.textContent =
                    'Se encontraron ' + datos.length +
                    ' materias asignadas al grupo. Captura la calificación original únicamente en las materias seleccionadas.';

                contenedorMaterias.appendChild(aviso);

                actualizarBotonRegistro();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                contenedorMaterias.innerHTML = '';

                btnRegistrar.disabled = true;

                mostrarMensajeMaterias(
                    error.message,
                    'mensaje-error'
                );
            }
        }

        // Buscar alumnos.
        campoBusqueda.addEventListener('input', function () {

            clearTimeout(temporizadorBusqueda);

            const termino = this.value.trim();

            resultados.innerHTML = '';
            resultados.style.display = 'none';

            document.getElementById('panelAlumno').style.display = 'none';
            document.getElementById('panelMaterias').style.display = 'none';

            document.getElementById('alumnoId').value = '';

            btnRegistrar.disabled = true;

            if (solicitudMaterias) {
                solicitudMaterias.abort();
            }

            if (termino.length < 2) {
                ocultarMensaje();
                return;
            }

            temporizadorBusqueda = setTimeout(async () => {

                mostrarMensaje('Buscando alumnos...', 'mensaje-info');

                try {

                    const respuesta = await fetch(
                        rutaBusqueda + '?buscar=' + encodeURIComponent(termino),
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
                            datos.mensaje || 'No fue posible realizar la búsqueda.'
                        );
                    }

                    resultados.innerHTML = '';

                    if (!datos.length) {

                        mostrarMensaje(
                            'No se encontraron alumnos activos con ese dato.',
                            'mensaje-error'
                        );

                        return;
                    }

                    datos.forEach(alumno => {

                        const boton = document.createElement('button');
                        boton.type = 'button';
                        boton.className = 'resultado-item';

                        const nombre = document.createElement('strong');
                        nombre.textContent = alumno.nombre;

                        const informacion = document.createElement('span');

                        informacion.textContent =
                            'Matrícula: ' + (alumno.matricula ?? '—') +
                            ' | Semestre: ' + (alumno.semestre ?? '—') +
                            ' | Grupo: ' + (alumno.grupo ?? '—');

                        boton.appendChild(nombre);
                        boton.appendChild(informacion);

                        boton.addEventListener('click', () => {
                            seleccionarAlumno(alumno);
                        });

                        resultados.appendChild(boton);
                    });

                    resultados.style.display = 'block';
                    ocultarMensaje();

                } catch (error) {

                    mostrarMensaje(
                        error.message,
                        'mensaje-error'
                    );
                }

            }, 350);
        });

        // Evitar enviar el formulario sin alumno, materias o calificaciones.
        formulario.addEventListener('submit', function (evento) {

            const alumnoId = document.getElementById('alumnoId').value;

            const seleccionadas = contenedorMaterias.querySelectorAll(
                'input[name="materias[]"]:checked'
            );

            if (!alumnoId) {
                evento.preventDefault();
                alert('Primero debes seleccionar un alumno.');
                return;
            }

            if (seleccionadas.length === 0) {
                evento.preventDefault();
                alert('Debes seleccionar al menos una materia adeudada.');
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
                    'Debes capturar una calificación original entre 0 y 69 para cada materia seleccionada.'
                );

                return;
            }

            btnRegistrar.disabled = true;
            btnRegistrar.textContent = 'Registrando...';
        });

    </script>
</x-app-layout>
