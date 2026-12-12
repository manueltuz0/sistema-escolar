
<x-app-layout>
    <style>
        .notificaciones-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .notificaciones-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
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

        .btn-vino, .btn-blanco {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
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

        .notificaciones-resumen {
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

        .notificaciones-tabla-contenedor {
            overflow-x: auto;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .06);
        }

        .notificaciones-tabla {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .notificaciones-tabla th {
            padding: 13px;
            background: #711b32;
            color: #fff;
            text-align: left;
            font-size: 12px;
        }

        .notificaciones-tabla td {
            padding: 13px;
            border-bottom: 1px solid #f1e8eb;
            color: #49202e;
            font-size: 12px;
        }

        .notificaciones-tabla tr:last-child td {
            border-bottom: none;
        }

        .estado {
            display: inline-block;
            padding: 4px 9px;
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

        .tipo-etiqueta {
            color: #711b32;
            font-weight: 700;
        }

        .notificaciones-mensaje {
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

        .notificaciones-vacio {
            padding: 40px 20px;
            border: 1px dashed #d8b9c3;
            border-radius: 12px;
            background: #fff;
            text-align: center;
        }

        .notificaciones-vacio h3 {
            margin-bottom: 6px;
            color: #711b32;
            font-size: 18px;
            font-weight: 800;
        }

        .notificaciones-vacio p {
            margin-bottom: 16px;
            color: #77676d;
            font-size: 13px;
        }

        .notificaciones-paginacion {
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .notificaciones-page {
                padding: 20px 12px;
            }

            .notificaciones-titulo {
                font-size: 23px;
            }
        }
    </style>
@include('eventos.partials.navegacion', ['seccion' => 'notificaciones'])
    <div class="notificaciones-page">

        {{-- ENCABEZADO --}}
        <div class="notificaciones-header">
            <div>
                <h1 class="notificaciones-titulo">
                    Notificaciones a Docentes
                </h1>

                <p class="notificaciones-subtitulo">
                    Envía avisos escolares y consulta el historial de correos enviados.
                </p>
            </div>

            <a href="{{ route('notificaciones.create') }}" class="btn-vino">
                + Nueva notificación
            </a>
        </div>

        {{-- MENSAJES --}}
        @if (session('success'))
            <div class="notificaciones-mensaje mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        {{-- RESUMEN --}}
        <div class="notificaciones-resumen">
            <div class="resumen-item">
                <span>Notificaciones mostradas</span>
                <strong>{{ $notificaciones->count() }}</strong>
            </div>

            <div class="resumen-item">
                <span>Enviadas correctamente</span>
                <strong>
                    {{ $notificaciones->where('estado', 'enviado')->count() }}
                </strong>
            </div>

            <div class="resumen-item">
                <span>Envíos con fallos</span>
                <strong>
                    {{ $notificaciones->whereIn('estado', ['fallido', 'parcial'])->count() }}
                </strong>
            </div>
        </div>

        {{-- HISTORIAL --}}
        @if ($notificaciones->isNotEmpty())

            <div class="notificaciones-tabla-contenedor">
                <table class="notificaciones-tabla">
                    <thead>
                        <tr>
                            <th>Asunto</th>
                            <th>Tipo</th>
                            <th>Evento relacionado</th>
                            <th>Destinatarios</th>
                            <th>Estado</th>
                            <th>Fecha de envío</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($notificaciones as $notificacion)
                            <tr>
                                <td>
                                    <strong>{{ $notificacion->asunto }}</strong>
                                </td>

                                <td>
                                    <span class="tipo-etiqueta">
                                        {{ $notificacion->tipo === 'evento' ? 'Evento' : 'General' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $notificacion->evento?->nombre ?? 'No aplica' }}
                                </td>

                                <td>
                                    {{ $notificacion->destinatarios_count }}
                                </td>

                                <td>
                                    <span class="estado estado-{{ $notificacion->estado }}">
                                        {{ $notificacion->estado }}
                                    </span>
                                </td>

                                <td>
                                    {{ $notificacion->enviado_en?->format('d/m/Y H:i') ?? 'Sin envío' }}
                                </td>

                                <td>
                                    <a href="{{ route('notificaciones.show', $notificacion->id) }}"
                                       class="btn-blanco">
                                        Ver detalles
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="notificaciones-paginacion">
                {{ $notificaciones->links() }}
            </div>

        @else

            <div class="notificaciones-vacio">
                <h3>Aún no hay notificaciones</h3>

                <p>
                    Cuando envíes un aviso a los docentes,
                    aparecerá en este historial.
                </p>

                <a href="{{ route('notificaciones.create') }}" class="btn-vino">
                    Crear primera notificación
                </a>
            </div>

        @endif

    </div>
</x-app-layout>
