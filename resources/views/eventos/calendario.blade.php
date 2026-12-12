
<x-app-layout>
    <style>
        .calendario-page {
            max-width: 1250px;
            margin: 0 auto;
            padding: 28px 20px;
            color: #292329;
        }

        .cal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .cal-titulo {
            color: #711b32;
            font-size: 27px;
            font-weight: 800;
        }

        .cal-subtitulo {
            margin-top: 5px;
            color: #75666c;
            font-size: 13px;
        }

        .cal-boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border: 1px solid #711b32;
            border-radius: 8px;
            background: #711b32;
            color: white;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .cal-boton:hover {
            background: #531326;
        }

        .cal-boton-blanco {
            background: white;
            color: #711b32;
            border-color: #d8c4ca;
        }

        .cal-boton-blanco:hover {
            background: #f8eef1;
        }

        .cal-navegacion {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 16px;
            margin-bottom: 15px;
            border: 1px solid #eadde1;
            border-radius: 10px;
            background: white;
        }

        .cal-mes {
            color: #711b32;
            font-size: 21px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .cal-controles {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .cal-leyenda {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            padding: 13px 16px;
            margin-bottom: 15px;
            border: 1px solid #eadde1;
            border-radius: 9px;
            background: white;
            font-size: 12px;
        }

        .cal-leyenda-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #5c2738;
        }

        .cal-punto {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .punto-programado {
            background: #d99b19;
        }

        .punto-finalizado {
            background: #21834b;
        }

        .punto-cancelado {
            background: #c12d40;
        }

        .cal-contenedor {
            overflow: hidden;
            border: 1px solid #eadde1;
            border-radius: 12px;
            background: white;
            box-shadow: 0 3px 10px rgba(70, 20, 38, .05);
        }

        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
        }

        .cal-dia-semana {
            padding: 12px 5px;
            background: #711b32;
            color: white;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
        }

        .cal-celda {
            min-width: 0;
            min-height: 135px;
            padding: 8px;
            border-right: 1px solid #eee4e7;
            border-bottom: 1px solid #eee4e7;
            background: white;
        }

        .cal-celda:nth-child(7n) {
            border-right: none;
        }

        .cal-celda.otro-mes {
            background: #faf7f8;
        }

        .cal-celda.hoy {
            background: #fff8fa;
        }

        .cal-numero {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            margin-bottom: 7px;
            border-radius: 50%;
            color: #49202e;
            font-size: 12px;
            font-weight: 800;
        }

        .cal-celda.hoy .cal-numero {
            background: #711b32;
            color: white;
        }

        .cal-eventos {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .cal-evento {
            display: block;
            padding: 5px 6px;
            border-left: 3px solid;
            border-radius: 4px;
            color: #49202e;
            font-size: 10px;
            line-height: 1.4;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .cal-evento:hover {
            filter: brightness(.95);
        }

        .cal-evento.programado {
            border-color: #d99b19;
            background: #fff4d6;
        }

        .cal-evento.finalizado {
            border-color: #21834b;
            background: #e7f7ec;
        }

        .cal-evento.cancelado {
            border-color: #c12d40;
            background: #fff0f1;
        }

        .cal-evento strong {
            display: block;
            font-size: 10px;
        }

        .cal-evento small {
            display: block;
            margin-top: 2px;
            color: #66535b;
            font-size: 9px;
        }

        .cal-vacio {
            padding: 35px 20px;
            color: #75666c;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .calendario-page {
                padding: 20px 10px;
            }

            .cal-celda {
                min-height: 105px;
                padding: 4px;
            }

            .cal-dia-semana {
                font-size: 10px;
                padding: 9px 2px;
            }

            .cal-evento {
                padding: 4px;
                font-size: 9px;
            }

            .cal-mes {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .cal-celda {
                min-height: 85px;
            }

            .cal-evento small {
                display: none;
            }

            .cal-numero {
                width: 23px;
                height: 23px;
                font-size: 10px;
            }
        }
    </style>

    @php
        $inicioCalendario = $fecha->copy()->startOfMonth()->startOfWeek(\Carbon\Carbon::MONDAY);
        $finCalendario = $fecha->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);

        $hoy = now()->toDateString();

        $mesAnterior = $fecha->copy()->subMonth()->format('Y-m');
        $mesSiguiente = $fecha->copy()->addMonth()->format('Y-m');
    @endphp
@include('eventos.partials.navegacion', ['seccion' => 'calendario'])
    <div class="calendario-page">

        {{-- ENCABEZADO --}}
        <div class="cal-header">
            <div>
                <h1 class="cal-titulo">
                    Calendario de eventos
                </h1>

                <p class="cal-subtitulo">
                    Consulta las actividades escolares organizadas por fecha.
                </p>
            </div>

            <a href="{{ route('eventos.create') }}" class="cal-boton">
                + Registrar evento
            </a>
        </div>

        {{-- NAVEGACIÓN --}}
        <div class="cal-navegacion">

            <div class="cal-mes">
                {{ $fecha->locale('es')->translatedFormat('F Y') }}
            </div>

            <div class="cal-controles">

                <a href="{{ route('eventos.calendario', ['mes' => $mesAnterior]) }}"
                   class="cal-boton cal-boton-blanco">
                    ← Anterior
                </a>

                <a href="{{ route('eventos.calendario') }}"
                   class="cal-boton">
                    Hoy
                </a>

                <a href="{{ route('eventos.calendario', ['mes' => $mesSiguiente]) }}"
                   class="cal-boton cal-boton-blanco">
                    Siguiente →
                </a>

            </div>
        </div>

        {{-- LEYENDA --}}
        <div class="cal-leyenda">

            <div class="cal-leyenda-item">
                <span class="cal-punto punto-programado"></span>
                Programado
            </div>

            <div class="cal-leyenda-item">
                <span class="cal-punto punto-finalizado"></span>
                Finalizado
            </div>

            <div class="cal-leyenda-item">
                <span class="cal-punto punto-cancelado"></span>
                Cancelado
            </div>

        </div>

        {{-- CALENDARIO --}}
        <div class="cal-contenedor">

            <div class="cal-grid">

                {{-- DÍAS DE LA SEMANA --}}
                @foreach ([
                    'Lunes',
                    'Martes',
                    'Miércoles',
                    'Jueves',
                    'Viernes',
                    'Sábado',
                    'Domingo'
                ] as $dia)
                    <div class="cal-dia-semana">
                        {{ $dia }}
                    </div>
                @endforeach

                {{-- DÍAS DEL CALENDARIO --}}
                @for (
                    $dia = $inicioCalendario->copy();
                    $dia->lte($finCalendario);
                    $dia->addDay()
                )

                    @php
                        $fechaDia = $dia->copy();
                        $fechaTexto = $fechaDia->toDateString();

                        $eventosDelDia = $eventos->filter(function ($evento) use ($fechaDia) {
                            return $evento->fecha_inicio->toDateString() <= $fechaDia->toDateString()
                                && $evento->fecha_fin->toDateString() >= $fechaDia->toDateString();
                        });

                        $esOtroMes = $fechaDia->month !== $fecha->month;
                        $esHoy = $fechaTexto === $hoy;
                    @endphp

                    <div class="cal-celda
                        {{ $esOtroMes ? 'otro-mes' : '' }}
                        {{ $esHoy ? 'hoy' : '' }}">

                        <div class="cal-numero">
                            {{ $fechaDia->day }}
                        </div>

                        <div class="cal-eventos">

                            @foreach ($eventosDelDia as $evento)

                                <a href="{{ route('eventos.show', $evento) }}"
                                   class="cal-evento {{ $evento->estado }}">

                                    <strong>
                                        {{ $evento->nombre }}
                                    </strong>

                                    <small>
                                        @if ($fechaTexto === $evento->fecha_inicio->toDateString())
                                            {{ $evento->fecha_inicio->format('H:i') }}
                                        @elseif ($fechaTexto === $evento->fecha_fin->toDateString())
                                            Hasta {{ $evento->fecha_fin->format('H:i') }}
                                        @else
                                            Durante el día
                                        @endif
                                    </small>

                                </a>

                            @endforeach

                        </div>

                    </div>

                @endfor

            </div>
        </div>

        {{-- SIN EVENTOS --}}
        @if ($eventos->isEmpty())
            <div class="cal-vacio">
                No hay eventos registrados durante este mes.
            </div>
        @endif

        {{-- REGRESAR --}}
        <div style="margin-top: 18px;">
            <a href="{{ route('eventos.index') }}"
               class="cal-boton cal-boton-blanco">
                Volver al listado de eventos
            </a>
        </div>

    </div>
</x-app-layout>
