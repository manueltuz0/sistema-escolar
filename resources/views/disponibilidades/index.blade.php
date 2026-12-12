
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8F5F6]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6">

        {{-- ENCABEZADO --}}
        <div class="bg-gradient-to-r from-[#64162E] to-[#7B1E3A] rounded-xl shadow-md mb-5">
            <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-white/70 text-xs mb-1">
                        <span>Gestión de horarios</span>
                        <span>/</span>
                        <span>Disponibilidad de docentes</span>
                    </div>

                    <h1 class="text-xl font-bold text-white">
                        Disponibilidad de horarios
                    </h1>

                    <p class="text-white/80 mt-1 text-xs">
                        Consulta los días y horarios disponibles de cada docente.
                    </p>
                </div>

                <a href="{{ route('disponibilidades-docentes.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white text-[#7B1E3A] hover:bg-[#F8EDEF] rounded-lg text-sm font-bold shadow transition">
                    <span class="text-lg">+</span>
                    Registrar disponibilidad
                </a>
            </div>
        </div>

        {{-- MENSAJES --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
                <p class="font-bold mb-1">Se encontraron errores:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- RESUMEN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
                <p class="text-xs font-medium text-gray-500">
                    Disponibilidades registradas
                </p>

                <div class="flex items-center justify-between mt-1">
                    <h3 class="text-2xl font-bold text-[#64162E]">
                        {{ $totalDisponibilidades }}
                    </h3>

                    <div class="w-10 h-10 rounded-lg bg-[#F8EDEF] flex items-center justify-center text-[#7B1E3A] text-xl">
                        ◷
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-1">
                    Registros individuales según los filtros
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
                <p class="text-xs font-medium text-gray-500">
                    Docentes y periodos encontrados
                </p>

                <div class="flex items-center justify-between mt-1">
                    <h3 class="text-2xl font-bold text-[#64162E]">
                        {{ $gruposDisponibilidad->count() }}
                    </h3>

                    <div class="w-10 h-10 rounded-lg bg-[#F8EDEF] flex items-center justify-center text-[#7B1E3A] text-xl">
                        ♙
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-1">
                    Grupos de disponibilidad
                </p>
            </div>

        </div>

        {{-- FILTROS --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm mb-5 overflow-hidden">

            <div class="px-4 py-3 border-b border-gray-100">
                <h2 class="text-sm font-bold text-gray-800">
                    Filtros de búsqueda
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Filtra por periodo escolar, docente o día.
                </p>
            </div>

            <form action="{{ route('disponibilidades-docentes.index') }}"
                  method="GET"
                  class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Periodo escolar
                    </label>

                    <select name="ciclo_escolar_id"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:border-[#7B1E3A] focus:ring-1 focus:ring-[#7B1E3A]">
                        <option value="">Todos los periodos</option>

                        @foreach($ciclosEscolares as $ciclo)
                            <option value="{{ $ciclo->id }}"
                                {{ request('ciclo_escolar_id') == $ciclo->id ? 'selected' : '' }}>
                                {{ $ciclo->nombre }}
                                {{ $ciclo->activo ? '(Activo)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Docente
                    </label>

                    <select name="docente_id"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:border-[#7B1E3A] focus:ring-1 focus:ring-[#7B1E3A]">
                        <option value="">Todos los docentes</option>

                        @foreach($docentes as $docente)
                            <option value="{{ $docente->id }}"
                                {{ request('docente_id') == $docente->id ? 'selected' : '' }}>
                                {{ $docente->apellidos }}, {{ $docente->nombres }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">
                        Día de la semana
                    </label>

                    <select name="dia"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:border-[#7B1E3A] focus:ring-1 focus:ring-[#7B1E3A]">
                        <option value="">Todos los días</option>

                        @foreach($dias as $dia)
                            <option value="{{ $dia }}"
                                {{ request('dia') == $dia ? 'selected' : '' }}>
                                {{ $dia }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 px-3 py-2.5 bg-[#7B1E3A] hover:bg-[#64162E] text-white rounded-lg text-sm font-semibold transition">
                        Buscar
                    </button>

                    <a href="{{ route('disponibilidades-docentes.index') }}"
                       class="px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                        Limpiar
                    </a>
                </div>

            </form>
        </div>

        {{-- LISTADO AGRUPADO --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-4 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-gray-800">
                        Disponibilidades registradas
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Los días con el mismo horario se muestran agrupados.
                    </p>
                </div>

                <span class="inline-flex items-center self-start px-3 py-1.5 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] text-xs font-bold">
                    {{ $totalDisponibilidades }} registros
                </span>
            </div>

            <div class="p-4 space-y-4">

                @forelse($gruposDisponibilidad as $grupo)

                    <div class="border border-gray-200 rounded-xl overflow-hidden">

                        {{-- DATOS DEL DOCENTE --}}
                        <div class="bg-[#FCF8F9] px-4 py-3 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 flex-shrink-0 rounded-full bg-[#F8EDEF] text-[#7B1E3A] flex items-center justify-center font-bold uppercase text-sm">
                                    {{ substr($grupo['docente']->nombres ?? 'D', 0, 1) }}{{ substr($grupo['docente']->apellidos ?? '', 0, 1) }}
                                </div>

                                <div>
                                    <h3 class="text-sm font-bold text-gray-800">
                                        {{ $grupo['docente']->apellidos ?? '' }},
                                        {{ $grupo['docente']->nombres ?? '' }}
                                    </h3>

                                    <p class="text-xs text-gray-400 mt-0.5">
                                        Empleado:
                                        {{ $grupo['docente']->numero_empleado ?? 'No disponible' }}
                                    </p>
                                </div>

                            </div>

                            <div class="flex items-center gap-2 sm:justify-end">

                                <span class="px-3 py-1.5 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] text-xs font-bold">
                                    {{ $grupo['cicloEscolar']->nombre ?? 'Sin periodo' }}
                                </span>

                                @if($grupo['cicloEscolar'] && $grupo['cicloEscolar']->activo)
                                    <span class="px-2 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                        Activo
                                    </span>
                                @endif

                            </div>

                        </div>

{{-- HORARIOS AGRUPADOS --}}
<div class="p-3 space-y-3">

    @foreach($grupo['horarios'] as $horario)

        <div class="rounded-lg border border-gray-100 bg-white p-3">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                {{-- DÍAS: UNA SOLA VEZ --}}
                <div class="flex-1">

                    <p class="text-xs font-semibold text-gray-500 mb-2">
                        Días disponibles
                    </p>

                    <div class="flex flex-wrap gap-2">

                        @foreach($horario['dias'] as $registro)
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] text-xs font-semibold">
                                {{ $registro->dia }}
                            </span>
                        @endforeach

                    </div>

                </div>

                {{-- HORARIO --}}
                <div class="flex items-center gap-3 sm:border-l sm:border-gray-100 sm:pl-5">

                    <div>
                        <p class="text-xs text-gray-400">Entrada</p>
                        <p class="text-sm font-bold text-gray-800">
                            {{ \Carbon\Carbon::parse($horario['hora_inicio'])->format('H:i') }}
                        </p>
                    </div>

                    <span class="text-gray-300">—</span>

                    <div>
                        <p class="text-xs text-gray-400">Salida</p>
                        <p class="text-sm font-bold text-gray-800">
                            {{ \Carbon\Carbon::parse($horario['hora_fin'])->format('H:i') }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    @endforeach

    {{-- UNA SOLA ACCIÓN PARA TODA LA DISPONIBILIDAD --}}
    @php
        $primerRegistro = $grupo['horarios']->first()['registros']->first();
    @endphp

    <div class="flex justify-end pt-1">

        <a href="{{ route('disponibilidades-docentes.edit', $primerRegistro->id) }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-[#7B1E3A] hover:bg-[#64162E] text-white rounded-lg text-xs font-semibold transition">

            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15.232 5.232l3.536 3.536M4 20l4.5-1 11-11a2.5 2.5 0 00-3.536-3.536l-11 11L4 20z"/>
            </svg>

            Editar disponibilidad

        </a>

    </div>

</div>
                        {{-- PIE DE TARJETA --}}
                        <div class="px-4 py-2 bg-gray-50 border-t border-gray-100">
                            <p class="text-xs text-gray-500">
                                <span class="font-semibold text-[#7B1E3A]">
                                    {{ $grupo['total_dias'] }}
                                </span>
                                días registrados en este periodo.
                            </p>
                        </div>

                    </div>

                @empty

                    <div class="py-12 text-center">

                        <div class="mx-auto w-14 h-14 rounded-xl bg-[#F8EDEF] flex items-center justify-center mb-3 text-[#7B1E3A] text-2xl">
                            ◷
                        </div>

                        <h3 class="text-sm font-bold text-gray-800">
                            No hay disponibilidades registradas
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            No se encontraron registros con los filtros seleccionados.
                        </p>

                        <a href="{{ route('disponibilidades-docentes.create') }}"
                           class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#7B1E3A] hover:bg-[#64162E] text-white rounded-lg text-sm font-semibold transition">
                            + Registrar disponibilidad
                        </a>

                    </div>

                @endforelse

            </div>
        </div>

    </div>
</div>
@endsection
