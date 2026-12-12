<?php

namespace App\Services\Horarios;

use App\Models\AsignacionMateria;
use App\Models\DisponibilidadDocente;
use App\Models\PropuestaHorario;
use App\Models\PropuestaHorarioDetalle;
use Illuminate\Support\Facades\DB;
use App\Services\Horarios\ValidadorHorario;

class GeneradorHorarioService
{
    private const DOCENTE_ERICK_ID = 39;
    private const DOCENTE_ALEXANDER_ID = 47;
    private const MAX_NODOS_BUSQUEDA = 120000;
    private const MAX_NODOS_GENERACION_OPCIONES = 500000;
    private const MAX_NODOS_OPCIONES_POR_TAREA = 12000;

    /** Indica que la búsqueda terminó por alcanzar su presupuesto. */
    private bool $busquedaIncompleta = false;

    /** Registra la tarea que agotó el presupuesto global de generación de opciones. */
    private ?array $diagnosticoGeneracionOpciones = null;

    /** Límite temporal de nodos para la búsqueda parcial de una tarea. */
    private ?int $limiteNodosTarea = null;

    /** Mejor solución completa encontrada durante la búsqueda compacta. */
    private ?array $mejorSolucionCompacta = null;

    /** Puntuación lexicográfica de la mejor solución completa. */
    private ?array $mejorPuntajeCompactacion = null;

    /** Se activa al encontrar una solución completa con cero huecos internos. */
    private bool $solucionSinHuecosEncontrada = false;

    private const DIAS = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
    ];

    private const BLOQUES = [
        ['inicio' => '07:00', 'fin' => '07:50'],
        ['inicio' => '07:50', 'fin' => '08:40'],
        ['inicio' => '08:40', 'fin' => '09:30'],
        ['inicio' => '10:00', 'fin' => '10:50'],
        ['inicio' => '10:50', 'fin' => '11:40'],
        ['inicio' => '11:40', 'fin' => '12:30'],
        ['inicio' => '12:30', 'fin' => '13:20'],
        ['inicio' => '13:20', 'fin' => '14:10'],
    ];

    private const BLOQUES_VESPERTINOS = [
        ['inicio' => '16:00', 'fin' => '16:50'],
        ['inicio' => '16:50', 'fin' => '17:40'],
    ];

    public function obtenerBloquesDelDia(): array
    {
        return self::BLOQUES;
    }

    public function obtenerBloquesVespertinos(): array
    {
        return self::BLOQUES_VESPERTINOS;
    }

    public function obtenerSesionesVespertinas(): array
    {
        $sesiones = [];

        foreach (self::DIAS as $dia) {
            $sesiones[] = [
                'dia' => $dia,
                'jornada' => 'vespertina',
                'indice_inicio' => 100,
                'indice_fin' => 101,
                'hora_inicio' => '16:00',
                'hora_fin' => '17:40',
                'bloques' => 2,
            ];
        }

        return $sesiones;
    }

    public function obtenerBloquesSemanales(): array
    {
        $horarios = [];

        foreach (self::DIAS as $dia) {
            foreach (self::BLOQUES as $indice => $bloque) {
                $horarios[] = [
                    'dia' => $dia,
                    'jornada' => 'matutina',
                    'indice' => $indice,
                    'hora_inicio' => $bloque['inicio'],
                    'hora_fin' => $bloque['fin'],
                ];
            }

            foreach (self::BLOQUES_VESPERTINOS as $indice => $bloque) {
                $horarios[] = [
                    'dia' => $dia,
                    'jornada' => 'vespertina',
                    'indice' => 100 + $indice,
                    'hora_inicio' => $bloque['inicio'],
                    'hora_fin' => $bloque['fin'],
                ];
            }
        }

        return $horarios;
    }

    public function bloqueValido(
        string $horaInicio,
        string $horaFin
    ): bool {
        $todosLosBloques = array_merge(
            self::BLOQUES,
            self::BLOQUES_VESPERTINOS
        );

        foreach ($todosLosBloques as $bloque) {
            if (
                $bloque['inicio'] === substr($horaInicio, 0, 5) &&
                $bloque['fin'] === substr($horaFin, 0, 5)
            ) {
                return true;
            }
        }

        return false;
    }

    public function docenteDisponible(
        int $docenteId,
        int $cicloEscolarId,
        string $dia,
        string $horaInicio,
        string $horaFin
    ): bool {
        return DisponibilidadDocente::where(
            'docente_id',
            $docenteId
        )
            ->where('ciclo_escolar_id', $cicloEscolarId)
            ->where('dia', $dia)
            ->where('hora_inicio', '<=', $horaInicio)
            ->where('hora_fin', '>=', $horaFin)
            ->exists();
    }

    public function docenteTieneEmpalme(
        array $propuesta,
        int $docenteId,
        string $dia,
        string $horaInicio,
        string $horaFin
    ): bool {
        foreach ($propuesta as $clase) {
            if (
                (int) $clase['docente_id'] !== $docenteId ||
                $clase['dia'] !== $dia
            ) {
                continue;
            }

            $seCruzan =
                $horaInicio < $clase['hora_fin'] &&
                $horaFin > $clase['hora_inicio'];

            if (!$seCruzan) {
                continue;
            }

            // La excepción compartida se valida en el método
            // que comprueba las asignaciones de una misma sesión.
            return true;
        }

        return false;
    }

    public function grupoTieneEmpalme(
        array $propuesta,
        int $grupoId,
        string $dia,
        string $horaInicio,
        string $horaFin
    ): bool {
        foreach ($propuesta as $clase) {
            if (
                (int) $clase['grupo_id'] !== $grupoId ||
                $clase['dia'] !== $dia
            ) {
                continue;
            }

            $seCruzan =
                $horaInicio < $clase['hora_fin'] &&
                $horaFin > $clase['hora_inicio'];

            if ($seCruzan) {
                return true;
            }
        }

        return false;
    }

    public function superaBloquesConsecutivos(
        array $propuesta,
        int $grupoId,
        int $materiaId,
        string $dia,
        int $indiceBloque
    ): bool {
        $bloquesOcupados = [];

        foreach ($propuesta as $clase) {
            if (
                (int) $clase['grupo_id'] === $grupoId &&
                (int) $clase['materia_id'] === $materiaId &&
                $clase['dia'] === $dia &&
                (int) $clase['indice'] < 100
            ) {
                $bloquesOcupados[] = (int) $clase['indice'];
            }
        }

        $bloquesOcupados[] = $indiceBloque;

        $bloquesOcupados = array_unique($bloquesOcupados);
        sort($bloquesOcupados);

        $consecutivos = 0;
        $anterior = null;

        foreach ($bloquesOcupados as $indice) {
            $hayDescanso = $anterior === 2 && $indice === 3;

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
                return true;
            }

            $anterior = $indice;
        }

        return false;
    }

    public function sonAsignacionesCompartidas(
        array $asignacionA,
        array $asignacionB
    ): bool {
        if (
            (int) $asignacionA['docente_id'] !== self::DOCENTE_ERICK_ID ||
            (int) $asignacionB['docente_id'] !== self::DOCENTE_ERICK_ID
        ) {
            return false;
        }

        if (
            (int) $asignacionA['asignacion_materia_id'] ===
            (int) $asignacionB['asignacion_materia_id']
        ) {
            return false;
        }

        if (
            (int) $asignacionA['materia_id'] !==
            (int) $asignacionB['materia_id']
        ) {
            return false;
        }

        if (
            (int) $asignacionA['semestre'] !==
            (int) $asignacionB['semestre']
        ) {
            return false;
        }

        if (
            (int) $asignacionA['ciclo_escolar_id'] !==
            (int) $asignacionB['ciclo_escolar_id']
        ) {
            return false;
        }

        $semestre = (int) $asignacionA['semestre'];

        if (!in_array($semestre, [1, 3, 5], true)) {
            return false;
        }

        $grupoA = strtoupper(trim($asignacionA['grupo'] ?? ''));
        $grupoB = strtoupper(trim($asignacionB['grupo'] ?? ''));

        $parejaA = $semestre . 'A';
        $parejaB = $semestre . 'B';

        return (
            $grupoA === $parejaA &&
            $grupoB === $parejaB
        ) || (
            $grupoA === $parejaB &&
            $grupoB === $parejaA
        );
    }

    public function obtenerMateriasParaGenerar(
        int $cicloEscolarId
    ): array {
        // La generación automática se limita al turno matutino.
        // Erick (39) y Alexander (47) se programan manualmente y no deben
        // formar parte de las tareas, del total de bloques ni de la validación
        // de una propuesta automática.
        $asignaciones = AsignacionMateria::with([
            'docente',
            'materia',
            'grupo',
            'distribucionesCarga',
        ])
            ->where('ciclo_escolar_id', $cicloEscolarId)
            ->whereNotIn('docente_id', [self::DOCENTE_ERICK_ID, self::DOCENTE_ALEXANDER_ID])
            ->get();

        $disponibilidades = DisponibilidadDocente::where(
            'ciclo_escolar_id',
            $cicloEscolarId
        )
            ->get()
            ->groupBy('docente_id');

        $materias = [];

        foreach ($asignaciones as $asignacion) {
            $horasSemanales = (int) $asignacion
                ->distribucionesCarga
                ->sum('horas_semanales');

            $disponibilidadDocente = $disponibilidades->get(
                $asignacion->docente_id,
                collect()
            );

            $materias[] = [
                'asignacion_materia_id' => $asignacion->id,
                'docente_id' => $asignacion->docente_id,
                'docente' => $asignacion->docente
                    ? $asignacion->docente->nombres . ' ' .
                        $asignacion->docente->apellidos
                    : null,
                'materia_id' => $asignacion->materia_id,
                'materia' => $asignacion->materia?->nombre,
                'semestre' => $asignacion->materia?->semestre,
                'grupo_id' => $asignacion->grupo_id,
                'grupo' => $asignacion->grupo?->nombre,
                'grado' => $asignacion->grupo?->grado,
                'ciclo_escolar_id' => $asignacion->ciclo_escolar_id,
                'horas_semanales' => $horasSemanales,
                'disponibilidades' => $disponibilidadDocente
                    ->map(function ($disponibilidad) {
                        return [
                            'dia' => $disponibilidad->dia,
                            'hora_inicio' => $disponibilidad->hora_inicio,
                            'hora_fin' => $disponibilidad->hora_fin,
                        ];
                    })
                    ->values()
                    ->toArray(),
            ];
        }

        return $materias;
    }

/**
 * Ejecuta una prueba completa de distribución en memoria.
 *
 * No guarda propuestas.
 * No modifica propuestas existentes.
 * No modifica la tabla horarios.
 */
