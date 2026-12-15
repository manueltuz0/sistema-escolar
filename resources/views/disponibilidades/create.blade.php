
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#F8F5F6]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-6 py-6">

        {{-- ENCABEZADO --}}
        <div class="bg-gradient-to-r from-[#64162E] to-[#7B1E3A] rounded-2xl shadow-lg mb-8">
            <div class="p-7 md:p-9">

                <div class="text-white/70 text-sm mb-2">
                    Gestión de horarios / Disponibilidad de docentes / Nuevo registro
                </div>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">
                            Registrar disponibilidad docente
                        </h1>

                        <p class="text-white/80 mt-2 text-sm">
                            Registra la disponibilidad semanal del docente mediante bloques de días y horarios.
                        </p>
                    </div>

                    {{-- BOTONES DE REGRESO --}}
                    <div class="flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('disponibilidades-docentes.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-[#64162E] hover:bg-gray-100 rounded-xl text-sm font-bold transition whitespace-nowrap">
                            ← Regresar a disponibilidades
                        </a>

                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white/15 border border-white/30 text-white hover:bg-white/25 rounded-xl text-sm font-bold transition whitespace-nowrap">
                            ← Regresar a módulos
                        </a>

                    </div>

                </div>
            </div>
        </div>

        {{-- ERRORES --}}
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800">
                <p class="font-bold mb-2">Revisa los siguientes errores:</p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formDisponibilidad"
              action="{{ route('disponibilidades-docentes.store') }}"
              method="POST">

            @csrf

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                {{-- DATOS GENERALES --}}
                <div class="px-6 py-5 border-b border-gray-100">

                    <h2 class="font-bold text-gray-800">
                        Información del docente
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Selecciona el docente y el periodo escolar al que corresponde esta disponibilidad.
                    </p>

                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="docente_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Docente <span class="text-red-500">*</span>
                        </label>

                        <select name="docente_id"
                                id="docente_id"
                                required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none">

                            <option value="">Selecciona un docente</option>

                            @foreach($docentes as $docente)
                                <option value="{{ $docente->id }}"
                                    {{ old('docente_id') == $docente->id ? 'selected' : '' }}>
                                    {{ $docente->apellidos }}, {{ $docente->nombres }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label for="ciclo_escolar_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Periodo escolar <span class="text-red-500">*</span>
                        </label>

                        <select name="ciclo_escolar_id"
                                id="ciclo_escolar_id"
                                required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none">

                            <option value="">Selecciona un periodo</option>

                            @foreach($ciclosEscolares as $ciclo)
                                <option value="{{ $ciclo->id }}"
                                    {{ old('ciclo_escolar_id') == $ciclo->id ? 'selected' : '' }}>
                                    {{ $ciclo->nombre }}
                                    {{ $ciclo->activo ? '(Activo)' : '' }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                {{-- BLOQUES DE HORARIOS --}}
                <div class="px-6 py-5 border-t border-gray-100">

                    <h2 class="font-bold text-gray-800">
                        Disponibilidad semanal
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Agrupa los días que tienen el mismo horario. Puedes agregar otro bloque cuando cambie la hora de salida.
                    </p>

                </div>

                <div class="px-6 pb-6 space-y-5">

                    <div id="contenedorBloques">

                        {{-- BLOQUE INICIAL --}}
                        <div class="bloque-horario border border-gray-200 rounded-xl overflow-hidden">

                            <div class="bg-[#FCF7F8] px-5 py-3 flex items-center justify-between">

                                <div>
                                    <h3 class="font-bold text-[#64162E]">
                                        Bloque de horario
                                    </h3>

                                    <p class="text-xs text-gray-500">
                                        Selecciona los días que comparten el mismo horario.
                                    </p>
                                </div>

                                <span class="numero-bloque text-xs font-bold text-[#7B1E3A]">
                                    Bloque 1
                                </span>

                            </div>

                            <div class="p-5 space-y-5">

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                                        Días disponibles
                                    </label>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">

                                        @foreach($dias as $dia)
                                            <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg hover:bg-[#FCF7F8] cursor-pointer">

                                                <input type="checkbox"
                                                       class="dia-bloque rounded border-gray-300 text-[#7B1E3A] focus:ring-[#7B1E3A]"
                                                       value="{{ $dia }}">

                                                <span class="text-sm text-gray-700 font-medium">
                                                    {{ $dia }}
                                                </span>

                                            </label>
                                        @endforeach

                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Hora de entrada
                                        </label>

                                        <input type="time"
                                               class="hora-inicio w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none"
                                               value="07:00"
                                               required>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Hora de salida
                                        </label>

                                        <input type="time"
                                               class="hora-fin w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none"
                                               required>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- AGREGAR BLOQUE --}}
                    <button type="button"
                            id="agregarBloque"
                            class="inline-flex items-center gap-2 px-5 py-3 border border-[#7B1E3A]/30 text-[#7B1E3A] hover:bg-[#F8EDEF] rounded-xl text-sm font-bold transition">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>

                        Agregar otro bloque de horario
                    </button>

                    {{-- RESUMEN --}}
                    <div class="p-4 bg-[#FCF7F8] border border-[#F0DDE2] rounded-xl">

                        <p class="text-sm font-bold text-[#64162E]">
                            ¿Cómo funciona?
                        </p>

                        <ul class="text-xs text-gray-600 mt-2 space-y-1 list-disc pl-5">
                            <li>Selecciona varios días si tienen la misma hora de entrada y salida.</li>
                            <li>Agrega otro bloque cuando uno o varios días tengan un horario diferente.</li>
                            <li>No es necesario registrar los días en los que el docente no tiene disponibilidad.</li>
                            <li>Todos los bloques se guardarán asociados al docente y al periodo seleccionado.</li>
                        </ul>

                    </div>

                </div>

                {{-- BOTONES DEL FORMULARIO --}}
                <div class="px-6 py-5 bg-gray-50 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                    <a href="{{ route('disponibilidades-docentes.index') }}"
                       class="inline-flex items-center justify-center px-5 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-sm font-semibold transition">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#7B1E3A] hover:bg-[#64162E] text-white rounded-xl text-sm font-bold transition">
                        Guardar disponibilidad
                    </button>

                </div>

            </div>

        </form>

    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const contenedor = document.getElementById('contenedorBloques');
    const agregar = document.getElementById('agregarBloque');
    const formulario = document.getElementById('formDisponibilidad');

    const diasSemana = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes'
    ];

    function actualizarNumeros() {

        document.querySelectorAll('.bloque-horario').forEach((bloque, index) => {

            bloque.querySelector('.numero-bloque').textContent =
                'Bloque ' + (index + 1);

        });

    }

    function crearBloque() {

        const bloque = document.createElement('div');

        bloque.className = 'bloque-horario border border-gray-200 rounded-xl overflow-hidden';

        let opcionesDias = '';

        diasSemana.forEach(dia => {

            opcionesDias += `
                <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg hover:bg-[#FCF7F8] cursor-pointer">

                    <input type="checkbox"
                           class="dia-bloque rounded border-gray-300 text-[#7B1E3A] focus:ring-[#7B1E3A]"
                           value="${dia}">

                    <span class="text-sm text-gray-700 font-medium">
                        ${dia}
                    </span>

                </label>
            `;

        });

        bloque.innerHTML = `

            <div class="bg-[#FCF7F8] px-5 py-3 flex items-center justify-between">

                <div>
                    <h3 class="font-bold text-[#64162E]">
                        Bloque de horario
                    </h3>

                    <p class="text-xs text-gray-500">
                        Selecciona los días que comparten el mismo horario.
                    </p>
                </div>

                <div class="flex items-center gap-4">

                    <span class="numero-bloque text-xs font-bold text-[#7B1E3A]"></span>

                    <button type="button"
                            class="eliminar-bloque text-red-600 hover:text-red-800 text-sm font-semibold">
                        Eliminar bloque
                    </button>

                </div>

            </div>

            <div class="p-5 space-y-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Días disponibles
                    </label>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
                        ${opcionesDias}
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Hora de entrada
                        </label>

                        <input type="time"
                               class="hora-inicio w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none"
                               value="07:00"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Hora de salida
                        </label>

                        <input type="time"
                               class="hora-fin w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none"
                               required>
                    </div>

                </div>

            </div>

        `;

        contenedor.appendChild(bloque);

        actualizarNumeros();

    }

    agregar.addEventListener('click', crearBloque);

    contenedor.addEventListener('click', function (e) {

        const boton = e.target.closest('.eliminar-bloque');

        if (!boton) return;

        boton.closest('.bloque-horario').remove();

        actualizarNumeros();

    });

    formulario.addEventListener('submit', function (e) {

        formulario.querySelectorAll('.campo-generado').forEach(campo => campo.remove());

        const bloques = document.querySelectorAll('.bloque-horario');

        let registros = [];
        let errores = [];

        bloques.forEach((bloque, index) => {

            const seleccionados = Array.from(
                bloque.querySelectorAll('.dia-bloque:checked')
            ).map(input => input.value);

            const inicio = bloque.querySelector('.hora-inicio').value;
            const fin = bloque.querySelector('.hora-fin').value;

            if (seleccionados.length === 0) {
                errores.push(`Selecciona al menos un día en el bloque ${index + 1}.`);
            }

            if (!inicio || !fin || inicio >= fin) {
                errores.push(`Revisa las horas del bloque ${index + 1}. La salida debe ser posterior a la entrada.`);
            }

            seleccionados.forEach(dia => {

                registros.push({
                    dia: dia,
                    hora_inicio: inicio,
                    hora_fin: fin
                });

            });

        });

        // Comprobar horarios superpuestos.
        for (let i = 0; i < registros.length; i++) {

            for (let j = i + 1; j < registros.length; j++) {

                const a = registros[i];
                const b = registros[j];

                if (
                    a.dia === b.dia &&
                    a.hora_inicio < b.hora_fin &&
                    a.hora_fin > b.hora_inicio
                ) {

                    errores.push(`Hay horarios superpuestos para ${a.dia}. Revisa los bloques.`);

                }

            }

        }

        if (registros.length === 0) {
            errores.push('Debes registrar al menos una disponibilidad.');
        }

        if (errores.length > 0) {

            e.preventDefault();

            alert(errores.join('\n'));

            return;

        }

        // Convertir los bloques visuales en registros individuales.
        registros.forEach((registro, index) => {

            Object.entries(registro).forEach(([campo, valor]) => {

                const input = document.createElement('input');

                input.type = 'hidden';
                input.className = 'campo-generado';
                input.name = `bloques[${index}][${campo}]`;
                input.value = valor;

                formulario.appendChild(input);

            });

        });

    });

});
</script>

@endsection
