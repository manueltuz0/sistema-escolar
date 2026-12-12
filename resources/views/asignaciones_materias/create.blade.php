
<x-app-layout>
    <style>
        :root {
            --vino: #7B1E3A;
            --vino-oscuro: #5D142B;
            --vino-claro: #F8F4F5;
            --borde: #E7D9DE;
            --texto: #33262B;
            --muted: #786A70;
        }

        .asignacion-container {
            max-width: 1050px;
            margin: auto;
            padding: 30px 20px 45px;
            color: var(--texto);
        }

        .encabezado, .tarjeta {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .encabezado {
            border-top: 5px solid var(--vino);
        }

        .encabezado h1 {
            margin: 0;
            color: var(--vino);
            font-size: 25px;
            font-weight: 800;
        }

        .encabezado p, .ayuda {
            color: var(--muted);
            font-size: 12px;
        }

        .grupo-formulario {
            margin-bottom: 19px;
        }

        .grupo-formulario label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 800;
        }

        .grupo-formulario select {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #D8C8CE;
            border-radius: 7px;
            background: white;
            color: var(--texto);
            font-size: 13px;
        }

        .nota, .errores {
            background: var(--vino-claro);
            border: 1px solid var(--borde);
            border-radius: 8px;
            padding: 13px 15px;
            margin-bottom: 22px;
            font-size: 12px;
            line-height: 1.6;
        }

        .nota strong {
            color: var(--vino);
        }

        .errores {
            color: var(--vino-oscuro);
        }

        .materia-card {
            padding: 17px;
            margin-bottom: 14px;
            background: #FCF9FA;
            border: 1px solid var(--borde);
            border-radius: 10px;
        }

        .materia-card h3 {
            color: var(--vino);
            font-size: 13px;
            font-weight: 800;
            margin: 0 0 14px;
        }

        .campos-materia {
            display: grid;
            grid-template-columns: 150px 1fr 45px;
            gap: 12px;
            align-items: end;
        }

        .campos-materia .grupo-formulario {
            margin-bottom: 0;
        }

        .eliminar-fila {
            height: 43px;
            border: none;
            border-radius: 7px;
            background: #FCE8EC;
            color: #A51D3D;
            font-weight: 800;
            cursor: pointer;
        }

        .grupos-titulo {
            margin-top: 17px;
            font-size: 12px;
            font-weight: 800;
        }

        .grupos-lista {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 9px;
            margin-top: 10px;
        }

        .grupo-opcion {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px;
            border: 1px solid var(--borde);
            border-radius: 8px;
            background: white;
            font-size: 12px;
            cursor: pointer;
        }

        .grupo-opcion input {
            width: 17px;
            height: 17px;
            accent-color: var(--vino);
        }

        .acciones-grupos {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .accion-secundaria {
            padding: 7px 11px;
            border: 1px solid var(--vino);
            border-radius: 7px;
            background: white;
            color: var(--vino);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .agregar {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            background: var(--vino-claro);
            color: var(--vino);
            border: 1px dashed var(--vino);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .resumen {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            background: var(--vino-claro);
            color: var(--vino-oscuro);
            font-size: 12px;
        }

        .botones {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid var(--borde);
            margin-top: 25px;
        }

        .boton {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 17px;
            border: 1px solid var(--vino);
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
        }

        .guardar {
            background: var(--vino);
            color: white;
        }

        .regresar {
            background: white;
            color: var(--vino);
        }

        @media(max-width: 650px) {
            .campos-materia {
                grid-template-columns: 1fr;
            }

            .eliminar-fila {
                width: 100%;
            }

            .botones {
                flex-direction: column;
            }

            .boton {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>

    <div class="asignacion-container">

        <header class="encabezado">
            <h1>Asignación de materias</h1>
            <p>
                Selecciona un docente y registra todas las materias y grupos
                que impartirá durante el periodo escolar.
            </p>
        </header>

        <div class="tarjeta">

            @if($errors->any())
                <div class="errores">
                    <strong>No se pudieron guardar las asignaciones.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="nota">
                <strong>Importante:</strong>
                selecciona primero el ciclo escolar. El sistema mostrará
                únicamente sus semestres y los grupos que pertenecen a ese
                periodo. Cada materia puede tener grupos diferentes.
                Selecciona solamente los grupos que estén confirmados.
            </div>

            <form
                action="{{ route('asignaciones_materias.store') }}"
                method="POST"
                id="formAsignacion"
            >
                @csrf

                <div class="grupo-formulario">
                    <label for="docente_id">1. Docente</label>
                    <select name="docente_id" id="docente_id" required>
                        <option value="">Selecciona un docente</option>

                        @foreach($docentes as $docente)
                            <option
                                value="{{ $docente->id }}"
                                @selected((string) old('docente_id') === (string) $docente->id)
                            >
                                {{ $docente->apellidos }}, {{ $docente->nombres }}
                            </option>
                        @endforeach
                    </select>
                    <small class="ayuda">
                        Selecciona al docente al que se registrarán las materias.
                    </small>
                </div>

                <div class="grupo-formulario">
                    <label for="ciclo_escolar_id">2. Ciclo escolar</label>
                    <select name="ciclo_escolar_id" id="ciclo_escolar_id" required>
                        <option value="">Selecciona un ciclo escolar</option>

                        @foreach($ciclosEscolares as $ciclo)
                            <option
                                value="{{ $ciclo->id }}"
                                data-semestres='@json($ciclo->semestres ?? [])'
                                @selected((string) old('ciclo_escolar_id') === (string) $ciclo->id)
                            >
                                {{ $ciclo->nombre }}
                                @if($ciclo->activo)
                                    (Activo)
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="ayuda">
                        El periodo determina los semestres y grupos disponibles.
                    </small>
                </div>

                <div style="border-top:1px solid var(--borde);padding-top:20px;">
                    <h2 style="color:var(--vino);font-weight:800;font-size:17px;">
                        3. Materias y grupos
                    </h2>

                    <p class="ayuda">
                        Agrega una materia por fila y selecciona los grupos
                        donde el docente realmente la imparte.
                    </p>

                    <div id="contenedorMaterias"></div>

                    <button
                        type="button"
                        class="agregar"
                        id="agregarMateria"
                    >
                        + Agregar otra materia
                    </button>

                    <div class="resumen" id="resumen">
                        Agrega materias y selecciona sus grupos.
                    </div>
                </div>

                <div id="asignacionesHidden"></div>

                <div class="botones">
                    <button type="submit" class="boton guardar">
                        Guardar todas las asignaciones
                    </button>

                    <a
                        href="{{ route('asignaciones_materias.index') }}"
                        class="boton regresar"
                    >
                        Regresar
                    </a>
                </div>
            </form>
        </div>
    </div>

    @php
        $materiasParaJS = $materias->map(function ($materia) {
            return [
                'id' => $materia->id,
                'nombre' => $materia->nombre,
                'clave' => $materia->clave,
                'semestre' => (int) $materia->semestre,
            ];
        })->values();

        $gruposParaJS = $grupos->map(function ($grupo) {
            return [
                'id' => $grupo->id,
                'nombre' => $grupo->nombre,
                'grado' => (int) $grupo->grado,
                'especialidad' => $grupo->especialidad,
                'ciclo_escolar_id' => (int) $grupo->ciclo_escolar_id,
            ];
        })->values();

        // Recuperar las selecciones anteriores si hubo errores.
        $anteriores = collect(old('asignaciones', []))
            ->groupBy(fn ($item) =>
                $item['semestre'] . '-' . $item['materia_id']
            )
            ->map(function ($items) {
                $primero = $items->first();

                return [
                    'semestre' => (int) $primero['semestre'],
                    'materia_id' => (int) $primero['materia_id'],
                    'grupos' => $items->pluck('grupo_id')->map(fn ($id) => (int) $id)->values(),
                ];
            })->values();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const materias = @json($materiasParaJS);
            const grupos = @json($gruposParaJS);
            const anteriores = @json($anteriores);

            const cicloSelect = document.getElementById('ciclo_escolar_id');
            const contenedor = document.getElementById('contenedorMaterias');
            const resumen = document.getElementById('resumen');
            const hidden = document.getElementById('asignacionesHidden');
            const form = document.getElementById('formAsignacion');

            let contador = 0;

            function obtenerSemestres() {
                const opcion = cicloSelect.options[cicloSelect.selectedIndex];

                if (!opcion || !opcion.value) return [];

                try {
                    const valores = JSON.parse(opcion.dataset.semestres || '[]');

                    if (!Array.isArray(valores)) return [];

                    return [...new Set(
                        valores.map(Number).filter(n =>
                            Number.isInteger(n) && n >= 1 && n <= 6
                        )
                    )].sort((a, b) => a - b);

                } catch (error) {
                    console.error(error);
                    return [];
                }
            }

            function actualizarResumen() {
                let totalMaterias = 0;
                let totalGrupos = 0;

                contenedor.querySelectorAll('.materia-card').forEach(card => {
                    if (card.querySelector('.materia-select').value) {
                        totalMaterias++;
                    }

                    totalGrupos += card.querySelectorAll(
                        '.grupo-check:checked'
                    ).length;
                });

                resumen.textContent =
                    `Materias seleccionadas: ${totalMaterias}. ` +
                    `Combinaciones de materia y grupo: ${totalGrupos}.`;
            }

            function crearFila(datos = {}) {
                const id = contador++;

                const card = document.createElement('div');
                card.className = 'materia-card';

                card.innerHTML = `
                    <h3>Materia ${id + 1}</h3>

                    <div class="campos-materia">

                        <div class="grupo-formulario">
                            <label>Semestre</label>
                            <select class="semestre-select" required>
                                <option value="">Selecciona</option>
                            </select>
                        </div>

                        <div class="grupo-formulario">
                            <label>Materia</label>
                            <select class="materia-select" required disabled>
                                <option value="">Selecciona primero el semestre</option>
                            </select>
                        </div>

                        <button
                            type="button"
                            class="eliminar-fila"
                            title="Eliminar materia"
                        >✕</button>

                    </div>

                    <div class="grupos-titulo">Grupos donde imparte esta materia</div>

                    <div class="grupos-lista">
                        <span class="ayuda">
                            Selecciona primero el semestre y la materia.
                        </span>
                    </div>

                    <div class="acciones-grupos">
                        <button type="button" class="accion-secundaria seleccionar-todos">
                            Seleccionar todos
                        </button>
                        <button type="button" class="accion-secundaria limpiar-grupos">
                            Limpiar selección
                        </button>
                    </div>
                `;

                contenedor.appendChild(card);

                const semestreSelect = card.querySelector('.semestre-select');
                const materiaSelect = card.querySelector('.materia-select');
                const gruposLista = card.querySelector('.grupos-lista');

                function actualizarMaterias() {
                    const semestre = Number(semestreSelect.value);

                    materiaSelect.innerHTML =
                        '<option value="">Selecciona una materia</option>';

                    gruposLista.innerHTML =
                        '<span class="ayuda">Selecciona una materia.</span>';

                    materiaSelect.disabled = !semestre;

                    const disponibles = materias.filter(m =>
                        Number(m.semestre) === semestre
                    );

                    disponibles.forEach(materia => {
                        const option = document.createElement('option');
                        option.value = materia.id;
                        option.textContent =
                            (materia.clave ? materia.clave + ' - ' : '') +
                            materia.nombre;

                        materiaSelect.appendChild(option);
                    });

                    if (datos.materia_id) {
                        materiaSelect.value = datos.materia_id;
                    }

                    actualizarGrupos();
                }

                function actualizarGrupos() {
                    gruposLista.innerHTML = '';

                    const semestre = Number(semestreSelect.value);
                    const materiaId = materiaSelect.value;
                    const cicloId = Number(cicloSelect.value);

                    if (!semestre || !materiaId || !cicloId) {
                        gruposLista.innerHTML =
                            '<span class="ayuda">Selecciona semestre y materia para mostrar los grupos.</span>';
                        actualizarResumen();
                        return;
                    }

                    const disponibles = grupos.filter(g =>
                        Number(g.grado) === semestre &&
                        Number(g.ciclo_escolar_id) === cicloId
                    );

                    if (!disponibles.length) {
                        gruposLista.innerHTML =
                            '<span class="ayuda">No hay grupos registrados para este semestre y periodo.</span>';
                        actualizarResumen();
                        return;
                    }

                    disponibles.forEach(grupo => {
                        const label = document.createElement('label');
                        label.className = 'grupo-opcion';

                        const checkbox = document.createElement('input');
                        checkbox.type = 'checkbox';
                        checkbox.className = 'grupo-check';
                        checkbox.value = grupo.id;

                        const texto = document.createElement('span');
                        texto.textContent =
                            grupo.nombre +
                            (grupo.especialidad ? ' - ' + grupo.especialidad : '');

                        if (
                            datos.grupos &&
                            datos.grupos.map(Number).includes(Number(grupo.id))
                        ) {
                            checkbox.checked = true;
                        }

                        checkbox.addEventListener('change', actualizarResumen);

                        label.appendChild(checkbox);
                        label.appendChild(texto);
                        gruposLista.appendChild(label);
                    });

                    actualizarResumen();
                }

                function actualizarSemestres() {
                    const permitidos = obtenerSemestres();

                    semestreSelect.innerHTML =
                        '<option value="">Selecciona un semestre</option>';

                    permitidos.forEach(semestre => {
                        const option = document.createElement('option');
                        option.value = semestre;
                        option.textContent = semestre + '° semestre';
                        semestreSelect.appendChild(option);
                    });

                    semestreSelect.disabled = permitidos.length === 0;
                    materiaSelect.disabled = true;

                    if (datos.semestre && permitidos.includes(Number(datos.semestre))) {
                        semestreSelect.value = datos.semestre;
                        actualizarMaterias();
                    } else {
                        actualizarMaterias();
                    }
                }

                semestreSelect.addEventListener('change', function () {
                    datos.materia_id = null;
                    datos.grupos = [];
                    actualizarMaterias();
                });

                materiaSelect.addEventListener('change', function () {
                    datos.grupos = [];
                    actualizarGrupos();
                });

                card.querySelector('.seleccionar-todos').addEventListener('click', () => {
                    gruposLista.querySelectorAll('.grupo-check').forEach(input => {
                        input.checked = true;
                    });
                    actualizarResumen();
                });

                card.querySelector('.limpiar-grupos').addEventListener('click', () => {
                    gruposLista.querySelectorAll('.grupo-check').forEach(input => {
                        input.checked = false;
                    });
                    actualizarResumen();
                });

                card.querySelector('.eliminar-fila').addEventListener('click', () => {
                    card.remove();
                    renumerar();
                    actualizarResumen();

                    if (!contenedor.children.length) {
                        crearFila();
                    }
                });

                actualizarSemestres();
            }

            function renumerar() {
                contenedor.querySelectorAll('.materia-card').forEach((card, index) => {
                    card.querySelector('h3').textContent = 'Materia ' + (index + 1);
                });
            }

            document.getElementById('agregarMateria').addEventListener('click', () => {
                crearFila();
            });

            cicloSelect.addEventListener('change', () => {
                contenedor.innerHTML = '';
                contador = 0;
                crearFila();
                actualizarResumen();
            });

            form.addEventListener('submit', function (e) {
                hidden.innerHTML = '';

                if (!document.getElementById('docente_id').value ||
                    !cicloSelect.value) {
                    e.preventDefault();
                    alert('Selecciona el docente y el ciclo escolar.');
                    return;
                }

                const filas = Array.from(
                    contenedor.querySelectorAll('.materia-card')
                );

                if (!filas.length) {
                    e.preventDefault();
                    alert('Agrega por lo menos una materia.');
                    return;
                }

                let indice = 0;
                let incompleta = false;

                filas.forEach(card => {
                    const semestre = card.querySelector('.semestre-select').value;
                    const materiaId = card.querySelector('.materia-select').value;
                    const seleccionados = card.querySelectorAll('.grupo-check:checked');

                    if (!semestre || !materiaId || !seleccionados.length) {
                        incompleta = true;
                        return;
                    }

                    seleccionados.forEach(checkbox => {
                        const valores = {
                            semestre: semestre,
                            materia_id: materiaId,
                            grupo_id: checkbox.value
                        };

                        Object.entries(valores).forEach(([campo, valor]) => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = `asignaciones[${indice}][${campo}]`;
                            input.value = valor;
                            hidden.appendChild(input);
                        });

                        indice++;
                    });
                });

                if (incompleta || indice === 0) {
                    e.preventDefault();
                    alert(
                        'Cada materia debe tener semestre, materia y al menos un grupo seleccionado.'
                    );
                }
            });

            if (anteriores.length) {
                anteriores.forEach(datos => crearFila(datos));
            } else {
                crearFila();
            }

            actualizarResumen();
        });
    </script>
</x-app-layout>