public function probarDistribucionEnMemoria(
    int $cicloEscolarId
): array {
    $periodoActivo = \App\Models\CicloEscolar::whereKey(
        $cicloEscolarId
    )
        ->where('activo', true)
        ->exists();

    if (!$periodoActivo) {
        return [
            'exito' => false,
            'mensaje' => 'El periodo no existe o está inactivo.',
            'total_bloques' => 0,
            'bloques_asignados' => 0,
            'pendientes' => [],
            'validacion' => null,
        ];
    }

    $asignaciones = $this->obtenerMateriasParaGenerar(
        $cicloEscolarId
    );

    if (empty($asignaciones)) {
        return [
            'exito' => false,
            'mensaje' => 'No existen asignaciones para este periodo.',
            'total_bloques' => 0,
            'bloques_asignados' => 0,
            'pendientes' => [],
            'validacion' => null,
        ];
    }

    $totalBloques = array_sum(
        array_map(
            fn ($a) => max(0, (int) $a['horas_semanales']),
            $asignaciones
        )
    );

    $tareas = $this->construirTareas($asignaciones);

    $nodosBusqueda = 0;
    $nodosGeneracionOpciones = 0;
    $this->busquedaIncompleta = false;
    $this->diagnosticoGeneracionOpciones = null;
    $this->mejorSolucionCompacta = null;
    $this->mejorPuntajeCompactacion = null;
    $this->solucionSinHuecosEncontrada = false;

    // Los nodos de decisiones y los de generación de opciones
    // tienen presupuestos independientes.
    $this->buscarSolucionCompleta(
        $tareas,
        array_keys($tareas),
        [],
        $nodosBusqueda,
        $nodosGeneracionOpciones
    );
    $solucion = $this->mejorSolucionCompacta;

    if ($solucion === null) {
        return [
            'exito' => false,
            'mensaje' => $this->busquedaIncompleta
                ? 'La búsqueda alcanzó su límite. No se puede confirmar si existe una solución completa.'
                : 'No se encontró una distribución completa.',
            'total_bloques' => $totalBloques,
            'bloques_asignados' => 0,
            'pendientes' => [],
            'busqueda_incompleta' => $this->busquedaIncompleta,
            'nodos_explorados' => $nodosBusqueda,
            'nodos_generacion_opciones' => $nodosGeneracionOpciones,
            'diagnostico_generacion_opciones' => $this->diagnosticoGeneracionOpciones,
            'validacion' => null,
        ];
    }

    // Optimización adicional en memoria: no persiste ni modifica horarios.
    $solucion = $this->compactarHuecos($solucion, $asignaciones);

    // Validación independiente de todos los detalles.
    $validador = app(ValidadorHorario::class);

    $validacion = $validador->validar(
        $solucion,
        $asignaciones,
        true
    );

    $bloquesAsignados = array_sum(
        array_map(
            fn ($detalle) => (int) ($detalle['bloques'] ?? 1),
            $solucion
        )
    );

    $continuidad = $this->analizarContinuidadGrupos($solucion);

    $exito = $validacion['valido']
        && $bloquesAsignados === $totalBloques
        && $continuidad['valido'];

    return [
        'exito' => $exito,
        'mensaje' => $exito
            ? 'Distribución completa, continua y validada en memoria.'
            : (!$continuidad['valido']
                ? 'La distribución tiene huecos internos en uno o más grupos. No se considera válida.'
                : 'Se encontró una distribución, pero no superó todas las validaciones.'),
        'total_asignaciones' => count($asignaciones),
        'total_tareas' => count($tareas),
        'total_bloques' => $totalBloques,
        'bloques_asignados' => $bloquesAsignados,
        'pendientes' => [],
        'nodos_explorados' => $nodosBusqueda,
        'nodos_generacion_opciones' => $nodosGeneracionOpciones,
        'validacion' => $validacion,
        'continuidad_grupos' => $continuidad,
        'compactacion' => $exito && $this->mejorPuntajeCompactacion !== null
            ? [
                'huecos_grupos' => $this->mejorPuntajeCompactacion[0],
                'huecos_docentes' => $this->mejorPuntajeCompactacion[1],
                'amplitud_total' => $this->mejorPuntajeCompactacion[2],
                'inicio_acumulado' => $this->mejorPuntajeCompactacion[3],
                'fin_acumulado' => $this->mejorPuntajeCompactacion[4],
            ]
            : null,
        'optimizacion_incompleta' => $this->busquedaIncompleta,
        'detalles' => $exito ? $solucion : [],
        'guardado' => false,
    ];
}

    /**
     * La propuesta nunca modifica la tabla horarios.
     */
    public function generarPropuesta(
        int $cicloEscolarId,
        string $tipo = 'parcial'
    ): array {
        if (!in_array($tipo, ['parcial', 'completa'], true)) {
            return [
                'exito' => false,
                'mensaje' => 'El tipo de generación no es válido.',
                'propuesta' => null,
            ];
        }

        $periodoActivo = \App\Models\CicloEscolar::whereKey(
            $cicloEscolarId
        )
            ->where('activo', true)
            ->exists();

        if (!$periodoActivo) {
            return [
                'exito' => false,
                'mensaje' => 'El periodo seleccionado no existe o está inactivo.',
                'propuesta' => null,
            ];
        }

        $asignaciones = $this->obtenerMateriasParaGenerar(
            $cicloEscolarId
        );

        if (empty($asignaciones)) {
            return [
                'exito' => false,
                'mensaje' => 'El periodo no tiene asignaciones de materias.',
                'propuesta' => null,
            ];
        }

        $pendientes = [];
        $programadas = [];
        $propuestaTemporal = [];

        /*
         * Primero se identifican las parejas compartidas autorizadas.
         * Cada pareja representa una sola sesión física, pero conserva
         * una asignación y sus detalles para cada grupo.
         */
        $tareas = $this->construirTareas($asignaciones);

        $totalBloques = 0;
        $bloquesAsignados = 0;

        foreach ($asignaciones as $asignacion) {
            $totalBloques += max(
                0,
                (int) $asignacion['horas_semanales']
            );
        }

       
        /*
         * Generación mediante OR-Tools.
         * La modalidad completa utiliza el motor Python.
         * La modalidad parcial conserva temporalmente el generador PHP.
         */
        $nodosBusqueda = 0;
        $nodosGeneracionOpciones = 0;
        $this->busquedaIncompleta = false;
        $this->diagnosticoGeneracionOpciones = null;
        $this->mejorSolucionCompacta = null;
        $this->mejorPuntajeCompactacion = null;
        $this->solucionSinHuecosEncontrada = false;

        if ($tipo === 'completa') {
            $motor = app(
                \App\Services\Horarios\MotorOrToolsService::class
            );

            $resultadoMotor = $motor->probar($cicloEscolarId);

            if (
                empty($resultadoMotor['exito']) ||
                empty($resultadoMotor['detalles'])
            ) {
                return [
                    'exito' => false,
                    'mensaje' => $resultadoMotor['mensaje']
                        ?? 'OR-Tools no pudo generar una distribución.',
                    'propuesta' => null,
                    'total_bloques' => $totalBloques,
                    'bloques_asignados' => 0,
                    'pendientes' => [],
                    'motor' => $resultadoMotor,
                    'guardado' => false,
                ];
            }

            $programadas = $resultadoMotor['detalles'];
            $propuestaTemporal = $programadas;
            $pendientes = [];

            // Cada detalle representa un bloque de 50 minutos.
            $bloquesAsignados = count($programadas);

            if ($bloquesAsignados !== $totalBloques) {
                return [
                    'exito' => false,
                    'mensaje' => 'La cantidad de bloques generados no coincide con la carga académica requerida.',
                    'propuesta' => null,
                    'total_bloques' => $totalBloques,
                    'bloques_asignados' => $bloquesAsignados,
                    'pendientes' => [],
                    'guardado' => false,
                ];
            }
        } else {
            // Se conserva temporalmente la generación parcial anterior.
            $tareas = $this->construirTareas($asignaciones);

            $mejorParcial = $this->generarMejorPropuestaParcial($tareas);

            $mejorParcial = $this->repararPropuestaConCadenas(
                $tareas,
                $mejorParcial
            );

            $programadas = $mejorParcial['programadas'];
            $propuestaTemporal = $programadas;
            $pendientes = $mejorParcial['pendientes'];
            $bloquesAsignados = $mejorParcial['bloques_asignados'];

            $programadas = $this->compactarHuecos(
                $programadas,
                $asignaciones
            );

            $propuestaTemporal = $programadas;

            $bloquesAsignados = array_sum(array_map(
                fn ($detalle) => (int) ($detalle['bloques'] ?? 1),
                $programadas
            ));
        }
        /*
         * La generación completa no guarda una propuesta si falta
         * al menos un bloque. La generación parcial sí guarda lo posible.
         */
        if (
            $tipo === 'completa' &&
            (
                !empty($pendientes) ||
                $bloquesAsignados !== $totalBloques
            )
        ) {
            return [
                'exito' => false,
                'mensaje' => 'No se pudo completar la distribución de todas las asignaciones. No se guardó ninguna propuesta completa.',
                'propuesta' => null,
                'total_bloques' => $totalBloques,
                'bloques_asignados' => $bloquesAsignados,
                'pendientes' => $pendientes,
            ];
        }

        if ($bloquesAsignados === 0) {
            return [
                'exito' => false,
                'mensaje' => 'No fue posible programar ningún bloque.',
                'propuesta' => null,
                'total_bloques' => $totalBloques,
                'bloques_asignados' => 0,
                'pendientes' => $pendientes,
            ];
        }

        /*
         * Continuidad obligatoria: ningún grupo puede tener huecos entre
         * su primera y última clase del mismo día. El receso oficial no
         * cuenta como hueco porque los índices matutinos son consecutivos.
         * Esta comprobación se aplica tanto a propuestas parciales como
         * completas y se ejecuta antes de guardar en la base de datos.
         */
        $continuidad = $this->analizarContinuidadGrupos($programadas);

        if (!$continuidad['valido']) {
            return [
                'exito' => false,
                'mensaje' => 'La distribución contiene huecos internos en horarios grupales. No se guardó ninguna propuesta.',
                'propuesta' => null,
                'total_bloques' => $totalBloques,
                'bloques_asignados' => $bloquesAsignados,
                'pendientes' => $pendientes,
                'continuidad_grupos' => $continuidad,
                'validacion' => null,
                'guardado' => false,
            ];
        }

        /*
         * Validación independiente obligatoria antes de guardar.
         * Las propuestas parciales pueden conservar asignaciones pendientes,
         * pero nunca huecos dentro de la jornada de un grupo.
         * Las completas, además, deben cubrir todas las horas requeridas.
         */
        $validador = app(ValidadorHorario::class);

        $validacion = $validador->validar(
            $programadas,
            $asignaciones,
            $tipo === 'completa'
        );

        if (empty($validacion['valido'])) {
            return [
                'exito' => false,
                'mensaje' => 'La distribución no superó la validación independiente. No se guardó ninguna propuesta.',
                'propuesta' => null,
                'total_bloques' => $totalBloques,
                'bloques_asignados' => $bloquesAsignados,
                'pendientes' => $pendientes,
                'validacion' => $validacion,
                'guardado' => false,
            ];
        }

        // La transacción solo comienza después de superar la validación.
        $propuestaGuardada = DB::transaction(function () use (
            $cicloEscolarId,
            $tipo,
            $totalBloques,
            $bloquesAsignados,
            $pendientes,
            $programadas
        ) {
            $periodoSigueActivo = \App\Models\CicloEscolar::whereKey(
                $cicloEscolarId
            )
                ->where('activo', true)
                ->lockForUpdate()
                ->exists();

            if (!$periodoSigueActivo) {
                throw new \RuntimeException(
                    'El periodo dejó de estar activo. No se guardó la propuesta.'
                );
            }

            $propuesta = PropuestaHorario::create([
                'ciclo_escolar_id' => $cicloEscolarId,
                'nombre' => 'Propuesta ' .
                    ucfirst($tipo) . ' - ' .
                    now()->format('d/m/Y H:i'),
                'estado' => ($tipo === 'parcial' || !empty($pendientes))
                    ? 'parcial'
                    : 'completa',
                'total_bloques' => $totalBloques,
                'bloques_asignados' => $bloquesAsignados,
                'observaciones' => $this->crearObservaciones(
                    $pendientes
                ),
            ]);

            foreach ($programadas as $detalle) {
                PropuestaHorarioDetalle::create([
                    'propuesta_horario_id' => $propuesta->id,
                    'asignacion_materia_id' =>
                        $detalle['asignacion_materia_id'],
                    'dia' => $detalle['dia'],
                    'hora_inicio' => $detalle['hora_inicio'],
                    'hora_fin' => $detalle['hora_fin'],
                ]);
            }

            return $propuesta;
        });

        return [
            'exito' => true,
            'mensaje' => $pendientes
                ? 'La propuesta parcial se guardó. Algunas asignaciones quedaron pendientes.'
                : 'La propuesta completa se generó correctamente.',
            'propuesta' => $propuestaGuardada,
            'total_bloques' => $totalBloques,
            'bloques_asignados' => $bloquesAsignados,
            'pendientes' => $pendientes,
            'validacion' => $validacion,
            'continuidad_grupos' => $continuidad,
            'compactacion' => $this->mejorPuntajeCompactacion !== null
                ? [
                    'huecos_grupos' => $this->mejorPuntajeCompactacion[0],
                    'huecos_docentes' => $this->mejorPuntajeCompactacion[1],
                    'amplitud_total' => $this->mejorPuntajeCompactacion[2],
                    'inicio_acumulado' => $this->mejorPuntajeCompactacion[3],
                    'fin_acumulado' => $this->mejorPuntajeCompactacion[4],
                ]
                : null,
            'optimizacion_incompleta' => $this->busquedaIncompleta,
            'guardado' => true,
        ];
    }

    /**
     * Ejecuta varias pasadas de construcción parcial. Cada pasada cambia
     * el orden de las tareas y rota los bloques candidatos para evitar que
     * una decisión temprana monopolice siempre los mismos espacios.
     */
    private function generarMejorPropuestaParcial(array $tareas): array
    {
        $totalObjetivo = 0;
        foreach ($tareas as $tarea) {
            $totalObjetivo +=
                (int) $tarea['asignaciones'][0]['horas_semanales'] *
                count($tarea['asignaciones']);
        }

        $nodos = 0;
        $mejor = [
            'programadas' => [],
            'pendientes_indices' => array_keys($tareas),
            'bloques_asignados' => 0,
        ];

        $this->busquedaIncompleta = false;

        $this->buscarMejorDistribucionParcial(
            $tareas,
            array_keys($tareas),
            [],
            [],
            0,
            $totalObjetivo,
            $nodos,
            $mejor
        );

        $pendientes = [];
        foreach ($mejor['pendientes_indices'] as $indice) {
            $tarea = $tareas[$indice];
            foreach ($tarea['asignaciones'] as $asignacion) {
                $pendientes[] = [
                    'asignacion_materia_id' => $asignacion['asignacion_materia_id'],
                    'docente' => $asignacion['docente'],
                    'materia' => $asignacion['materia'],
                    'grupo' => $asignacion['grupo'],
                    'horas' => $asignacion['horas_semanales'],
                    'motivo' => 'No se encontró una distribución compatible con todas las restricciones dentro del presupuesto de búsqueda. Se intentó reorganizar las demás asignaciones.',
                ];
            }
        }

        return [
            'programadas' => $mejor['programadas'],
            'pendientes' => $pendientes,
            'bloques_asignados' => $mejor['bloques_asignados'],
        ];
    }

    /**
     * Intenta completar las tareas pendientes reubicando tareas ya colocadas.
     * No escribe en la base de datos: recibe y devuelve arreglos en memoria.
     */
    private function repararPropuestaConCadenas(array $tareas, array $resultado): array
    {
        if (empty($resultado['pendientes_indices']) || empty($resultado['programadas'])) {
            // La salida pública de la búsqueda parcial normalmente contiene
            // pendientes (no índices); se conserva el resultado original.
        }

        $indicesPendientes = $resultado['pendientes_indices'] ?? [];
        if (!$indicesPendientes) {
            $idsPendientes = array_column($resultado['pendientes'] ?? [], 'asignacion_materia_id');
            foreach ($tareas as $i => $tarea) {
                foreach ($tarea['asignaciones'] as $asignacion) {
                    if (in_array((int) $asignacion['asignacion_materia_id'], array_map('intval', $idsPendientes), true)) {
                        $indicesPendientes[] = $i;
                        break;
                    }
                }
            }
        }

        if (!$indicesPendientes) {
            return $resultado;
        }

        $propuesta = $resultado['programadas'];
        $idsResueltos = [];
        $nodos = 0;
        $this->busquedaIncompleta = false;

        foreach ($indicesPendientes as $indice) {
            if (!isset($tareas[$indice]) || $nodos >= 80000) {
                continue;
            }

            $reparada = $this->reubicarEnCadena(
                $tareas,
                (int) $indice,
                $propuesta,
                [],
                0,
                $nodos
            );

            if ($reparada !== null) {
                $propuesta = $reparada;
                foreach ($tareas[$indice]['asignaciones'] as $asignacion) {
                    $idsResueltos[] = (int) $asignacion['asignacion_materia_id'];
                }
            }
        }

        if (!$idsResueltos) {
            return $resultado;
        }

        $pendientes = array_values(array_filter(
            $resultado['pendientes'] ?? [],
            fn ($pendiente) => !in_array(
                (int) ($pendiente['asignacion_materia_id'] ?? 0),
                $idsResueltos,
                true
            )
        ));

        $bloques = 0;
        foreach ($propuesta as $detalle) {
            $bloques += (int) ($detalle['bloques'] ?? 1);
        }

        return [
            'programadas' => $propuesta,
            'pendientes' => $pendientes,
            'bloques_asignados' => $bloques,
        ];
    }

    /**
     * Ejection-chain acotada: prueba ubicaciones de la tarea objetivo; si una
     * ubicación está ocupada, retira las tareas completas que la bloquean y
     * trata de reubicarlas recursivamente sin relajar ninguna validación.
     */
    private function reubicarEnCadena(
        array $tareas,
        int $indiceTarea,
        array $propuesta,
        array $visitadas,
        int $profundidad,
        int &$nodos
    ): ?array {
        if ($profundidad > 4 || $nodos >= 80000 || isset($visitadas[$indiceTarea])) {
            return null;
        }

        $visitadas[$indiceTarea] = true;
        $tarea = $tareas[$indiceTarea] ?? null;
        if (!$tarea) {
            return null;
        }

        // Opciones generadas sin ocupación previa para poder detectar y
        // desalojar los bloqueos, manteniendo disponibilidad y reglas internas.
        $opciones = [];
        for ($variacion = 0; $variacion < 5 && $nodos < 80000; $variacion++) {
            $nodosOpciones = 0;
            $alternativas = $this->obtenerOpcionesTarea(
                $tarea,
                [],
                $nodosOpciones,
                $variacion,
                300
            );
            $nodos += $nodosOpciones;
            foreach ($alternativas as $alternativa) {
                $opciones[] = $alternativa;
            }
        }

        // Prioriza las combinaciones que desplazan menos asignaciones.
        // La versión anterior recorría únicamente las primeras 40 opciones
        // de cada variación, por lo que podía no alcanzar una cadena válida.
        // Se puntúan todas las alternativas recopiladas antes de intentar
        // reubicar sus bloqueadores.
        $opcionesPuntuadas = [];
        foreach ($opciones as $opcion) {
            $bloqueadores = [];
            $detallesEnConflicto = 0;

            foreach ($opcion as $nuevoDetalle) {
                foreach ($propuesta as $existente) {
                    if ($existente['dia'] !== $nuevoDetalle['dia']) {
                        continue;
                    }

                    $seCruzan = $nuevoDetalle['hora_inicio'] < $existente['hora_fin'] &&
                        $nuevoDetalle['hora_fin'] > $existente['hora_inicio'];
                    if (!$seCruzan) {
                        continue;
                    }

                    $mismoGrupo = (int) $nuevoDetalle['grupo_id'] === (int) $existente['grupo_id'];
                    $mismoDocente = (int) $nuevoDetalle['docente_id'] === (int) $existente['docente_id'];
                    if ($mismoGrupo || $mismoDocente) {
                        $bloqueadores[(int) $existente['asignacion_materia_id']] = true;
                        $detallesEnConflicto++;
                    }
                }
            }

            $opcionesPuntuadas[] = [
                'opcion' => $opcion,
                'tareas_bloqueadoras' => count($bloqueadores),
                'detalles_en_conflicto' => $detallesEnConflicto,
            ];
        }

        usort($opcionesPuntuadas, function ($a, $b) {
            return ($a['tareas_bloqueadoras'] <=> $b['tareas_bloqueadoras'])
                ?: ($a['detalles_en_conflicto'] <=> $b['detalles_en_conflicto']);
        });

        foreach ($opcionesPuntuadas as $opcionPuntuada) {
            if (++$nodos >= 80000) {
                return null;
            }

            $opcion = $opcionPuntuada['opcion'];
            $idsBloqueadores = [];
            foreach ($opcion as $nuevoDetalle) {
                foreach ($propuesta as $existente) {
                    if ($existente['dia'] !== $nuevoDetalle['dia']) {
                        continue;
                    }
                    $seCruzan = $nuevoDetalle['hora_inicio'] < $existente['hora_fin'] &&
                        $nuevoDetalle['hora_fin'] > $existente['hora_inicio'];
                    if (!$seCruzan) {
                        continue;
                    }

                    $mismoGrupo = (int) $nuevoDetalle['grupo_id'] === (int) $existente['grupo_id'];
                    $mismoDocente = (int) $nuevoDetalle['docente_id'] === (int) $existente['docente_id'];
                    if ($mismoGrupo || $mismoDocente) {
                        $idsBloqueadores[(int) $existente['asignacion_materia_id']] = true;
                    }
                }
            }

            $indicesBloqueadores = [];
            $bloqueoDesconocido = false;
            foreach (array_keys($idsBloqueadores) as $idAsignacion) {
                $encontrado = false;
                foreach ($tareas as $otroIndice => $otraTarea) {
                    foreach ($otraTarea['asignaciones'] as $asignacion) {
                        if ((int) $asignacion['asignacion_materia_id'] === $idAsignacion) {
                            $indicesBloqueadores[$otroIndice] = true;
                            $encontrado = true;
                            break 2;
                        }
                    }
                }
                if (!$encontrado) {
                    $bloqueoDesconocido = true;
                    break;
                }
            }
            if ($bloqueoDesconocido || isset($indicesBloqueadores[$indiceTarea])) {
                continue;
            }

            $propuestaBase = $propuesta;
            if ($indicesBloqueadores) {
                $idsRetirar = [];
                foreach (array_keys($indicesBloqueadores) as $indiceBloqueador) {
                    foreach ($tareas[$indiceBloqueador]['asignaciones'] as $asignacion) {
                        $idsRetirar[] = (int) $asignacion['asignacion_materia_id'];
                    }
                }
                $propuestaBase = array_values(array_filter(
                    $propuestaBase,
                    fn ($detalle) => !in_array((int) $detalle['asignacion_materia_id'], $idsRetirar, true)
                ));
            }

            $conObjetivo = $this->anexarOpcionValidada($tarea, $opcion, $propuestaBase);
            if ($conObjetivo === null) {
                continue;
            }

            // Recoloca primero la tarea bloqueadora con menos alternativas
            // actuales, para reducir callejones sin salida.
            $pendientesMover = array_keys($indicesBloqueadores);
            usort($pendientesMover, function ($a, $b) use ($tareas, $conObjetivo) {
                return $this->contarCandidatosDisponiblesAhora($tareas[$a], $conObjetivo)
                    <=> $this->contarCandidatosDisponiblesAhora($tareas[$b], $conObjetivo);
            });

            $estado = $conObjetivo;
            $exito = true;
            foreach ($pendientesMover as $indiceMover) {
                $estado = $this->reubicarEnCadena(
                    $tareas,
                    (int) $indiceMover,
                    $estado,
                    $visitadas,
                    $profundidad + 1,
                    $nodos
                );
                if ($estado === null) {
                    $exito = false;
                    break;
                }
            }

            if ($exito) {
                return $estado;
            }
        }

        return null;
    }

    /** Valida e incorpora una opción completa, agrupando sesiones compartidas. */
    private function anexarOpcionValidada(array $tarea, array $opcion, array $propuesta): ?array
    {
        $sesiones = [];
        foreach ($opcion as $detalle) {
            $clave = $detalle['dia'] . '|' . $detalle['hora_inicio'] . '|' . $detalle['hora_fin'] . '|' . $detalle['indice'];
            $sesiones[$clave][] = $detalle;
        }

        foreach ($sesiones as $detallesSesion) {
            $primero = $detallesSesion[0];
            if (!$this->sesionDisponible(
                $tarea,
                $propuesta,
                $primero['dia'],
                $primero['hora_inicio'],
                $primero['hora_fin'],
                (int) $primero['indice']
            )) {
                return null;
            }
            foreach ($detallesSesion as $detalle) {
                $propuesta[] = $detalle;
            }
        }

        return $propuesta;
    }

    /**
     * Búsqueda parcial con retroceso real.
     *
     * A diferencia del enfoque anterior, no fija para siempre la primera
     * combinación de cada tarea. Si una tarea posterior no cabe, vuelve a
     * probar otras ubicaciones de las tareas anteriores. También contempla
     * dejar una tarea pendiente para maximizar las horas que sí pueden
     * distribuirse sin violar las restricciones.
     */
    private function buscarMejorDistribucionParcial(
        array $tareas,
        array $pendientes,
        array $propuesta,
        array $omitidas,
        int $bloquesActuales,
        int $totalObjetivo,
        int &$nodos,
        array &$mejor,
        int $profundidad = 0
    ): void {
        // Conserva la mejor distribución encontrada hasta el momento.
        if (
            $bloquesActuales > $mejor['bloques_asignados'] ||
            (
                $bloquesActuales === $mejor['bloques_asignados'] &&
                count(array_unique(array_merge($omitidas, $pendientes))) <
                    count($mejor['pendientes_indices'])
            )
        ) {
            $mejor['programadas'] = $propuesta;

            $mejor['pendientes_indices'] = array_values(array_unique(
                array_merge($omitidas, $pendientes)
            ));

            $mejor['bloques_asignados'] = $bloquesActuales;
        }

        // Condiciones para detener la búsqueda.
        if (
            $bloquesActuales >= $totalObjetivo ||
            empty($pendientes) ||
            $nodos >= self::MAX_NODOS_BUSQUEDA
        ) {
            return;
        }

        // Calcula la cantidad máxima de bloques que podrían agregarse.
        $maximoRestante = 0;

        foreach ($pendientes as $indice) {
            $maximoRestante +=
                (int) $tareas[$indice]['asignaciones'][0]['horas_semanales'] *
                count($tareas[$indice]['asignaciones']);
        }

        // Descarta ramas que no pueden mejorar la mejor solución.
        if (
            $bloquesActuales + $maximoRestante <
            $mejor['bloques_asignados']
        ) {
            return;
        }

        /*
         * Selección dinámica MRV:
         * primero intenta distribuir la tarea más restringida.
         */
        $mejorIndice = null;
        $mejorRelacion = INF;
        $mejorCapacidad = PHP_INT_MAX;

        foreach ($pendientes as $indice) {
            $tarea = $tareas[$indice];

            $demanda = max(
                1,
                (int) $tarea['asignaciones'][0]['horas_semanales']
            );

            $capacidad = $this->contarCandidatosDisponiblesAhora(
                $tarea,
                $propuesta
            );

            $relacion = $capacidad / $demanda;

            if (
                $relacion < $mejorRelacion ||
                (
                    $relacion === $mejorRelacion &&
                    $capacidad < $mejorCapacidad
                )
            ) {
                $mejorIndice = $indice;
                $mejorRelacion = $relacion;
                $mejorCapacidad = $capacidad;
            }
        }

        if ($mejorIndice === null) {
            return;
        }

        $siguientesPendientes = array_values(array_filter(
            $pendientes,
            fn ($indice) => $indice !== $mejorIndice
        ));

        $tarea = $tareas[$mejorIndice];

        /*
         * Diversifica las alternativas sin privilegiar IDs de docentes,
         * materias o grupos. Todas las tareas usan el mismo abanico de
         * alternativas; MRV decide cuál debe resolverse primero.
         */
        $variacion = $profundidad % 5;

        $nodosGeneracionOpciones = 0;
        $opciones = $this->obtenerOpcionesTarea(
            $tarea,
            $propuesta,
            $nodosGeneracionOpciones,
            $variacion,
            500
        );

        // Prueba cada distribución posible para la tarea seleccionada.
        foreach ($opciones as $detalles) {
            if ($nodos >= self::MAX_NODOS_BUSQUEDA) {
                return;
            }

            $nodos++;

            $siguiente = array_merge(
                $propuesta,
                $detalles
            );

            $bloquesNuevos = 0;

            foreach ($detalles as $detalle) {
                $bloquesNuevos += (int) $detalle['bloques'];
            }

            /*
             * Propagación de restricciones (forward checking): antes de
             * profundizar, verifica que TODAS las tareas restantes conserven
             * al menos tantos espacios individuales como horas necesitan.
             * Si una decisión deja una tarea sin capacidad suficiente, se
             * descarta esta rama inmediatamente y se prueba otra ubicación.
             */
            $ramaViable = true;

            foreach ($siguientesPendientes as $indicePendiente) {
                $tareaPendiente = $tareas[$indicePendiente];
                $demandaPendiente = (int) $tareaPendiente['asignaciones'][0]['horas_semanales'];

                $capacidadPendiente = $this->contarCandidatosDisponiblesAhora(
                    $tareaPendiente,
                    $siguiente
                );

                if ($capacidadPendiente < $demandaPendiente) {
                    $ramaViable = false;
                    break;
                }
            }

            if (!$ramaViable) {
                continue;
            }

            $this->buscarMejorDistribucionParcial(
                $tareas,
                $siguientesPendientes,
                $siguiente,
                $omitidas,
                $bloquesActuales + $bloquesNuevos,
                $totalObjetivo,
                $nodos,
                $mejor,
                $profundidad + 1
            );

            if (
                $mejor['bloques_asignados'] >= $totalObjetivo
            ) {
                return;
            }
        }

        // Alternativa: deja pendiente esta tarea e intenta distribuir las demás.
        if ($nodos < self::MAX_NODOS_BUSQUEDA) {
            $nodos++;

            $siguientesOmitidas = $omitidas;
            $siguientesOmitidas[] = $mejorIndice;

            $this->buscarMejorDistribucionParcial(
                $tareas,
                $siguientesPendientes,
                $propuesta,
                $siguientesOmitidas,
                $bloquesActuales,
                $totalObjetivo,
                $nodos,
                $mejor,
                $profundidad + 1
            );
        }
    }

    private function buscarSolucionCompleta(
        array $tareas,
        array $tareasPendientes,
        array $propuesta,
        int &$nodosBusqueda,
        int &$nodosGeneracionOpciones
    ): ?array {
        if (
            $nodosBusqueda >= self::MAX_NODOS_BUSQUEDA ||
            $nodosGeneracionOpciones >= self::MAX_NODOS_GENERACION_OPCIONES
        ) {
            $this->busquedaIncompleta = true;
            return null;
        }

        // Calcula lo que falta por asignación. En vez de enumerar todas las
        // combinaciones de una materia, la búsqueda coloca un bloque por paso.
        $mejorIndice = null;
        $mejorCandidatos = [];
        $mejorRelacion = INF;

        foreach ($tareasPendientes as $indiceTarea) {
            if (!isset($tareas[$indiceTarea])) {
                continue;
            }

            $tarea = $tareas[$indiceTarea];
            $principal = $tarea['asignaciones'][0] ?? null;
            if (!$principal) {
                continue;
            }

            $idAsignacion = (int) $principal['asignacion_materia_id'];
            $esperados = (int) ($principal['horas_semanales'] ?? 0);
            $programados = 0;
            foreach ($propuesta as $detalle) {
                if ((int) ($detalle['asignacion_materia_id'] ?? 0) === $idAsignacion) {
                    $programados += (int) ($detalle['bloques'] ?? 1);
                }
            }

            $faltan = $esperados - $programados;
            if ($faltan <= 0) {
                continue;
            }

            $candidatos = $this->obtenerCandidatosUnidad($tarea, $propuesta, $nodosGeneracionOpciones);

            if (count($candidatos) < $faltan) {
                return null;
            }

            // MRV: prioriza la tarea con menos posiciones por bloque pendiente.
            $relacion = count($candidatos) / max(1, $faltan);
            if (
                $mejorIndice === null ||
                $relacion < $mejorRelacion ||
                ($relacion === $mejorRelacion && count($candidatos) < count($mejorCandidatos))
            ) {
                $mejorIndice = $indiceTarea;
                $mejorCandidatos = $candidatos;
                $mejorRelacion = $relacion;
            }
        }

        if ($mejorIndice === null) {
            $continuidad = $this->analizarContinuidadGrupos($propuesta);
            if (!$continuidad['valido']) {
                return null;
            }

            $puntaje = $this->puntuarCompactacion($propuesta);
            $this->mejorSolucionCompacta = $propuesta;
            $this->mejorPuntajeCompactacion = $puntaje;
            $this->solucionSinHuecosEncontrada = (($puntaje[0] ?? 1) === 0);
            return $propuesta;
        }

        $tarea = $tareas[$mejorIndice];

        foreach ($mejorCandidatos as $candidato) {
            if (
                $nodosBusqueda >= self::MAX_NODOS_BUSQUEDA ||
                $nodosGeneracionOpciones >= self::MAX_NODOS_GENERACION_OPCIONES
            ) {
                $this->busquedaIncompleta = true;
                return null;
            }

            $nodosBusqueda++;
            $detallesNuevos = [];
            foreach ($tarea['asignaciones'] as $asignacion) {
                $detallesNuevos[] = $this->crearDetalleTemporal(
                    $asignacion,
                    $candidato,
                    1
                );
            }
            $siguiente = array_merge($propuesta, $detallesNuevos);

            // El grupo no puede quedar con un hueco que ninguna tarea pendiente
            // tenga posibilidad real de rellenar.
            if (!$this->continuidadGrupalTodaviaPosible(
                $tareas,
                $tareasPendientes,
                $siguiente
            )) {
                continue;
            }

            $resultado = $this->buscarSolucionCompleta(
                $tareas,
                $tareasPendientes,
                $siguiente,
                $nodosBusqueda,
                $nodosGeneracionOpciones
            );

            if ($resultado !== null) {
                return $resultado;
            }
        }

        return null;
    }

    /**
     * Devuelve ubicaciones válidas de UN bloque para una tarea.
     * Las sesiones compartidas producen un detalle por cada grupo, pero
     * consumen una sola hora del docente y una hora de cada asignación.
     */
    private function obtenerCandidatosUnidad(
        array $tarea,
        array $propuesta,
        int &$nodosGeneracionOpciones
    ): array {
        $candidatos = [];
        $asignaciones = $tarea['asignaciones'] ?? [];

        if (!$asignaciones || !$this->tareaPuedeUsarJornada($tarea, 'matutina')) {
            return [];
        }

        foreach (self::DIAS as $dia) {
            foreach (self::BLOQUES as $indice => $bloque) {
                if ($nodosGeneracionOpciones >= self::MAX_NODOS_GENERACION_OPCIONES) {
                    $this->busquedaIncompleta = true;
                    return $candidatos;
                }
                $nodosGeneracionOpciones++;

                $disponible = true;
                foreach ($asignaciones as $asignacion) {
                    if (!$this->disponibilidadCubre(
                        $asignacion,
                        $dia,
                        $bloque['inicio'],
                        $bloque['fin']
                    )) {
                        $disponible = false;
                        break;
                    }
                }

                if (!$disponible || !$this->sesionDisponible(
                    $tarea,
                    $propuesta,
                    $dia,
                    $bloque['inicio'],
                    $bloque['fin'],
                    $indice
                )) {
                    continue;
                }

                $candidatos[] = [
                    'dia' => $dia,
                    'indice' => $indice,
                    'hora_inicio' => $bloque['inicio'],
                    'hora_fin' => $bloque['fin'],
                    'bloques' => 1,
                ];
            }
        }

        // Primero intenta rellenar huecos y mantener compacta la jornada.
        usort($candidatos, function ($a, $b) use ($propuesta, $asignaciones) {
            $detallesA = $propuesta;
            $detallesB = $propuesta;
            foreach ($asignaciones as $asignacion) {
                $detallesA[] = $this->crearDetalleTemporal($asignacion, $a, 1);
                $detallesB[] = $this->crearDetalleTemporal($asignacion, $b, 1);
            }
            return $this->puntuarCompactacion($detallesA)
                <=> $this->puntuarCompactacion($detallesB);
        });

        return $candidatos;
    }

    /**
     * Forward checking de continuidad por grupo y día.
     *
     * Si ya existe un hueco entre dos bloques ocupados, debe quedar al menos
     * una tarea pendiente que incluya al grupo y pueda ocupar ese bloque.
     * Cuando no existe ninguna tarea capaz de rellenarlo, la rama se descarta
     * inmediatamente en lugar de esperar a completar todo el horario.
     */
    private function continuidadGrupalTodaviaPosible(
        array $tareas,
        array $tareasPendientes,
        array $propuesta
    ): bool {
        $ocupacion = [];

        foreach ($propuesta as $detalle) {
            $indice = (int) ($detalle['indice'] ?? 100);
            if ($indice < 0 || $indice >= count(self::BLOQUES)) {
                continue;
            }

            $grupoId = (int) ($detalle['grupo_id'] ?? 0);
            $dia = (string) ($detalle['dia'] ?? '');
            if ($grupoId > 0 && $dia !== '') {
                $ocupacion[$grupoId][$dia][$indice] = true;
            }
        }

        if (empty($ocupacion)) {
            return true;
        }

        $tareasPorGrupo = [];
        foreach ($tareasPendientes as $indiceTarea) {
            $tarea = $tareas[$indiceTarea] ?? null;
            if (!$tarea) {
                continue;
            }
            foreach ($tarea['asignaciones'] as $asignacion) {
                $grupoId = (int) ($asignacion['grupo_id'] ?? 0);
                if ($grupoId > 0) {
                    $tareasPorGrupo[$grupoId][] = $tarea;
                }
            }
        }

        foreach ($ocupacion as $grupoId => $dias) {
            foreach ($dias as $dia => $indices) {
                $bloques = array_keys($indices);
                sort($bloques, SORT_NUMERIC);
                if (count($bloques) < 2) {
                    continue;
                }

                $primero = (int) reset($bloques);
                $ultimo = (int) end($bloques);

                for ($hueco = $primero + 1; $hueco < $ultimo; $hueco++) {
                    if (isset($indices[$hueco])) {
                        continue;
                    }

                    $bloque = self::BLOQUES[$hueco];
                    $puedeRellenarse = false;

                    foreach ($tareasPorGrupo[(int) $grupoId] ?? [] as $tareaPendiente) {
                        $incluyeGrupo = false;
                        $disponibilidadCorrecta = true;

                        foreach ($tareaPendiente['asignaciones'] as $asignacion) {
                            if ((int) ($asignacion['grupo_id'] ?? 0) === (int) $grupoId) {
                                $incluyeGrupo = true;
                                if (!$this->disponibilidadCubre(
                                    $asignacion,
                                    $dia,
                                    $bloque['inicio'],
                                    $bloque['fin']
                                )) {
                                    $disponibilidadCorrecta = false;
                                    break;
                                }
                            }
                        }

                        if (!$incluyeGrupo || !$disponibilidadCorrecta) {
                            continue;
                        }

                        if ($this->sesionDisponible(
                            $tareaPendiente,
                            $propuesta,
                            $dia,
                            $bloque['inicio'],
                            $bloque['fin'],
                            $hueco
                        )) {
                            $puedeRellenarse = true;
                            break;
                        }
                    }

                    if (!$puedeRellenarse) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    /**
     * Calcula la presión de disponibilidad de los docentes de una tarea.
     * Se compara la demanda semanal pendiente de cada docente con sus
     * espacios todavía libres. Un resultado cercano a 1 indica que casi
     * no existe holgura y que sus tareas deben resolverse primero.
     */
    private function calcularPresionDocente(
        array $tareaActual,
        array $tareas,
        array $tareasPendientes,
        array $propuesta
    ): float {
        $docentesObjetivo = [];
        foreach ($tareaActual['asignaciones'] as $asignacion) {
            $docenteId = (int) ($asignacion['docente_id'] ?? 0);
            if ($docenteId > 0) {
                $docentesObjetivo[$docenteId] = true;
            }
        }

        $presionMinima = INF;

        foreach (array_keys($docentesObjetivo) as $docenteId) {
            $demandaPendiente = 0;
            $espaciosLibres = [];

            foreach ($tareasPendientes as $indicePendiente) {
                $tareaPendiente = $tareas[$indicePendiente] ?? null;
                if (!$tareaPendiente) {
                    continue;
                }

                $asignacionDocente = null;
                foreach ($tareaPendiente['asignaciones'] as $asignacion) {
                    if ((int) ($asignacion['docente_id'] ?? 0) === $docenteId) {
                        $asignacionDocente = $asignacion;
                        break;
                    }
                }

                if (!$asignacionDocente) {
                    continue;
                }

                // En una sesión compartida, las dos asignaciones representan
                // la misma demanda docente; se cuenta una sola vez.
                $demandaPendiente += (int) ($asignacionDocente['horas_semanales'] ?? 0);

                if ($this->tareaPuedeUsarJornada($tareaPendiente, 'matutina')) {
                    foreach (self::DIAS as $dia) {
                        foreach (self::BLOQUES as $indiceBloque => $bloque) {
                            if (
                                $this->disponibilidadCubre(
                                    $asignacionDocente,
                                    $dia,
                                    $bloque['inicio'],
                                    $bloque['fin']
                                ) &&
                                !$this->docenteTieneEmpalme(
                                    $propuesta,
                                    $docenteId,
                                    $dia,
                                    $bloque['inicio'],
                                    $bloque['fin']
                                )
                            ) {
                                $espaciosLibres[$dia . ':' . $indiceBloque] = true;
                            }
                        }
                    }
                }
            }

            if ($demandaPendiente <= 0) {
                continue;
            }

            $capacidad = count($espaciosLibres);
            if ($capacidad < $demandaPendiente) {
                return 0.0;
            }

            $presionMinima = min(
                $presionMinima,
                $capacidad / $demandaPendiente
            );
        }

        return $presionMinima;
    }

    /**
     * Cuenta las posiciones válidas que conserva una tarea frente a la
     * propuesta actual. Se usa para seleccionar dinámicamente la tarea
     * más restringida antes de generar sus combinaciones completas.
     */
    private function contarCandidatosDisponiblesAhora(
        array $tarea,
        array $propuesta
    ): int {
        $principal = $tarea['asignaciones'][0] ?? null;
        if (!$principal || (int) ($principal['horas_semanales'] ?? 0) <= 0) {
            return 0;
        }

        $capacidad = 0;

        if ($this->tareaPuedeUsarJornada($tarea, 'matutina')) {
            foreach (self::DIAS as $dia) {
                foreach (self::BLOQUES as $indice => $bloque) {
                    $disponible = true;
                    foreach ($tarea['asignaciones'] as $asignacion) {
                        if (!$this->disponibilidadCubre($asignacion, $dia, $bloque['inicio'], $bloque['fin'])) {
                            $disponible = false;
                            break;
                        }
                    }

                    if ($disponible && $this->sesionDisponible(
                        $tarea, $propuesta, $dia,
                        $bloque['inicio'], $bloque['fin'], $indice
                    )) {
                        $capacidad++;
                    }
                }
            }
        }

        if ($this->tareaPuedeUsarJornada($tarea, 'vespertina')) {
            foreach (self::DIAS as $dia) {
                $disponible = true;
                foreach ($tarea['asignaciones'] as $asignacion) {
                    if (!$this->disponibilidadCubre($asignacion, $dia, '16:00', '17:40')) {
                        $disponible = false;
                        break;
                    }
                }

                if ($disponible && $this->sesionDisponible(
                    $tarea, $propuesta, $dia, '16:00', '17:40', 100
                )) {
                    $capacidad += 2;
                }
            }
        }

        return $capacidad;
    }


    /**
     * Convierte la demanda en unidades de programación: bloques matutinos
     * individuales o sesiones vespertinas de dos bloques.
     */
    private function cantidadUnidadesNecesarias(array $tarea): int
    {
        $horas = (int) $tarea['asignaciones'][0]['horas_semanales'];
        $jornadas = $this->obtenerJornadasDisponibles($tarea['asignaciones'][0]);

        if (!in_array('matutina', $jornadas, true) &&
            in_array('vespertina', $jornadas, true)) {
            return $horas % 2 === 0 ? intdiv($horas, 2) : PHP_INT_MAX;
        }

        // Si hay disponibilidad matutina, cada bloque puede colocarse
        // individualmente. Las sesiones vespertinas también se consideran
        // candidatas adicionales, pero no reducen la demanda matutina.
        return $horas;
    }

    /**
     * Genera un conjunto acotado de ubicaciones válidas para una tarea.
     * Cada ubicación contiene todas las filas de detalle necesarias para
     * las asignaciones que forman la sesión (incluidas las compartidas).
     */
    private function obtenerOpcionesTarea(
        array $tarea,
        array $propuesta,
        int &$nodos,
        int $variacion = 0,
        int $maxOpciones = 500
    ): array {
        $asignaciones = $tarea['asignaciones'];
        $horas = (int) $asignaciones[0]['horas_semanales'];

        if ($horas <= 0) {
            return [];
        }

        foreach ($asignaciones as $asignacion) {
            if ((int) $asignacion['horas_semanales'] !== $horas) {
                return [];
            }
        }

        // Erick (39) y Alexander (47) solo generan candidatos vespertinos.
        // Los demás docentes solo generan candidatos matutinos.
        $candidatos = [];

        if ($this->tareaPuedeUsarJornada($tarea, 'matutina')) {
            foreach (self::DIAS as $dia) {
                foreach (self::BLOQUES as $indice => $bloque) {
                    $disponible = true;

                    foreach ($asignaciones as $asignacion) {
                        if (!$this->disponibilidadCubre(
                            $asignacion,
                            $dia,
                            $bloque['inicio'],
                            $bloque['fin']
                        )) {
                            $disponible = false;
                            break;
                        }
                    }

                    if ($disponible) {
                        $candidatos[] = [
                            'dia' => $dia,
                            'indice' => $indice,
                            'hora_inicio' => $bloque['inicio'],
                            'hora_fin' => $bloque['fin'],
                            'bloques' => 1,
                        ];
                    }
                }
            }
        }

        if ($this->tareaPuedeUsarJornada($tarea, 'vespertina')) {
            foreach (self::DIAS as $dia) {
                $disponible = true;

                foreach ($asignaciones as $asignacion) {
                    if (!$this->disponibilidadCubre(
                        $asignacion,
                        $dia,
                        '16:00',
                        '17:40'
                    )) {
                        $disponible = false;
                        break;
                    }
                }

                if ($disponible) {
                    $candidatos[] = [
                        'dia' => $dia,
                        'indice' => 100,
                        'hora_inicio' => '16:00',
                        'hora_fin' => '17:40',
                        'bloques' => 2,
                    ];
                }
            }
        }

        // Prioriza primero los bloques que rellenan huecos existentes o
        // amplían lo menos posible la jornada del grupo. La búsqueda DFS
        // encuentra así opciones compactas sin enumerar todas las combinaciones.
        if (count($candidatos) > 1) {
            $candidatosPuntuados = [];

            foreach ($candidatos as $candidato) {
                $detallesCandidato = [];

                foreach ($asignaciones as $asignacion) {
                    $detallesCandidato[] = $this->crearDetalleTemporal(
                        $asignacion,
                        $candidato,
                        (int) $candidato['bloques']
                    );
                }

                $candidatosPuntuados[] = [
                    'candidato' => $candidato,
                    'puntaje' => $this->puntuarCompactacion(
                        array_merge($propuesta, $detallesCandidato)
                    ),
                ];
            }

            usort($candidatosPuntuados, function ($a, $b) {
                return $a['puntaje'] <=> $b['puntaje'];
            });

            $candidatos = array_map(
                fn ($item) => $item['candidato'],
                $candidatosPuntuados
            );
        }

        // No volver a ordenar por hora/índice después de puntuar compactación:
        // hacerlo sobrescribía la prioridad que acabamos de calcular.
        // La búsqueda completa (variacion = 0) conserva primero los candidatos
        // que rellenan huecos o reducen la amplitud del horario del grupo.
        // Las variaciones de la búsqueda parcial siguen diversificando abajo.

        // Diversifica el orden entre intentos de búsqueda parcial.
        if ($variacion > 0 && count($candidatos) > 1) {
            $gruposPorPeso = [];

            foreach ($candidatos as $candidato) {
                $gruposPorPeso[(int) $candidato['bloques']][] = $candidato;
            }

            $candidatos = [];

            foreach ($gruposPorPeso as $grupoCandidatos) {
                $cantidad = count($grupoCandidatos);
                $desplazamiento = ($variacion * 3) % max(1, $cantidad);

                $grupoCandidatos = array_merge(
                    array_slice($grupoCandidatos, $desplazamiento),
                    array_slice($grupoCandidatos, 0, $desplazamiento)
                );

                array_push($candidatos, ...$grupoCandidatos);
            }
        }

        // Cada tarea tiene un presupuesto propio y el proceso tiene un límite global ampliado.
        // La búsqueda se corta antes si encuentra una solución completa sin huecos.
        $limiteAnterior = $this->limiteNodosTarea;
        $limitePorTarea = $nodos + self::MAX_NODOS_OPCIONES_POR_TAREA;
        $this->limiteNodosTarea = $limiteAnterior === null
            ? min(self::MAX_NODOS_GENERACION_OPCIONES, $limitePorTarea)
            : min($limiteAnterior, $limitePorTarea);

        $opciones = [];
        $limiteOpciones = min(80, max(1, $maxOpciones));

        try {
            $this->explorarCombinacionesTarea(
                $tarea,
                $propuesta,
                $candidatos,
                $horas,
                0,
                [],
                $opciones,
                $nodos,
                0,
                $limiteOpciones
            );
        } finally {
            $this->limiteNodosTarea = $limiteAnterior;
        }

        /*
         * La búsqueda conserva todas las restricciones duras y ordena las
         * alternativas por compactación del horario de los grupos. No se
         * elimina ninguna opción válida: solo cambia el orden en que se
         * prueban. Así se favorecen clases corridas y se dejan huecos solo
         * cuando las disponibilidades/empalmes obligan a ello.
         */
        if (count($opciones) > 1) {
            $opcionesPuntuadas = [];

            foreach ($opciones as $opcion) {
                $puntaje = $this->puntuarCompactacion(
                    array_merge($propuesta, $opcion)
                );

                $opcionesPuntuadas[] = [
                    'opcion' => $opcion,
                    'puntaje' => $puntaje,
                ];
            }

            usort($opcionesPuntuadas, function ($a, $b) {
                return $a['puntaje'] <=> $b['puntaje'];
            });

            $opciones = array_map(
                fn ($item) => $item['opcion'],
                $opcionesPuntuadas
            );
        }

        // Llegar exactamente al máximo no demuestra por sí solo
        // que se hayan descartado alternativas. Se conserva el indicador
        // conservador si se alcanzó el tope de opciones.
        if (count($opciones) >= $limiteOpciones) {
            // Se alcanzó el límite de combinaciones por tarea; puede haber
            // más alternativas válidas que no se exploraron.
            $this->busquedaIncompleta = true;
        }

        return $opciones;
    }


    /**
     * Cuenta huecos por grupo o docente, separando estrictamente las jornadas.
     * El receso matutino no cuenta como hueco: los índices 2 y 3 son vecinos.
     */
    private function contarHuecosPor(array $detalles, string $campo): int
    {
        $ocupacion = [];

        foreach ($detalles as $detalle) {
            $entidadId = (int) ($detalle[$campo] ?? 0);
            $dia = (string) ($detalle['dia'] ?? '');
            $indice = (int) ($detalle['indice'] ?? 100);

            if ($entidadId <= 0 || $dia === '') {
                continue;
            }

            if ($indice >= 100) {
                // La jornada vespertina tiene dos bloques propios (0 y 1).
                $jornada = 'vespertina';
                $indice -= 100;
            } else {
                $jornada = 'matutina';
            }

            $ocupacion[$entidadId][$dia][$jornada][$indice] = true;
        }

        $huecos = 0;
        foreach ($ocupacion as $dias) {
            foreach ($dias as $jornadas) {
                foreach ($jornadas as $indices) {
                    $bloques = array_keys($indices);
                    sort($bloques, SORT_NUMERIC);
                    if (count($bloques) < 2) {
                        continue;
                    }
                    for ($i = 1; $i < count($bloques); $i++) {
                        $huecos += max(0, (int) $bloques[$i] - (int) $bloques[$i - 1] - 1);
                    }
                }
            }
        }

        return $huecos;
    }

    /**
     * Puntuación lexicográfica: primero huecos grupales, después docentes;
     * los turnos matutino y vespertino nunca se consideran una sola secuencia.
     */
    private function puntuarCompactacion(array $detalles): array
    {
        $ocupacion = [];
        foreach ($detalles as $detalle) {
            $indice = (int) ($detalle['indice'] ?? 100);
            $jornada = $indice >= 100 ? 'vespertina' : 'matutina';
            if ($jornada === 'vespertina') {
                $indice -= 100;
            }
            $grupoId = (int) ($detalle['grupo_id'] ?? 0);
            $dia = (string) ($detalle['dia'] ?? '');
            if ($grupoId > 0 && $dia !== '') {
                $ocupacion[$grupoId][$dia][$jornada][$indice] = true;
            }
        }

        $amplitud = 0;
        $inicioAcumulado = 0;
        $finAcumulado = 0;
        foreach ($ocupacion as $dias) {
            foreach ($dias as $jornadas) {
                foreach ($jornadas as $indices) {
                    $bloques = array_keys($indices);
                    sort($bloques, SORT_NUMERIC);
                    if (!$bloques) continue;
                    $primero = (int) reset($bloques);
                    $ultimo = (int) end($bloques);
                    $amplitud += $ultimo - $primero + 1;
                    $inicioAcumulado += $primero;
                    $finAcumulado += $ultimo;
                }
            }
        }

        return [
            $this->contarHuecosPor($detalles, 'grupo_id'),
            $this->contarHuecosPor($detalles, 'docente_id'),
            $amplitud,
            $inicioAcumulado,
            $finAcumulado,
        ];
    }

    /**
     * Mejora local de la compactación. Solo mueve bloques matutinos individuales,
     * valida cada destino con las mismas reglas duras del generador y conserva
     * todos los detalles. Las sesiones compartidas/vespertinas quedan intactas.
     */
    private function compactarHuecos(array $detalles, array $asignaciones): array
    {
        $porId = [];
        foreach ($asignaciones as $asignacion) {
            $porId[(int) $asignacion['asignacion_materia_id']] = $asignacion;
        }

        $puntajeActual = $this->puntuarCompactacion($detalles);
        $maxPasadas = 3;
        for ($pasada = 0; $pasada < $maxPasadas; $pasada++) {
            $huboMejora = false;
            foreach (array_keys($detalles) as $posicion) {
                $actual = $detalles[$posicion] ?? null;
                if (!$actual || (int) ($actual['indice'] ?? 100) >= 100) {
                    continue;
                }
                $id = (int) ($actual['asignacion_materia_id'] ?? 0);
                if (!isset($porId[$id])) continue;

                $sinActual = $detalles;
                unset($sinActual[$posicion]);
                $sinActual = array_values($sinActual);
                $tarea = ['asignaciones' => [$porId[$id]]];
                $mejorMovimiento = null;
                $mejorPuntaje = $puntajeActual;

                foreach (self::DIAS as $dia) {
                    foreach (self::BLOQUES as $indice => $bloque) {
                        if ($dia === $actual['dia'] && $indice === (int) $actual['indice']) {
                            continue;
                        }
                        if (!$this->disponibilidadCubre($porId[$id], $dia, $bloque['inicio'], $bloque['fin'])) {
                            continue;
                        }
                        if (!$this->sesionDisponible(
                            $tarea, $sinActual, $dia,
                            $bloque['inicio'], $bloque['fin'], $indice
                        )) {
                            continue;
                        }

                        $nuevo = $this->crearDetalleTemporal($porId[$id], [
                            'dia' => $dia,
                            'indice' => $indice,
                            'hora_inicio' => $bloque['inicio'],
                            'hora_fin' => $bloque['fin'],
                        ], 1);
                        $candidato = array_merge($sinActual, [$nuevo]);
                        $puntaje = $this->puntuarCompactacion($candidato);
                        if ($puntaje < $mejorPuntaje) {
                            $mejorPuntaje = $puntaje;
                            $mejorMovimiento = $candidato;
                        }
                    }
                }

                if ($mejorMovimiento !== null) {
                    $detalles = $mejorMovimiento;
                    $puntajeActual = $mejorPuntaje;
                    $huboMejora = true;
                }
            }
            if (!$huboMejora) break;
        }

        $this->mejorPuntajeCompactacion = $this->puntuarCompactacion($detalles);
        return $detalles;
    }

    /**
     * Explora combinaciones de bloques para una tarea con poda por conflictos.
     */
    private function explorarCombinacionesTarea(
        array $tarea,
        array $propuestaBase,
        array $candidatos,
        int $cantidadNecesaria,
        int $indiceInicio,
        array $seleccionados,
        array &$opciones,
        int &$nodos,
        int $bloquesSeleccionados,
        int $maxOpciones
    ): void {
        $limiteNodos = $this->limiteNodosTarea
            ?? self::MAX_NODOS_GENERACION_OPCIONES;

        if (count($opciones) >= $maxOpciones) {
            return;
        }

        if ($bloquesSeleccionados === $cantidadNecesaria) {
            $detalles = [];

            foreach ($seleccionados as $bloque) {
                foreach ($tarea['asignaciones'] as $asignacion) {
                    $detalles[] = $this->crearDetalleTemporal(
                        $asignacion,
                        $bloque,
                        (int) $bloque['bloques']
                    );
                }
            }

            $opciones[] = $detalles;
            return;
        }

        if ($nodos >= $limiteNodos) {
            $this->busquedaIncompleta = true;
            return;
        }

        $faltan = $cantidadNecesaria - $bloquesSeleccionados;
        $capacidadRestante = 0;

        for ($j = $indiceInicio; $j < count($candidatos); $j++) {
            $capacidadRestante += (int) $candidatos[$j]['bloques'];
        }

        if ($capacidadRestante < $faltan) {
            return;
        }

        // La propuesta temporal se construye una sola vez por nivel.
        $propuestaTemporal = $propuestaBase;

        foreach ($seleccionados as $seleccionado) {
            foreach ($tarea['asignaciones'] as $asignacion) {
                $propuestaTemporal[] = $this->crearDetalleTemporal(
                    $asignacion,
                    $seleccionado,
                    (int) $seleccionado['bloques']
                );
            }
        }

        $totalCandidatos = count($candidatos);

        for ($i = $indiceInicio; $i < $totalCandidatos; $i++) {
            if (
                $nodos >= $limiteNodos ||
                count($opciones) >= $maxOpciones
            ) {
                if ($nodos >= $limiteNodos) {
                    $this->busquedaIncompleta = true;
                }

                return;
            }

            $bloque = $candidatos[$i];
            $peso = (int) $bloque['bloques'];

            if ($bloquesSeleccionados + $peso > $cantidadNecesaria) {
                continue;
            }

            $nodos++;

            if (!$this->sesionDisponible(
                $tarea,
                $propuestaTemporal,
                $bloque['dia'],
                $bloque['hora_inicio'],
                $bloque['hora_fin'],
                (int) $bloque['indice']
            )) {
                continue;
            }

            $siguiente = $seleccionados;
            $siguiente[] = $bloque;

            $this->explorarCombinacionesTarea(
                $tarea,
                $propuestaBase,
                $candidatos,
                $cantidadNecesaria,
                $i + 1,
                $siguiente,
                $opciones,
                $nodos,
                $bloquesSeleccionados + $peso,
                $maxOpciones
            );
        }
    }


    /** Cuenta bloques base que cumplen disponibilidad para ordenar tareas. */
    private function contarCandidatosBase(array $tarea): int
    {
        $cantidad = 0;

        if ($this->tareaPuedeUsarJornada($tarea, 'matutina')) {
            foreach (self::DIAS as $dia) {
                foreach (self::BLOQUES as $bloque) {
                    $disponible = true;
                    foreach ($tarea['asignaciones'] as $asignacion) {
                        if (!$this->disponibilidadCubre($asignacion, $dia, $bloque['inicio'], $bloque['fin'])) {
                            $disponible = false;
                            break;
                        }
                    }
                    if ($disponible) {
                        $cantidad++;
                    }
                }
            }
        }

        if ($this->tareaPuedeUsarJornada($tarea, 'vespertina')) {
            foreach (self::DIAS as $dia) {
                $disponible = true;
                foreach ($tarea['asignaciones'] as $asignacion) {
                    if (!$this->disponibilidadCubre($asignacion, $dia, '16:00', '17:40')) {
                        $disponible = false;
                        break;
                    }
                }
                if ($disponible) {
                    $cantidad += 2;
                }
            }
        }

        return $cantidad;
    }


    /**
     * Construye tareas individuales y sesiones compartidas.
     */
    private function construirTareas(array $asignaciones): array
    {
        $tareas = [];
        $utilizadas = [];

        foreach ($asignaciones as $indice => $asignacion) {
            if (isset($utilizadas[$indice])) {
                continue;
            }

            $parejaEncontrada = null;

            foreach ($asignaciones as $otroIndice => $otraAsignacion) {
                if (
                    $indice === $otroIndice ||
                    isset($utilizadas[$otroIndice])
                ) {
                    continue;
                }

                if (
                    $this->sonAsignacionesCompartidas(
                        $asignacion,
                        $otraAsignacion
                    )
                ) {
                    $parejaEncontrada = $otroIndice;
                    break;
                }
            }

            if ($parejaEncontrada !== null) {
                $otraAsignacion = $asignaciones[$parejaEncontrada];

                $utilizadas[$indice] = true;
                $utilizadas[$parejaEncontrada] = true;

                $tareas[] = [
                    'compartida' => true,
                    'asignaciones' => [
                        $asignacion,
                        $otraAsignacion,
                    ],
                ];

                continue;
            }

            $utilizadas[$indice] = true;

            $tareas[] = [
                'compartida' => false,
                'asignaciones' => [$asignacion],
            ];
        }

        // Heurística MRV: primero las tareas con menos bloques candidatos
        // reales, no simplemente las que tienen menos filas de disponibilidad.
        foreach ($tareas as &$tarea) {
            $tarea['_candidatos'] = $this->contarCandidatosBase($tarea);
            $tarea['_demanda'] = (int) $tarea['asignaciones'][0]['horas_semanales'];
        }
        unset($tarea);

        usort($tareas, function ($a, $b) {
            $comparacion = $a['_candidatos'] <=> $b['_candidatos'];
            if ($comparacion !== 0) {
                return $comparacion;
            }
            return $b['_demanda'] <=> $a['_demanda'];
        });

        foreach ($tareas as &$tarea) {
            unset($tarea['_candidatos'], $tarea['_demanda']);
        }
        unset($tarea);

        return $tareas;
    }

    /**
     * Intenta programar todos los bloques de una tarea.
     *
     * Permite combinar bloques matutinos individuales y sesiones
     * vespertinas de dos bloques dentro de una misma asignación.
     * Conserva las validaciones de horas iguales para sesiones compartidas
     * y las restricciones centralizadas en sesionDisponible().
     */
    private function programarTarea(
        array $tarea,
        array $propuesta,
        int $variacion = 0
    ): array {
        $asignaciones = $tarea['asignaciones'] ?? [];
        $horas = (int) ($asignaciones[0]['horas_semanales'] ?? 0);

        if (empty($asignaciones) || $horas <= 0) {
            return [
                'exito' => false,
                'motivo' => 'La asignación no tiene horas distribuidas.',
                'detalles' => [],
            ];
        }

        foreach ($asignaciones as $asignacion) {
            if ((int) $asignacion['horas_semanales'] !== $horas) {
                return [
                    'exito' => false,
                    'motivo' => 'Las asignaciones de la sesión compartida no tienen la misma cantidad de horas.',
                    'detalles' => [],
                ];
            }
        }

        // En la búsqueda parcial solo necesitamos una solución para esta tarea.
        // Variamos el orden de candidatos entre intentos y limitamos la exploración
        // para evitar generar miles de combinaciones que después se descartan.
        $nodos = 0;
        $limiteAnterior = $this->limiteNodosTarea ?? null;
        $this->limiteNodosTarea = 5000;
        $this->busquedaIncompleta = false;

        try {
            $opciones = $this->obtenerOpcionesTarea(
                $tarea,
                $propuesta,
                $nodos,
                $variacion,
                1
            );
        } finally {
            $this->limiteNodosTarea = $limiteAnterior;
        }

        if (!empty($opciones)) {
            return [
                'exito' => true,
                'motivo' => null,
                'detalles' => $opciones[0],
            ];
        }

        $motivo = $this->busquedaIncompleta
            ? 'La búsqueda parcial alcanzó su límite de exploración para esta asignación.'
            : 'No se encontró una combinación completa de bloques matutinos y/o sesiones vespertinas sin empalmes que cubra todas las horas semanales respetando las restricciones.';

        return [
            'exito' => false,
            'motivo' => $motivo,
            'detalles' => [],
        ];
    }

    /**
     * Determina qué jornadas están cubiertas por la disponibilidad.
     */
    private function obtenerJornadasDisponibles(
        array $asignacion
    ): array {
        $jornadas = [];

        foreach ($asignacion['disponibilidades'] as $disponibilidad) {
            $inicio = substr(
                $disponibilidad['hora_inicio'],
                0,
                5
            );

            $fin = substr(
                $disponibilidad['hora_fin'],
                0,
                5
            );

            foreach (self::BLOQUES as $bloque) {
                if (
                    $inicio <= $bloque['inicio'] &&
                    $fin >= $bloque['fin']
                ) {
                    $jornadas['matutina'] = true;
                }
            }

            if (
                $inicio <= '16:00' &&
                $fin >= '17:40'
            ) {
                $jornadas['vespertina'] = true;
            }
        }

        $docenteId = (int) ($asignacion['docente_id'] ?? 0);

        return array_values(array_filter(
            array_keys($jornadas),
            fn ($jornada) => $this->docentePuedeUsarJornada($docenteId, $jornada)
        ));
    }

    /**
     * Programa bloques individuales de 50 minutos.
     */
    private function programarMatutino(
        array $tarea,
        array $propuesta,
        int $horas,
        int $variacion = 0
    ): array {
        $asignaciones = $tarea['asignaciones'];
        $principal = $asignaciones[0];

        $candidatos = [];

        foreach (self::DIAS as $dia) {
            foreach (self::BLOQUES as $indice => $bloque) {
                $disponibles = true;

                foreach ($asignaciones as $asignacion) {
                    if (
                        !$this->disponibilidadCubre(
                            $asignacion,
                            $dia,
                            $bloque['inicio'],
                            $bloque['fin']
                        )
                    ) {
                        $disponibles = false;
                        break;
                    }
                }

                if ($disponibles) {
                    $candidatos[] = [
                        'dia' => $dia,
                        'indice' => $indice,
                        'hora_inicio' => $bloque['inicio'],
                        'hora_fin' => $bloque['fin'],
                    ];
                }
            }
        }

        if (count($candidatos) > 1 && $variacion > 0) {
            $desplazamiento = ($variacion * 3) % count($candidatos);
            $candidatos = array_merge(
                array_slice($candidatos, $desplazamiento),
                array_slice($candidatos, 0, $desplazamiento)
            );
        }

        if (count($candidatos) < $horas) {
            return [
                'exito' => false,
                'motivo' => 'No existen suficientes bloques matutinos disponibles para cubrir las horas semanales.',
                'detalles' => [],
            ];
        }

        // Buscar una combinación completa de bloques, retrocediendo cuando
        // una elección impide completar las horas de esta materia.
        $detalles = $this->buscarCombinacionMatutina(
            $tarea,
            $propuesta,
            $candidatos,
            $horas,
            0,
            [],
            $variacion,
            0
        );

        if ($detalles === null) {
            return [
                'exito' => false,
                'motivo' => 'No se encontraron suficientes espacios sin empalmes para cubrir todos los bloques matutinos respetando el máximo de dos bloques diarios.',
                'detalles' => [],
            ];
        }

        return [
            'exito' => true,
            'motivo' => null,
            'detalles' => $detalles,
        ];
    }

    /**
     * Busca una combinación completa de bloques matutinos para una tarea.
     * No se queda con el primer bloque disponible: retrocede y prueba otras
     * combinaciones cuando no puede completar la cantidad semanal.
     */
    private function buscarCombinacionMatutina(
        array $tarea,
        array $propuestaBase,
        array $candidatos,
        int $cantidadNecesaria,
        int $indiceInicio,
        array $seleccionados,
        int $variacion,
        int $nodos
    ): ?array {
        if (count($seleccionados) === $cantidadNecesaria) {
            $detalles = [];
            foreach ($seleccionados as $bloque) {
                foreach ($tarea['asignaciones'] as $asignacion) {
                    $detalles[] = $this->crearDetalleTemporal($asignacion, $bloque, 1);
                }
            }
            return $detalles;
        }

        // Presupuesto local para evitar que una sola materia bloquee la petición.
        if ($nodos >= 12000) {
            return null;
        }

        $faltan = $cantidadNecesaria - count($seleccionados);
        $ultimoIndice = count($candidatos) - $faltan;

        for ($i = $indiceInicio; $i <= $ultimoIndice; $i++) {
            $bloque = $candidatos[$i];
            $propuestaTemporal = $propuestaBase;

            foreach ($seleccionados as $seleccionado) {
                foreach ($tarea['asignaciones'] as $asignacion) {
                    $propuestaTemporal[] = $this->crearDetalleTemporal($asignacion, $seleccionado, 1);
                }
            }

            if (!$this->sesionDisponible(
                $tarea,
                $propuestaTemporal,
                $bloque['dia'],
                $bloque['hora_inicio'],
                $bloque['hora_fin'],
                (int) $bloque['indice']
            )) {
                continue;
            }

            $siguienteSeleccion = $seleccionados;
            $siguienteSeleccion[] = $bloque;

            $resultado = $this->buscarCombinacionMatutina(
                $tarea,
                $propuestaBase,
                $candidatos,
                $cantidadNecesaria,
                $i + 1,
                $siguienteSeleccion,
                $variacion,
                $nodos + 1
            );

            if ($resultado !== null) {
                return $resultado;
            }
        }

        return null;
    }

    /**
     * Programa sesiones vespertinas de dos bloques consecutivos.
     * Cada sesión se guarda como un intervalo de 16:00 a 17:40.
     */
    private function programarVespertino(
        array $tarea,
        array $propuesta,
        int $horas,
        int $variacion = 0
    ): array {
        if ($horas % 2 !== 0) {
            return [
                'exito' => false,
                'motivo' => 'La jornada vespertina requiere sesiones completas de dos bloques; las horas distribuidas son impares.',
                'detalles' => [],
            ];
        }

        $sesionesNecesarias = intdiv($horas, 2);
        $detalles = [];
        $propuestaTemporal = $propuesta;
        $dias = self::DIAS;

        if ($variacion > 0) {
            $desplazamiento = $variacion % count($dias);
            $dias = array_merge(
                array_slice($dias, $desplazamiento),
                array_slice($dias, 0, $desplazamiento)
            );
        }

        foreach ($dias as $dia) {
            if (count($detalles) >= $sesionesNecesarias * count($tarea['asignaciones'])) {
                break;
            }

            $disponibles = true;

            foreach ($tarea['asignaciones'] as $asignacion) {
                if (
                    !$this->disponibilidadCubre(
                        $asignacion,
                        $dia,
                        '16:00',
                        '17:40'
                    )
                ) {
                    $disponibles = false;
                    break;
                }
            }

            if (!$disponibles) {
                continue;
            }

            if (
                !$this->sesionDisponible(
                    $tarea,
                    $propuestaTemporal,
                    $dia,
                    '16:00',
                    '17:40',
                    100
                )
            ) {
                continue;
            }

            foreach ($tarea['asignaciones'] as $asignacion) {
                $detalle = $this->crearDetalleTemporal(
                    $asignacion,
                    [
                        'dia' => $dia,
                        'indice' => 100,
                        'hora_inicio' => '16:00',
                        'hora_fin' => '17:40',
                    ],
                    2
                );

                $detalles[] = $detalle;
                $propuestaTemporal[] = $detalle;
            }
        }

        $esperados = $sesionesNecesarias *
            count($tarea['asignaciones']);

        if (count($detalles) !== $esperados) {
            return [
                'exito' => false,
                'motivo' => 'No existen suficientes sesiones vespertinas sin empalmes para cubrir todas las horas.',
                'detalles' => [],
            ];
        }

        return [
            'exito' => true,
            'motivo' => null,
            'detalles' => $detalles,
        ];
    }

    /**
     * Determina si un docente puede utilizar una jornada.
     * Erick (39) y Alexander (47): únicamente vespertino.
     * Los demás docentes: únicamente matutino.
     */
    private function docentePuedeUsarJornada(
        int $docenteId,
        string $jornada
    ): bool {
        $esDocenteVespertino = in_array(
            $docenteId,
            [
                self::DOCENTE_ERICK_ID,
                self::DOCENTE_ALEXANDER_ID,
            ],
            true
        );

        if ($jornada === 'vespertina') {
            return $esDocenteVespertino;
        }

        if ($jornada === 'matutina') {
            return !$esDocenteVespertino;
        }

        return false;
    }

    /**
     * Comprueba que todas las asignaciones de una tarea puedan usar
     * la jornada solicitada.
     */
    private function tareaPuedeUsarJornada(
        array $tarea,
        string $jornada
    ): bool {
        $asignaciones = $tarea['asignaciones'] ?? [];

        if (empty($asignaciones)) {
            return false;
        }

        foreach ($asignaciones as $asignacion) {
            if (!$this->docentePuedeUsarJornada(
                (int) ($asignacion['docente_id'] ?? 0),
                $jornada
            )) {
                return false;
            }
        }

        return true;
    }

    /**
     * Comprueba si la disponibilidad cubre el intervalo completo.
     */
    private function disponibilidadCubre(
        array $asignacion,
        string $dia,
        string $horaInicio,
        string $horaFin
    ): bool {
        foreach ($asignacion['disponibilidades'] as $disponibilidad) {
            if (
                $disponibilidad['dia'] === $dia &&
                substr($disponibilidad['hora_inicio'], 0, 5) <= $horaInicio &&
                substr($disponibilidad['hora_fin'], 0, 5) >= $horaFin
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Valida empalmes de docente, grupo y consecutividad.
     */
    private function sesionDisponible(
        array $tarea,
        array $propuesta,
        string $dia,
        string $horaInicio,
        string $horaFin,
        int $indice
    ): bool {
        $esSesionVespertina = (
            $horaInicio === '16:00' &&
            $horaFin === '17:40' &&
            $indice >= 100
        );

        $jornada = $esSesionVespertina ? 'vespertina' : 'matutina';

        if (!$this->tareaPuedeUsarJornada($tarea, $jornada)) {
            return false;
        }

        if (
            ($esSesionVespertina && ($horaInicio !== '16:00' || $horaFin !== '17:40')) ||
            (!$esSesionVespertina && ($horaInicio === '16:00' || $horaFin === '17:40' || $indice >= 100))
        ) {
            return false;
        }

        foreach ($tarea['asignaciones'] as $asignacion) {
            $grupoId = (int) $asignacion['grupo_id'];
            $docenteId = (int) $asignacion['docente_id'];

            // Alexander (47) únicamente puede impartir en los grupos 1C, 3C y 5C.
            if ($docenteId === self::DOCENTE_ALEXANDER_ID) {
                $grupoNombre = strtoupper(trim((string) ($asignacion['grupo'] ?? '')));

                if (!in_array($grupoNombre, ['1C', '3C', '5C'], true)) {
                    return false;
                }
            }

            if (
                $this->grupoTieneEmpalme(
                    $propuesta,
                    $grupoId,
                    $dia,
                    $horaInicio,
                    $horaFin
                )
            ) {
                return false;
            }

            /*
             * El docente no puede tener otro grupo en ese horario.
             * Las sesiones compartidas se insertan como una sola tarea,
             * por lo que sus dos asignaciones no se comparan entre sí.
             */
            if (
                $this->docenteTieneEmpalme(
                    $propuesta,
                    $docenteId,
                    $dia,
                    $horaInicio,
                    $horaFin
                )
            ) {
                return false;
            }

            // Una materia no puede ocupar más de dos bloques en el mismo día
            // para el mismo grupo, aunque los bloques no sean consecutivos.
            // Esto obliga a repartir las materias de 3 o 4 horas en varios días.
            $bloquesNuevaSesion = $indice >= 100 ? 2 : 1;

            if ($this->superaMaximoBloquesMateriaPorDia(
                $propuesta,
                $grupoId,
                (int) $asignacion['materia_id'],
                $dia,
                $bloquesNuevaSesion
            )) {
                return false;
            }

            if (
                $indice < 100 &&
                $this->superaBloquesConsecutivos(
                    $propuesta,
                    $grupoId,
                    (int) $asignacion['materia_id'],
                    $dia,
                    $indice
                )
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Impide concentrar más de dos bloques de una misma materia
     * en un mismo día para el mismo grupo.
     */
    private function superaMaximoBloquesMateriaPorDia(
        array $propuesta,
        int $grupoId,
        int $materiaId,
        string $dia,
        int $bloquesNuevaSesion = 1
    ): bool {
        $bloquesExistentes = 0;

        foreach ($propuesta as $clase) {
            if (
                (int) $clase['grupo_id'] === $grupoId &&
                (int) $clase['materia_id'] === $materiaId &&
                $clase['dia'] === $dia
            ) {
                $bloquesExistentes += (int) ($clase['bloques'] ?? 1);
            }
        }

        return ($bloquesExistentes + $bloquesNuevaSesion) > 2;
    }

    /**
     * Prepara un detalle temporal para validar y posteriormente guardar.
     */
    private function crearDetalleTemporal(
        array $asignacion,
        array $bloque,
        int $cantidadBloques
    ): array {
        return [
            'asignacion_materia_id' =>
                (int) $asignacion['asignacion_materia_id'],
            'docente_id' => (int) $asignacion['docente_id'],
            'materia_id' => (int) $asignacion['materia_id'],
            'grupo_id' => (int) $asignacion['grupo_id'],
            'dia' => $bloque['dia'],
            'indice' => (int) $bloque['indice'],
            'hora_inicio' => $bloque['hora_inicio'],
            'hora_fin' => $bloque['hora_fin'],
            'bloques' => $cantidadBloques,
        ];
    }

    /**
     
     */
    private function analizarContinuidadGrupos(array $detalles): array
    {
        $ocupacion = [];

        foreach ($detalles as $detalle) {
            $indice = (int) ($detalle['indice'] ?? 100);

            if ($indice >= 100) {
                continue;
            }

            $grupoId = (int) ($detalle['grupo_id'] ?? 0);
            $dia = (string) ($detalle['dia'] ?? '');

            if ($grupoId <= 0 || $dia === '' || $indice < 0 || $indice >= count(self::BLOQUES)) {
                continue;
            }

            $ocupacion[$grupoId][$dia][$indice] = true;
        }

        $huecos = [];

        foreach ($ocupacion as $grupoId => $dias) {
            foreach ($dias as $dia => $indices) {
                $bloquesOcupados = array_keys($indices);
                sort($bloquesOcupados, SORT_NUMERIC);

                if (count($bloquesOcupados) < 2) {
                    continue;
                }

                $primero = (int) reset($bloquesOcupados);
                $ultimo = (int) end($bloquesOcupados);

                for ($indice = $primero + 1; $indice < $ultimo; $indice++) {
                    if (!isset($indices[$indice])) {
                        $bloque = self::BLOQUES[$indice];

                        $huecos[] = [
                            'grupo_id' => (int) $grupoId,
                            'dia' => $dia,
                            'indice' => $indice,
                            'hora_inicio' => $bloque['inicio'],
                            'hora_fin' => $bloque['fin'],
                        ];
                    }
                }
            }
        }

        return [
            'valido' => empty($huecos),
            'huecos_internos' => count($huecos),
            'detalles' => $huecos,
        ];
    }

    /**
     * Genera las observaciones de la propuesta.
     */
    private function crearObservaciones(array $pendientes): ?string
    {
        if (empty($pendientes)) {
            return 'Todas las asignaciones fueron programadas.';
        }

        $observaciones = [
            'La propuesta contiene asignaciones pendientes:',
        ];

        foreach ($pendientes as $pendiente) {
            $observaciones[] =
                'Grupo ' . ($pendiente['grupo'] ?? 'Sin grupo') .
                ' - ' . ($pendiente['materia'] ?? 'Sin materia') .
                ': ' . $pendiente['motivo'];
        }

        return implode("\n", $observaciones);
    }
}
