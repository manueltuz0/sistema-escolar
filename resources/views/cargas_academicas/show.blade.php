
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8F5F6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- ENCABEZADO --}}
        <div class="bg-gradient-to-r from-[#64162E] to-[#7B1E3A] rounded-2xl shadow-lg mb-8 overflow-hidden">
            <div class="p-7 md:p-9 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <div class="flex items-center gap-2 text-white/70 text-sm mb-2">
                        <a href="{{ route('cargas-academicas.index') }}"
                           class="hover:text-white transition">
                            Carga académica
                        </a>
                        <span>/</span>
                        <span>Detalle</span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-white">
                        Detalle de carga académica
                    </h1>

                    <p class="text-sm md:text-base text-white/80 mt-2">
                        Consulta las materias, horas oficiales y distribución por grupo.
                    </p>
                </div>

                <a href="{{ route('cargas-academicas.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white text-[#7B1E3A] hover:bg-[#F8EDEF] font-bold shadow-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Volver al listado
                </a>
            </div>
        </div>

        {{-- INFORMACIÓN GENERAL DEL DOCENTE --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-7 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Información general
                    </h2>
                    <p class="text-sm text-gray-500">
                        Datos del docente y periodo escolar.
                    </p>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-col md:flex-row md:items-center gap-5 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-[#F8EDEF] text-[#7B1E3A] flex items-center justify-center text-xl font-bold uppercase flex-shrink-0">
                        {{ substr($carga->docente->nombres ?? 'D', 0, 1) }}{{ substr($carga->docente->apellidos ?? '', 0, 1) }}
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-400 font-semibold">
                            Docente asignado
                        </p>
                        <h3 class="text-xl font-bold text-gray-800 mt-1">
                            {{ $carga->docente->apellidos ?? '' }},
                            {{ $carga->docente->nombres ?? '' }}
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Número de empleado:
                            {{ $carga->docente->numero_empleado ?? 'No disponible' }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="rounded-xl bg-[#F8F5F6] border border-[#EAD8DF] p-4">
                        <div class="flex items-center gap-2 text-gray-500 text-sm mb-2">
                            <svg class="w-4 h-4 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                            Periodo escolar
                        </div>

                        <p class="text-lg font-bold text-[#64162E]">
                            {{ $carga->cicloEscolar->nombre ?? 'No disponible' }}
                        </p>

                        @if($carga->cicloEscolar && $carga->cicloEscolar->activo)
                            <span class="inline-flex items-center gap-1.5 mt-2 px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Periodo activo
                            </span>
                        @endif
                    </div>

                    <div class="rounded-xl bg-[#F8F5F6] border border-[#EAD8DF] p-4">
                        <div class="flex items-center gap-2 text-gray-500 text-sm mb-2">
                            <svg class="w-4 h-4 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Horas oficiales del docente
                        </div>

                        <p class="text-lg font-bold text-[#64162E]">
                            {{ $carga->total_horas_oficiales }} horas
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- TARJETAS RESUMEN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-7">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">
                            Total de horas oficiales
                        </p>
                        <p class="text-3xl font-bold text-[#64162E] mt-2">
                            {{ $carga->total_horas_oficiales }}
                            <span class="text-sm font-medium text-gray-400">hrs.</span>
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">
                            Materias registradas
                        </p>
                        <p class="text-3xl font-bold text-[#64162E] mt-2">
                            {{ $carga->materias->count() }}
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">
                            Horas oficiales de materias
                        </p>
                        <p class="text-3xl font-bold text-[#64162E] mt-2">
                            {{ $carga->materias->sum('horas_oficiales') }}
                            <span class="text-sm font-medium text-gray-400">hrs.</span>
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- MATERIAS DE LA CARGA --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-7">

            <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Materias de la carga académica
                    </h2>
                    <p class="text-sm text-gray-500">
                        Horas oficiales registradas para cada materia.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">

                    <thead class="bg-[#7B1E3A] text-white">
                        <tr>
                            <th class="px-5 py-4 font-semibold">N.º</th>
                            <th class="px-5 py-4 font-semibold">Clave</th>
                            <th class="px-5 py-4 font-semibold">Materia</th>
                            <th class="px-5 py-4 text-center font-semibold">Semestre</th>
                            <th class="px-5 py-4 text-center font-semibold">Horas oficiales</th>
                            <th class="px-5 py-4 text-center font-semibold">Horas distribuidas</th>
                            <th class="px-5 py-4 text-center font-semibold">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($carga->materias as $indice => $detalle)
                            <tr class="hover:bg-[#FCF7F8] transition">

                                <td class="px-5 py-4 text-gray-500">
                                    {{ $indice + 1 }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 font-medium">
                                    {{ $detalle->materia->clave ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-gray-800">
                                        {{ $detalle->materia->nombre ?? 'Materia no disponible' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if($detalle->materia && $detalle->materia->semestre)
                                        <span class="inline-flex px-3 py-1 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] font-semibold">
                                            {{ $detalle->materia->semestre }}°
                                        </span>
                                    @else
                                        <span class="text-gray-400">Pendiente</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center font-bold text-gray-800">
                                    {{ $detalle->horas_oficiales }}
                                </td>

                                <td class="px-5 py-4 text-center font-semibold text-gray-700">
                                    {{ $detalle->distribuciones->sum('horas_semanales') }}
                                </td>
                                 <td class="px-5 py-4 text-center">
    <a href="{{ route('distribucion-carga.show', [
        'carga_academica' => $carga->id,
        'carga_academica_materia' => $detalle->id
    ]) }}"
       class="inline-flex items-center px-3 py-2 rounded-lg bg-[#7B1E3A] text-white text-xs font-bold hover:bg-[#64162E] transition">
        Distribuir horas
    </a>
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="font-semibold text-gray-700">
                                        No hay materias registradas en esta carga académica.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($carga->materias->count())
                        <tfoot class="bg-[#F8F5F6] text-[#64162E] font-bold">
                            <tr>
                                <td colspan="4" class="px-5 py-4 text-right">
                                    TOTALES
                                </td>

                                <td class="px-5 py-4 text-center">
                                    {{ $carga->materias->sum('horas_oficiales') }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    {{ $carga->materias->sum(fn($materia) => $materia->distribuciones->sum('horas_semanales')) }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>
        </div>

        {{-- DISTRIBUCIÓN POR GRUPO --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 7h18M3 12h18M3 17h18M7 3v18m10-18v18"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Distribución de horas por grupo
                    </h2>
                    <p class="text-sm text-gray-500">
                        Consulta las horas distribuidas en las asignaciones existentes.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">

                    <thead class="bg-[#7B1E3A] text-white">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Materia</th>
                            <th class="px-6 py-4 font-semibold">Grupo</th>
                            <th class="px-6 py-4 text-center font-semibold">Horas semanales</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @php
                            $hayDistribuciones = $carga->materias
                                ->contains(fn($materia) => $materia->distribuciones->isNotEmpty());
                        @endphp

                        @if($hayDistribuciones)

                            @foreach($carga->materias as $detalle)

                                @foreach($detalle->distribuciones as $distribucion)
                                    <tr class="hover:bg-[#FCF7F8] transition">

                                        <td class="px-6 py-4 font-semibold text-gray-800">
                                            {{ $detalle->materia->nombre ?? 'Materia no disponible' }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-700">
                                            {{ $distribucion->asignacionMateria->grupo->nombre ?? 'Grupo no disponible' }}
                                        </td>

                                        <td class="px-6 py-4 text-center font-bold text-[#64162E]">
                                            {{ $distribucion->horas_semanales }}
                                        </td>

                                    </tr>
                                @endforeach

                            @endforeach

                        @else

                            <tr>
                                <td colspan="3" class="px-6 py-14 text-center">
                                    <div class="mx-auto w-14 h-14 rounded-2xl bg-[#F8EDEF] flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                                        </svg>
                                    </div>

                                    <p class="font-bold text-gray-800">
                                        Todavía no hay horas distribuidas.
                                    </p>

                                    <p class="text-sm text-gray-500 mt-2">
                                        La distribución por grupo se habilitará en la siguiente etapa.
                                    </p>
                                </td>
                            </tr>

                        @endif

                    </tbody>
                </table>
            </div>
        </div>

        {{-- REGRESAR --}}
        <div class="flex justify-end mt-7">
            <a href="{{ route('cargas-academicas.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-[#7B1E3A]/20 text-[#7B1E3A] hover:bg-[#F8EDEF] font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Volver a cargas académicas
            </a>
        </div>

    </div>
</div>
@endsection
