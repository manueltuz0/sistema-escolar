<?php

namespace App\Http\Controllers;

use App\Models\CicloEscolar;
use App\Models\Grupo;
use App\Models\Inscripcion;
use App\Models\HistorialGrupo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PromocionController extends Controller
{
    /** Pantalla principal de promoción. */
    public function index(Request $request)
    {
        // El origen siempre es el periodo escolar activo.
        $periodoActivo = CicloEscolar::where('activo', true)->first();
        $periodoOrigen = $periodoActivo;
        $periodoOrigenId = $periodoOrigen?->id;

        // El destino es el periodo registrado inmediatamente después del activo.
        $periodoDestino = $periodoOrigen
            ? CicloEscolar::where('fecha_inicio', '>', $periodoOrigen->fecha_inicio)
                ->orderBy('fecha_inicio')
                ->orderBy('id')
                ->first()
            : null;
        $periodoDestinoId = $periodoDestino?->id;

        // Se conservan estas variables para compatibilidad con la vista y sus formularios.
        $periodos = collect();
        $periodosDestino = $periodoDestino ? collect([$periodoDestino]) : collect();

        $grupos = collect();
        $grupoSeleccionado = null;
        $grupoSeleccionadoId = $request->input('grupo_id');
        $inscripciones = collect();
        // Se conserva temporalmente esta variable para no romper la vista actual.
        // La sección de reinscripciones se retirará al actualizar la vista.
        $pendientesReinscripcion = collect();

        if ($periodoOrigen) {
            $grupos = $this->obtenerGruposOrigen($periodoOrigen, $periodoDestino?->id ? (int) $periodoDestino->id : null);

            if ($grupoSeleccionadoId) {
                $grupoSeleccionado = $grupos->firstWhere('id', (int) $grupoSeleccionadoId);
                if (!$grupoSeleccionado) {
                    $grupoSeleccionadoId = null;
                }
            }

            if ($grupoSeleccionado) {
                $inscripciones = $this->obtenerInscripcionesOrigen(
                    (int) $periodoOrigen->id,
                    (int) $grupoSeleccionado->id,
                    $periodoDestino?->id ? (int) $periodoDestino->id : null
                );
            }
        }

        $totalAlumnos = $inscripciones->count();
        $totalGrupos = $grupos->count();
        $totalAlumnosPeriodo = $grupos->sum('alumnos_activos_count');
        $periodoCompletado = $periodoDestino !== null && $totalAlumnosPeriodo === 0;
        $vistaPrevia = false;
        $movimientos = collect();

        return view('promocion.index', compact(
            'periodos', 'periodosDestino', 'periodoActivo', 'periodoOrigen',
            'periodoDestino', 'periodoOrigenId', 'periodoDestinoId', 'grupos',
            'grupoSeleccionado', 'grupoSeleccionadoId', 'inscripciones',
            'pendientesReinscripcion', 'totalAlumnos', 'totalGrupos',
            'totalAlumnosPeriodo', 'periodoCompletado', 'vistaPrevia', 'movimientos'
        ));
    }

    /** Genera una vista previa; no modifica información en la base de datos. */
    public function previsualizar(Request $request)
    {
        $datos = $request->validate([
            'periodo_origen' => ['required', 'exists:ciclos_escolares,id'],
            'periodo_destino' => ['required', 'exists:ciclos_escolares,id', 'different:periodo_origen'],
            'grupo_id' => ['required', 'exists:grupos,id'],
            'decisiones' => ['required', 'array', 'min:1'],
        ]);

        $grupo = Grupo::where('id', $datos['grupo_id'])
            ->where('ciclo_escolar_id', $datos['periodo_origen'])
            ->first();

        if (!$grupo) {
            throw ValidationException::withMessages([
                'grupo_id' => 'El grupo seleccionado no pertenece al periodo de origen.',
            ]);
        }

        $movimientos = $this->calcularMovimientos(
            (int) $datos['periodo_origen'],
            (int) $datos['periodo_destino'],
            (int) $datos['grupo_id'],
            $datos['decisiones']
        );

        $periodos = CicloEscolar::orderByDesc('fecha_inicio')->orderByDesc('id')->get();
        $periodoActivo = CicloEscolar::where('activo', true)->first();
        $periodoOrigen = CicloEscolar::findOrFail($datos['periodo_origen']);
        $periodoDestino = CicloEscolar::findOrFail($datos['periodo_destino']);
        $periodoOrigenId = $periodoOrigen->id;
        $periodoDestinoId = $periodoDestino->id;
        $periodosDestino = $periodos
            ->reject(fn ($periodo) => (int) $periodo->id === (int) $periodoOrigen->id)
            ->values();

        $grupos = $this->obtenerGruposOrigen($periodoOrigen, (int) $periodoDestino->id);
        $grupoSeleccionado = $grupo;
        $grupoSeleccionadoId = $grupo->id;
        $inscripciones = $this->obtenerInscripcionesOrigen(
            (int) $periodoOrigen->id,
            (int) $grupo->id,
            (int) $periodoDestino->id
        );

        $pendientesReinscripcion = collect();
        $totalAlumnos = $inscripciones->count();
        $totalGrupos = $grupos->count();
        $totalAlumnosPeriodo = $grupos->sum('alumnos_activos_count');
        $periodoCompletado = $totalAlumnosPeriodo === 0;
        $vistaPrevia = true;

        return view('promocion.index', compact(
            'periodos', 'periodosDestino', 'periodoActivo', 'periodoOrigen',
            'periodoDestino', 'periodoOrigenId', 'periodoDestinoId', 'grupos',
            'grupoSeleccionado', 'grupoSeleccionadoId', 'inscripciones',
            'pendientesReinscripcion', 'totalAlumnos', 'totalGrupos',
            'totalAlumnosPeriodo', 'periodoCompletado', 'vistaPrevia', 'movimientos'
        ));
    }

    /** Guarda la promoción del grupo dentro de una transacción. */
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'periodo_origen' => ['required', 'exists:ciclos_escolares,id'],
            'periodo_destino' => ['required', 'exists:ciclos_escolares,id', 'different:periodo_origen'],
            'grupo_id' => ['required', 'exists:grupos,id'],
            'decisiones' => ['required', 'array', 'min:1'],
        ]);

        $grupo = Grupo::where('id', $datos['grupo_id'])
            ->where('ciclo_escolar_id', $datos['periodo_origen'])
            ->first();

        if (!$grupo) {
            throw ValidationException::withMessages([
                'grupo_id' => 'El grupo seleccionado no pertenece al periodo de origen.',
            ]);
        }

        $cantidadGuardada = DB::transaction(function () use ($datos) {
            $movimientos = $this->calcularMovimientos(
                (int) $datos['periodo_origen'],
                (int) $datos['periodo_destino'],
                (int) $datos['grupo_id'],
                $datos['decisiones'],
                true
            );

            foreach ($movimientos as $movimiento) {
                $alumno = $movimiento['alumno'];
                $inscripcionOrigen = $movimiento['inscripcion_origen'];
                $grupoDestino = $movimiento['grupo_destino'];

                $movimientoExistente = HistorialGrupo::where('alumno_id', $alumno->id)
                    ->where('periodo_anterior_id', $datos['periodo_origen'])
                    ->where('periodo_nuevo_id', $datos['periodo_destino'])
                    ->exists();

                if ($movimientoExistente) {
                    throw ValidationException::withMessages([
                        'decisiones' => "El alumno {$alumno->nombres} {$alumno->apellidos} ya fue procesado para este periodo.",
                    ]);
                }

                $yaInscrito = Inscripcion::where('alumno_id', $alumno->id)
                    ->where('ciclo_escolar_id', $datos['periodo_destino'])
                    ->exists();

                if ($yaInscrito) {
                    throw ValidationException::withMessages([
                        'decisiones' => "El alumno {$alumno->nombres} {$alumno->apellidos} ya tiene una inscripción en el periodo destino.",
                    ]);
                }

                if ($movimiento['estado'] === 'inscribir') {
                    Inscripcion::create([
                        'alumno_id' => $alumno->id,
                        'grupo_id' => $grupoDestino->id,
                        'ciclo_escolar_id' => $datos['periodo_destino'],
                        'estado' => 'Inscrito',
                    ]);

                    // Se actualiza el grupo actual, pero NO la generación original del alumno.
                    $alumno->grupo_id = $grupoDestino->id;
                    $alumno->save();
                } elseif ($movimiento['estado'] === 'egreso') {
                    $alumno->estado = 'Egresado';
                    $alumno->save();
                }

                HistorialGrupo::create([
                    'alumno_id' => $alumno->id,
                    'grupo_anterior_id' => $inscripcionOrigen->grupo_id,
                    'grupo_nuevo_id' => $grupoDestino?->id,
                    'periodo_anterior_id' => $datos['periodo_origen'],
                    'periodo_nuevo_id' => $datos['periodo_destino'],
                    'tipo_movimiento' => $movimiento['tipo'],
                    'usuario_id' => Auth::id(),
                    'observaciones' => $movimiento['observaciones'],
                    'fecha_movimiento' => now(),
                ]);
            }

            return $movimientos->count();
        });

        return redirect()
            ->route('promocion.index', [
                'periodo_origen' => $datos['periodo_origen'],
                'periodo_destino' => $datos['periodo_destino'],
            ])
            ->with('success', "Se promovieron {$cantidadGuardada} alumnos del grupo {$grupo->nombre} correctamente.");
    }

    /** Obtiene los grupos del periodo y cuenta alumnos aún no procesados. */
    private function obtenerGruposOrigen(CicloEscolar $periodoOrigen, ?int $periodoDestinoId = null): Collection
    {
        return Grupo::where('ciclo_escolar_id', $periodoOrigen->id)
            ->withCount([
                'alumnos as alumnos_activos_count' => function ($query) use ($periodoOrigen, $periodoDestinoId) {
                    $query->where('estado', 'Activo')
                        ->whereHas('inscripciones', function ($inscripcion) use ($periodoOrigen) {
                            $inscripcion->where('ciclo_escolar_id', $periodoOrigen->id);
                        })
                        ->when($periodoDestinoId, function ($query) use ($periodoOrigen, $periodoDestinoId) {
                            $query->whereNotExists(function ($historial) use ($periodoOrigen, $periodoDestinoId) {
                                $historial->select(DB::raw(1))
                                    ->from('historial_grupos')
                                    ->whereColumn('historial_grupos.alumno_id', 'alumnos.id')
                                    ->where('historial_grupos.periodo_anterior_id', $periodoOrigen->id)
                                    ->where('historial_grupos.periodo_nuevo_id', $periodoDestinoId);
                            });
                        });
                },
            ])
            ->orderBy('grado')
            ->orderBy('nombre')
            ->get();
    }

    /** Obtiene alumnos activos inscritos en el periodo y grupo seleccionados. */
    private function obtenerInscripcionesOrigen(int $periodoId, ?int $grupoId = null, ?int $periodoDestinoId = null): Collection
    {
        return Inscripcion::with(['alumno', 'grupo'])
            ->where('ciclo_escolar_id', $periodoId)
            ->when($grupoId, fn ($query) => $query->where('grupo_id', $grupoId))
            ->whereHas('alumno', fn ($query) => $query->where('estado', 'Activo'))
            ->whereHas('grupo')
            ->whereHas('alumno')
            ->when($periodoDestinoId, function ($query) use ($periodoId, $periodoDestinoId) {
                $query->whereNotExists(function ($historial) use ($periodoId, $periodoDestinoId) {
                    $historial->select(DB::raw(1))
                        ->from('historial_grupos')
                        ->whereColumn('historial_grupos.alumno_id', 'inscripciones.alumno_id')
                        ->where('historial_grupos.periodo_anterior_id', $periodoId)
                        ->where('historial_grupos.periodo_nuevo_id', $periodoDestinoId);
                });
            })
            ->get()
            ->sortBy(fn ($inscripcion) => ($inscripcion->alumno->apellidos ?? '') . ' ' . ($inscripcion->alumno->nombres ?? ''))
            ->values();
    }

    /** Calcula el avance obligatorio al siguiente semestre; nunca permite repetir. */
    private function calcularMovimientos(
        int $periodoOrigenId,
        int $periodoDestinoId,
        int $grupoId,
        array $decisiones,
        bool $crearGruposDestino = false
    ): Collection
    {
        if ($periodoOrigenId === $periodoDestinoId) {
            throw ValidationException::withMessages([
                'periodo_destino' => 'Los periodos de origen y destino deben ser diferentes.',
            ]);
        }

        $grupoOrigen = Grupo::where('id', $grupoId)
            ->where('ciclo_escolar_id', $periodoOrigenId)
            ->first();

        if (!$grupoOrigen) {
            throw ValidationException::withMessages([
                'grupo_id' => 'El grupo no pertenece al periodo de origen.',
            ]);
        }

        $periodoOrigen = CicloEscolar::findOrFail($periodoOrigenId);
        $periodoDestino = CicloEscolar::findOrFail($periodoDestinoId);
        $this->validarPeriodoActivoYDestino($periodoOrigen, $periodoDestino);

        $inscripciones = $this->obtenerInscripcionesOrigen($periodoOrigenId, $grupoId, $periodoDestinoId);

        if ($inscripciones->isEmpty()) {
            throw ValidationException::withMessages([
                'decisiones' => 'Este grupo ya fue procesado o no tiene alumnos pendientes de promoción.',
            ]);
        }

        $idsPermitidos = $inscripciones->pluck('alumno_id')->map(fn ($id) => (string) $id)->all();

        foreach ($inscripciones as $inscripcion) {
            $alumnoId = (string) $inscripcion->alumno_id;

            if (!array_key_exists($alumnoId, $decisiones)) {
                throw ValidationException::withMessages([
                    'decisiones' => 'Debes confirmar la promoción de todos los alumnos del grupo.',
                ]);
            }

            if ($decisiones[$alumnoId] !== 'promover') {
                throw ValidationException::withMessages([
                    'decisiones' => 'La promoción es obligatoria. Ya no existe la opción de repetir semestre.',
                ]);
            }
        }

        foreach (array_keys($decisiones) as $idRecibido) {
            if (!in_array((string) $idRecibido, $idsPermitidos, true)) {
                throw ValidationException::withMessages([
                    'decisiones' => 'Se recibió un alumno que no pertenece a la lista pendiente del grupo.',
                ]);
            }
        }

        $semestresDisponibles = collect($periodoDestino->semestres ?? [])
            ->map(fn ($semestre) => (int) $semestre)
            ->all();

        $movimientos = collect();

        foreach ($inscripciones as $inscripcion) {
            $alumno = $inscripcion->alumno;
            $grupoActual = $inscripcion->grupo;
            $semestreActual = (int) $grupoActual->grado;

            $letraGrupo = preg_replace('/^[0-9]+/', '', trim($grupoActual->nombre));

            if ($semestreActual < 1 || $semestreActual > 6 || empty($letraGrupo)) {
                throw ValidationException::withMessages([
                    'decisiones' => "No se pudo determinar el semestre o grupo de {$alumno->nombres} {$alumno->apellidos}.",
                ]);
            }

            // Al concluir sexto semestre, el movimiento es egreso y no requiere grupo destino.
            if ($semestreActual === 6) {
                $movimientos->push([
                    'alumno' => $alumno,
                    'inscripcion_origen' => $inscripcion,
                    'grupo_destino' => null,
                    'tipo' => 'egreso',
                    'estado' => 'egreso',
                    'observaciones' => 'Concluyó sexto semestre y fue registrado como egresado.',
                ]);
                continue;
            }

            $semestreDestino = $semestreActual + 1;

            if (!in_array($semestreDestino, $semestresDisponibles, true)) {
                throw ValidationException::withMessages([
                    'periodo_destino' => "El periodo destino no tiene configurado el semestre {$semestreDestino}, necesario para promover al alumno.",
                ]);
            }

            // En la vista previa se construye un grupo temporal (sin guardarlo).
            // Al confirmar, se crea dentro de la misma transacción si todavía no existe.
            $grupoDestino = $this->obtenerOCrearGrupoDestino(
                $grupoActual,
                $semestreDestino,
                $periodoDestino,
                $crearGruposDestino
            );

            $movimientos->push([
                'alumno' => $alumno,
                'inscripcion_origen' => $inscripcion,
                'grupo_destino' => $grupoDestino,
                'tipo' => 'avanza',
                'estado' => 'inscribir',
                'observaciones' => "Promovido del semestre {$semestreActual} al semestre {$semestreDestino}.",
            ]);
        }

        return $movimientos;
    }


  
