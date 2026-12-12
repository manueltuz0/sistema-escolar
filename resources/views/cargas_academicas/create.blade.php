
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- ENCABEZADO --}}
    <div class="bg-[#7b1e3a] rounded-xl p-6 mb-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Registrar carga académica
            </h1>
            <p class="text-sm text-white/80 mt-1">
                Registra las horas oficiales y las materias asignadas al docente.
            </p>
        </div>

        <a href="{{ route('cargas-academicas.index') }}"
           class="px-5 py-2.5 rounded-lg bg-white text-[#7b1e3a] hover:bg-gray-100 font-semibold transition text-center">
            ← Volver al listado
        </a>
    </div>

    {{-- ERRORES --}}
    @if($errors->any())
        <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
            <p class="font-semibold mb-2">
                Revisa los siguientes errores:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cargas-academicas.store') }}"
          method="POST"
          id="formCargaAcademica">

        @csrf

        {{-- 1. DATOS GENERALES --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 border-t-[#7b1e3a] p-5 mb-6">

            <h2 class="text-lg font-bold text-[#7b1e3a] mb-5">
                1. Datos generales del docente
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                {{-- PERIODO --}}
                <div>
                    <label for="ciclo_escolar_id"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Periodo escolar *
                    </label>

                    <select name="ciclo_escolar_id"
                            id="ciclo_escolar_id"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-800 focus:border-[#7b1e3a] focus:ring-2 focus:ring-[#7b1e3a]/20 transition">

                        <option value="">Seleccionar periodo</option>

                        @foreach($ciclosEscolares as $ciclo)
                            <option value="{{ $ciclo->id }}"
                                {{ old('ciclo_escolar_id') == $ciclo->id ? 'selected' : '' }}>
                                {{ $ciclo->nombre }}
                                {{ $ciclo->activo ? '(Activo)' : '' }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- DOCENTE --}}
                <div>
                    <label for="docente_id"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Docente *
                    </label>

                    <select name="docente_id"
                            id="docente_id"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-800 focus:border-[#7b1e3a] focus:ring-2 focus:ring-[#7b1e3a]/20 transition">

                        <option value="">Seleccionar docente</option>

                        @foreach($docentes as $docente)
                            <option value="{{ $docente->id }}"
                                {{ old('docente_id') == $docente->id ? 'selected' : '' }}>
                                {{ $docente->apellidos }}, {{ $docente->nombres }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- HORAS OFICIALES --}}
                <div>
                    <label for="total_horas_oficiales"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Total de horas oficiales *
                    </label>

                    <input type="number"
                           name="total_horas_oficiales"
                           id="total_horas_oficiales"
                           min="1"
                           step="1"
                           value="{{ old('total_horas_oficiales') }}"
                           required
                           placeholder="Ej. 30"
                           class="w-full rounded-lg border border-gray-300 bg-white text-gray-800 focus:border-[#7b1e3a] focus:ring-2 focus:ring-[#7b1e3a]/20 transition">
                </div>

            </div>
        </div>

        {{-- 2. MATERIAS --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 border-t-[#7b1e3a] p-5 mb-6">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">

                <div>
                    <h2 class="text-lg font-bold text-[#7b1e3a]">
                        2. Materias de la carga académica
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Selecciona las materias que tiene asignadas el docente.
                    </p>
                </div>

                <button type="button"
                        id="agregarMateria"
                        class="px-4 py-2.5 rounded-lg bg-[#7b1e3a] hover:bg-[#64162e] text-white font-semibold shadow-sm transition">
                    + Agregar materia
                </button>

            </div>

            <div id="contenedorMaterias" class="space-y-4">
                {{-- Las filas se generan mediante JavaScript --}}
            </div>

            <div id="mensajeSinMaterias"
                 class="py-8 px-4 text-center text-gray-500 border border-dashed border-[#c9a6b3] bg-[#f8f5f6] rounded-lg">

                <p class="font-semibold">
                    Selecciona primero un docente y un periodo escolar.
                </p>

                <p class="text-sm mt-1">
                    Después podrás agregar las materias correspondientes.
                </p>

            </div>

        </div>

        {{-- 3. RESUMEN --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 border-t-[#7b1e3a] p-5 mb-6">

            <h2 class="text-lg font-bold text-[#7b1e3a] mb-4">
                3. Resumen de horas
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="rounded-lg bg-[#f8f5f6] border border-[#ead8df] p-5">
                    <p class="text-sm text-gray-600">
                        Total de horas oficiales
                    </p>

                    <p class="text-3xl font-bold text-[#7b1e3a] mt-2">
                        <span id="resumenOficial">0</span>
                        <span class="text-base font-medium text-gray-500">hrs.</span>
                    </p>
                </div>

                <div class="rounded-lg bg-[#f8f5f6] border border-[#ead8df] p-5">
                    <p class="text-sm text-gray-600">
                        Suma de horas de materias
                    </p>

                    <p class="text-3xl font-bold text-[#7b1e3a] mt-2">
                        <span id="resumenMaterias">0</span>
                        <span class="text-base font-medium text-gray-500">hrs.</span>
                    </p>
                </div>

            </div>

            <div id="estadoHoras"
                 class="mt-4 p-4 rounded-lg bg-gray-100 text-gray-600 text-sm">
                Registra las materias para comprobar las horas.
            </div>

        </div>

        {{-- BOTONES --}}
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a href="{{ route('cargas-academicas.index') }}"
               class="px-6 py-3 rounded-lg bg-white border border-[#7b1e3a] text-[#7b1e3a] hover:bg-[#f8f5f6] font-semibold text-center transition">
                Cancelar
            </a>

            <button type="submit"
        id="btnGuardar"
        disabled
        class="px-6 py-3 rounded-lg bg-[#7b1e3a] hover:bg-[#64162e] text-white font-semibold shadow-sm transition disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-[#7b1e3a]">
    Guardar carga académica
</button>

        </div>

    </form>
</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const asignaciones = @json($asignacionesDisponibles);

    const docenteSelect = document.getElementById('docente_id');
    const cicloSelect = document.getElementById('ciclo_escolar_id');
    const totalOficial = document.getElementById('total_horas_oficiales');

    const contenedor = document.getElementById('contenedorMaterias');
    const mensaje = document.getElementById('mensajeSinMaterias');

    const resumenOficial = document.getElementById('resumenOficial');
    const resumenMaterias = document.getElementById('resumenMaterias');
    const estadoHoras = document.getElementById('estadoHoras');

    const agregarBtn = document.getElementById('agregarMateria');
    const form = document.getElementById('formCargaAcademica');

    let contador = 0;

    // Escapar caracteres especiales de los nombres.
    function escaparHTML(texto) {
        return String(texto ?? '').replace(/[&<>"']/g, caracter => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[caracter]);
    }

    // Obtener materias asignadas al docente y periodo.
    function obtenerMateriasDisponibles() {

        const docenteId = docenteSelect.value;
        const cicloId = cicloSelect.value;

        if (!docenteId || !cicloId) {
            return [];
        }

        const materias = new Map();

        asignaciones.forEach(asignacion => {

            if (
                String(asignacion.docente_id) === String(docenteId) &&
                String(asignacion.ciclo_escolar_id) === String(cicloId) &&
                asignacion.materia
            ) {
                materias.set(
                    String(asignacion.materia_id),
                    asignacion.materia
                );
            }
        });

        return Array.from(materias.entries()).map(([id, materia]) => ({
            id,
            nombre: materia.nombre
        }));
    }

    // Actualizar el resumen de horas.
    
function actualizarEstado() {

    const oficial = Number(totalOficial.value) || 0;

    const filas = Array.from(
        contenedor.querySelectorAll('.fila-materia')
    );

    let suma = 0;
    let materiasCompletas = true;

    filas.forEach(fila => {

        const materia = fila.querySelector('.materia-select').value;
        const horasInput = fila.querySelector('.horas-materia');
        const horas = Number(horasInput.value);

        if (
            !materia ||
            !horasInput.value ||
            !Number.isInteger(horas) ||
            horas < 1
        ) {
            materiasCompletas = false;
        }

        suma += horas || 0;
    });

    resumenOficial.textContent = oficial;
    resumenMaterias.textContent = suma;

    const puedeGuardar =
        Boolean(docenteSelect.value) &&
        Boolean(cicloSelect.value) &&
        oficial > 0 &&
        filas.length > 0 &&
        materiasCompletas &&
        suma === oficial;

    // Habilitar o bloquear el botón.
    document.getElementById('btnGuardar').disabled = !puedeGuardar;

    if (oficial <= 0) {

        estadoHoras.className =
            'mt-4 p-4 rounded-lg bg-gray-100 text-gray-600 text-sm';

        estadoHoras.textContent =
            'Indica el total de horas oficiales del docente.';

    } else if (!docenteSelect.value || !cicloSelect.value) {

        estadoHoras.className =
            'mt-4 p-4 rounded-lg bg-gray-100 text-gray-600 text-sm';

        estadoHoras.textContent =
            'Selecciona el docente y el periodo escolar.';

    } else if (!filas.length) {

        estadoHoras.className =
            'mt-4 p-4 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm';

        estadoHoras.textContent =
            'Agrega al menos una materia.';

    } else if (suma === oficial && materiasCompletas) {

        estadoHoras.className =
            'mt-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm';

        estadoHoras.textContent =
            'Las horas coinciden con el total oficial. Ya puedes guardar la carga académica.';

    } else if (suma > oficial) {

        estadoHoras.className =
            'mt-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm';

        estadoHoras.textContent =
            `Te excediste por ${suma - oficial} horas respecto al total oficial.`;

    } else {

        estadoHoras.className =
            'mt-4 p-4 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm';

        estadoHoras.textContent =
            `Faltan ${oficial - suma} horas para completar el total oficial.`;
    }
}
    // Actualizar las opciones de las materias.
    function actualizarFilas() {

        const materias = obtenerMateriasDisponibles();

        const seleccionadas = Array.from(
            contenedor.querySelectorAll('.materia-select')
        ).map(select => select.value).filter(Boolean);

        contenedor.querySelectorAll('.materia-select').forEach(select => {

            const valorActual = select.value;

            select.innerHTML = '<option value="">Seleccionar materia</option>';

            materias.forEach(materia => {

                if (
                    !seleccionadas.includes(String(materia.id)) ||
                    String(materia.id) === valorActual
                ) {
                    const option = document.createElement('option');

                    option.value = materia.id;
                    option.textContent = materia.nombre;

                    select.appendChild(option);
                }
            });

            select.value = valorActual;
        });

        mensaje.classList.toggle(
            'hidden',
            Boolean(docenteSelect.value && cicloSelect.value && materias.length)
        );

        if (docenteSelect.value && cicloSelect.value && !materias.length) {
            mensaje.classList.remove('hidden');

            mensaje.querySelector('p').textContent =
                'No hay materias asignadas a este docente en el periodo seleccionado.';
        }

        if (!docenteSelect.value || !cicloSelect.value) {
            mensaje.classList.remove('hidden');

            mensaje.querySelector('p').textContent =
                'Selecciona primero un docente y un periodo escolar.';
        }

        actualizarEstado();
    }

    // Agregar una fila de materia.
    function agregarFila(materiaAnterior = null, horasAnteriores = '') {

        const materias = obtenerMateriasDisponibles();

        if (!materias.length) {
            alert('No hay materias asignadas para el docente y periodo seleccionados.');
            return;
        }

        const seleccionadas = Array.from(
            contenedor.querySelectorAll('.materia-select')
        ).map(select => select.value).filter(Boolean);

        const disponibles = materias.filter(materia =>
            !seleccionadas.includes(String(materia.id)) ||
            String(materia.id) === String(materiaAnterior)
        );

        if (!disponibles.length) {
            alert('Ya agregaste todas las materias asignadas a este docente.');
            return;
        }

        const fila = document.createElement('div');

        fila.className =
            'fila-materia grid grid-cols-1 md:grid-cols-12 gap-3 items-end p-4 rounded-lg border border-[#ead8df] bg-[#f8f5f6]';

        const indice = contador++;

        fila.innerHTML = `
            <div class="md:col-span-7">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Materia
                </label>

                <select
                    name="materias[${indice}][materia_id]"
                    class="materia-select w-full rounded-lg border border-gray-300 bg-white text-gray-800 focus:border-[#7b1e3a] focus:ring-2 focus:ring-[#7b1e3a]/20"
                    required>

                    <option value="">Seleccionar materia</option>

                    ${disponibles.map(materia => `
                        <option value="${escaparHTML(materia.id)}">
                            ${escaparHTML(materia.nombre)}
                        </option>
                    `).join('')}

                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Horas oficiales
                </label>

                <input
                    type="number"
                    name="materias[${indice}][horas_oficiales]"
                    min="1"
                    step="1"
                    value="${escaparHTML(horasAnteriores)}"
                    placeholder="Ej. 5"
                    class="horas-materia w-full rounded-lg border border-gray-300 bg-white text-gray-800 focus:border-[#7b1e3a] focus:ring-2 focus:ring-[#7b1e3a]/20"
                    required>
            </div>

            <div class="md:col-span-2">
                <button type="button"
                    class="eliminar-materia w-full px-3 py-2.5 rounded-lg bg-white border border-red-200 hover:bg-red-50 text-red-700 font-semibold transition">
                    Eliminar
                </button>
            </div>
        `;

        contenedor.appendChild(fila);

        const select = fila.querySelector('.materia-select');

        if (materiaAnterior) {
            select.value = materiaAnterior;
        }

        select.addEventListener('change', actualizarFilas);

        fila.querySelector('.horas-materia')
            .addEventListener('input', actualizarEstado);

        fila.querySelector('.eliminar-materia')
            .addEventListener('click', function () {
                fila.remove();
                actualizarFilas();
            });

        actualizarFilas();
    }

    // Botón agregar materia.
    agregarBtn.addEventListener('click', function () {
        agregarFila();
    });

    // Cambio de docente.
    docenteSelect.addEventListener('change', function () {
        contenedor.innerHTML = '';
        contador = 0;
        actualizarFilas();
    });

    // Cambio de periodo.
    cicloSelect.addEventListener('change', function () {
        contenedor.innerHTML = '';
        contador = 0;
        actualizarFilas();
    });

    // Cambio de total oficial.
    totalOficial.addEventListener('input', actualizarEstado);

    // Validar antes de enviar el formulario.
    form.addEventListener('submit', function (event) {

        const materias = obtenerMateriasDisponibles();

        const filas = contenedor.querySelectorAll('.fila-materia');

        const oficial = Number(totalOficial.value) || 0;

        let suma = 0;
        let incompleta = false;
        let duplicadas = false;

        const materiasSeleccionadas = [];

        filas.forEach(fila => {

            const materia = fila.querySelector('.materia-select').value;
            const horas = fila.querySelector('.horas-materia').value;

            if (!materia || !horas || Number(horas) < 1) {
                incompleta = true;
            }

            if (materia) {
                materiasSeleccionadas.push(String(materia));
            }

            suma += Number(horas) || 0;
        });

        duplicadas =
            new Set(materiasSeleccionadas).size !== materiasSeleccionadas.length;

        if (!docenteSelect.value || !cicloSelect.value) {
            event.preventDefault();
            alert('Selecciona el docente y el periodo escolar.');
            return;
        }

        if (!materias.length || !filas.length) {
            event.preventDefault();
            alert('Agrega al menos una materia.');
            return;
        }

        if (incompleta) {
            event.preventDefault();
            alert('Completa correctamente todas las materias y sus horas.');
            return;
        }

        if (duplicadas) {
            event.preventDefault();
            alert('No puedes agregar la misma materia más de una vez.');
            return;
        }

        if (oficial <= 0) {
            event.preventDefault();
            alert('Indica el total de horas oficiales del docente.');
            return;
        }

        if (suma !== oficial) {
            event.preventDefault();
            alert('La suma de las horas de las materias debe coincidir con el total oficial.');
            return;
        }
    });

    // Inicializar formulario.
    actualizarFilas();

    // Recuperar las materias anteriores si hubo errores de validación.
    @if(old('materias'))
        const materiasAnteriores = @json(old('materias'));

        materiasAnteriores.forEach(materia => {
            agregarFila(
                materia.materia_id,
                materia.horas_oficiales
            );
        });
    @endif

});
</script>
@endsection
