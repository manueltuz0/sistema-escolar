
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Editar usuario
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <form action="{{ route('usuarios.update', $usuario->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Nombre completo</label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $usuario->name) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Correo electrónico</label>

                        <input type="email"
                               name="email"
                               value="{{ old('email', $usuario->email) }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Rol</label>

                        @if(in_array($usuario->email, [
                            'miguel.aguilar.director@pruebas.com',
                            'irkcoordinacion@gmail.com',
                            'rudy.fernando.docente@pruebas.com'
                        ]))
                            <input type="hidden" name="role_id" value="{{ $usuario->role_id }}">

                            <div class="w-full rounded-lg border border-gray-200 bg-gray-100 p-3">
                                {{ $usuario->rol->nombre ?? 'Sin rol' }}
                                <p class="text-xs text-gray-500 mt-1">
                                    El rol de esta cuenta principal está protegido.
                                </p>
                            </div>
                        @else
                            <select name="role_id" required
                                    class="w-full rounded-lg border-gray-300">

                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id }}"
                                        {{ old('role_id', $usuario->role_id) == $rol->id ? 'selected' : '' }}>
                                        {{ $rol->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        @endif

                        @error('role_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">
                            Nueva contraseña
                        </label>

                        <input type="password"
                               name="password"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="Dejar vacío para conservar la actual">

                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Confirmar nueva contraseña
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('usuarios.index') }}"
                           class="px-5 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Guardar cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
