
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8F5F6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- ENCABEZADO --}}
        <div class="relative overflow-hidden bg-gradient-to-r from-[#64162E] to-[#7B1E3A] rounded-2xl shadow-lg mb-8">
            <div class="absolute right-0 top-0 opacity-10">
                <svg class="w-64 h-64 -mr-10 -mt-16" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-width="1" d="M12 3v18m9-9H3M5 5l14 14M19 5L5 19"/>
                </svg>
            </div>

            <div class="relative z-10 p-7 md:p-9 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <div class="flex items-center gap-2 text-white/70 text-sm mb-2">
                        <span>Gestión de horarios</span>
                        <span>/</span>
                        <span>Carga académica</span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-white">
                        Cargas Académicas Oficiales
                    </h1>

                    <p class="text-white/80 mt-2 text-sm md:text-base">
                        Administración de materias y horas oficiales asignadas a los docentes.
                    </p>
                </div>

                <a href="{{ route('cargas-academicas.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-[#7B1E3A] hover:bg-[#F8EDEF] rounded-xl font-bold shadow-md transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Registrar carga académica
                </a>
            </div>
        </div>

        {{-- MENSAJES --}}
        @if(session('success'))
            <div class="mb-6 flex items-start gap-3 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif

        {{-- TARJETAS INFORMATIVAS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

            {{-- CARGAS REGISTRADAS --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Cargas registradas</p>
                        <h3 class="text-3xl font-bold text-[#64162E] mt-2">
                            {{ $cargas->count() }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">Registros encontrados</p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.196-2.045M17 20H7m10 0v-2c0-.653-.125-1.277-.351-1.845M7 20H2v-2a3 3 0 015.196-2.045M7 20v-2c0-.653.125-1.277.351-1.845m0 0a5.002 5.002 0 019.298 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- MATERIAS ASIGNADAS --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Materias asignadas</p>
                        <h3 class="text-3xl font-bold text-[#64162E] mt-2">
                            {{ $cargas->sum(fn($carga) => $carga->materias->count()) }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">En las cargas encontradas</p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- HORAS OFICIALES --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Horas oficiales</p>
                        <h3 class="text-3xl font-bold text-[#64162E] mt-2">
                            {{ $cargas->sum('total_horas_oficiales') }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">Total de horas registradas</p>
                    </div>

                    <div class="w-12 h-12 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTROS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-7 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#F8EDEF] flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19l-6 3v-9.586L3.293 6.707A1 1 0 013 6V4z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-gray-800">Filtros de búsqueda</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Encuentra las cargas por periodo o docente.
                    </p>
                </div>
            </div>

            <form action="{{ route('cargas-academicas.index') }}" method="GET"
                  class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- FILTRO POR PERIODO --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Periodo escolar
                    </label>

                    <select name="ciclo_escolar_id"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none transition">
                        <option value="">Todos los periodos</option>

                        @foreach($ciclosEscolares as $ciclo)
                            <option value="{{ $ciclo->id }}"
                                {{ request('ciclo_escolar_id') == $ciclo->id ? 'selected' : '' }}>
                                {{ $ciclo->nombre }}{{ $ciclo->activo ? ' (Activo)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- FILTRO POR DOCENTE --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Docente
                    </label>

                    <select name="docente_id"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-[#7B1E3A] focus:ring-2 focus:ring-[#7B1E3A]/20 outline-none transition">
                        <option value="">Todos los docentes</option>

                        @foreach($docentes as $docente)
                            <option value="{{ $docente->id }}"
                                {{ request('docente_id') == $docente->id ? 'selected' : '' }}>
                                {{ $docente->apellidos }}, {{ $docente->nombres }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BOTONES --}}
                <div class="flex items-end gap-3">
                    <button type="submit"
                            class="flex-1 inline-flex justify-center items-center gap-2 px-5 py-3 bg-[#7B1E3A] hover:bg-[#64162E] text-white rounded-xl text-sm font-bold shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                        </svg>
                        Buscar
                    </button>

                    <a href="{{ route('cargas-academicas.index') }}"
                       class="inline-flex justify-center items-center px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-semibold transition">
                        Limpiar
                    </a>
                </div>

            </form>
        </div>

        {{-- TABLA DE CARGAS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Cargas académicas registradas
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Consulta el detalle de materias y horas oficiales por docente.
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] text-sm font-bold">
                    {{ $cargas->count() }} registros
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">

                    {{-- ENCABEZADOS: OCHO COLUMNAS --}}
                    <thead class="bg-[#7B1E3A] text-white">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Docente</th>
                            <th class="px-6 py-4 font-semibold">Periodo escolar</th>
                            <th class="px-6 py-4 text-center font-semibold">Materias</th>
                            <th class="px-6 py-4 text-center font-semibold">Horas oficiales</th>
                            <th class="px-6 py-4 text-center font-semibold">Distribuidas</th>
                            <th class="px-6 py-4 text-center font-semibold">Pendientes</th>
                            <th class="px-6 py-4 text-center font-semibold">Estado</th>
                            <th class="px-6 py-4 text-center font-semibold">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($cargas as $carga)
                            <tr class="hover:bg-[#FCF7F8] transition duration-150">

                                {{-- DOCENTE --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 flex-shrink-0 rounded-full bg-[#F8EDEF] text-[#7B1E3A] flex items-center justify-center font-bold uppercase">
                                            {{ substr($carga->docente->nombres ?? 'D', 0, 1) }}{{ substr($carga->docente->apellidos ?? '', 0, 1) }}
                                        </div>

                                        <div>
                                            <p class="font-bold text-gray-800">
                                                {{ $carga->docente->apellidos ?? '' }},
                                                {{ $carga->docente->nombres ?? '' }}
                                            </p>

                                            <p class="text-xs text-gray-400 mt-1">
                                                Empleado: {{ $carga->docente->numero_empleado ?? 'No disponible' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- PERIODO ESCOLAR --}}
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-gray-700">
                                        {{ $carga->cicloEscolar->nombre ?? 'Sin periodo' }}
                                    </span>

                                    @if($carga->cicloEscolar && $carga->cicloEscolar->activo)
                                        <div class="mt-1">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                Periodo activo
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                {{-- CANTIDAD DE MATERIAS --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-9 px-3 py-1.5 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] font-bold">
                                        {{ $carga->materias->count() }}
                                    </span>
                                </td>

                                {{-- HORAS OFICIALES --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-gray-800 text-base">
                                        {{ $carga->total_horas_oficiales }}
                                    </span>
                                    <span class="text-xs text-gray-500 ml-1">horas</span>
                                </td>

                                {{-- HORAS DISTRIBUIDAS --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-green-700">
                                        {{ $carga->horas_distribuidas }}
                                    </span>
                                    <span class="text-xs text-gray-500">horas</span>
                                </td>

                                {{-- HORAS PENDIENTES --}}
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold {{ $carga->horas_pendientes > 0 ? 'text-orange-600' : 'text-green-700' }}">
                                        {{ $carga->horas_pendientes }}
                                    </span>
                                    <span class="text-xs text-gray-500">horas</span>
                                </td>

                                {{-- ESTADO DE DISTRIBUCIÓN --}}
                                <td class="px-6 py-4 text-center">
                                    @if($carga->estado_distribucion === 'Completa')
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            Completa
                                        </span>
                                    @elseif($carga->estado_distribucion === 'En proceso')
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-orange-100 text-orange-700 text-xs font-bold">
                                            En proceso
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">
                                            Pendiente
                                        </span>
                                    @endif

                                    {{-- BARRA DE PROGRESO --}}
                                    <div class="mt-2 w-28 mx-auto">
                                        <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-2 bg-green-600 rounded-full"
                                                 style="width: {{ $carga->porcentaje_distribucion }}%">
                                            </div>
                                        </div>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $carga->porcentaje_distribucion }}%
                                        </p>
                                    </div>
                                </td>

                                {{-- ACCIONES --}}
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('cargas-academicas.show', $carga->id) }}"
                                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#7B1E3A]/20 text-[#7B1E3A] hover:bg-[#7B1E3A] hover:text-white text-sm font-semibold transition duration-200">

                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>

                                        Ver detalle
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-16 text-center">
                                    <div class="mx-auto w-16 h-16 rounded-2xl bg-[#F8EDEF] flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-[#7B1E3A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                  d="M8 7h8m-8 4h8m-8 4h4M5 3h10l4 4v14H5V3z"/>
                                        </svg>
                                    </div>

                                    <h3 class="text-base font-bold text-gray-800">
                                        No hay cargas académicas registradas
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                                        No se encontraron registros con los filtros seleccionados. Puedes registrar una nueva carga académica.
                                    </p>

                                    <a href="{{ route('cargas-academicas.create') }}"
                                       class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-[#7B1E3A] hover:bg-[#64162E] text-white rounded-xl text-sm font-semibold transition">
                                        <span>+</span>
                                        Registrar carga académica
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PIE DE TABLA --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <p class="text-xs text-gray-500">
                    Información correspondiente a las cargas académicas registradas.
                </p>

                <p class="text-sm font-semibold text-[#64162E]">
                    Total de registros: {{ $cargas->count() }}
                </p>
            </div>

        </div>

    </div>
</div>
@endsection
