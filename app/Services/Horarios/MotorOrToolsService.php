<?php

namespace App\Services\Horarios;

use App\Models\Grupo;
use App\Models\AsignacionMateria;
use App\Models\DisponibilidadDocente;
use App\Models\CargaAcademica;
use Carbon\Carbon;
use Symfony\Component\Process\Process;
use Throwable;

class MotorOrToolsService
{
    private const DOCENTES_EXCLUIDOS = [39, 47];

    public function probar(int $cicloEscolarId): array
    {
        try {
            // 1. Obtener los grupos del periodo.
            $grupos = Grupo::where('ciclo_escolar_id', $cicloEscolarId)
                ->get(['id', 'nombre'])
                ->map(fn ($grupo) => [
                    'id' => (int) $grupo->id,
                    'nombre' => $grupo->nombre,
                ])
                ->values()
                ->toArray();

            // 2. Obtener asignaciones y sus horas distribuidas.
            $registros = AsignacionMateria::with('distribucionesCarga')
                ->where('ciclo_escolar_id', $cicloEscolarId)
                ->whereNotIn('docente_id', self::DOCENTES_EXCLUIDOS)
                ->get();

            $asignaciones = $registros->map(function ($a) {
                return [
                    'id' => (int) $a->id,
                    'docente_id' => (int) $a->docente_id,
                    'materia_id' => (int) $a->materia_id,
                    'grupo_id' => (int) $a->grupo_id,
                    'horas_semanales' => (int) $a
                        ->distribucionesCarga
                        ->sum('horas_semanales'),
                ];
            })->values()->toArray();

            // 3. Obtener las cargas académicas oficiales.
            $cargasDocentes = CargaAcademica::where(
                'ciclo_escolar_id',
                $cicloEscolarId
            )
                ->whereNotIn('docente_id', self::DOCENTES_EXCLUIDOS)
                ->get(['docente_id', 'total_horas_oficiales'])
                ->map(fn ($carga) => [
                    'docente_id' => (int) $carga->docente_id,
                    'horas_oficiales' => (int) $carga->total_horas_oficiales,
                ])
                ->values()
                ->toArray();

            // 4. Obtener disponibilidades docentes.
            $disponibilidades = DisponibilidadDocente::where(
                'ciclo_escolar_id',
                $cicloEscolarId
            )
                ->whereNotIn('docente_id', self::DOCENTES_EXCLUIDOS)
                ->get()
                ->map(fn ($d) => [
                    'docente_id' => (int) $d->docente_id,
                    'dia' => $d->dia,
                    'hora_inicio' => Carbon::parse(
                        $d->hora_inicio
                    )->format('H:i'),
                    'hora_fin' => Carbon::parse(
                        $d->hora_fin
                    )->format('H:i'),
                ])
                ->values()
                ->toArray();

            // 5. Validar que existan datos.
            if (
                empty($grupos) ||
                empty($asignaciones) ||
                empty($cargasDocentes) ||
                empty($disponibilidades)
            ) {
                return [
                    'exito' => false,
                    'estado' => 'datos_incompletos',
                    'mensaje' => 'Faltan grupos, asignaciones, cargas oficiales o disponibilidades.',
                ];
            }
            
            // 6. Preparar información para Python.
            $datos = [
                'grupos' => $grupos,
                'asignaciones' => $asignaciones,
                'disponibilidades' => $disponibilidades,
                'cargas_docentes' => $cargasDocentes,
            ];

$datos = [
    'grupos' => $grupos,
    'asignaciones' => $asignaciones,
    'disponibilidades' => $disponibilidades,
    'cargas_docentes' => $cargasDocentes,
];

// Diagnosticar textos que no tengan UTF-8 válido.
$revisarUtf8 = function ($valor, $ruta = 'datos') use (&$revisarUtf8) {
    foreach ($valor as $clave => $contenido) {
        $ubicacion = $ruta . '.' . $clave;

        if (is_array($contenido)) {
            $error = $revisarUtf8($contenido, $ubicacion);

            if ($error !== null) {
                return $error;
            }
        } elseif (is_string($contenido) && !mb_check_encoding($contenido, 'UTF-8')) {
            return [
                'campo' => $ubicacion,
                'hexadecimal' => bin2hex($contenido),
            ];
        }
    }

    return null;
};

$errorUtf8 = $revisarUtf8($datos);

if ($errorUtf8 !== null) {
    return [
        'exito' => false,
        'estado' => 'utf8_invalido',
        'mensaje' => 'Se encontró un texto con codificación incorrecta.',
        'diagnostico' => $errorUtf8,
    ];
}

            // 7. Ejecutar el motor OR-Tools.
            $python = base_path(
                'motor_horarios/.venv/Scripts/python.exe'
            );

            $script = base_path(
                'motor_horarios/generar_horarios_continuos.py'
            );

            if (!file_exists($python) || !file_exists($script)) {
                return [
                    'exito' => false,
                    'estado' => 'archivo_no_encontrado',
                    'mensaje' => 'No se encontró Python o el motor OR-Tools.',
                ];
            }

            $proceso = new Process([$python, $script]);

            $proceso->setInput(json_encode(
                $datos,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            ));

            $proceso->setTimeout(60);
            $proceso->run();

            // 8. Recuperar el resultado JSON.
            $salida = trim($proceso->getOutput());

            if ($salida === '') {
                return [
                    'exito' => false,
                    'estado' => 'error_python',
                    'mensaje' => 'Python no devolvió ningún resultado.',
                    'error' => $proceso->getErrorOutput(),
                ];
            }

            $resultado = json_decode(
                $salida,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!is_array($resultado)) {
                throw new \RuntimeException(
                    'La respuesta de Python no tiene un formato válido.'
                );
            }

            $resultado['datos_enviados'] = [
                'grupos' => count($grupos),
                'asignaciones' => count($asignaciones),
                'disponibilidades' => count($disponibilidades),
                'cargas_docentes' => count($cargasDocentes),
            ];

            return $resultado;

        } catch (Throwable $e) {
    report($e);

    return [
        'exito' => false,
        'estado' => 'error',
        'tipo_error' => get_class($e),
        'mensaje' => $e->getMessage(),
        'archivo' => $e->getFile(),
        'linea' => $e->getLine(),
    ];
}
    }
}
