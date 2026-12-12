
@extends('layouts.app')

@section('content')
@php
    $bloquesFormulario = old('bloques', $bloques);
@endphp

<div class="min-h-screen bg-[#F8F5F6]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

        {{-- ENCABEZADO --}}
        <div class="rounded-xl bg-gradient-to-r from-[#64162E] to-[#7B1E3A] text-white p-5 mb-5 shadow">
            <p class="text-xs text-white/70 mb-1">
                Gestión de horarios / Disponibilidad de docentes / Editar
            </p>

            <h1 class="text-xl font-bold">
                Editar disponibilidad
            </h1>

            <p class="text-xs text-white/80 mt-1">
                Modifica todos los días y horarios del docente para este periodo.
            </p>
        </div>

        {{-- ERRORES --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-5 text-sm">
                <p class="font-semibold mb-1">Revisa los siguientes datos:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('disponibilidades-docentes.update', $disponibilidad->id) }}"
              method="POST"
              id="formDisponibilidad"
              class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            @csrf
            @method('PUT')

            {{-- INFORMACIÓN --}}
            <div class="p-5 border-b border-gray-100">
                <h2 class="text-sm font-bold text-gray-800">
                    Información del docente
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Docente
                        </label>

                        <input type="text"
                               value="{{ $disponibilidad->docente->apellidos }}, {{ $disponibilidad->docente->nombres }}"
                               disabled
                               class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Periodo escolar
                        </label>

                        <input type="text"
                               value="{{ $disponibilidad->cicloEscolar->nombre ?? 'Sin periodo' }}"
                               disabled
                               class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm">
                    </div>

                </div>
            </div>

            {{-- BLOQUES --}}
            <div class="p-5">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-sm font-bold text-gray-800">
                            Disponibilidad semanal
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            Agrupa los días que comparten el mismo horario.
                        </p>
                    </div>

                    <button type="button"
                            id="agregarBloque"
                            class="inline-flex items-center justify-center gap-2 px-3 py-2 border border-[#7B1E3A]/20 text-[#7B1E3A] hover:bg-[#F8EDEF] rounded-lg text-xs font-semibold">
                        <span class="text-base">+</span>
                        Agregar bloque
                    </button>
                </div>

                <div id="contenedorBloques" class="space-y-3">

                    @foreach($bloquesFormulario as $indice => $bloque)

                        <div class="bloque-horario border border-gray-200 rounded-lg p-4"
                             data-index="{{ $indice }}">

                            <div class="flex items-center justify-between mb-3">
                                <p class="text-xs font-bold text-[#7B1E3A]">
                                    Bloque de horario
                                </p>

                                <button type="button"
                                        class="eliminar-bloque text-xs text-red-600 hover:text-red-800 font-semibold">
                                    Eliminar bloque
                                </button>
                            </div>

                            <p class="text-xs text-gray-500 mb-2">
                                Días disponibles
                            </p>

                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 mb-4">

                                @foreach($dias as $dia)

                                    <label class="flex items-center gap-2 p-2 border border-gray-200 rounded-lg hover:bg-[#FCF7F8] cursor-pointer text-xs">

                                        <input type="checkbox"
                                               name="bloques[{{ $indice }}][dias][]"
                                               value="{{ $dia }}"
                                               class="rounded border-gray-300 text-[#7B1E3A] focus:ring-[#7B1E3A]"
                                               {{ in_array($dia, $bloque['dias'] ?? []) ? 'checked' : '' }}>

                                        <span class="text-gray-700">
                                            {{ $dia }}
                                        </span>

                                    </label>

                                @endforeach

                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                                        Hora de entrada
                                    </label>

                                    <input type="time"
                                           name="bloques[{{ $indice }}][hora_inicio]"
                                           value="{{ $bloque['hora_inicio'] ?? '' }}"
                                           required
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-[#7B1E3A] focus:ring-[#7B1E3A]">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                                        Hora de salida
                                    </label>

                                    <input type="time"
                                           name="bloques[{{ $indice }}][hora_fin]"
                                           value="{{ $bloque['hora_fin'] ?? '' }}"
                                           required
                                           class="w-full rounded-lg border-gray-300 text-sm focus:border-[#7B1E3A] focus:ring-[#7B1E3A]">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4 bg-[#FCF8F9] border border-[#F0E2E6] rounded-lg p-3">
                    <p class="text-xs font-semibold text-[#64162E] mb-1">
                        ¿Cómo funciona?
                    </p>

                    <ul class="text-xs text-gray-600 space-y-1 list-disc pl-4">
                        <li>Selecciona los días que comparten el mismo horario.</li>
                        <li>Agrega otro bloque cuando cambie la hora de entrada o salida.</li>
                        <li>Puedes quitar días o eliminar bloques completos.</li>
                        <li>Los cambios se aplicarán únicamente a este docente y periodo.</li>
                    </ul>
                </div>

            </div>

            {{-- BOTONES --}}
            <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex flex-wrap justify-end gap-3">

                <a href="{{ route('disponibilidades-docentes.index') }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-600 hover:bg-gray-100">
                    Cancelar
                </a>

                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#7B1E3A] text-white text-sm font-semibold hover:bg-[#64162E]">
                    Guardar cambios
                </button>

            </div>

        </form>
    </div>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const contenedor = document.getElementById('contenedorBloques');
    const botonAgregar = document.getElementById('agregarBloque');
    const formulario = document.getElementById('formDisponibilidad');

    const dias = @json($dias);
    let siguienteIndice = {{ count($bloquesFormulario) }};

    function crearBloque() {

        const indice = siguienteIndice++;

        const bloque = document.createElement('div');

        bloque.className = 'bloque-horario border border-gray-200 rounded-lg p-4';
        bloque.dataset.index = indice;

        const opcionesDias = dias.map(dia => `
            <label class="flex items-center gap-2 p-2 border border-gray-200 rounded-lg hover:bg-[#FCF7F8] cursor-pointer text-xs">
                <input type="checkbox"
                       name="bloques[${indice}][dias][]"
                       value="${dia}"
                       class="rounded border-gray-300 text-[#7B1E3A] focus:ring-[#7B1E3A]">
                <span class="text-gray-700">${dia}</span>
            </label>
        `).join('');

        bloque.innerHTML = `
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-bold text-[#7B1E3A]">
                    Bloque de horario
                </p>

                <button type="button"
                        class="eliminar-bloque text-xs text-red-600 hover:text-red-800 font-semibold">
                    Eliminar bloque
                </button>
            </div>

            <p class="text-xs text-gray-500 mb-2">
                Días disponibles
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 mb-4">
                ${opcionesDias}
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Hora de entrada
                    </label>

                    <input type="time"
                           name="bloques[${indice}][hora_inicio]"
                           required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-[#7B1E3A] focus:ring-[#7B1E3A]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Hora de salida
                    </label>

                    <input type="time"
                           name="bloques[${indice}][hora_fin]"
                           required
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-[#7B1E3A] focus:ring-[#7B1E3A]">
                </div>

            </div>
        `;

        contenedor.appendChild(bloque);
    }

    botonAgregar.addEventListener('click', crearBloque);

    contenedor.addEventListener('click', function (event) {

        const boton = event.target.closest('.eliminar-bloque');

        if (!boton) return;

        const bloques = contenedor.querySelectorAll('.bloque-horario');

        if (bloques.length <= 1) {
            alert('Debes conservar al menos un bloque de horario.');
            return;
        }

        boton.closest('.bloque-horario').remove();
    });

    formulario.addEventListener('submit', function (event) {

        const bloques = contenedor.querySelectorAll('.bloque-horario');

        for (const bloque of bloques) {

            const diasSeleccionados = bloque.querySelectorAll(
                'input[type="checkbox"]:checked'
            );

            const inicio = bloque.querySelector('input[name$="[hora_inicio]"]').value;
            const fin = bloque.querySelector('input[name$="[hora_fin]"]').value;

            if (diasSeleccionados.length === 0) {
                event.preventDefault();
                alert('Selecciona al menos un día en cada bloque.');
                return;
            }

            if (!inicio || !fin || inicio >= fin) {
                event.preventDefault();
                alert('Verifica que la hora de salida sea posterior a la hora de entrada.');
                return;
            }
        }
    });

});
</script>
@endsection
