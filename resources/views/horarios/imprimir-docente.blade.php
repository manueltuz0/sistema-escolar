
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario individual del docente</title>

    <style>
        @page {
            size: landscape;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #111;
            margin: 15px;
            font-size: 11px;
        }

        .encabezado {
            text-align: center;
            line-height: 1.35;
            margin-bottom: 12px;
        }

        .encabezado h2 {
            font-size: 15px;
            margin: 0;
        }

        .encabezado h3 {
            font-size: 12px;
            margin: 3px 0;
        }

        .datos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .datos td {
            padding: 4px;
            border-bottom: 1px solid #555;
        }

        .datos .centro {
            text-align: center;
        }

        .horario {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .horario th,
        .horario td {
            border: 1px solid #333;
            padding: 5px 3px;
            text-align: center;
            vertical-align: middle;
        }

        .horario th {
            background: #e5e5e5;
            font-weight: bold;
        }

        .horario .hora {
            width: 85px;
            font-weight: bold;
        }

        .horario td {
            height: 52px;
        }

        .materia {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .detalle {
            font-size: 9px;
            line-height: 1.3;
        }

        .descanso td {
            height: 20px;
            padding: 2px;
            letter-spacing: 5px;
            font-weight: bold;
            background: #eee;
        }

        .titulo-resumen {
            text-align: center;
            font-weight: bold;
            margin: 12px 0 4px;
        }

        .resumen {
            width: 100%;
            border-collapse: collapse;
        }

        .resumen th,
        .resumen td {
            border: 1px solid #333;
            padding: 5px;
            text-align: center;
        }

        .resumen th {
            background: #e5e5e5;
        }

        .firmas {
            width: 100%;
            margin-top: 25px;
            text-align: center;
            border-collapse: collapse;
        }

        .firmas td {
            width: 33.33%;
            padding: 25px 10px 5px;
        }

        .linea {
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .fecha {
            text-align: right;
            margin-top: 15px;
        }

        .botones {
            text-align: right;
            margin-bottom: 12px;
        }

        button {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            background: #198754;
            color: white;
            cursor: pointer;
        }

        @media print {
            body {
                margin: 0;
            }

            .botones {
                display: none;
            }

            .horario th,
            .resumen th,
            .descanso td {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<div class="botones">
    <button onclick="window.print()">Imprimir horario</button>
</div>

<div class="encabezado">
    <h2>COLEGIO DE BACHILLERES DEL ESTADO DE YUCATÁN</h2>
    <strong>DIRECCIÓN ACADÉMICA</strong><br>
    <strong>SERVICIOS ACADÉMICOS</strong><br>
    <strong>HORARIO INDIVIDUAL DOCENTE</strong>
</div>

<table class="datos">
    <tr>
        <td>
            <strong>PLANTEL:</strong> CHICHIMILÁ
        </td>

        <td class="centro">
            <strong>DOCENTE:</strong>
            {{ $docente->nombres }} {{ $docente->apellidos }}
        </td>

        <td>
            <strong>TURNO:</strong> MATUTINO
        </td>
    </tr>

    <tr>
        <td>
            <strong>PERIODO ESCOLAR:</strong>
            {{ $horarios->first()?->asignacionMateria?->cicloEscolar?->nombre ?? 'Periodo activo' }}
        </td>

        <td class="centro">
            <strong>TOTAL DE SESIONES:</strong>

            {{ $horarios->groupBy(function ($horario) {
                return implode('|', [
                    $horario->dia,
                    substr((string) $horario->hora_inicio, 0, 5),
                    substr((string) $horario->hora_fin, 0, 5),
                    $horario->asignacionMateria?->materia?->id ?? 'sin-materia',
                ]);
            })->count() }}
        </td>

        <td>
            <strong>PLANTEL:</strong> CHICHIMILÁ
        </td>
    </tr>
</table>

<table class="horario">
    <thead>
        <tr>
            <th class="hora">HORA</th>

            @foreach($diasSemana as $dia)
                <th>{{ strtoupper($dia) }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach($bloques as $indice => $bloque)

            @if($bloque['inicio'] === '10:00')
                <tr class="descanso">
                    <td colspan="6">D E S C A N S O</td>
                </tr>
            @endif

            <tr>
                <td class="hora">
                    {{ $bloque['inicio'] }}-{{ $bloque['fin'] }}
                </td>

                @foreach($diasSemana as $dia)
                    <td>
                        @php
                            $clasesDelBloque = $horarios->filter(function ($horario) use ($dia, $bloque) {
                                return $horario->dia === $dia
                                    && substr((string) $horario->hora_inicio, 0, 5) === $bloque['inicio'];
                            });

                            $clasesAgrupadas = $clasesDelBloque->groupBy(function ($clase) {
                                return implode('|', [
                                    $clase->asignacionMateria?->materia?->id ?? 'sin-materia',
                                    substr((string) $clase->hora_inicio, 0, 5),
                                    substr((string) $clase->hora_fin, 0, 5),
                                ]);
                            });
                        @endphp

                        @forelse($clasesAgrupadas as $clases)
                            @php
                                $clase = $clases->first();

                                $grupos = $clases
                                    ->map(function ($item) {
                                        $grupo = $item->asignacionMateria?->grupo;

                                        return $grupo
                                            ? $grupo->grado . ' ' . $grupo->nombre
                                            : null;
                                    })
                                    ->filter()
                                    ->unique()
                                    ->implode(' + ');
                            @endphp

                            <div class="materia">
                                {{ $clase->asignacionMateria?->materia?->nombre ?? 'Materia' }}
                            </div>

                            <div class="detalle">
                                <strong>Grupo:</strong>
                                {{ $grupos ?: '-' }}
                                <br>

                                <strong>Semestre:</strong>
                                {{ $clase->asignacionMateria?->materia?->semestre ?? '-' }}
                            </div>

                            @if(!$loop->last)
                                <hr>
                            @endif

                        @empty
                            &nbsp;
                        @endforelse
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>

<div class="titulo-resumen">
    ASIGNATURAS Y CARGA HORARIA DEL DOCENTE
</div>

<table class="resumen">
    <thead>
        <tr>
            <th>ASIGNATURAS</th>
            <th>CARGA SEMANAL (SESIONES)</th>
            <th>GRUPOS</th>
            <th>SEMESTRES</th>
        </tr>
    </thead>

    <tbody>
        @php
            $resumenMaterias = $horarios->groupBy(function ($horario) {
                return $horario->asignacionMateria?->materia?->id ?? 'sin-materia';
            });
        @endphp

        @forelse($resumenMaterias as $clasesMateria)
            @php
                $primeraClase = $clasesMateria->first();

                $materia = $primeraClase->asignacionMateria?->materia;

                $gruposMateria = $clasesMateria
                    ->map(fn($clase) => $clase->asignacionMateria?->grupo)
                    ->filter()
                    ->map(fn($grupo) => $grupo->grado . ' ' . $grupo->nombre)
                    ->unique()
                    ->implode(', ');

                $semestresMateria = $clasesMateria
                    ->map(fn($clase) => $clase->asignacionMateria?->materia?->semestre)
                    ->filter()
                    ->unique()
                    ->implode(', ');

                $sesionesMateria = $clasesMateria
                    ->groupBy(function ($clase) {
                        return implode('|', [
                            $clase->dia,
                            substr((string) $clase->hora_inicio, 0, 5),
                            substr((string) $clase->hora_fin, 0, 5),
                        ]);
                    })
                    ->count();
            @endphp

            <tr>
                <td>{{ $materia?->nombre ?? 'Materia no disponible' }}</td>
                <td>{{ $sesionesMateria }}</td>
                <td>{{ $gruposMateria ?: '-' }}</td>
                <td>{{ $semestresMateria ?: '-' }}</td>
            </tr>

        @empty
            <tr>
                <td colspan="4">No hay asignaturas registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="fecha">
    FECHA DE IMPRESIÓN: {{ now()->format('d/m/Y') }}
</div>

<table class="firmas">
    <tr>
        <td>
            <div class="linea">
                DOCENTE
                <br>
                {{ $docente->nombres }} {{ $docente->apellidos }}
            </div>
        </td>

        <td>
            <div class="linea">
                SELLO DEL PLANTEL
                <br>
                CHICHIMILÁ
            </div>
        </td>

        <td>
            <div class="linea">
                COORDINACIÓN ACADÉMICA
            </div>
        </td>
    </tr>
</table>

</body>
</html>
