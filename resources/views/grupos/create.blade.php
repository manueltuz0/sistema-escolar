
<x-app-layout>

    @php
        $cicloActivo = $ciclosEscolares->firstWhere('activo', true);
        $semestresDisponibles = $cicloActivo->semestres ?? [];
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-6">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Registrar grupo
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Registra un nuevo grupo escolar.
                    </p>
                </div>

                <a href="{{ route('grupos.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm">
                    ← Regresar
                </a>
            </div>

            @if($errors->any())
                <div class="mb-5 p-4 rounded-lg bg-red-100 text-red-800 border border-red-200">
                    <p class="font-semibold mb-2">Revisa los siguientes campos:</p>
                    <ul class="list-disc ml-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$cicloActivo)

                <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 p-4 rounded-lg">
                    No existe un periodo escolar activo. Activa un periodo antes de registrar grupos.
                </div>

            @elseif(empty($semestresDisponibles))

                <div class="bg-yellow-100 border border-yellow-300 text-yellow-800 p-4 rounded-lg">
                    El periodo {{ $cicloActivo->nombre }} no tiene semestres configurados.
                    Edita el periodo antes de registrar grupos.
                </div>

            @else

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

                    <form action="{{ route('grupos.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- SEMESTRE --}}
                            <div>
                                <label for="grado" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Semestre
                                </label>

                                <select id="grado" name="grado" required
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                    <option value="">Seleccionar semestre</option>

                                    @foreach($semestresDisponibles as $semestre)
                                        <option value="{{ $semestre }}"
                                            {{ old('grado') == $semestre ? 'selected' : '' }}>
                                            {{ $semestre }}.º semestre
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- LETRA --}}
                            <div>
                                <label for="letra_grupo" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Letra del grupo
                                </label>

                                <select id="letra_grupo" required
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                    <option value="">Seleccionar letra</option>

                                    @foreach(['A', 'B', 'C'] as $letra)
                                        <option value="{{ $letra }}"
                                            {{ old('letra_grupo') == $letra ? 'selected' : '' }}>
                                            {{ $letra }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- NOMBRE GENERADO --}}
                            <div class="md:col-span-2">
                                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nombre del grupo
                                </label>

                                <input type="text" id="nombre" name="nombre"
                                    value="{{ old('nombre') }}"
                                    placeholder="Se generará automáticamente"
                                    readonly required maxlength="20"
                                    class="w-full rounded-lg border-gray-300 bg-gray-100 font-bold text-gray-700">

                                <p class="text-xs text-gray-500 mt-1">
                                    El nombre se genera automáticamente según el semestre y la letra seleccionados.
                                </p>
                            </div>

                            {{-- ESPECIALIDAD --}}
                            <div class="md:col-span-2">
                                <label for="especialidad" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Especialidad
                                </label>

                                <input type="text" id="especialidad" name="especialidad"
                                    value="{{ old('especialidad') }}"
                                    placeholder="Ejemplo: Informática"
                                    maxlength="100"
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <p class="text-xs text-gray-500 mt-1">
                                    Campo opcional.
                                </p>
                            </div>

                            {{-- PERIODO ACTIVO --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Periodo escolar
                                </label>

                                <input type="text"
                                    value="{{ $cicloActivo->nombre }} (Activo)"
                                    disabled
                                    class="w-full rounded-lg border-gray-300 bg-gray-100 text-gray-700">

                                <input type="hidden" name="ciclo_escolar_id"
                                    value="{{ $cicloActivo->id }}">
                            </div>

                        </div>

                        <div class="border-t border-gray-200 mt-6 pt-5 flex justify-end gap-3">

                            <a href="{{ route('grupos.index') }}"
                               class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                Cancelar
                            </a>

                            <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                                ✓ Guardar grupo
                            </button>

                        </div>

                    </form>
                </div>

            @endif

        </div>
    </div>

    {{-- GENERAR NOMBRE DEL GRUPO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const semestre = document.getElementById('grado');
            const letra = document.getElementById('letra_grupo');
            const nombre = document.getElementById('nombre');

            if (!semestre || !letra || !nombre) {
                return;
            }

            function generarNombre() {
                const numero = semestre.value;
                const letraGrupo = letra.value;

                nombre.value = numero && letraGrupo
                    ? numero + letraGrupo
                    : '';
            }

            semestre.addEventListener('change', generarNombre);
            letra.addEventListener('change', generarNombre);

            generarNombre();

        });
    </script>

</x-app-layout>
