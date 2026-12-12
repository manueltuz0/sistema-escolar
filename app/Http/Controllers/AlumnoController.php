<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\CicloEscolar;
use App\Models\Inscripcion;
use App\Models\HistorialGrupo;
use App\Exports\AlumnosExport;
use App\Imports\AlumnosImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class AlumnoController extends Controller
{

public function index(Request $request)
{
    // =========================================================
    // CICLO ANUAL Y PERIODO ESCOLAR
    // =========================================================

    $cicloActivo = CicloEscolar::with('cicloAnual')
        ->where('activo', true)
        ->first();

    $cicloAnualActivo = $cicloActivo?->cicloAnual;

    $ciclos = CicloEscolar::with('cicloAnual')
        ->orderByDesc('fecha_inicio')
        ->orderByDesc('id')
        ->get();

    $cicloSolicitado = $request->query(
        'ciclo_escolar_id',
        $cicloActivo?->id
    );

    $cicloSeleccionado = $cicloSolicitado
        ? $ciclos->firstWhere('id', (int) $cicloSolicitado)
        : null;

    if (!$cicloSeleccionado && $cicloActivo) {
        $cicloSeleccionado = $cicloActivo;
    }

    $cicloSeleccionadoId = $cicloSeleccionado?->id;
// Ordenar alumnos por semestre, grupo y nombre,
// utilizando la inscripción del periodo consultado.
$ordenarPorPeriodo = function ($query, $periodoId) {
    $subconsultaGrado = DB::table('inscripciones')
        ->join('grupos', 'grupos.id', '=', 'inscripciones.grupo_id')
        ->select('grupos.grado')
        ->whereColumn('inscripciones.alumno_id', 'alumnos.id')
        ->where('inscripciones.ciclo_escolar_id', $periodoId)
        ->limit(1);

    $subconsultaGrupo = DB::table('inscripciones')
        ->join('grupos', 'grupos.id', '=', 'inscripciones.grupo_id')
        ->select('grupos.nombre')
        ->whereColumn('inscripciones.alumno_id', 'alumnos.id')
        ->where('inscripciones.ciclo_escolar_id', $periodoId)
        ->limit(1);

    return $query
        ->orderBy($subconsultaGrado)
        ->orderBy($subconsultaGrupo)
        ->orderBy('apellidos')
        ->orderBy('nombres');
};
    // =========================================================
    // FILTROS DEL DIRECTORIO
    // =========================================================

    $busqueda = trim($request->query('buscar', ''));

    $grado = $request->query('grado', '');

    $grupo = strtoupper(trim($request->query('grupo', '')));

    $porPagina = (int) $request->query('por_pagina', 10);

    if (!in_array($porPagina, [10, 20, 50, 100], true)) {
        $porPagina = 10;
    }

    /*
     * Aplica búsqueda por matrícula, nombres, apellidos y correo.
     * Los filtros de semestre y grupo se aplican mediante la
     * inscripción correspondiente al periodo consultado.
     */
    $aplicarFiltros = function ($query, $periodoId, $relacion = 'inscripciones') use (
        $busqueda,
        $grado,
        $grupo
    ) {
        if ($busqueda !== '') {
            $query->where(function ($q) use ($busqueda) {
                $q->where('matricula', 'like', "%{$busqueda}%")
                    ->orWhere('nombres', 'like', "%{$busqueda}%")
                    ->orWhere('apellidos', 'like', "%{$busqueda}%")
                    ->orWhereRaw(
                        "CONCAT(nombres, ' ', apellidos) LIKE ?",
                        ["%{$busqueda}%"]
                    )
                    ->orWhere('email', 'like', "%{$busqueda}%");
            });
        }

        if ($relacion === 'inscripciones') {
            $query->whereHas('inscripciones', function ($inscripcion) use (
                $periodoId,
                $grado,
                $grupo
            ) {
                if ($periodoId) {
                    $inscripcion->where('ciclo_escolar_id', $periodoId);
                }

                $inscripcion->whereHas('grupo', function ($g) use ($grado, $grupo) {
                    if ($grado !== '') {
                        $g->where('grado', $grado);
                    }

                    if ($grupo !== '') {
                        $g->where('nombre', $grupo);
                    }
                });
            });
        } else {
            $query->whereHas('inscripcionActual.grupo', function ($g) use (
                $grado,
                $grupo
            ) {
                if ($grado !== '') {
                    $g->where('grado', $grado);
                }

                if ($grupo !== '') {
                    $g->where('nombre', $grupo);
                }
            });
        }

        return $query;
    };

    // =========================================================
    // NUEVO INGRESO
    // =========================================================

    $esPeriodoDeIngreso = $cicloActivo
        && in_array(
            1,
            array_map('intval', $cicloActivo->semestres ?? []),
            true
        );

    $nuevoIngresoBase = Alumno::query()
        ->where('estado', 'Activo');

    if ($esPeriodoDeIngreso) {
        $nuevoIngresoBase
            ->whereHas('inscripciones', function ($query) use ($cicloActivo) {
                $query->where('ciclo_escolar_id', $cicloActivo->id)
                    ->whereHas('grupo', function ($grupo) {
                        $grupo->where('grado', 1);
                    });
            })
            ->whereDoesntHave('inscripciones', function ($query) use ($cicloActivo) {
                $query->where('ciclo_escolar_id', '!=', $cicloActivo->id);
            });
    } else {
        $nuevoIngresoBase->whereRaw('1 = 0');
    }

    $consultaNuevoIngreso = clone $nuevoIngresoBase;

    if ($cicloActivo) {
        $aplicarFiltros(
            $consultaNuevoIngreso,
            $cicloActivo->id
        );
    }

    $totalNuevoIngreso = (clone $consultaNuevoIngreso)->count();

    if ($cicloActivo) {
        $ordenarPorPeriodo($consultaNuevoIngreso, $cicloActivo->id);
    } else {
        $consultaNuevoIngreso->orderBy('apellidos')->orderBy('nombres');
    }

    $alumnosNuevoIngreso = $consultaNuevoIngreso
        ->with([
            'responsables',
            'inscripciones' => function ($query) use ($cicloActivo) {
                $query->where('ciclo_escolar_id', $cicloActivo->id)
                    ->with(['grupo', 'cicloEscolar']);
            },
        ])
        ->paginate($porPagina, ['*'], 'nuevo_page')
        ->withQueryString();

    foreach ($alumnosNuevoIngreso as $alumno) {
        $inscripcion = $alumno->inscripciones->first();
        $alumno->setRelation('grupo', $inscripcion?->grupo);
    }

    // =========================================================
    // ALUMNOS ACTIVOS
    // =========================================================

    $consultaActivos = Alumno::query()
        ->where('estado', 'Activo');

    if ($cicloActivo) {
        $consultaActivos->whereHas('inscripciones', function ($query) use ($cicloActivo) {
            $query->where('ciclo_escolar_id', $cicloActivo->id);
        });

        // Excluir a los alumnos clasificados como nuevo ingreso.
        $consultaActivos->whereNotIn(
            'id',
            (clone $nuevoIngresoBase)->select('alumnos.id')
        );

        $aplicarFiltros(
            $consultaActivos,
            $cicloActivo->id
        );
    } else {
        $consultaActivos->whereRaw('1 = 0');
    }

    $totalActivos = (clone $consultaActivos)->count();

    if ($cicloActivo) {
        $ordenarPorPeriodo($consultaActivos, $cicloActivo->id);
    }

    $alumnosActivos = $consultaActivos
        ->with([
            'responsables',
            'inscripciones' => function ($query) use ($cicloActivo) {
                $query->where('ciclo_escolar_id', $cicloActivo->id)
                    ->with(['grupo', 'cicloEscolar']);
            },
        ])
        ->paginate($porPagina, ['*'], 'activos_page')
        ->withQueryString();

    foreach ($alumnosActivos as $alumno) {
        $inscripcion = $alumno->inscripciones->first();
        $alumno->setRelation('grupo', $inscripcion?->grupo);
    }

    // =========================================================
    // EGRESADOS
    // =========================================================

    $consultaEgresados = Alumno::query()
        ->where('estado', 'Egresado');

    if ($busqueda !== '') {
        $consultaEgresados->where(function ($q) use ($busqueda) {
            $q->where('matricula', 'like', "%{$busqueda}%")
                ->orWhere('nombres', 'like', "%{$busqueda}%")
                ->orWhere('apellidos', 'like', "%{$busqueda}%")
                ->orWhereRaw(
                    "CONCAT(nombres, ' ', apellidos) LIKE ?",
                    ["%{$busqueda}%"]
                )
                ->orWhere('email', 'like', "%{$busqueda}%");
        });
    }

    if ($grado !== '' || $grupo !== '') {
        $consultaEgresados->whereHas(
            'inscripcionActual.grupo',
            function ($g) use ($grado, $grupo) {
                if ($grado !== '') {
                    $g->where('grado', $grado);
                }

                if ($grupo !== '') {
                    $g->where('nombre', $grupo);
                }
            }
        );
    }

    $totalEgresados = (clone $consultaEgresados)->count();

    $alumnosEgresados = $consultaEgresados
        ->with([
            'responsables',
            'inscripcionActual.grupo',
            'inscripcionActual.cicloEscolar',
        ])
        ->orderBy('apellidos')
        ->orderBy('nombres')
        ->paginate($porPagina, ['*'], 'egresados_page')
        ->withQueryString();

    // =========================================================
    // CONSULTA POR PERIODO ESCOLAR
    // =========================================================

    $consultaHistorica = Alumno::query();

    if ($cicloSeleccionadoId) {
        $consultaHistorica->whereHas('inscripciones', function ($query) use (
            $cicloSeleccionadoId
        ) {
            $query->where('ciclo_escolar_id', $cicloSeleccionadoId);
        });

        if ($cicloSeleccionado->activo) {
            $consultaHistorica->where('estado', 'Activo');
        }

        $aplicarFiltros(
            $consultaHistorica,
            $cicloSeleccionadoId
        );
    } else {
        $consultaHistorica->whereRaw('1 = 0');
    }

    $totalHistorico = (clone $consultaHistorica)->count();

    if ($cicloSeleccionadoId) {
        $ordenarPorPeriodo($consultaHistorica, $cicloSeleccionadoId);
    }

    $alumnos = $consultaHistorica
        ->with([
            'responsables',
            'inscripciones' => function ($query) use ($cicloSeleccionadoId) {
                $query->where('ciclo_escolar_id', $cicloSeleccionadoId)
                    ->with(['grupo', 'cicloEscolar']);
            },
        ])
        ->paginate($porPagina, ['*'], 'historial_page')
        ->withQueryString();

    foreach ($alumnos as $alumno) {
        $inscripcion = $alumno->inscripciones->first();
        $alumno->setRelation('grupo', $inscripcion?->grupo);
    }

    // =========================================================
    // PERIODOS HISTORICOS
    // =========================================================

    $periodosHistoricos = $ciclos
        ->where('activo', false)
        ->values();

    // =========================================================
    // DATOS PARA LA VISTA
    // =========================================================

    return view('alumnos.index', compact(
        'alumnos',
        'cicloActivo',
        'ciclos',
        'cicloSeleccionado',
        'cicloAnualActivo',
        'alumnosNuevoIngreso',
        'alumnosActivos',
        'alumnosEgresados',
        'periodosHistoricos',
        'totalNuevoIngreso',
        'totalActivos',
        'totalEgresados',
        'totalHistorico',
        'busqueda',
        'grado',
        'grupo',
        'porPagina'
    ));
}
    /**
     * Mostrar el formulario para registrar un alumno.
     */
   
public function create()
{
    // Obtener el periodo escolar activo.
    $cicloActivo = CicloEscolar::where('activo', true)->first();

    // Obtener los semestres habilitados.
    $semestresDisponibles = $cicloActivo
        ? array_map('intval', $cicloActivo->semestres ?? [])
        : [];

    // Obtener únicamente los grupos del periodo activo
    // y de los semestres habilitados.
    $grupos = collect();

    if ($cicloActivo && !empty($semestresDisponibles)) {
        $grupos = Grupo::where('ciclo_escolar_id', $cicloActivo->id)
            ->whereIn('grado', $semestresDisponibles)
            ->orderBy('grado')
            ->orderBy('nombre')
            ->get();
    }

    return view('alumnos.create', compact(
        'grupos',
        'cicloActivo',
        'semestresDisponibles'
    ));
}
    /**
     * Guardar un nuevo alumno, su inscripción y su responsable.
     */
    
/**
 * Guardar un nuevo alumno, su inscripción y su responsable.
 */
public function store(Request $request)
{
    $datos = $request->validate([
        'matricula' => 'required|string|max:20|unique:alumnos,matricula',
        'nombres' => 'required|string|max:100',
        'apellidos' => 'required|string|max:150',
        'email' => 'required|email|max:150|unique:alumnos,email',
        'telefono' => 'nullable|string|max:20',

        'grado' => 'required|integer|min:1|max:6',
        'grupo_id' => 'required|exists:grupos,id',

        'responsable_nombre' => 'nullable|string|max:150',
        'responsable_parentesco' => 'nullable|string|max:30',
        'responsable_telefono' => 'nullable|string|max:20',
    ]);

    // Obtener el periodo activo.
    $cicloActivo = CicloEscolar::where('activo', true)->first();

    if (!$cicloActivo) {
        return back()
            ->withErrors([
                'grupo_id' => 'No hay un periodo escolar activo para registrar al alumno.'
            ])
            ->withInput();
    }

    // Obtener los semestres permitidos en el periodo.
    $semestresDisponibles = array_map(
        'intval',
        $cicloActivo->semestres ?? []
    );

    // Validar que el semestre esté habilitado.
    if (!in_array((int) $datos['grado'], $semestresDisponibles, true)) {
        return back()
            ->withErrors([
                'grado' => 'El semestre seleccionado no está habilitado en el periodo escolar activo.'
            ])
            ->withInput();
    }

    // Buscar el grupo exclusivamente dentro del periodo activo.
    $grupoSeleccionado = Grupo::where('id', $datos['grupo_id'])
        ->where('ciclo_escolar_id', $cicloActivo->id)
        ->where('grado', $datos['grado'])
        ->first();

    if (!$grupoSeleccionado) {
        return back()
            ->withErrors([
                'grupo_id' => 'El grupo seleccionado no corresponde al semestre o al periodo escolar activo.'
            ])
            ->withInput();
    }

    // No permitir datos del responsable sin su nombre.
    if (
        empty($datos['responsable_nombre']) &&
        (
            !empty($datos['responsable_parentesco']) ||
            !empty($datos['responsable_telefono'])
        )
    ) {
        return back()
            ->withErrors([
                'responsable_nombre' => 'Escribe el nombre del responsable para registrar sus datos.'
            ])
            ->withInput();
    }

    DB::transaction(function () use (
        $datos,
        $grupoSeleccionado,
        $cicloActivo
    ) {

        // Crear alumno.
        $alumno = Alumno::create([
            'matricula' => $datos['matricula'],
            'nombres' => $datos['nombres'],
            'apellidos' => $datos['apellidos'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'grupo_id' => $grupoSeleccionado->id,
            'estado' => 'Activo',
        ]);

        // Crear inscripción del alumno en el periodo activo.
        Inscripcion::create([
            'alumno_id' => $alumno->id,
            'grupo_id' => $grupoSeleccionado->id,
            'ciclo_escolar_id' => $cicloActivo->id,
            'estado' => 'Inscrito',
        ]);

        // Registrar ingreso inicial en el historial.
        HistorialGrupo::create([
            'alumno_id' => $alumno->id,
            'grupo_anterior_id' => null,
            'grupo_nuevo_id' => $grupoSeleccionado->id,
            'periodo_anterior_id' => null,
            'periodo_nuevo_id' => $cicloActivo->id,
            'tipo_movimiento' => 'ingreso',
            'usuario_id' => Auth::id(),
            'observaciones' => 'Registro inicial del alumno.',
            'fecha_movimiento' => now(),
        ]);

        // Registrar responsable si se proporcionó.
        if (!empty($datos['responsable_nombre'])) {
            $alumno->responsables()->create([
                'nombre' => $datos['responsable_nombre'],
                'parentesco' => $datos['responsable_parentesco'] ?: 'Tutor',
                'telefono' => $datos['responsable_telefono'] ?? null,
                'es_principal' => true,
            ]);
        }
    });

    return redirect()
        ->route('alumnos.index')
        ->with('success', 'Alumno registrado correctamente.');
}
    /**
     * Mostrar un alumno específico.
     */
    public function show(string $id)
    {
        $alumno = Alumno::with([
            'grupo',
            'responsables',
            'inscripciones.grupo',
            'inscripciones.cicloEscolar',
            'historialGrupos'
        ])->findOrFail($id);

        return view('alumnos.show', compact('alumno'));
    }


public function historialAcademico(int $id)
{
    $alumno = Alumno::with([
        'inscripciones.grupo',
        'inscripciones.cicloEscolar',
        'historialGrupos.grupoAnterior',
        'historialGrupos.grupoNuevo',
        'historialGrupos.periodoAnterior',
        'historialGrupos.periodoNuevo',
        'historialGrupos.usuario',
    ])->findOrFail($id);

    // Obtener todas las inscripciones en orden cronológico.
    $historial = $alumno->inscripciones
        ->sortBy(function ($inscripcion) {
            return optional($inscripcion->cicloEscolar)->fecha_inicio;
        })
        ->values();

    // Obtener los movimientos escolares en orden cronológico.
    $movimientos = $alumno->historialGrupos
        ->sortBy('fecha_movimiento')
        ->values();

    return view('alumnos.historial-academico', compact(
        'alumno',
        'historial',
        'movimientos'
    ));
}
    /**
     * Mostrar el formulario para editar un alumno.
     */
    public function edit(string $id)
    {
        $alumno = Alumno::with([
            'grupo',
            'responsables',
            'inscripciones.grupo',
            'inscripciones.cicloEscolar'
        ])->findOrFail($id);

        $cicloActivo = CicloEscolar::where('activo', true)->first();

        $grupos = Grupo::when($cicloActivo, function ($query) use ($cicloActivo) {
            $query->where('ciclo_escolar_id', $cicloActivo->id);
        })
            ->orderBy('grado')
            ->orderBy('nombre')
            ->get();

        // Conservar el grupo actual aunque pertenezca a un ciclo anterior.
        if (
            $alumno->grupo &&
            !$grupos->contains('id', $alumno->grupo_id)
        ) {
            $grupos->push($alumno->grupo);
        }

        $grupos = $grupos
            ->sortBy([
                ['grado', 'asc'],
                ['nombre', 'asc'],
            ])
            ->values();

        return view('alumnos.edit', compact('alumno', 'grupos'));
    }

    /**
     * Actualizar un alumno y sus datos de responsable.
     */
    public function update(Request $request, string $id)
    {
        $alumno = Alumno::findOrFail($id);

        $datos = $request->validate([
            'matricula' => 'required|string|max:20|unique:alumnos,matricula,' . $alumno->id,
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:alumnos,email,' . $alumno->id,
            'telefono' => 'nullable|string|max:20',

            'grado' => 'required|integer|min:1|max:6',
            'grupo_id' => 'required|exists:grupos,id',

            'estado' => 'required|in:Activo,Egresado',

            'responsable_nombre' => 'nullable|string|max:150',
            'responsable_parentesco' => 'nullable|string|max:30',
            'responsable_telefono' => 'nullable|string|max:20',
        ]);

        // Obtener el periodo activo.
        $cicloActivo = CicloEscolar::where('activo', true)->first();

        // Buscar el grupo seleccionado.
        $grupoSeleccionado = Grupo::findOrFail($datos['grupo_id']);

        // Comprobar que el grupo corresponda al grado seleccionado.
        if (
            (int) $grupoSeleccionado->grado !== (int) $datos['grado'] ||
            !$this->grupoPermitido(
                $grupoSeleccionado,
                $cicloActivo,
                (int) $alumno->grupo_id
            )
        ) {
            return back()
                ->withErrors([
                    'grupo_id' => 'El grupo seleccionado no corresponde al grado o no pertenece al periodo escolar activo.'
                ])
                ->withInput();
        }

        // No permitir cambiar a otro grupo si no hay periodo activo.
        if (
            !$cicloActivo &&
            (int) $grupoSeleccionado->id !== (int) $alumno->grupo_id
        ) {
            return back()
                ->withErrors([
                    'grupo_id' => 'No puedes cambiar al alumno de grupo porque no hay un periodo escolar activo.'
                ])
                ->withInput();
        }

        // No permitir datos del responsable sin su nombre.
        if (
            empty($datos['responsable_nombre']) &&
            (
                !empty($datos['responsable_parentesco']) ||
                !empty($datos['responsable_telefono'])
            )
        ) {
            return back()
                ->withErrors([
                    'responsable_nombre' => 'Escribe el nombre del responsable para registrar sus datos.'
                ])
                ->withInput();
        }

        DB::transaction(function () use (
            $datos,
            $alumno,
            $grupoSeleccionado,
            $cicloActivo
        ) {

            // Recuperar el grupo y periodo anteriores.
            $grupoAnterior = Grupo::find($alumno->grupo_id);

            $grupoAnteriorId = $alumno->grupo_id;
            $periodoAnteriorId = $grupoAnterior?->ciclo_escolar_id;

            // Actualizar los datos personales del alumno.
            $alumno->update([
                'matricula' => $datos['matricula'],
                'nombres' => $datos['nombres'],
                'apellidos' => $datos['apellidos'],
                'email' => $datos['email'],
                'telefono' => $datos['telefono'] ?? null,
                'grupo_id' => $datos['grupo_id'],
                'estado' => $datos['estado'],
            ]);

            /*
             * Actualizar la inscripción solamente cuando
             * el grupo seleccionado pertenece al periodo activo.
             */
            if (
                $cicloActivo &&
                (int) $grupoSeleccionado->ciclo_escolar_id === (int) $cicloActivo->id
            ) {
                $inscripcion = Inscripcion::where('alumno_id', $alumno->id)
                    ->where('ciclo_escolar_id', $cicloActivo->id)
                    ->first();

                if ($inscripcion) {
                    $inscripcion->update([
                        'grupo_id' => $grupoSeleccionado->id,
                        'estado' => 'Inscrito',
                    ]);
                } else {
                    Inscripcion::create([
                        'alumno_id' => $alumno->id,
                        'grupo_id' => $grupoSeleccionado->id,
                        'ciclo_escolar_id' => $cicloActivo->id,
                        'estado' => 'Inscrito',
                    ]);
                }
            }

            // Registrar movimiento solamente si cambió de grupo.
            if ((int) $grupoAnteriorId !== (int) $grupoSeleccionado->id) {

                HistorialGrupo::create([
                    'alumno_id' => $alumno->id,
                    'grupo_anterior_id' => $grupoAnteriorId,
                    'grupo_nuevo_id' => $grupoSeleccionado->id,
                    'periodo_anterior_id' => $periodoAnteriorId,
                    'periodo_nuevo_id' => $grupoSeleccionado->ciclo_escolar_id,
                    'tipo_movimiento' => 'cambio_manual',
                    'usuario_id' => Auth::id(),
                    'observaciones' => 'Cambio de grupo realizado desde Gestión de Alumnos.',
                    'fecha_movimiento' => now(),
                ]);
            }

            // Actualizar los datos del responsable.
            $responsable = $alumno->responsables()
                ->where('es_principal', true)
                ->first();

            if (!empty($datos['responsable_nombre'])) {

                $datosResponsable = [
                    'nombre' => $datos['responsable_nombre'],
                    'parentesco' => $datos['responsable_parentesco'] ?: 'Tutor',
                    'telefono' => $datos['responsable_telefono'] ?? null,
                    'es_principal' => true,
                ];

                if ($responsable) {
                    $responsable->update($datosResponsable);
                } else {
                    $alumno->responsables()->create($datosResponsable);
                }

            } elseif ($responsable) {
                $responsable->delete();
            }
        });

        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    /**
     * Comprobar si un grupo puede asignarse a un alumno.
     *
     * En registro solamente permite grupos del ciclo activo.
     * En edición también permite conservar el grupo actual,
     * aunque pertenezca a un ciclo anterior.
     */
    private function grupoPermitido(
        Grupo $grupo,
        ?CicloEscolar $cicloActivo,
        ?int $grupoActualId = null
    ): bool {

        // Si no hay ciclo activo, permitir conservar el grupo actual.
        if (!$cicloActivo) {
            return $grupoActualId !== null &&
                (int) $grupo->id === $grupoActualId;
        }

        // Permitir conservar el grupo que ya tenía el alumno.
        if (
            $grupoActualId !== null &&
            (int) $grupo->id === $grupoActualId
        ) {
            return true;
        }

        // Cualquier grupo nuevo debe pertenecer al ciclo activo.
        return (int) $grupo->ciclo_escolar_id === (int) $cicloActivo->id;
    }

    /**
     * Eliminar un alumno.
     */
    public function destroy(string $id)
    {
        $alumno = Alumno::findOrFail($id);

        // Proteger el historial de movimientos y las inscripciones.
        if (
            $alumno->historialGrupos()->exists() ||
            $alumno->inscripciones()->exists()
        ) {
            return redirect()
                ->route('alumnos.index')
                ->with(
                    'error',
                    'No se puede eliminar este alumno porque tiene inscripciones o movimientos registrados en su historial.'
                );
        }

        $alumno->delete();

        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno eliminado correctamente.');
    }

    /**
     * Exportar alumnos a Excel.
     */
    public function exportar()
    {
        return Excel::download(
            new AlumnosExport(),
            'alumnos_' . now()->format('Y-m-d_H-i-s') . '.xlsx'
        );
    }

    /**
     * Importar alumnos desde Excel.
     */
    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:10240',
            ],
        ]);

        $importacion = new AlumnosImport();

        try {

            Excel::import($importacion, $request->file('archivo'));

            $mensaje = "Importación terminada. Alumnos registrados: {$importacion->importados}.";

            if (!empty($importacion->errores)) {
                session()->flash(
                    'errores_importacion',
                    $importacion->errores
                );

                $mensaje .= ' Algunas filas se omitieron por errores o duplicados.';
            }

            return redirect()
                ->route('alumnos.index')
                ->with('success', $mensaje);

        } catch (\Throwable $e) {

            Log::error('Error al importar alumnos: ' . $e->getMessage());

            return redirect()
                ->route('alumnos.index')
                ->with(
                    'error',
                    'No se pudo importar el archivo. Revisa que sea un Excel válido con los encabezados correctos.'
                );
        }
    }
}
