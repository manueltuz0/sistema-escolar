<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\AsignacionMateria;
use App\Models\Grupo;
use App\Models\PeriodoEvaluacion;
use App\Models\Alumno;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalificacionController extends Controller
{
    /**
     * Mostrar pantalla de captura general de calificaciones.
     */
    public function index(Request $request)
    {
        $ciclos = CicloEscolar::orderByDesc('fecha_inicio')->get();

        $cicloId = $request->ciclo_escolar_id;

        if (!$cicloId) {
            $cicloActivo = CicloEscolar::where('activo', true)
                ->orderByDesc('fecha_inicio')
                ->first();

            $cicloId = $cicloActivo?->id;
        }

        $grupoId = $request->grupo_id;
        $periodoId = $request->periodo_evaluacion_id;

        $busquedaAlumno = $request->busqueda_alumno;
        $alumnosBusqueda = collect();

        if ($busquedaAlumno) {
            $alumnosBusqueda = Alumno::with('grupo')
                ->where(function ($query) use ($busquedaAlumno) {
                    $query->where('matricula', 'like', '%' . $busquedaAlumno . '%')
                        ->orWhere('nombres', 'like', '%' . $busquedaAlumno . '%')
                        ->orWhere('apellidos', 'like', '%' . $busquedaAlumno . '%');
                })
                ->orderBy('apellidos')
                ->orderBy('nombres')
                ->limit(20)
                ->get();
        }

        $grupos = collect();

        if ($cicloId) {
            $grupos = Grupo::where('ciclo_escolar_id', $cicloId)
                ->orderBy('grado')
                ->orderBy('nombre')
                ->get();
        }

        $grupoSeleccionado = null;
        $asignaciones = collect();
        $alumnos = collect();
        $calificaciones = collect();

        if ($grupoId && $cicloId) {
            $grupoSeleccionado = Grupo::where('id', $grupoId)
                ->where('ciclo_escolar_id', $cicloId)
                ->first();

            if ($grupoSeleccionado) {
                $asignaciones = AsignacionMateria::with([
                    'materia',
                    'grupo',
                    'docente',
                    'cicloEscolar',
                ])
                    ->where('grupo_id', $grupoId)
                    ->where('ciclo_escolar_id', $cicloId)
                    ->orderBy('materia_id')
                    ->get();

                $alumnos = Alumno::whereHas('inscripciones', function ($query) use ($grupoId, $cicloId) {
                    $query->where('grupo_id', $grupoId)
                        ->where('ciclo_escolar_id', $cicloId);
                })
                    ->orderBy('apellidos')
                    ->orderBy('nombres')
                    ->get();

                if ($asignaciones->isNotEmpty() && $alumnos->isNotEmpty()) {
                    $calificaciones = Calificacion::whereIn(
                        'asignacion_materia_id',
                        $asignaciones->pluck('id')
                    )
                        ->whereIn('alumno_id', $alumnos->pluck('id'))
                        ->get()
                        ->groupBy('asignacion_materia_id')
                        ->map(function ($registrosMateria) {
                            return $registrosMateria->groupBy('alumno_id')
                                ->map(function ($registrosAlumno) {
                                    return $registrosAlumno->keyBy('periodo_evaluacion_id');
                                });
                        });
                }
            }
        }

        $periodos = PeriodoEvaluacion::where('activo', true)
            ->orderBy('orden')
            ->get();

        return view('calificaciones.index', compact(
            'ciclos',
            'cicloId',
            'grupos',
            'grupoId',
            'grupoSeleccionado',
            'asignaciones',
            'alumnos',
            'calificaciones',
            'periodos',
            'periodoId',
            'busquedaAlumno',
            'alumnosBusqueda'
        ));
    }

    /**
     * Guardar calificaciones de una o de todas las materias.
     */
    public function store(Request $request)
    {
        if ($request->boolean('captura_masiva')) {
            $validated = $request->validate([
                'ciclo_escolar_id' => ['required', 'exists:ciclos_escolares,id'],
                'grupo_id' => ['required', 'exists:grupos,id'],
                'periodo_evaluacion_id' => ['required', 'exists:periodos_evaluacion,id'],
                'calificaciones' => ['required', 'array'],
                'calificaciones.*' => ['array'],
                'calificaciones.*.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            ]);

            $grupo = Grupo::where('id', $validated['grupo_id'])
                ->where('ciclo_escolar_id', $validated['ciclo_escolar_id'])
                ->firstOrFail();

            $periodo = PeriodoEvaluacion::findOrFail($validated['periodo_evaluacion_id']);

            if (strtolower(trim($periodo->nombre)) === 'final') {
                return back()->withErrors([
                    'periodo_evaluacion_id' => 'El periodo Final no se captura desde esta pantalla.',
                ])->withInput();
            }

            $asignaciones = AsignacionMateria::where('grupo_id', $grupo->id)
                ->where('ciclo_escolar_id', $grupo->ciclo_escolar_id)
                ->get()
                ->keyBy('id');

            $alumnosInscritos = Alumno::whereHas('inscripciones', function ($query) use ($grupo) {
                $query->where('grupo_id', $grupo->id)
                    ->where('ciclo_escolar_id', $grupo->ciclo_escolar_id);
            })->pluck('id')->flip();

            DB::transaction(function () use ($validated, $asignaciones, $alumnosInscritos) {
                foreach ($validated['calificaciones'] as $asignacionId => $calificacionesAlumno) {
                    $asignacion = $asignaciones->get($asignacionId);

                    if (!$asignacion) {
                        continue;
                    }

                    foreach ($calificacionesAlumno as $alumnoId => $valor) {
                        if (!$alumnosInscritos->has($alumnoId)) {
                            continue;
                        }

                        if ($valor === null || $valor === '') {
                            continue;
                        }

                        Calificacion::updateOrCreate(
                            [
                                'alumno_id' => $alumnoId,
                                'asignacion_materia_id' => $asignacion->id,
                                'periodo_evaluacion_id' => $validated['periodo_evaluacion_id'],
                            ],
                            [
                                'calificacion' => $valor,
                            ]
                        );
                    }
                }
            });

            return redirect()
                ->route('calificaciones.index', [
                    'ciclo_escolar_id' => $grupo->ciclo_escolar_id,
                    'grupo_id' => $grupo->id,
                    'periodo_evaluacion_id' => $validated['periodo_evaluacion_id'],
                ])
                ->with('success', 'Las calificaciones capturadas se guardaron correctamente.');
        }

        // Compatibilidad con el formulario individual anterior.
        $request->validate([
            'asignacion_materia_id' => ['required', 'exists:asignaciones_materias,id'],
            'periodo_evaluacion_id' => ['required', 'exists:periodos_evaluacion,id'],
            'calificaciones' => ['required', 'array'],
            'calificaciones.*' => ['array'],
            'calificaciones.*.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $asignacion = AsignacionMateria::findOrFail($request->asignacion_materia_id);

        foreach ($request->calificaciones as $alumnoId => $periodos) {
            $alumno = Alumno::find($alumnoId);

            if (!$alumno) {
                continue;
            }

            $inscritoEnGrupo = $alumno->inscripciones()
                ->where('grupo_id', $asignacion->grupo_id)
                ->where('ciclo_escolar_id', $asignacion->ciclo_escolar_id)
                ->exists();

            if (!$inscritoEnGrupo) {
                continue;
            }

            foreach ($periodos as $periodoId => $valor) {
                if ($valor === null || $valor === '') {
                    continue;
                }

                if ((int) $periodoId !== (int) $request->periodo_evaluacion_id) {
                    continue;
                }

                $periodo = PeriodoEvaluacion::find($periodoId);

                if (!$periodo || strtolower(trim($periodo->nombre)) === 'final') {
                    continue;
                }

                Calificacion::updateOrCreate(
                    [
                        'alumno_id' => $alumnoId,
                        'asignacion_materia_id' => $asignacion->id,
                        'periodo_evaluacion_id' => $periodoId,
                    ],
                    ['calificacion' => $valor]
                );
            }
        }

        return redirect()
            ->route('calificaciones.index', [
                'ciclo_escolar_id' => $asignacion->ciclo_escolar_id,
                'grupo_id' => $asignacion->grupo_id,
                'periodo_evaluacion_id' => $request->periodo_evaluacion_id,
            ])
            ->with('success', 'Calificaciones guardadas correctamente.');
    }

    /**
     * Mostrar la boleta completa de un alumno.
     */
    public function boleta(Request $request, Alumno $alumno)
    {
        $inscripciones = $alumno->inscripciones()
            ->with(['grupo', 'cicloEscolar'])
            ->get()
            ->sortByDesc(function ($inscripcion) {
                return $inscripcion->cicloEscolar?->fecha_inicio;
            })
            ->values();

        $periodoId = $request->query('ciclo_escolar_id');

        if (!$periodoId) {
            $periodoId = $inscripciones->first()?->ciclo_escolar_id;
        }

        $inscripcion = $inscripciones->firstWhere(
            'ciclo_escolar_id',
            (int) $periodoId
        );

        $asignaciones = collect();
        $calificaciones = collect();

        if ($inscripcion) {
            $asignaciones = AsignacionMateria::with('materia')
                ->where('grupo_id', $inscripcion->grupo_id)
                ->where('ciclo_escolar_id', $inscripcion->ciclo_escolar_id)
                ->orderBy('materia_id')
                ->get();

            $calificaciones = Calificacion::with('periodoEvaluacion')
                ->where('alumno_id', $alumno->id)
                ->whereIn('asignacion_materia_id', $asignaciones->pluck('id'))
                ->get()
                ->groupBy('asignacion_materia_id')
                ->map(function ($items) {
                    return $items->keyBy('periodo_evaluacion_id');
                });
        }

        $periodosEvaluacion = PeriodoEvaluacion::orderBy('orden')->get();

        return view('calificaciones.boleta', compact(
            'alumno',
            'inscripciones',
            'inscripcion',
            'periodoId',
            'asignaciones',
            'calificaciones',
            'periodosEvaluacion'
        ));
    }
}
