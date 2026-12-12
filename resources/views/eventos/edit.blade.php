
<x-app-layout>
    <style>
        .evento-form-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .evento-form-header {
            margin-bottom: 22px;
        }

        .evento-form-titulo {
            color: #711b32;
            font-size: 27px;
            font-weight: 800;
        }

        .evento-form-subtitulo {
            margin-top: 5px;
            color: #75666c;
            font-size: 13px;
        }

        .evento-form-card {
            padding: 24px;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .05);
        }

        .evento-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .evento-campo {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .evento-campo.completo,
        .evento-form-seccion {
            grid-column: 1 / -1;
        }

        .evento-campo label {
            color: #5c2738;
            font-size: 13px;
            font-weight: 700;
        }

        .evento-campo input,
        .evento-campo select,
        .evento-campo textarea {
            width: 100%;
            border: 1px solid #dfd1d6;
            border-radius: 7px;
            padding: 10px 12px;
            background: #fff;
            color: #292329;
            font-size: 13px;
        }

        .evento-campo input,
        .evento-campo select {
            min-height: 42px;
        }

        .evento-campo textarea {
            min-height: 100px;
            resize: vertical;
        }

        .evento-campo input:focus,
        .evento-campo select:focus,
        .evento-campo textarea:focus {
            outline: none;
            border-color: #711b32;
            box-shadow: 0 0 0 2px rgba(113, 27, 50, .10);
        }

        .evento-form-seccion {
            margin-top: 5px;
            padding-bottom: 9px;
            border-bottom: 1px solid #eadde1;
            color: #711b32;
            font-size: 15px;
            font-weight: 800;
        }

        .evento-error {
            color: #b42335;
            font-size: 12px;
        }

        .evento-ayuda {
            color: #88777e;
            font-size: 11px;
        }

        .evento-alerta {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid #f0c2c6;
            border-radius: 8px;
            background: #fff1f2;
            color: #a11d2c;
            font-size: 13px;
        }

        .evento-form-acciones {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #f0e4e8;
        }

        .btn-evento-vino,
        .btn-evento-blanco {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: 1px solid #711b32;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-evento-vino {
            background: #711b32;
            color: #fff;
        }

        .btn-evento-vino:hover {
            background: #531326;
        }

        .btn-evento-blanco {
            border-color: #d8c4ca;
            background: #fff;
            color: #711b32;
        }

        .btn-evento-blanco:hover {
            background: #f8eef1;
        }

        @media (max-width: 650px) {
            .evento-form-page {
                padding: 20px 12px;
            }

            .evento-form-grid {
                grid-template-columns: 1fr;
            }

            .evento-campo.completo,
            .evento-form-seccion {
                grid-column: auto;
            }

            .evento-form-card {
                padding: 17px;
            }
        }
    </style>

    <div class="evento-form-page">

        <div class="evento-form-header">
            <h1 class="evento-form-titulo">Editar evento</h1>
            <p class="evento-form-subtitulo">
                Modifica la información del evento escolar.
            </p>
        </div>

        @if ($errors->any())
            <div class="evento-alerta">
                <strong>Revisa los siguientes campos:</strong>
                <ul style="margin: 7px 0 0 18px; list-style: disc;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="evento-form-card">

            <form action="{{ route('eventos.update', $evento) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="evento-form-grid">

                    <div class="evento-form-seccion">
                        Información general
                    </div>

                    <div class="evento-campo completo">
                        <label for="nombre">Nombre del evento *</label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $evento->nombre) }}"
                            maxlength="255"
                            required
                        >
                        @error('nombre')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo">
                        <label for="tipo">Tipo de evento *</label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecciona un tipo</option>

                            @foreach ([
                                'Académico',
                                'Cultural',
                                'Deportivo',
                                'Cívico',
                                'Reunión',
                                'Ceremonia',
                                'Otro'
                            ] as $tipo)
                                <option
                                    value="{{ $tipo }}"
                                    @selected(old('tipo', $evento->tipo) === $tipo)
                                >
                                    {{ $tipo }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipo')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo">
                        <label for="responsable">Responsable *</label>
                        <input
                            type="text"
                            id="responsable"
                            name="responsable"
                            value="{{ old('responsable', $evento->responsable) }}"
                            maxlength="255"
                            required
                        >
                        @error('responsable')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo completo">
                        <label for="descripcion">Descripción</label>
                        <textarea
                            id="descripcion"
                            name="descripcion"
                        >{{ old('descripcion', $evento->descripcion) }}</textarea>
                        @error('descripcion')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-form-seccion">
                        Fecha y ubicación
                    </div>

                    <div class="evento-campo">
                        <label for="fecha_inicio">Fecha y hora de inicio *</label>
                        <input
                            type="datetime-local"
                            id="fecha_inicio"
                            name="fecha_inicio"
                            value="{{ old('fecha_inicio', $evento->fecha_inicio->format('Y-m-d\TH:i')) }}"
                            required
                        >
                        @error('fecha_inicio')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo">
                        <label for="fecha_fin">Fecha y hora de finalización *</label>
                        <input
                            type="datetime-local"
                            id="fecha_fin"
                            name="fecha_fin"
                            value="{{ old('fecha_fin', $evento->fecha_fin->format('Y-m-d\TH:i')) }}"
                            required
                        >
                        @error('fecha_fin')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo completo">
                        <label for="lugar">Lugar *</label>
                        <input
                            type="text"
                            id="lugar"
                            name="lugar"
                            value="{{ old('lugar', $evento->lugar) }}"
                            maxlength="255"
                            required
                        >
                        @error('lugar')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-form-seccion">
                        Estado e información adicional
                    </div>

                    <div class="evento-campo">
                        <label for="estado">Estado del evento *</label>
                        <select id="estado" name="estado" required>
                            <option value="programado"
                                @selected(old('estado', $evento->estado) === 'programado')>
                                Programado
                            </option>

                            <option value="finalizado"
                                @selected(old('estado', $evento->estado) === 'finalizado')>
                                Finalizado
                            </option>

                            <option value="cancelado"
                                @selected(old('estado', $evento->estado) === 'cancelado')>
                                Cancelado
                            </option>
                        </select>
                        @error('estado')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo completo">
                        <label for="observaciones">Observaciones</label>
                        <textarea
                            id="observaciones"
                            name="observaciones"
                        >{{ old('observaciones', $evento->observaciones) }}</textarea>
                        @error('observaciones')
                            <span class="evento-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="evento-campo completo">
                        <span class="evento-ayuda">
                            * Los campos marcados son obligatorios.
                        </span>
                    </div>

                </div>

                <div class="evento-form-acciones">
                    <a href="{{ route('eventos.index') }}"
                       class="btn-evento-blanco">
                        Cancelar
                    </a>

                    <button type="submit" class="btn-evento-vino">
                        Guardar cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
