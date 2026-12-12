
<x-app-layout>
    <style>
        .notificaciones-page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .notificaciones-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .notificaciones-titulo {
            margin: 0;
            color: #711b32;
            font-size: 27px;
            font-weight: 800;
        }

        .notificaciones-subtitulo {
            margin-top: 5px;
            color: #75666c;
            font-size: 13px;
        }

        .panel {
            margin-bottom: 18px;
            padding: 20px;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .06);
        }

        .panel h2 {
            margin: 0 0 15px;
            color: #711b32;
            font-size: 16px;
            font-weight: 800;
        }

        .datos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }

        .dato {
            padding: 12px;
            border: 1px solid #f0e4e8;
            border-radius: 8px;
            background: #fffafb;
        }

        .dato span {
            display: block;
            color: #75666c;
            font-size: 11px;
        }

        .dato strong {
            display: block;
            margin-top: 5px;
            color: #49202e;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .mensaje-contenido {
            padding: 15px;
            border: 1px solid #eadde1;
            border-radius: 8px;
            background: #fffafb;
            color: #49202e;
            font-size: 13px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .estado {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .estado-enviado {
            background: #e7f7ec;
            color: #176534;
        }

        .estado-parcial {
            background: #fff4d6;
            color: #916000;
        }

        .estado-fallido {
            background: #fff0f1;
            color: #a11d2c;
        }

        .estado-pendiente {
            background: #eee8f5;
            color: #65458b;
        }

        .tabla-contenedor {
            overflow-x: auto;
            border: 1px solid #eadde1;
            border-radius: 10px;
        }

        .tabla {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        .tabla th {
            padding: 12px;
            background: #711b32;
            color: #fff;
            text-align: left;
            font-size: 12px;
        }

        .tabla td {
            padding: 12px;
            border-bottom: 1px solid #f1e8eb;
            color: #49202e;
            font-size: 12px;
            vertical-align: top;
        }

        .tabla tr:last-child td {
            border-bottom: none;
        }

        .error-envio {
            max-width: 300px;
            color: #a11d2c;
            overflow-wrap: anywhere;
        }

        .mensaje-exito {
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid #b8e2c5;
            border-radius: 8px;
            background: #effaf2;
            color: #176534;
            font-size: 13px;
        }

        .btn-vino, .btn-blanco {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border: 1px solid #711b32;
            border-radius: 8px;
            font-size: 12px;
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

        @media (max-width: 600px) {
            .notificaciones-page {
                padding: 20px 12px;
            }

            .notificaciones-titulo {
                font-size: 23px;
            }

            .panel {
                padding: 14px;
            }
        }
    </style>

    <div class="notificaciones-page">

        {{-- ENCABEZADO --}}
        <div class="notificaciones-header">
            <div>
                <h1 class="notificaciones-titulo">
                    Detalles de notificación
                </h1>

                <p class="notificaciones-subtitulo">
                    Consulta el contenido y el resultado de cada envío.
                </p>
            </div>

            <a href="{{ route('notificaciones.index') }}" class="btn-blanco">
                Volver al historial
            </a>
        </div>

        {{-- MENSAJE --}}
        @if (session('success'))
            <div class="mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        {{-- INFORMACIÓN GENERAL --}}
        <div class="panel">
            <h2>Información de la notificación</h2>

            <div class="datos-grid">

                <div class="dato">
                    <span>Asunto</span>
                    <strong>{{ $notificacion->asunto }}</strong>
                </div>

                <div class="dato">
                    <span>Tipo</span>
                    <strong>
                        {{ $notificacion->tipo === 'evento' ? 'Notificación de evento' : 'Aviso general' }}
                    </strong>
                </div>

                <div class="dato">
                    <span>Evento relacionado</span>
                    <strong>
                        {{ $notificacion->evento?->nombre ?? 'No aplica' }}
                    </strong>
                </div>

                <div class="dato">
                    <span>Estado general</span>
                    <strong>
                        <span class="estado estado-{{ $notificacion->estado }}">
                            {{ $notificacion->estado }}
                        </span>
                    </strong>
                </div>

                <div class="dato">
                    <span>Fecha de envío</span>
                    <strong>
                        {{ $notificacion->enviado_en?->format('d/m/Y H:i') ?? 'Sin envío' }}
                    </strong>
                </div>

                <div class="dato">
                    <span>Enviado por</span>
                    <strong>
                        {{ $notificacion->usuario?->name ?? 'Usuario no disponible' }}
                    </strong>
                </div>

            </div>
        </div>

        {{-- MENSAJE ENVIADO --}}
        <div class="panel">
            <h2>Contenido del mensaje</h2>

            <div class="mensaje-contenido">{{ $notificacion->mensaje }}</div>
        </div>

        {{-- DESTINATARIOS --}}
        <div class="panel">
            <h2>Resultado por docente</h2>

            <div class="datos-grid" style="margin-bottom: 15px;">

                <div class="dato">
                    <span>Total de destinatarios</span>
                    <strong>{{ $notificacion->destinatarios->count() }}</strong>
                </div>

                <div class="dato">
                    <span>Correos enviados</span>
                    <strong>
                        {{ $notificacion->destinatarios->where('estado', 'enviado')->count() }}
                    </strong>
                </div>

                <div class="dato">
                    <span>Correos fallidos</span>
                    <strong>
                        {{ $notificacion->destinatarios->where('estado', 'fallido')->count() }}
                    </strong>
                </div>

            </div>

            @if ($notificacion->destinatarios->isNotEmpty())

                <div class="tabla-contenedor">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Docente</th>
                                <th>Correo electrónico</th>
                                <th>Resultado</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($notificacion->destinatarios as $destinatario)
                                <tr>
                                    <td>
                                        <strong>{{ $destinatario->nombre_docente }}</strong>
                                    </td>

                                    <td>{{ $destinatario->email }}</td>

                                    <td>
                                        <span class="estado estado-{{ $destinatario->estado }}">
                                            {{ $destinatario->estado }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($destinatario->error)
                                            <div class="error-envio">
                                                {{ $destinatario->error }}
                                            </div>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <p style="color:#75666c; font-size:13px;">
                    Esta notificación todavía no tiene destinatarios registrados.
                </p>

            @endif

        </div>

    </div>
</x-app-layout>
