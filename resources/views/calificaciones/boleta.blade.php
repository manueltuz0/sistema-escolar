<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Calificaciones - COBAY</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 25px; background: #eeeeee; font-family: Arial, Helvetica, sans-serif; color: #222; }
        .boleta { width: 100%; max-width: 1200px; margin: auto; background: white; padding: 25px; border: 1px solid #bbb; }
        .encabezado { display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #333; padding-bottom: 12px; margin-bottom: 12px; }
        .institucion { text-align: center; flex: 1; }
        .institucion .gobierno { font-size: 13px; font-weight: bold; }
        .institucion .cobay { font-size: 34px; font-weight: bold; letter-spacing: 2px; margin: 3px 0; }
        .institucion .subtitulo { font-size: 12px; }
        .titulo { text-align: center; font-size: 21px; font-weight: bold; margin: 12px 0 5px; }
        .leyenda-respaldo { text-align: center; font-size: 10px; font-weight: bold; margin: 0 0 15px; color: #444; }
        .selector-periodo { display: flex; align-items: center; justify-content: center; gap: 10px; margin: 15px 0; padding: 12px; background: #f7f7f7; border: 1px solid #ccc; }
        .selector-periodo label { font-weight: bold; font-size: 13px; }
        .selector-periodo select { min-width: 220px; padding: 9px; border: 1px solid #aaa; border-radius: 5px; background: white; font-size: 13px; }
        .datos { border: 1px solid #777; padding: 10px; margin-bottom: 15px; }
        .datos-grid { display: grid; grid-template-columns: 1fr 1.5fr 1fr; gap: 8px 20px; font-size: 13px; }
        .dato { padding: 3px; }
        .dato strong { font-weight: bold; }
        .tabla-boleta { width: 100%; border-collapse: collapse; font-size: 11px; }
        .tabla-boleta th, .tabla-boleta td { border: 1px solid #555; padding: 7px 5px; }
        .tabla-boleta th { background: #e8e8e8; text-align: center; font-weight: bold; }
        .tabla-boleta td { text-align: center; }
        .tabla-boleta .materia { text-align: left; font-weight: bold; }
        .tabla-boleta .clave { text-align: left; white-space: nowrap; }
        .promedio { font-weight: bold; }
        .vacio { color: #777; }
        .estado-aprobado { color: #176b36; font-size: 9px; font-weight: bold; }
        .estado-reprobado { color: #a12626; font-size: 9px; font-weight: bold; }
        .estado-pendiente { color: #8a6500; font-size: 9px; font-weight: bold; }
        .resumen { margin-top: 15px; display: flex; justify-content: flex-end; }
        .promedio-general { border: 1px solid #555; padding: 10px 20px; font-size: 15px; font-weight: bold; }
        .observaciones { border: 1px solid #bbb; padding: 18px; margin-top: 15px; text-align: center; color: #555; font-size: 13px; }
        .firmas { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 35px; margin-top: 70px; text-align: center; font-size: 12px; align-items: end; }
        .sello { display: flex; justify-content: center; align-items: center; }
        .sello-espacio { width: 150px; height: 70px; border-bottom: 1px solid #333; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 8px; font-size: 10px; font-weight: bold; }
        .firma-linea { border-top: 1px solid #333; padding-top: 8px; }
        .acciones { display: flex; gap: 10px; margin-top: 25px; }
        .boton { border: none; border-radius: 5px; padding: 10px 16px; text-decoration: none; cursor: pointer; font-size: 14px; display: inline-block; }
        .regresar { background: #6c757d; color: white; }
        .imprimir { background: #198754; color: white; }
        @media (max-width: 700px) {
            body { padding: 8px; }
            .boleta { padding: 12px; overflow-x: auto; }
            .datos-grid { grid-template-columns: 1fr; }
            .selector-periodo { align-items: stretch; flex-direction: column; }
            .selector-periodo select { width: 100%; }
            .tabla-boleta { min-width: 650px; }
            .firmas { gap: 15px; font-size: 10px; }
        }
        @media print {
            @page { size: landscape; margin: 10mm; }
            body { background: white; padding: 0; }
            .boleta { max-width: none; border: none; padding: 5px; }
            .acciones, .selector-periodo { display: none !important; }
            .tabla-boleta { font-size: 9px; }
            .tabla-boleta th, .tabla-boleta td { padding: 5px 3px; }
            .firmas { margin-top: 45px; }
        }
    </style>
</head>
<body>
<div class="boleta">

    <div class="encabezado">
        <div class="institucion">
            <div class="gobierno">GOBIERNO DEL ESTADO DE YUCATÁN</div>
            <div class="cobay">COBAY</div>
            <div class="subtitulo">COLEGIO DE BACHILLERES DEL ESTADO DE YUCATÁN</div>
        </div>
    </div>

    <div class="titulo">BOLETA DE CALIFICACIONES</div>
    <div class="leyenda-respaldo">
        DOCUMENTO DE RESPALDO ACADÉMICO · NO SUSTITUYE LA BOLETA OFICIAL DE COBAY
    </div>

    {{-- SELECTOR DE PERIODO --}}
    <div class="selector-periodo">
        <form method="GET"
              action="{{ route('calificaciones.boleta', $alumno) }}"
              style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            <label for="ciclo_escolar_id">Consultar periodo escolar:</label>
            <select name="ciclo_escolar_id"
                    id="ciclo_escolar_id"
                    onchange="this.form.submit()"
                    @disabled($inscripciones->isEmpty())>
                @forelse($inscripciones as $item)
                    <option value="{{ $item->ciclo_escolar_id }}"
                            @selected((string) $periodoId === (string) $item->ciclo_escolar_id)>
                        {{ $item->cicloEscolar->nombre ?? 'Periodo sin nombre' }}
                        @if($item->grupo)
                            — {{ $item->grupo->nombre }}
                        @endif
                    </option>
                @empty
                    <option value="">Sin periodos registrados</option>
                @endforelse
            </select>
        </form>
    </div>

    {{-- DATOS DEL ALUMNO Y DE LA INSCRIPCION HISTORICA --}}
    <div class="datos">
        <div class="datos-grid">
            <div class="dato"><strong>Matrícula:</strong> {{ $alumno->matricula }}</div>
            <div class="dato"><strong>Alumno:</strong> {{ $alumno->nombres }} {{ $alumno->apellidos }}</div>
            <div class="dato"><strong>Grupo:</strong> {{ $inscripcion?->grupo?->nombre ?? 'Sin grupo' }}</div>
            <div class="dato"><strong>Plantel:</strong> CHICHIMILÁ</div>
            <div class="dato">
                <strong>Semestre:</strong>
                {{ $inscripcion?->grupo?->grado ? $inscripcion->grupo->grado . '°' : '—' }}
            </div>
            <div class="dato">
                <strong>Periodo escolar:</strong>
                {{ $inscripcion?->cicloEscolar?->nombre ?? 'Sin periodo seleccionado' }}
            </div>
        </div>
    </div>

    {{-- CALIFICACIONES DEL PERIODO SELECCIONADO --}}
    @if(!$inscripcion)
        <div class="observaciones">
            No se encontró una inscripción del alumno para el periodo seleccionado.
        </div>
    @elseif($asignaciones->isEmpty())
        <div class="observaciones">
            No hay materias asignadas al grupo de este alumno en el periodo seleccionado.
        </div>
    @else
        @php
            $parcial1 = $periodosEvaluacion->first(
                fn ($periodo) => strtolower(trim($periodo->nombre)) === 'parcial 1'
            );
            $parcial2 = $periodosEvaluacion->first(
                fn ($periodo) => strtolower(trim($periodo->nombre)) === 'parcial 2'
            );
            $parcial3 = $periodosEvaluacion->first(
                fn ($periodo) => strtolower(trim($periodo->nombre)) === 'parcial 3'
            );

            $promediosMaterias = [];
            $todasCompletas = true;
        @endphp

        <table class="tabla-boleta">
            <thead>
                <tr>
                    <th rowspan="2">CLAVE</th>
                    <th rowspan="2">ASIGNATURA</th>
                    <th colspan="3">PARCIALES</th>
                    <th rowspan="2">PROMEDIO FINAL</th>
                </tr>
                <tr>
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                </tr>
            </thead>
            <tbody>
                @foreach($asignaciones as $asignacion)
                    @php
                        $materia = $asignacion->materia;
                        $calificacionesMateria = $calificaciones->get(
                            $asignacion->id,
                            collect()
                        );

                        $cal1 = $parcial1 ? $calificacionesMateria->get($parcial1->id) : null;
                        $cal2 = $parcial2 ? $calificacionesMateria->get($parcial2->id) : null;
                        $cal3 = $parcial3 ? $calificacionesMateria->get($parcial3->id) : null;

                        $tieneCal1 = $cal1 !== null && $cal1->calificacion !== null;
                        $tieneCal2 = $cal2 !== null && $cal2->calificacion !== null;
                        $tieneCal3 = $cal3 !== null && $cal3->calificacion !== null;
                        $completa = $tieneCal1 && $tieneCal2 && $tieneCal3;

                        $final = null;

                        if ($completa) {
                            $final = (
                                (float) $cal1->calificacion +
                                (float) $cal2->calificacion +
                                (float) $cal3->calificacion
                            ) / 3;

                            $promediosMaterias[] = $final;
                        } else {
                            $todasCompletas = false;
                        }
                    @endphp

                    <tr>
                        <td class="clave">{{ $materia->clave ?? '—' }}</td>
                        <td class="materia">{{ $materia->nombre ?? 'Materia sin nombre' }}</td>
                        <td>
                            @if($tieneCal1)
                                {{ number_format((float) $cal1->calificacion, 0) }}
                            @else
                                <span class="vacio">—</span>
                            @endif
                        </td>
                        <td>
                            @if($tieneCal2)
                                {{ number_format((float) $cal2->calificacion, 0) }}
                            @else
                                <span class="vacio">—</span>
                            @endif
                        </td>
                        <td>
                            @if($tieneCal3)
                                {{ number_format((float) $cal3->calificacion, 0) }}
                            @else
                                <span class="vacio">—</span>
                            @endif
                        </td>
                        <td class="promedio">
                            @if($completa)
                                {{ number_format($final, 2) }}
                                <br>
                                @if($final >= 70)
                                    <span class="estado-aprobado">APROBATORIA</span>
                                @else
                                    <span class="estado-reprobado">REPROBATORIA</span>
                                @endif
                            @else
                                <span class="estado-pendiente">PENDIENTE</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- PROMEDIO GENERAL: SOLO CUANDO TODAS LAS MATERIAS ESTAN COMPLETAS --}}
        @if($todasCompletas && count($promediosMaterias) === $asignaciones->count())
            @php
                $promedioGeneral = array_sum($promediosMaterias) / count($promediosMaterias);
            @endphp
            <div class="resumen">
                <div class="promedio-general">
                    PROMEDIO GENERAL: {{ number_format($promedioGeneral, 2) }}
                </div>
            </div>
        @else
            <div class="resumen">
                <div class="promedio-general">PROMEDIO GENERAL: PENDIENTE</div>
            </div>
        @endif
    @endif

    {{-- FIRMAS Y SELLO --}}
    <div class="firmas">
        <div>
            <div class="firma-linea">RESPONSABLE DE CONTROL ESCOLAR</div>
        </div>
        <div class="sello">
            <div class="firma-linea">SELLO DEL PLANTEL</div>
        </div>
        <div>
            <div class="firma-linea">DIRECCIÓN DEL PLANTEL</div>
        </div>
    </div>

    {{-- BOTONES --}}
    <div class="acciones">
        <a href="{{ route('calificaciones.index') }}" class="boton regresar">
            Regresar
        </a>
        <button type="button" class="boton imprimir" onclick="window.print()">
            Imprimir / Guardar PDF
        </button>
    </div>

</div>
</body>
</html>
