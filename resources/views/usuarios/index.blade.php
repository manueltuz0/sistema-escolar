
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Control de Usuarios por Roles
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl p-6">

                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Usuarios registrados
                        </h3>
                        <p class="text-sm text-gray-500">
                            Administra las cuentas y sus roles.
                        </p>
                    </div>

                    <a href="{{ route('usuarios.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-center">
                        + Nuevo usuario
                    </a>
                </div>

                <form method="GET" action="{{ route('usuarios.index') }}"
                      class="flex flex-col sm:flex-row gap-3 mb-6">

                    <input type="text"
                           name="buscar"
                           value="{{ $busqueda }}"
                           placeholder="Buscar por nombre o correo..."
                           class="w-full rounded-lg border-gray-300">

                    <button type="submit"
                            class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2 rounded-lg">
                        Buscar
                    </button>

                    <a href="{{ route('usuarios.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg text-center">
                        Limpiar
                    </a>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="p-3">Nombre</th>
                                <th class="p-3">Correo</th>
                                <th class="p-3">Rol</th>
                                <th class="p-3">Estado</th>
                                <th class="p-3 text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse($usuarios as $usuario)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 font-medium">
                                        {{ $usuario->name }}
                                    </td>

                                    <td class="p-3">
                                        {{ $usuario->email }}
                                    </td>

                                    <td class="p-3">
                                        {{ $usuario->rol->nombre ?? 'Sin rol' }}
                                    </td>

                                    <td class="p-3">
                                        @if($usuario->activo)
                                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-3">
                                        <div class="flex flex-wrap justify-center gap-2">

                                            <a href="{{ route('usuarios.show', $usuario->id) }}"
                                               class="text-blue-600 hover:underline">
                                                Ver
                                            </a>

                                            <a href="{{ route('usuarios.edit', $usuario->id) }}"
                                               class="text-indigo-600 hover:underline">
                                                Editar
                                            </a>

                                            @if($usuario->activo)
    <form action="{{ route('usuarios.destroy', $usuario->id) }}"
          method="POST"
          onsubmit="return confirm('¿Deseas desactivar esta cuenta?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="text-red-600 hover:underline">
            Desactivar
        </button>
    </form>
@else
    <form action="{{ route('usuarios.activar', $usuario->id) }}"
          method="POST"
          onsubmit="return confirm('¿Deseas reactivar esta cuenta?')">
        @csrf
        @method('PATCH')

        <button type="submit"
                class="text-green-600 hover:underline">
            Reactivar
        </button>
    </form>
@endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-gray-500">
                                        No se encontraron usuarios.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $usuarios->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
