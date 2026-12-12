
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8F5F6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- ENCABEZADO --}}
        <div class="bg-gradient-to-r from-[#64162E] to-[#7B1E3A] rounded-2xl shadow-lg mb-7 overflow-hidden">
            <div class="p-7 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-white/70 text-sm mb-2">
                        Carga académica / Distribución
                    </p>

                    <h1 class="text-2xl md:text-3xl font-bold text-white">
                        Distribución de carga académica
                    </h1>

                    <p class="text-white/80 text-sm mt-2">
                        Distribuye las horas oficiales de la materia entre los grupos asignados.
                    </p>
                </div>

                <a href="{{ route('cargas-academicas.show', $carga_academica->id) }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white text-[#7B1E3A] font-bold hover:bg-[#F8EDEF] transition">
                    ← Volver al detalle
                </a>
            </div>
        </div>

        {{-- MENSAJES --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                <p class="font-bold mb-2">No se pudo completar la operación:</p>
                <ul class="list-disc pl-5 space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMACIÓN GENERAL --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-7 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Información de la asignación
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                <div>
                    <p class="text-xs text-gray-500 mb-1">Docente</p>
                    <p class="font-bold text-gray-800">
                        {{ $carga_academica->docente->apellidos ?? '' }},
                        {{ $carga_academica->docente->nombres ?? '' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Periodo escolar</p>
                    <p class="font-bold text-gray-800">
                        {{ $carga_academica->cicloEscolar->nombre ?? 'No disponible' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Materia</p>
                    <p class="font-bold text-[#7B1E3A]">
                        {{ $carga_academica_materia->materia->nombre ?? 'No disponible' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Clave de materia</p>
                    <p class="font-bold text-gray-800">
                        {{ $carga_academica_materia->materia->clave ?? '—' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- RESUMEN DE HORAS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-7 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Resumen de distribución
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div class="rounded-xl bg-[#F8F5F6] border border-[#EAD8DF] p-5">
                    <p class="text-sm text-gray-500">Horas oficiales</p>
                    <p class="text-3xl font-bold text-[#64162E] mt-2">
                        {{ $horasOficiales }}
                        <span class="text-sm text-gray-400">hrs.</span>
                    </p>
                </div>

                <div class="rounded-xl bg-green-50 border border-green-200 p-5">
                    <p class="text-sm text-gray-500">Horas distribuidas</p>
                    <p class="text-3xl font-bold text-green-700 mt-2">
                        {{ $horasDistribuidas }}
                        <span class="text-sm text-gray-400">hrs.</span>
                    </p>
                </div>

                <div class="rounded-xl bg-amber-50 border border-amber-200 p-5">
                    <p class="text-sm text-gray-500">Horas pendientes</p>
                    <p class="text-3xl font-bold text-amber-700 mt-2">
                        {{ $horasPendientes }}
                        <span class="text-sm text-gray-400">hrs.</span>
                    </p>
                </div>

            </div>

            {{-- BARRA DE PROGRESO --}}
            @php
                $porcentaje = $horasOficiales > 0
                    ? min(100, ($horasDistribuidas / $horasOficiales) * 100)
                    : 0;
            @endphp

            <div class="mt-6">
                <div class="flex justify-between text-sm mb-2">
                    <span class="font-semibold text-gray-600">
                        Avance de distribución
                    </span>
                    <span class="font-bold text-[#7B1E3A]">
                        {{ number_format($porcentaje, 0) }}%
                    </span>
                </div>

                <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-[#7B1E3A] rounded-full transition-all"
                         style="width: {{ $porcentaje }}%">
                    </div>
                </div>
            </div>

            @if($horasPendientes === 0)
                <div class="mt-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm font-semibold">
                    ✓ Todas las horas oficiales de esta materia están distribuidas.
                </div>
            @else
                <div class="mt-5 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                    Todavía tienes {{ $horasPendientes }} horas pendientes por distribuir.
                </div>
            @endif
        </div>

        {{-- REGISTRAR DISTRIBUCIÓN --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-7 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800">
                    Registrar distribución
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Selecciona un grupo y establece las horas semanales que le corresponden.
                </p>
            </div>

            <div class="p-6">

                @if($horasPendientes > 0 && $asignacionesDisponibles->isNotEmpty())

                    @php
                        $asignacionesRegistradas = $distribuciones
                            ->pluck('asignacion_materia_id')
                            ->toArray();

                        $asignacionesPendientes = $asignacionesDisponibles
                            ->whereNotIn('id', $asignacionesRegistradas);
                    @endphp

                    @if($asignacionesPendientes->isNotEmpty())

                        <form action="{{ route('distribucion-carga.store', [
                                'carga_academica' => $carga_academica->id,
                                'carga_academica_materia' => $carga_academica_materia->id
                            ]) }}"
                              method="POST"
                              class="grid grid-cols-1 md:grid-cols-3 gap-5 items-end">

                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Grupo
                                </label>

                                <select name="asignacion_materia_id"
                                        required
                                        class="w-full rounded-xl border-gray-300 focus:border-[#7B1E3A] focus:ring-[#7B1E3A]">

                                    <option value="">Seleccionar grupo</option>

                                    @foreach($asignacionesPendientes as $asignacion)
                                        <option value="{{ $asignacion->id }}"
                                            {{ old('asignacion_materia_id') == $asignacion->id ? 'selected' : '' }}>
                                            {{ $asignacion->grupo->nombre ?? 'Grupo sin nombre' }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <<div>
    <label for="horas_semanales" class="block text-sm font-semibold text-gray-700 mb-2">
        Horas semanales
    </label>

    <input
        type="number"
        id="horas_semanales"
        name="horas_semanales"
        value="{{ old('horas_semanales') }}"
        min="1"
        max="{{ $horasPendientes }}"
        step="1"
        required
        class="w-full rounded-xl border-gray-300 focus:border-[#7B1E3A] focus:ring-[#7B1E3A]"
    >
</div>
                                <button type="submit"
                                        class="w-full px-5 py-3 rounded-xl bg-[#7B1E3A] text-white font-bold hover:bg-[#64162E] transition">
                                    + Agregar distribución
                                </button>
                            </div>

                        </form>

                    @else
                        <div class="p-5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                            Todos los grupos disponibles ya tienen una distribución registrada.
                        </div>
                    @endif

                @elseif($horasPendientes === 0)

                    <div class="p-5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm">
                        La distribución está completa. No quedan horas pendientes.
                    </div>

                @else

                    <div class="p-5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                        No hay grupos asignados a este docente para esta materia en el periodo escolar seleccionado.
                        Primero debes registrar la asignación correspondiente.
                    </div>

                @endif

            </div>
        </div>

        {{-- DISTRIBUCIONES REGISTRADAS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800">
                    Distribuciones registradas
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Consulta y administra las horas asignadas a cada grupo.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">

                    <thead class="bg-[#7B1E3A] text-white">
                        <tr>
                            <th class="px-6 py-4">N.º</th>
                            <th class="px-6 py-4">Grupo</th>
                            <th class="px-6 py-4 text-center">Horas semanales</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($distribuciones as $indice => $distribucion)

                            <tr class="hover:bg-[#FCF7F8]">

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $indice + 1 }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $distribucion->asignacionMateria->grupo->nombre ?? 'Grupo no disponible' }}
                                </td>

                                <td class="px-6 py-4 text-center font-bold text-[#64162E]">
                                    {{ $distribucion->horas_semanales }} hrs.
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex flex-col sm:flex-row justify-center gap-2">

                                        {{-- EDITAR --}}
                                        <form action="{{ route('distribucion-carga.update', $distribucion->id) }}"
                                              method="POST"
                                              class="flex items-center gap-2">

                                            @csrf
                                            @method('PUT')

                                            <input type="number"
                                                   name="horas_semanales"
                                                   value="{{ $distribucion->horas_semanales }}"
                                                   min="1"
                                                   step="1"
                                                   required
                                                   class="w-20 rounded-lg border-gray-300 text-sm focus:border-[#7B1E3A] focus:ring-[#7B1E3A]">

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-[#F8EDEF] text-[#7B1E3A] font-semibold hover:bg-[#EEDCE2]">
                                                Actualizar
                                            </button>

                                        </form>

                                        {{-- ELIMINAR --}}
                                        <form action="{{ route('distribucion-carga.destroy', $distribucion->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de eliminar esta distribución?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-red-50 text-red-700 font-semibold hover:bg-red-100">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <div class="text-4xl mb-3">📚</div>
                                    <p class="font-bold text-gray-700">
                                        Todavía no hay distribuciones registradas.
                                    </p>
                                    <p class="text-sm text-gray-500 mt-2">
                                        Utiliza el formulario anterior para comenzar.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    @if($distribuciones->isNotEmpty())
                        <tfoot class="bg-[#F8F5F6] font-bold text-[#64162E]">
                            <tr>
                                <td colspan="2" class="px-6 py-4 text-right">
                                    Total distribuido
                                </td>
                                <td class="px-6 py-4 text-center">
                                    {{ $horasDistribuidas }} hrs.
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>
        </div>

        {{-- VOLVER --}}
        <div class="flex justify-end mt-7">
            <a href="{{ route('cargas-academicas.show', $carga_academica->id) }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-[#7B1E3A]/30 text-[#7B1E3A] font-semibold hover:bg-[#F8EDEF] transition">
                ← Volver al detalle de carga académica
            </a>
        </div>

    </div>
</div>
@endsection
