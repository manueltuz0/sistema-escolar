
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Registrar nuevo usuario
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <form action="{{ route('usuarios.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Nombre completo</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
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
                               value="{{ old('email') }}"
                               required
                               class="w-full rounded-lg border-gray-300">

                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Rol</label>

                        <select name="role_id" required
                                class="w-full rounded-lg border-gray-300">
                            <option value="">Selecciona un rol</option>

                            @foreach($roles as $rol)
                                <option value="{{ $rol->id }}"
                                    {{ old('role_id') == $rol->id ? 'selected' : '' }}>
                                    {{ $rol->nombre }}
                                </option>
                            @endforeach
                        </select>

                        @error('role_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium mb-2">Contraseña</label>
                        <input type="password"
                               name="password"
                               required
                               class="w-full rounded-lg border-gray-300">

                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">Confirmar contraseña</label>
                        <input type="password"
                               name="password_confirmation"
                               required
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('usuarios.index') }}"
                           class="px-5 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Registrar usuario
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
