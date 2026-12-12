<?php

namespace App\Http\Controllers;

use App\Models\AsignacionMateria;
use App\Models\CargaAcademica;
use App\Models\CicloEscolar;
use App\Models\DisponibilidadDocente;
use App\Models\Grupo;
use App\Models\Horario;
use App\Models\Materia;
use App\Models\PropuestaHorario;
use App\Models\PropuestaHorarioDetalle;
use App\Services\Horarios\GeneradorHorarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class GeneradorHorarioController extends Controller
{
    private const DIAS = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
    ];

    private const INDICES_MATUTINOS = [
        '07:00' => 0,
        '07:50' => 1,
        '08:40' => 2,
        '10:00' => 3,
        '10:50' => 4,
        '11:40' => 5,
        '12:30' => 6,
        '13:20' => 7,
    ];

    /**
     * Mostrar el generador y diagnosticar el periodo seleccionado.
     */
   public function index(Request $request)
{
    /*
     * Obtener el único periodo escolar activo del sistema.
     * El generador no debe permitir seleccionar otro periodo mediante la URL.
     */
    $cicloActivo = CicloEscolar::with('cicloAnual')
        ->where('activo', true)
        ->orderByDesc('fecha_inicio')
        ->first();

    // El generador siempre trabaja con el periodo activo.
    $cicloSeleccionado = $cicloActivo;
    $cicloSeleccionadoId = $cicloActivo?->id;

    $diagnostico = [
        'grupos' => 0,
        'asignaciones' => 0,
        'cargas' => 0,
        'disponibilidades' => 0,
        'materias_carga' => 0,
        'materias_completas' => 0,
        'asignaciones_sin_distribucion' => 0,
        'horas_oficiales' => 0,
        'horas_distribuidas' => 0,
        'horas_pendientes' => 0,
        'horas_excedidas' => 0,
        'cargas_con_total_incorrecto' => 0,
        'distribuciones_inconsistentes' => 0,
        'materias_pendientes' => 0,
        'detalle_materias_pendientes' => [],
    ];

    $requisitos = [
        'periodo' => false,
        'grupos' => false,
        'asignaciones' => false,
        'cargas' => false,
        'distribucion' => false,
        'disponibilidades' => false,
    ];

    if ($cicloSeleccionado) {
        $cicloId = (int) $cicloSeleccionado->id;

        $diagnostico['grupos'] = Grupo::where(
            'ciclo_escolar_id',
            $cicloId
        )->count();

        $asignaciones = AsignacionMateria::with([
            'distribucionesCarga',
            'grupo',
            'materia',
            'docente',
        ])
            ->where('ciclo_escolar_id', $cicloId)
            ->get();

        $diagnostico['asignaciones'] = $asignaciones->count();

        /*
         * Materias activas del catálogo que todavía no están
         * incorporadas a una carga académica de este periodo.
         *
         * Agosto-enero: 1, 3 y 5.
         * Febrero-julio: 2, 4 y 6.
         */
        $semestresPeriodo = match ($cicloSeleccionado->periodo) {
            'Agosto-Diciembre',
            'Agosto-Enero' => [1, 3, 5],

            'Febrero-Junio',
            'Febrero-Julio' => [2, 4, 6],

            default => [],
        };

        if (!empty($semestresPeriodo)) {
            $materiasDelPeriodo = Materia::where('activa', true)
                ->whereIn('semestre', $semestresPeriodo)
                ->whereNotIn('id', function ($query) use ($cicloId) {
                    $query->select('cam.materia_id')
                        ->from('cargas_academicas_materias as cam')
                        ->join(
                            'cargas_academicas as ca',
                            'ca.id',
                            '=',
                            'cam.carga_academica_id'
                        )
                        ->where('ca.ciclo_escolar_id', $cicloId);
                })
                ->orderBy('semestre')
                ->orderBy('clave')
                ->get([
                    'id',
                    'clave',
                    'nombre',
                    'semestre',
                ]);

            $diagnostico['materias_pendientes'] =
                $materiasDelPeriodo->count();

            $diagnostico['detalle_materias_pendientes'] =
                $materiasDelPeriodo->map(function ($materia) {
                    return [
                        'clave' => $materia->clave,
                        'nombre' => $materia->nombre,
                        'semestre' => $materia->semestre,
                    ];
                })->toArray();
        }

        $diagnostico['asignaciones_sin_distribucion'] =
            $asignaciones->filter(function ($asignacion) {
                return $asignacion->distribucionesCarga->isEmpty();
            })->count();

        $cargas = CargaAcademica::with([
            'materias.distribuciones.asignacionMateria',
        ])
            ->where('ciclo_escolar_id', $cicloId)
            ->get();

        $diagnostico['cargas'] = $cargas->count();

        foreach ($cargas as $carga) {
            $totalMateriasCarga = 0;

            foreach ($carga->materias as $materiaCarga) {
                $oficiales = (int) $materiaCarga->horas_oficiales;

                $distribuidas = (int) $materiaCarga
                    ->distribuciones
                    ->sum('horas_semanales');

                $totalMateriasCarga += $oficiales;

                $diagnostico['materias_carga']++;
                $diagnostico['horas_oficiales'] += $oficiales;
                $diagnostico['horas_distribuidas'] += $distribuidas;

                $diagnostico['horas_pendientes'] += max(
                    0,
                    $oficiales - $distribuidas
                );

                $diagnostico['horas_excedidas'] += max(
                    0,
                    $distribuidas - $oficiales
                );

                if ($oficiales > 0 && $oficiales === $distribuidas) {
                    $diagnostico['materias_completas']++;
                }

                foreach ($materiaCarga->distribuciones as $distribucion) {
                    $asignacion = $distribucion->asignacionMateria;

                    if (
                        !$asignacion ||
                        (int) $asignacion->docente_id !== (int) $carga->docente_id ||
                        (int) $asignacion->materia_id !== (int) $materiaCarga->materia_id ||
                        (int) $asignacion->ciclo_escolar_id !== (int) $carga->ciclo_escolar_id ||
                        !$asignacion->grupo ||
                        (int) $asignacion->grupo->ciclo_escolar_id !== $cicloId
                    ) {
                        $diagnostico['distribuciones_inconsistentes']++;
                    }
                }
            }

            if ($totalMateriasCarga !== (int) $carga->total_horas_oficiales) {
                $diagnostico['cargas_con_total_incorrecto']++;
            }
        }

        $diagnostico['disponibilidades'] =
            DisponibilidadDocente::where(
                'ciclo_escolar_id',
                $cicloId
            )->count();

        $requisitos['periodo'] = true;
        $requisitos['grupos'] = $diagnostico['grupos'] > 0;
        $requisitos['asignaciones'] = $diagnostico['asignaciones'] > 0;
        $requisitos['cargas'] = $diagnostico['cargas'] > 0;

        $requisitos['distribucion'] =
            $diagnostico['materias_carga'] > 0
            && $diagnostico['materias_completas'] === $diagnostico['materias_carga']
            && $diagnostico['horas_pendientes'] === 0
            && $diagnostico['horas_excedidas'] === 0
            && $diagnostico['asignaciones_sin_distribucion'] === 0
            && $diagnostico['cargas_con_total_incorrecto'] === 0
            && $diagnostico['distribuciones_inconsistentes'] === 0;

        $requisitos['disponibilidades'] =
            $diagnostico['disponibilidades'] > 0;
    }

    $propuestas = PropuestaHorario::with('cicloEscolar')
        ->when(
            $cicloSeleccionado,
            function ($query) use ($cicloSeleccionado) {
                $query->where(
                    'ciclo_escolar_id',
                    $cicloSeleccionado->id
                );
            },
            function ($query) {
                $query->whereRaw('1 = 0');
            }
        )
        ->orderByDesc('created_at')
        ->get();

    $puedeGenerar = $cicloSeleccionado !== null
        && !in_array(false, $requisitos, true);

    return view('horarios.generador.index', compact(
        'cicloActivo',
        'cicloSeleccionado',
        'cicloSeleccionadoId',
        'propuestas',
        'diagnostico',
        'requisitos',
        'puedeGenerar'
    ));
}

    /**
     * Generar una propuesta parcial.
     */
    public function generarParcial(
        Request $request,
        GeneradorHorarioService $generador
    ) {
        return $this->ejecutarGeneracion(
            $request,
            $generador,
            'parcial'
        );
    }

    /**
     * Generar una propuesta completa.
     */
    public function generarCompleta(
        Request $request,
        GeneradorHorarioService $generador
    ) {
        return $this->ejecutarGeneracion(
            $request,
            $generador,
            'completa'
        );
    }

    /**
     * Ejecutar la generación.
     */
    private function ejecutarGeneracion(
        Request $request,
        GeneradorHorarioService $generador,
        string $tipo
    ) {
       /*
 * Obtener exclusivamente el periodo de trabajo activo.
 * No confiar en el periodo enviado desde el formulario.
 */
$periodoActivo = CicloEscolar::where('activo', true)->first();

if (!$periodoActivo) {
    return redirect()
        ->route('horarios.generador')
        ->with('error', 'No existe un periodo escolar activo. Activa un periodo para generar horarios.');
}

$cicloId = (int) $periodoActivo->id;

        $grupos = Grupo::where(
            'ciclo_escolar_id',
            $cicloId
        )->count();

        $asignaciones = AsignacionMateria::where(
            'ciclo_escolar_id',
            $cicloId
        )->count();

        $disponibilidades = DisponibilidadDocente::where(
            'ciclo_escolar_id',
            $cicloId
        )->count();

        if (
            $grupos === 0 ||
            $asignaciones === 0 ||
            $disponibilidades === 0
        ) {
            return redirect()
                ->route('horarios.generador', [
                    'ciclo_escolar_id' => $cicloId,
                ])
                ->with(
                    'error',
                    'Se necesitan grupos, asignaciones y disponibilidades docentes para generar una propuesta.'
                );
        }

        if ($tipo === 'completa') {
            [$valido, $mensaje] = $this->validarCargaCompleta(
                $cicloId
            );

            if (!$valido) {
                return redirect()
                    ->route('horarios.generador', [
                        'ciclo_escolar_id' => $cicloId,
                    ])
                    ->with('error', $mensaje);
            }
        }

        try {
            $resultado = $generador->generarPropuesta(
                $cicloId,
                $tipo
            );

            if (!$resultado['exito']) {
                return redirect()
                    ->route('horarios.generador', [
                        'ciclo_escolar_id' => $cicloId,
                    ])
                    ->with('error', $resultado['mensaje'])
                    ->with(
                        'pendientes_generacion',
                        $resultado['pendientes'] ?? []
                    );
            }

            return redirect()
                ->route('horarios.generador', [
                    'ciclo_escolar_id' => $cicloId,
                ])
                ->with('success', $resultado['mensaje'])
                ->with(
                    'pendientes_generacion',
                    $resultado['pendientes'] ?? []
                );

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('horarios.generador', [
                    'ciclo_escolar_id' => $cicloId,
                ])
                ->with(
                    'error',
                    'Ocurrió un error al generar la propuesta. No se modificaron los horarios definitivos.'
                );
        }
    }

    /**
     * Validar que toda la carga académica registrada
     * esté distribuida correctamente.
     *
     * Solo valida las cargas registradas para el periodo.
     * No exige que todo el catálogo de materias esté asignado.
     */
    private function validarCargaCompleta(int $cicloId): array
    {
        $cargas = CargaAcademica::with([
            'materias.distribuciones.asignacionMateria.grupo',
            'materias.distribuciones.asignacionMateria.materia',
            'materias.distribuciones.asignacionMateria.docente',
        ])
            ->where('ciclo_escolar_id', $cicloId)
            ->get();

        if ($cargas->isEmpty()) {
            return [
                false,
                'No existen cargas académicas registradas para este periodo.',
            ];
        }

        $asignaciones = AsignacionMateria::with([
            'distribucionesCarga',
            'grupo',
            'materia',
            'docente',
        ])
            ->where('ciclo_escolar_id', $cicloId)
            ->get();

        if ($asignaciones->isEmpty()) {
            return [
                false,
                'No existen asignaciones de materias para este periodo.',
            ];
        }

        foreach ($asignaciones as $asignacion) {
            if ($asignacion->distribucionesCarga->isEmpty()) {
                return [
                    false,
                    'Existe una asignación sin distribución de horas.',
                ];
            }

            if (
                !$asignacion->grupo ||
                !$asignacion->materia ||
                !$asignacion->docente ||
                (int) $asignacion->grupo->ciclo_escolar_id !== $cicloId
            ) {
                return [
                    false,
                    'Existe una asignación con información incompleta o perteneciente a otro periodo.',
                ];
            }
        }

        foreach ($cargas as $carga) {
            $totalOficial = 0;

            if ($carga->materias->isEmpty()) {
                return [
                    false,
                    'Existe una carga académica sin materias registradas.',
                ];
            }

            foreach ($carga->materias as $materiaCarga) {
                $oficiales = (int) $materiaCarga->horas_oficiales;

                if ($oficiales <= 0) {
                    return [
                        false,
                        'Existe una materia sin horas oficiales válidas.',
                    ];
                }

                $totalOficial += $oficiales;

                $totalDistribuido = (int) $materiaCarga
                    ->distribuciones
                    ->sum('horas_semanales');

                if ($totalDistribuido !== $oficiales) {
                    return [
                        false,
                        'La materia ' .
                        ($materiaCarga->materia->nombre ?? '') .
                        ' no tiene distribuidas todas sus horas oficiales.',
                    ];
                }

                foreach ($materiaCarga->distribuciones as $distribucion) {
                    $asignacion = $distribucion->asignacionMateria;

                    if (
                        !$asignacion ||
                        !$asignacion->grupo ||
                        !$asignacion->materia ||
                        !$asignacion->docente ||
                        (int) $asignacion->docente_id !== (int) $carga->docente_id ||
                        (int) $asignacion->materia_id !== (int) $materiaCarga->materia_id ||
                        (int) $asignacion->ciclo_escolar_id !== $cicloId ||
                        (int) $asignacion->grupo->ciclo_escolar_id !== $cicloId ||
                        (int) $distribucion->horas_semanales <= 0
                    ) {
                        return [
                            false,
                            'Existe una distribución de carga inconsistente.',
                        ];
                    }
                }
            }

            if (
                $totalOficial !==
                (int) $carga->total_horas_oficiales
            ) {
                return [
                    false,
                    'El total de horas oficiales no coincide con la suma de las materias.',
                ];
            }
        }

        return [true, 'La carga académica registrada está completa.'];
    }

    /**
     * Aplicar una propuesta completa.
     */
    public function aplicar(
        Request $request,
        PropuestaHorario $propuesta,
        GeneradorHorarioService $generador
    ) {
        $cicloId = (int) $propuesta->ciclo_escolar_id;

        try {
            DB::transaction(function () use (
                $propuesta,
                $cicloId,
                $generador
            ) {
                $propuestaBloqueada = PropuestaHorario::whereKey(
                    $propuesta->id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $periodo = CicloEscolar::whereKey($cicloId)
                    ->where('activo', true)
                    ->lockForUpdate()
                    ->first();

                if (!$periodo) {
                    throw ValidationException::withMessages([
                        'periodo' => 'El periodo está inactivo.',
                    ]);
                }

                /*
                 * Volver a comprobar la carga académica registrada
                 * antes de modificar los horarios definitivos.
                 */
                [$cargaValida, $mensajeCarga] = $this->validarCargaCompleta(
                    $cicloId
                );

                if (!$cargaValida) {
                    throw ValidationException::withMessages([
                        'carga_academica' => $mensajeCarga,
                    ]);
                }

                if ($propuestaBloqueada->estado !== 'completa') {
                    throw ValidationException::withMessages([
                        'propuesta' => 'Solo se pueden aplicar propuestas completas.',
                    ]);
                }

                if (
                    (int) $propuestaBloqueada->bloques_asignados !==
                    (int) $propuestaBloqueada->total_bloques
                ) {
                    throw ValidationException::withMessages([
                        'propuesta' => 'La propuesta no tiene todos sus bloques asignados.',
                    ]);
                }

                $detalles = PropuestaHorarioDetalle::with([
                    'asignacionMateria.docente',
                    'asignacionMateria.materia',
                    'asignacionMateria.grupo',
                    'asignacionMateria.distribucionesCarga',
                ])
                    ->where(
                        'propuesta_horario_id',
                        $propuestaBloqueada->id
                    )
                    ->get();

                if ($detalles->isEmpty()) {
                    throw ValidationException::withMessages([
                        'propuesta' => 'La propuesta no contiene detalles.',
                    ]);
                }

                $clasesValidadas = [];
                $bloquesContabilizados = 0;
                $bloquesPorAsignacion = [];

                foreach ($detalles as $detalle) {
                    $asignacion = $detalle->asignacionMateria;

                    if (
                        !$asignacion ||
                        (int) $asignacion->ciclo_escolar_id !== $cicloId ||
                        in_array((int) ($asignacion->docente_id ?? 0), [39, 47], true) ||
                        !$asignacion->docente ||
                        !$asignacion->materia ||
                        !$asignacion->grupo ||
                        (int) $asignacion->grupo->ciclo_escolar_id !== $cicloId
                    ) {
                        throw ValidationException::withMessages([
                            'propuesta' => 'Una asignación no corresponde al periodo o tiene información incompleta.',
                        ]);
                    }

                    $dia = $detalle->dia;
                    $inicio = substr($detalle->hora_inicio, 0, 5);
                    $fin = substr($detalle->hora_fin, 0, 5);

                    if (!in_array($dia, self::DIAS, true)) {
                        throw ValidationException::withMessages([
                            'propuesta' => 'La propuesta contiene un día no permitido.',
                        ]);
                    }

                    $esVespertino =
                        $inicio === '16:00' &&
                        $fin === '17:40';

                    if (
                        !$esVespertino &&
                        !$generador->bloqueValido($inicio, $fin)
                    ) {
                        throw ValidationException::withMessages([
                            'propuesta' => 'La propuesta contiene un bloque horario no permitido.',
                        ]);
                    }

                    /*
                     * Cada docente debe tener disponibilidad
                     * para cubrir el intervalo completo.
                     */
                    $disponible = DisponibilidadDocente::where(
                        'docente_id',
                        $asignacion->docente_id
                    )
                        ->where('ciclo_escolar_id', $cicloId)
                        ->where('dia', $dia)
                        ->where('hora_inicio', '<=', $inicio)
                        ->where('hora_fin', '>=', $fin)
                        ->exists();

                    if (!$disponible) {
                        throw ValidationException::withMessages([
                            'propuesta' => 'El docente ' .
                                $asignacion->docente->nombres . ' ' .
                                $asignacion->docente->apellidos .
                                ' no tiene disponibilidad para ' .
                                $dia . ' de ' . $inicio . ' a ' . $fin . '.',
                        ]);
                    }

                    $cantidadBloques = $esVespertino ? 2 : 1;

                    $bloquesContabilizados += $cantidadBloques;

                    $asignacionId = (int) $asignacion->id;

                    $bloquesPorAsignacion[$asignacionId] =
                        ($bloquesPorAsignacion[$asignacionId] ?? 0)
                        + $cantidadBloques;

                    $clase = [
                        'asignacion_materia_id' => $asignacionId,
                        'docente_id' => (int) $asignacion->docente_id,
                        'materia_id' => (int) $asignacion->materia_id,
                        'grupo_id' => (int) $asignacion->grupo_id,
                        'semestre' => (int) $asignacion->materia->semestre,
                        'grupo' => $asignacion->grupo->nombre,
                        'ciclo_escolar_id' => (int) $asignacion->ciclo_escolar_id,
                        'dia' => $dia,
                        'hora_inicio' => $inicio,
                        'hora_fin' => $fin,
                    ];

                    foreach ($clasesValidadas as $anterior) {
                        if (
                            $anterior['dia'] !== $clase['dia'] ||
                            $clase['hora_inicio'] >= $anterior['hora_fin'] ||
                            $clase['hora_fin'] <= $anterior['hora_inicio']
                        ) {
                            continue;
                        }

                        // Un grupo nunca puede tener dos clases simultáneas.
                        if (
                            $anterior['grupo_id'] === $clase['grupo_id']
                        ) {
                            throw ValidationException::withMessages([
                                'propuesta' => 'Se detectó un empalme para un mismo grupo.',
                            ]);
                        }

                        // La única excepción es la sesión compartida autorizada.
                        if (
                            $anterior['docente_id'] === $clase['docente_id']
                        ) {
                            if (
                                !$generador->sonAsignacionesCompartidas(
                                    $anterior,
                                    $clase
                                ) ||
                                $anterior['hora_inicio'] !== $clase['hora_inicio'] ||
                                $anterior['hora_fin'] !== $clase['hora_fin']
                            ) {
                                throw ValidationException::withMessages([
                                    'propuesta' => 'Se detectó un empalme no autorizado para un docente.',
                                ]);
                            }
                        }
                    }

                    $clasesValidadas[] = $clase;
                }

                /*
                 * Comprobar que el conteo de detalles coincide
                 * con el total de bloques registrados.
                 */
                if (
                    $bloquesContabilizados !==
                    (int) $propuestaBloqueada->bloques_asignados
                ) {
                    throw ValidationException::withMessages([
                        'propuesta' => 'El conteo de bloques no coincide con los detalles.',
                    ]);
                }

                /*
                 * Todas las asignaciones registradas del periodo
                 * deben aparecer con exactamente sus horas distribuidas.
                 */
                // Erick (39) y Alexander (47) se administran manualmente.
                // La propuesta automática solo debe cubrir a los docentes matutinos.
                $asignacionesPeriodo = AsignacionMateria::with(
                    'distribucionesCarga'
                )
                    ->where('ciclo_escolar_id', $cicloId)
                    ->whereNotIn('docente_id', [39, 47])
                    ->get();

                foreach ($asignacionesPeriodo as $asignacion) {
                    $horasEsperadas = (int) $asignacion
                        ->distribucionesCarga
                        ->sum('horas_semanales');

                    $horasProgramadas =
                        $bloquesPorAsignacion[$asignacion->id] ?? 0;

                    if (
                        $horasEsperadas <= 0 ||
                        $horasProgramadas !== $horasEsperadas
                    ) {
                        throw ValidationException::withMessages([
                            'propuesta' => 'Una o más asignaciones no tienen todos sus bloques semanales.',
                        ]);
                    }
                }

                $totalEsperado = $asignacionesPeriodo->sum(
                    function ($asignacion) {
                        return (int) $asignacion
                            ->distribucionesCarga
                            ->sum('horas_semanales');
                    }
                );

                if ($totalEsperado !== $bloquesContabilizados) {
                    throw ValidationException::withMessages([
                        'propuesta' => 'El total de bloques no coincide con las horas distribuidas.',
                    ]);
                }
                 
/*
 * Validación independiente final antes de modificar
 * los horarios definitivos del periodo.
 */

// Recuperar las asignaciones y disponibilidades actuales.
$asignacionesParaValidar = $generador->obtenerMateriasParaGenerar(
    $cicloId
);

// Preparar los detalles con el formato que requiere ValidadorHorario.
$detallesParaValidar = array_map(
    function ($clase) {
        $esVespertino =
            $clase['hora_inicio'] === '16:00' &&
            $clase['hora_fin'] === '17:40';

        return [
            'asignacion_materia_id' => $clase['asignacion_materia_id'],
            'docente_id' => $clase['docente_id'],
            'materia_id' => $clase['materia_id'],
            'grupo_id' => $clase['grupo_id'],
            'dia' => $clase['dia'],
            'hora_inicio' => $clase['hora_inicio'],
            'hora_fin' => $clase['hora_fin'],
            'bloques' => $esVespertino ? 2 : 1,
        ];
    },
    $clasesValidadas
);

// Ejecutar todas las reglas del validador independiente.
$validador = app(\App\Services\Horarios\ValidadorHorario::class);

$validacionFinal = $validador->validar(
    $detallesParaValidar,
    $asignacionesParaValidar,
    true
);

// No permitir continuar si existe cualquier error.
if (!$validacionFinal['valido']) {
    throw ValidationException::withMessages([
        'validacion_horario' =>
            'La propuesta no superó la validación final: ' .
            implode(' | ', $validacionFinal['errores']),
    ]);
}

// Confirmar nuevamente que se contabilizaron los 246 bloques.
if (
    (int) $validacionFinal['total_bloques'] !==
    (int) $propuestaBloqueada->total_bloques
) {
    throw ValidationException::withMessages([
        'validacion_horario' =>
            'El total validado no coincide con los bloques de la propuesta.',
    ]);
}

                /*
                 * Validar que ningún grupo tenga más de dos
                 * bloques consecutivos de la misma materia.
                 */
                $this->validarBloquesConsecutivos(
                    $clasesValidadas
                );

                /*
                 * Eliminar únicamente los horarios del periodo
                 * correspondiente a esta propuesta.
                 */
                Horario::whereHas(
                    'asignacionMateria',
                    function ($query) use ($cicloId) {
                        $query->where(
                            'ciclo_escolar_id',
                            $cicloId
                        )->whereNotIn('docente_id', [39, 47]);
                    }
                )->delete();

                /*
                 * Guardar los horarios definitivos.
                 */
                foreach ($detalles as $detalle) {
                    Horario::create([
                        'asignacion_materia_id' =>
                            $detalle->asignacion_materia_id,
                        'dia' => $detalle->dia,
                        'hora_inicio' => $detalle->hora_inicio,
                        'hora_fin' => $detalle->hora_fin,
                    ]);
                }

                $propuestaBloqueada->update([
                    'estado' => 'aplicada',
                ]);
            });

            return redirect()
                ->route('horarios.generador', [
                    'ciclo_escolar_id' => $cicloId,
                ])
                ->with(
                    'success',
                    'La propuesta matutina se aplicó correctamente. Los horarios manuales de Erick y Alexander se conservaron.'
                );

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('horarios.generador', [
                    'ciclo_escolar_id' => $cicloId,
                ])
                ->with(
                    'error',
                    'No fue posible aplicar la propuesta. La operación fue cancelada y los horarios anteriores se conservaron.'
                );
        }
    }

    /**
     * Validar que no existan más de dos bloques consecutivos
     * de la misma materia para un mismo grupo.
     */
    private function validarBloquesConsecutivos(
        array $clases
    ): void {
        $grupos = [];

        foreach ($clases as $clase) {
            $inicio = $clase['hora_inicio'];

            // Las sesiones vespertinas no se evalúan como bloques matutinos.
            if (!isset(self::INDICES_MATUTINOS[$inicio])) {
                continue;
            }

            $clave = implode('|', [
                $clase['grupo_id'],
                $clase['materia_id'],
                $clase['dia'],
            ]);

            $grupos[$clave][] = self::INDICES_MATUTINOS[$inicio];
        }

        foreach ($grupos as $indices) {
            $indices = array_values(array_unique($indices));
            sort($indices);

            $consecutivos = 0;
            $anterior = null;

            foreach ($indices as $indice) {
                /*
                 * El descanso ocurre entre los índices 2 y 3.
                 * Por eso no se consideran consecutivos.
                 */
                $hayDescanso = (
                    $anterior === 2 &&
                    $indice === 3
                );

                if (
                    $anterior !== null &&
                    $indice === $anterior + 1 &&
                    !$hayDescanso
                ) {
                    $consecutivos++;
                } else {
                    $consecutivos = 1;
                }

                if ($consecutivos > 2) {
                    throw ValidationException::withMessages([
                        'propuesta' => 'Se detectaron más de dos bloques consecutivos de la misma materia para un grupo.',
                    ]);
                }

                $anterior = $indice;
            }
        }
    }
}
