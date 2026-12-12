<x-app-layout>
    <style>
        .eventos-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .eventos-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .eventos-titulo {
            margin: 0;
            color: #711b32;
            font-size: 27px;
            font-weight: 800;
        }

        .eventos-subtitulo {
            margin-top: 5px;
            color: #75666c;
            font-size: 13px;
        }

        .btn-vino {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid #711b32;
            border-radius: 8px;
            background: #711b32;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-vino:hover {
            background: #531326;
        }

        .btn-blanco {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 1px solid #d8c4ca;
            border-radius: 7px;
            background: #fff;
            color: #711b32;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-blanco:hover {
            background: #f8eef1;
        }

        .btn-eliminar {
            border-color: #b42335;
            color: #b42335;
        }

        .btn-eliminar:hover {
            background: #fff0f1;
        }

        .eventos-resumen {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .resumen-item {
            flex: 1;
            min-width: 150px;
            padding: 14px;
            border: 1px solid #eadde1;
            border-radius: 10px;
            background: #fff;
        }

        .resumen-item span {
            display: block;
            color: #75666c;
            font-size: 12px;
        }

        .resumen-item strong {
            display: block;
            margin-top: 5px;
            color: #711b32;
            font-size: 23px;
        }

        .eventos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 15px;
            align-items: start;
        }

        .evento-card {
            overflow: hidden;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .06);
        }

        .evento-card-cabecera {
            padding: 14px;
            background: #711b32;
            color: #fff;
        }

        .evento-card-cabecera h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .evento-tipo {
            display: inline-block;
            margin-top: 7px;
            padding: 4px 9px;
            border: 1px solid rgba(255,255,255,.45);
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .evento-card-cuerpo {
            padding: 13px 14px;
        }

        .evento-dato {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #f1e8eb;
            font-size: 12px;
        }

        .evento-dato:last-child {
            border-bottom: none;
        }

        .evento-dato span {
            color: #77676d;
        }

        .evento-dato strong {
            color: #49202e;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .estado {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .estado-programado {
            background: #fff4d6;
            color: #916000;
        }

        .estado-finalizado {
            background: #e7f7ec;
            color: #176534;
        }

        .estado-cancelado {
            background: #fff0f1;
            color: #a11d2c;
        }

        .evento-acciones {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            padding: 11px 14px;
            border-top: 1px solid #f0e4e8;
            background: #fffafb;
        }

        .evento-acciones form {
            margin: 0;
        }

        .eventos-mensaje {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
        }

        .mensaje-exito {
            border: 1px solid #b8e2c5;
            background: #effaf2;
            color: #176534;
        }

        .mensaje-error {
            border: 1px solid #f0c2c6;
            background: #fff1f2;
            color: #a11d2c;
        }

        .eventos-vacio {
            padding: 40px 20px;
            border: 1px dashed #d8b9c3;
            border-radius: 12px;
            background: #fff;
            text-align: center;
        }

        .eventos-vacio h3 {
            margin-bottom: 6px;
            color: #711b32;
            font-size: 18px;
            font-weight: 800;
        }

        .eventos-vacio p {
            margin-bottom: 16px;
            color: #77676d;
            font-size: 13px;
        }

        .eventos-paginacion {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .eventos-page {
                padding: 20px 12px;
            }

            .eventos-titulo {
                font-size: 23px;
            }

            .eventos-grid {
                grid-template-columns: 1fr;
            }
        }
        
    </style>

@include('eventos.partials.navegacion', ['seccion' => 'eventos'])
    <div class="eventos-page">

        {{-- ENCABEZADO --}}
        <div class="eventos-header">
            <div>
                <h1 class="eventos-titulo">
                    Eventos y Actividades Escolares
                </h1>

                <p class="eventos-subtitulo">
                    Organiza y administra los eventos y actividades del plantel.
                </p>
            </div>

            <a href="{{ route('eventos.create') }}" class="btn-vino">
                + Registrar evento
            </a>
            </a>
        </div>

        {{-- MENSAJES --}}
        @if (session('success'))
            <div class="eventos-mensaje mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="eventos-mensaje mensaje-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- RESUMEN --}}
        <div class="eventos-resumen">
            <div class="resumen-item">
                <span>Eventos mostrados</span>
                <strong>{{ $eventos->count() }}</strong>
            </div>

            <div class="resumen-item">
                <span>Eventos programados</span>
                <strong>
                    {{ $eventos->where('estado', 'programado')->count() }}
                </strong>
            </div>

            <div class="resumen-item">
                <span>Eventos finalizados</span>
                <strong>
                    {{ $eventos->where('estado', 'finalizado')->count() }}
                </strong>
            </div>
        </div>

        {{-- LISTADO DE EVENTOS --}}
        @if ($eventos->isNotEmpty())

            <div class="eventos-grid">

                @foreach ($eventos as $evento)

                    <article class="evento-card">

                        {{-- CABECERA --}}
                        <div class="evento-card-cabecera">
                            <h3>{{ $evento->nombre }}</h3>

                            <span class="evento-tipo">
                                {{ $evento->tipo }}
                            </span>
                        </div>

                        {{-- INFORMACIÓN --}}
                        <div class="evento-card-cuerpo">

                            <div class="evento-dato">
                                <span>Fecha de inicio</span>
                                <strong>
                                    {{ $evento->fecha_inicio->format('d/m/Y H:i') }}
                                </strong>
                            </div>

                            <div class="evento-dato">
                                <span>Fecha de finalización</span>
                                <strong>
                                    {{ $evento->fecha_fin->format('d/m/Y H:i') }}
                                </strong>
                            </div>

                            <div class="evento-dato">
                                <span>Lugar</span>
                                <strong>{{ $evento->lugar }}</strong>
                            </div>

                            <div class="evento-dato">
                                <span>Responsable</span>
                                <strong>{{ $evento->responsable }}</strong>
                            </div>

                            <div class="evento-dato">
                                <span>Estado</span>

                                <strong>
                                    <span class="estado estado-{{ $evento->estado }}">
                                        {{ $evento->estado }}
                                    </span>
                                </strong>
                            </div>

                        </div>

                        {{-- ACCIONES --}}
                        <div class="evento-acciones">

                            <a href="{{ route('eventos.show', $evento) }}"
                               class="btn-blanco">
                                Ver detalles
                            </a>

                            <a href="{{ route('eventos.edit', $evento) }}"
                               class="btn-blanco">
                                Editar
                            </a>

                            <form
                                action="{{ route('eventos.destroy', $evento) }}"
                                method="POST"
                                onsubmit="return confirm('¿Estás seguro de eliminar este evento?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn-blanco btn-eliminar">
                                    Eliminar
                                </button>
                            </form>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- PAGINACIÓN --}}
            <div class="eventos-paginacion">
                {{ $eventos->links() }}
            </div>

        @else

            {{-- SIN EVENTOS --}}
            <div class="eventos-vacio">
                <h3>Aún no hay eventos registrados</h3>

                <p>
                    Cuando registres un evento o actividad escolar,
                    aparecerá en este apartado.
                </p>

                <a href="{{ route('eventos.create') }}" class="btn-vino">
                    Registrar primer evento
                </a>
            </div>

        @endif

    </div>
</x-app-layout>
