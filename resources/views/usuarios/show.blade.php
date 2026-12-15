
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Información del usuario
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-6">
                    Datos de la cuenta
                </h3>

                <div class="space-y-5">

                    <div>
                        <p class="text-sm text-gray-500">Nombre completo</p>
                        <p class="font-semibold text-gray-800">
                            {{ $usuario->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Correo electrónico</p>
                        <p class="font-semibold text-gray-800">
                            {{ $usuario->email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Rol asignado</p>
                        <p class="font-semibold text-gray-800">
                            {{ $usuario->rol->nombre ?? 'Sin rol' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Descripción del rol</p>
                        <p class="text-gray-700">
                            {{ $usuario->rol->descripcion ?? 'Sin descripción' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Estado de la cuenta</p>

                        @if($usuario->activo)
                            <span class="inline-block px-3 py-1 rounded-full bg-green-100 text-green-700">
                                Activo
                            </span>
                        @else
                            <span class="inline-block px-3 py-1 rounded-full bg-red-100 text-red-700">
                                Inactivo
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Fecha de registro</p>
                        <p class="text-gray-800">
                            {{ $usuario->created_at?->format('d/m/Y H:i') }}
                        </p>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8">

                    <a href="{{ route('usuarios.index') }}"
                       class="px-5 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Volver
                    </a>

                    <a href="{{ route('usuarios.edit', $usuario->id) }}"
                       class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Editar usuario
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
