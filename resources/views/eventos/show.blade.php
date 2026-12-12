
<x-app-layout>
    <style>
        .evento-detalle-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .evento-detalle-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .evento-detalle-titulo {
            color: #711b32;
            font-size: 27px;
            font-weight: 800;
        }

        .evento-detalle-subtitulo {
            margin-top: 5px;
            color: #75666c;
            font-size: 13px;
        }

        .evento-detalle-card {
            overflow: hidden;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .06);
        }

        .evento-detalle-cabecera {
            padding: 22px;
            background: #711b32;
            color: #fff;
        }

        .evento-detalle-cabecera h2 {
            font-size: 22px;
            font-weight: 800;
        }

        .evento-detalle-tipo {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 11px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .evento-detalle-cuerpo {
            padding: 23px;
        }

        .evento-detalle-seccion {
            margin: 5px 0 15px;
            padding-bottom: 9px;
            border-bottom: 1px solid #eadde1;
            color: #711b32;
            font-size: 15px;
            font-weight: 800;
        }

        .evento-detalle-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .evento-detalle-dato {
            padding: 12px;
            border: 1px solid #f0e4e8;
            border-radius: 8px;
            background: #fffafb;
        }

        .evento-detalle-dato span {
            display: block;
            margin-bottom: 5px;
            color: #77676d;
            font-size: 12px;
        }

        .evento-detalle-dato strong {
            display: block;
            color: #49202e;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .evento-detalle-texto {
            margin-bottom: 22px;
            padding: 14px;
            border: 1px solid #f0e4e8;
            border-radius: 8px;
            background: #fffafb;
            color: #49202e;
            font-size: 13px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .estado {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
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

        .evento-detalle-acciones {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            padding: 15px 22px;
            border-top: 1px solid #f0e4e8;
            background: #fffafb;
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
            .evento-detalle-page {
                padding: 20px 12px;
            }

            .evento-detalle-grid {
                grid-template-columns: 1fr;
            }

            .evento-detalle-cuerpo {
                padding: 16px;
            }

            .evento-detalle-titulo {
                font-size: 23px;
            }
        }
    </style>

    <div class="evento-detalle-page">

        {{-- ENCABEZADO --}}
        <div class="evento-detalle-header">
            <div>
                <h1 class="evento-detalle-titulo">
                    Detalles del evento
                </h1>

                <p class="evento-detalle-subtitulo">
                    Consulta toda la información de la actividad escolar.
                </p>
            </div>

            <a href="{{ route('eventos.index') }}"
               class="btn-evento-blanco">
                Volver a eventos
            </a>
        </div>

        {{-- TARJETA --}}
        <div class="evento-detalle-card">

            <div class="evento-detalle-cabecera">
                <h2>{{ $evento->nombre }}</h2>

                <span class="evento-detalle-tipo">
                    {{ $evento->tipo }}
                </span>
            </div>

            <div class="evento-detalle-cuerpo">

                {{-- INFORMACIÓN GENERAL --}}
                <div class="evento-detalle-seccion">
                    Información general
                </div>

                <div class="evento-detalle-grid">

                    <div class="evento-detalle-dato">
                        <span>Responsable</span>
                        <strong>{{ $evento->responsable }}</strong>
                    </div>

                    <div class="evento-detalle-dato">
                        <span>Estado</span>
                        <strong>
                            <span class="estado estado-{{ $evento->estado }}">
                                {{ $evento->estado }}
                            </span>
                        </strong>
                    </div>

                    <div class="evento-detalle-dato">
                        <span>Fecha de inicio</span>
                        <strong>
                            {{ $evento->fecha_inicio->format('d/m/Y') }}
                        </strong>
                        <span>
                            {{ $evento->fecha_inicio->format('h:i A') }}
                        </span>
                    </div>

                    <div class="evento-detalle-dato">
                        <span>Fecha de finalización</span>
                        <strong>
                            {{ $evento->fecha_fin->format('d/m/Y') }}
                        </strong>
                        <span>
                            {{ $evento->fecha_fin->format('h:i A') }}
                        </span>
                    </div>

                    <div class="evento-detalle-dato">
                        <span>Lugar</span>
                        <strong>{{ $evento->lugar }}</strong>
                    </div>

                    <div class="evento-detalle-dato">
                        <span>Fecha de registro</span>
                        <strong>
                            {{ $evento->created_at->format('d/m/Y h:i A') }}
                        </strong>
                    </div>

                </div>

                {{-- DESCRIPCIÓN --}}
                <div class="evento-detalle-seccion">
                    Descripción
                </div>

                <div class="evento-detalle-texto">
                    {{ $evento->descripcion ?: 'No se proporcionó una descripción.' }}
                </div>

                {{-- OBSERVACIONES --}}
                <div class="evento-detalle-seccion">
                    Observaciones
                </div>

                <div class="evento-detalle-texto">
                    {{ $evento->observaciones ?: 'Sin observaciones adicionales.' }}
                </div>

            </div>

            {{-- ACCIONES --}}
            <div class="evento-detalle-acciones">

                <a href="{{ route('eventos.index') }}"
                   class="btn-evento-blanco">
                    Volver
                </a>

                <a href="{{ route('eventos.edit', $evento) }}"
                   class="btn-evento-vino">
                    Editar evento
                </a>

            </div>

        </div>

    </div>
</x-app-layout>