/**
 * Obtiene el grupo destino correspondiente o lo prepara automáticamente.
 * En previsualización no escribe en BD; al guardar lo crea si hace falta.
 */
private function obtenerOCrearGrupoDestino(
    Grupo $grupoOrigen,
    int $semestreDestino,
    CicloEscolar $periodoDestino,
    bool $crear
): Grupo {
    $letraGrupo = preg_replace('/^[0-9]+/', '', trim($grupoOrigen->nombre));
    $nombreDestino = $semestreDestino . $letraGrupo;

    $grupoDestino = Grupo::where('ciclo_escolar_id', $periodoDestino->id)
        ->where('nombre', $nombreDestino)
        ->first();

    if ($grupoDestino) {
        $mismaEspecialidad = mb_strtolower(trim((string) $grupoDestino->especialidad))
            === mb_strtolower(trim((string) $grupoOrigen->especialidad));

        if (
            (int) $grupoDestino->grado !== $semestreDestino ||
            !$mismaEspecialidad
        ) {
            throw ValidationException::withMessages([
                'grupo_id' => "El grupo {$nombreDestino} ya existe en el periodo destino, pero su semestre o especialidad no coincide con el grupo de origen. Revisa su configuración antes de continuar.",
            ]);
        }

        return $grupoDestino;
    }

    $nuevoGrupo = new Grupo();
    $nuevoGrupo->nombre = $nombreDestino;
    $nuevoGrupo->grado = $semestreDestino;
    $nuevoGrupo->ciclo_escolar_id = $periodoDestino->id;
    $nuevoGrupo->especialidad = $grupoOrigen->especialidad;

    if ($crear) {
        $nuevoGrupo->save();
    }

    return $nuevoGrupo;
}

    /** Verifica que el origen sea el periodo activo y el destino el siguiente registrado. */
    private function validarPeriodoActivoYDestino(CicloEscolar $periodoOrigen, CicloEscolar $periodoDestino): void
    {
        $periodoActivo = CicloEscolar::where('activo', true)->first();

        if (!$periodoActivo || (int) $periodoActivo->id !== (int) $periodoOrigen->id) {
            throw ValidationException::withMessages([
                'periodo_origen' => 'La promoción solo puede realizarse desde el periodo escolar que está activo actualmente. Actualiza la pantalla e inténtalo de nuevo.',
            ]);
        }

        $this->validarPeriodoSiguiente($periodoOrigen, $periodoDestino);
    }

    /** Asegura que el destino sea cronológicamente el periodo inmediato posterior. */
    private function validarPeriodoSiguiente(CicloEscolar $periodoOrigen, CicloEscolar $periodoDestino): void
    {
        $siguientePeriodo = CicloEscolar::where('fecha_inicio', '>', $periodoOrigen->fecha_inicio)
            ->orderBy('fecha_inicio')
            ->orderBy('id')
            ->first();

        if (!$siguientePeriodo || (int) $siguientePeriodo->id !== (int) $periodoDestino->id) {
            throw ValidationException::withMessages([
                'periodo_destino' => 'Debes seleccionar el periodo escolar inmediatamente posterior al periodo de origen.',
            ]);
        }
    }
}
