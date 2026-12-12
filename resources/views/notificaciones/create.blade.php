
<x-app-layout>
    <style>
        .notificaciones-page {
            max-width: 1050px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .notificaciones-titulo {
            margin: 0;
            color: #711b32;
            font-size: 27px;
            font-weight: 800;
        }

        .notificaciones-subtitulo {
            margin-top: 5px;
            margin-bottom: 22px;
            color: #75666c;
            font-size: 13px;
        }

        .notificacion-panel {
            padding: 22px;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .06);
        }

        .seccion-titulo {
            margin: 0 0 15px;
            color: #711b32;
            font-size: 16px;
            font-weight: 800;
        }

        .campo {
            margin-bottom: 19px;
        }

        .campo label,
        .campo-label {
            display: block;
            margin-bottom: 7px;
            color: #49202e;
            font-size: 13px;
            font-weight: 700;
        }

        .campo input[type="text"],
        .campo select,
        .campo textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d8c4ca;
            border-radius: 8px;
            background: #fff;
            color: #292329;
            font-size: 13px;
        }

        .campo textarea {
            min-height: 160px;
            resize: vertical;
        }

        .campo input:focus,
        .campo select:focus,
        .campo textarea:focus {
            outline: none;
            border-color: #711b32;
            box-shadow: 0 0 0 2px rgba(113, 27, 50, .10);
        }

        .opciones {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .opcion-card {
            flex: 1;
            min-width: 210px;
            padding: 13px;
            border: 1px solid #eadde1;
            border-radius: 9px;
            background: #fffafb;
        }

        .opcion-card label {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: #49202e;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .opcion-card input {
            accent-color: #711b32;
        }

        .ayuda {
            margin-top: 6px;
            color: #75666c;
            font-size: 11px;
        }

        .docentes-panel {
            margin-top: 10px;
            padding: 15px;
            border: 1px solid #eadde1;
            border-radius: 9px;
            background: #fffafb;
        }

        .docentes-acciones {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .docentes-lista {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 8px;
            max-height: 300px;
            overflow-y: auto;
        }

        .docente-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 10px;
            border: 1px solid #eadde1;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
        }

        .docente-item input {
            margin-top: 3px;
            accent-color: #711b32;
        }

        .docente-item strong {
            display: block;
            color: #49202e;
            font-size: 12px;
        }

        .docente-item small {
            display: block;
            margin-top: 3px;
            color: #75666c;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .btn-vino,
        .btn-blanco {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid #711b32;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-vino {
            background: #711b32;
            color: #fff;
        }

        .btn-vino:hover {
            background: #531326;
        }

        .btn-blanco {
            background: #fff;
            color: #711b32;
        }

        .btn-blanco:hover {
            background: #f8eef1;
        }

        .form-acciones {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .error-texto {
            margin-top: 5px;
            color: #b42335;
            font-size: 11px;
        }

        .error-general {
            margin-bottom: 17px;
            padding: 12px;
            border: 1px solid #f0c2c6;
            border-radius: 8px;
            background: #fff1f2;
            color: #a11d2c;
            font-size: 12px;
        }

        .separador {
            margin: 22px 0;
            border: 0;
            border-top: 1px solid #f0e4e8;
        }

        .oculto {
            display: none;
        }

        @media (max-width: 600px) {
            .notificaciones-page {
                padding: 20px 12px;
            }

            .notificaciones-titulo {
                font-size: 23px;
            }

            .notificacion-panel {
                padding: 15px;
            }
        }
    </style>
    @include('eventos.partials.navegacion', ['seccion' => 'notificaciones'])

    <div class="notificaciones-page">

        <h1 class="notificaciones-titulo">
            Nueva notificación
        </h1>

        <p class="notificaciones-subtitulo">
            Redacta un aviso y selecciona los docentes que lo recibirán.
        </p>

        <div class="notificacion-panel">

            @if ($errors->any())
                <div class="error-general">
                    <strong>Revisa los siguientes datos:</strong>

                    <ul style="margin-top: 7px; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('notificaciones.store') }}"
                  method="POST"
                  id="formNotificacion">

                @csrf

                {{-- TIPO DE NOTIFICACIÓN --}}
                <h2 class="seccion-titulo">
                    1. Tipo de notificación
                </h2>

                <div class="campo">
                    <div class="opciones">

                        <div class="opcion-card">
                            <label>
                                <input type="radio"
                                       name="tipo"
                                       value="general"
                                       {{ old('tipo', 'general') === 'general' ? 'checked' : '' }}>
                                Aviso general
                            </label>
                            <p class="ayuda">
                                Comunicado independiente de un evento.
                            </p>
                        </div>

                        <div class="opcion-card">
                            <label>
                                <input type="radio"
                                       name="tipo"
                                       value="evento"
                                       {{ old('tipo') === 'evento' ? 'checked' : '' }}>
                                Notificación de evento
                            </label>
                            <p class="ayuda">
                                Comunicado relacionado con un evento registrado.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- EVENTO RELACIONADO --}}
                <div class="campo {{ old('tipo', 'general') === 'evento' ? '' : 'oculto' }}"
                     id="campoEvento">

                    <label for="evento_id">
                        Seleccionar evento
                    </label>

                    <select name="evento_id" id="evento_id">
                        <option value="">Selecciona un evento</option>

                        @foreach ($eventos as $evento)
                            <option value="{{ $evento->id }}"
                                {{ old('evento_id') == $evento->id ? 'selected' : '' }}>
                                {{ $evento->nombre }}
                                ({{ $evento->fecha_inicio->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>

                    @error('evento_id')
                        <p class="error-texto">{{ $message }}</p>
                    @enderror

                    @if ($eventos->isEmpty())
                        <p class="ayuda">
                            No hay eventos registrados. Puedes enviar un aviso general.
                        </p>
                    @endif
                </div>

                <hr class="separador">

                {{-- CONTENIDO --}}
                <h2 class="seccion-titulo">
                    2. Contenido del correo
                </h2>

                <div class="campo">
                    <label for="asunto">Asunto del correo</label>

                    <input type="text"
                           id="asunto"
                           name="asunto"
                           maxlength="255"
                           value="{{ old('asunto') }}"
                           placeholder="Ej. Aviso importante para docentes"
                           required>

                    @error('asunto')
                        <p class="error-texto">{{ $message }}</p>
                    @enderror
                </div>

                <div class="campo">
                    <label for="mensaje">Mensaje</label>

                    <textarea id="mensaje"
                              name="mensaje"
                              placeholder="Escribe aquí el contenido de la notificación..."
                              required>{{ old('mensaje') }}</textarea>

                    @error('mensaje')
                        <p class="error-texto">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="separador">

                {{-- DESTINATARIOS --}}
                <h2 class="seccion-titulo">
                    3. Destinatarios
                </h2>

                <div class="campo">
                    <div class="opciones">

                        <div class="opcion-card">
                            <label>
                                <input type="radio"
                                       name="alcance"
                                       value="todos"
                                       {{ old('alcance', 'todos') === 'todos' ? 'checked' : '' }}>
                                Todos los docentes activos
                            </label>
                            <p class="ayuda">
                                Enviar a todos los docentes que tengan correo registrado.
                            </p>
                        </div>

                        <div class="opcion-card">
                            <label>
                                <input type="radio"
                                       name="alcance"
                                       value="seleccionados"
                                       {{ old('alcance') === 'seleccionados' ? 'checked' : '' }}>
                                Seleccionar docentes
                            </label>
                            <p class="ayuda">
                                Elegir individualmente quién recibirá el correo.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- LISTA DE DOCENTES --}}
                <div id="panelDocentes"
                     class="docentes-panel {{ old('alcance') === 'seleccionados' ? '' : 'oculto' }}">

                    <div class="docentes-acciones">
                        <strong style="color:#711b32; font-size:13px;">
                            Seleccionar destinatarios
                        </strong>

                        <div style="display:flex; gap:7px; flex-wrap:wrap;">
                            <button type="button"
                                    class="btn-blanco"
                                    id="seleccionarTodos">
                                Seleccionar todos
                            </button>

                            <button type="button"
                                    class="btn-blanco"
                                    id="quitarSeleccion">
                                Quitar selección
                            </button>
                        </div>
                    </div>

                    @if ($docentes->isNotEmpty())

                        <div class="docentes-lista">

                            @foreach ($docentes as $docente)
                                <label class="docente-item">

                                    <input type="checkbox"
                                           name="docentes[]"
                                           value="{{ $docente->id }}"
                                           {{ in_array($docente->id, old('docentes', [])) ? 'checked' : '' }}>

                                    <span>
                                        <strong>
                                            {{ $docente->nombres }} {{ $docente->apellidos }}
                                        </strong>

                                        <small>
                                            {{ $docente->email }}
                                        </small>
                                    </span>

                                </label>
                            @endforeach

                        </div>

                    @else

                        <p class="ayuda">
                            No hay docentes activos con correo electrónico registrado.
                        </p>

                    @endif

                    @error('docentes')
                        <p class="error-texto">{{ $message }}</p>
                    @enderror

                </div>

                {{-- ACCIONES --}}
                <div class="form-acciones">

                    <a href="{{ route('notificaciones.index') }}"
                       class="btn-blanco">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="btn-vino"
                            onclick="return confirm('¿Deseas enviar esta notificación por correo electrónico?');">
                        Enviar notificación
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tipoRadios = document.querySelectorAll('input[name="tipo"]');
            const campoEvento = document.getElementById('campoEvento');
            const eventoSelect = document.getElementById('evento_id');

            const alcanceRadios = document.querySelectorAll('input[name="alcance"]');
            const panelDocentes = document.getElementById('panelDocentes');

            function actualizarTipo() {
                const tipo = document.querySelector('input[name="tipo"]:checked')?.value;

                campoEvento.classList.toggle('oculto', tipo !== 'evento');

                eventoSelect.required = tipo === 'evento';

                if (tipo !== 'evento') {
                    eventoSelect.value = '';
                }
            }

            function actualizarAlcance() {
                const alcance = document.querySelector('input[name="alcance"]:checked')?.value;

                panelDocentes.classList.toggle('oculto', alcance !== 'seleccionados');
            }

            tipoRadios.forEach(radio => {
                radio.addEventListener('change', actualizarTipo);
            });

            alcanceRadios.forEach(radio => {
                radio.addEventListener('change', actualizarAlcance);
            });

            document.getElementById('seleccionarTodos')?.addEventListener('click', function () {
                panelDocentes.querySelectorAll('input[name="docentes[]"]')
                    .forEach(checkbox => checkbox.checked = true);
            });

            document.getElementById('quitarSeleccion')?.addEventListener('click', function () {
                panelDocentes.querySelectorAll('input[name="docentes[]"]')
                    .forEach(checkbox => checkbox.checked = false);
            });

            actualizarTipo();
            actualizarAlcance();
        });
    </script>
</x-app-layout>
