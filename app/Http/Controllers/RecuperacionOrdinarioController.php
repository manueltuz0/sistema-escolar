<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\CicloEscolar;
use App\Models\InscripcionRecuperacion;
use App\Models\AsignacionMateria;
use App\Models\MateriaRecuperacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RecuperacionOrdinarioController extends Controller
{
    /**
     * Obtener el periodo escolar activo.
     */
    private function obtenerPeriodoActivo()
    {
        return CicloEscolar::where('activo', 1)->first();
    }

  /**
 * Comprobar que la inscripción pertenezca al periodo activo.
 */
private function comprobarInscripcionActiva(
    InscripcionRecuperacion $inscripcion,
    ?CicloEscolar $periodoActivo
): bool {
    return $periodoActivo !== null &&
        $inscripcion->ciclo_escolar_id == $periodoActivo->id;
}

    /**
     * Mostrar el listado principal.
     */
    public function index()
    {
        $periodoActivo = $this->obtenerPeriodoActivo();

        $inscripciones = collect();

        if ($periodoActivo) {
            $inscripciones = InscripcionRecuperacion::with([
                'alumno.grupo',
                'materias.asignacionMateria.materia',
            ])
                ->where('ciclo_escolar_id', $periodoActivo->id)
                ->latest()
                ->get();
        }

        return view('recuperacion-ordinario.index', compact(
            'periodoActivo',
            'inscripciones'
        ));
    }

    /**
     * Mostrar el formulario de registro.
     */
    public function crear()
    {
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$periodoActivo) {
            return back()->with('error', 'No hay un periodo escolar activo.');
        }

        return view('recuperacion-ordinario.crear', compact(
            'periodoActivo'
        ));
    }

    /**
     * Buscar alumnos por matrícula o nombre.
     */
    public function buscarAlumno(Request $request)
    {
        $request->validate([
            'buscar' => ['required', 'string', 'min:2'],
        ]);

        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$periodoActivo) {
            return response()->json([
                'mensaje' => 'No hay un periodo escolar activo.',
            ], 422);
        }

        $termino = trim($request->buscar);

        $alumnos = Alumno::with('grupo')
            ->where(function ($query) use ($termino) {
                $query->where('matricula', 'LIKE', "%{$termino}%")
                    ->orWhere('nombres', 'LIKE', "%{$termino}%")
                    ->orWhere('apellidos', 'LIKE', "%{$termino}%");
            })
            ->whereRaw('LOWER(estado) = ?', ['activo'])
            ->limit(10)
            ->get();

        return response()->json(
            $alumnos->map(function ($alumno) use ($periodoActivo) {
                return [
                    'id' => $alumno->id,
                    'matricula' => $alumno->matricula,
                    'nombre' => $alumno->nombres . ' ' . $alumno->apellidos,
                    'semestre' => $alumno->grupo?->grado,
                    'grupo' => $alumno->grupo?->nombre,
                    'periodo' => $periodoActivo->nombre,
                ];
            })
        );
    }

    /**
     * Mostrar los detalles de una inscripción.
     */
    public function mostrar(InscripcionRecuperacion $inscripcion)
    {
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'La inscripción no pertenece al periodo escolar activo.');
        }

        $inscripcion->load([
            'alumno.grupo',
            'cicloEscolar',
            'materias.asignacionMateria.materia',
        ]);

        return view('recuperacion-ordinario.mostrar', compact(
            'inscripcion',
            'periodoActivo'
        ));
    }

    /**
     * Consultar las materias asignadas al grupo del alumno.
     */
    public function buscarMaterias(Request $request)
    {
        $request->validate([
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
        ]);

        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$periodoActivo) {
            return response()->json([
                'mensaje' => 'No hay un periodo escolar activo.',
            ], 422);
        }

        $alumno = Alumno::with('grupo')
            ->whereRaw('LOWER(estado) = ?', ['activo'])
            ->find($request->alumno_id);

        if (!$alumno) {
            return response()->json([
                'mensaje' => 'El alumno no existe o no se encuentra activo.',
            ], 404);
        }

        if (!$alumno->grupo) {
            return response()->json([
                'mensaje' => 'El alumno no tiene un grupo asignado.',
            ], 422);
        }

        $asignaciones = AsignacionMateria::with('materia')
            ->where('grupo_id', $alumno->grupo_id)
            ->where('ciclo_escolar_id', $periodoActivo->id)
            ->get();

        $materias = $asignaciones
            ->filter(fn ($asignacion) => $asignacion->materia !== null)
            ->map(function ($asignacion) {
                return [
                    'asignacion_materia_id' => $asignacion->id,
                    'materia_id' => $asignacion->materia->id,
                    'clave' => $asignacion->materia->clave,
                    'nombre' => $asignacion->materia->nombre,
                    'semestre' => $asignacion->materia->semestre,
                ];
            })
            ->values();

        return response()->json($materias);
    }

    /**
     * Registrar la inscripción y las materias seleccionadas.
     */
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'alumno_id' => [
                'required',
                'integer',
                'exists:alumnos,id',
            ],
            'materias' => [
                'required',
                'array',
                'min:1',
            ],
            'materias.*' => [
                'required',
                'integer',
                'distinct',
                'exists:asignaciones_materias,id',
            ],
            'calificaciones_originales' => [
                'required',
                'array',
            ],
            'calificaciones_originales.*' => [
                'required',
                'numeric',
                'min:0',
                'max:69',
            ],
        ], [
            'alumno_id.required' => 'Debes seleccionar un alumno.',
            'materias.required' => 'Debes seleccionar al menos una materia.',
            'materias.min' => 'Debes seleccionar al menos una materia.',
            'materias.*.distinct' => 'No puedes seleccionar una materia más de una vez.',
            'calificaciones_originales.required' => 'Debes capturar las calificaciones originales.',
            'calificaciones_originales.*.required' => 'Todas las materias seleccionadas necesitan una calificación original.',
            'calificaciones_originales.*.min' => 'La calificación original no puede ser menor que 0.',
            'calificaciones_originales.*.max' => 'La calificación original debe ser menor de 70.',
        ]);

        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$periodoActivo) {
            return back()
                ->withInput()
                ->with('error', 'No existe un periodo escolar activo.');
        }

        $alumno = Alumno::with('grupo')
            ->whereRaw('LOWER(estado) = ?', ['activo'])
            ->find($datos['alumno_id']);

        if (!$alumno) {
            return back()
                ->withInput()
                ->with('error', 'El alumno no existe o no se encuentra activo.');
        }

        if (!$alumno->grupo) {
            return back()
                ->withInput()
                ->with('error', 'El alumno no tiene un grupo asignado.');
        }

        $asignaciones = AsignacionMateria::whereIn(
            'id',
            $datos['materias']
        )
            ->where('grupo_id', $alumno->grupo_id)
            ->where('ciclo_escolar_id', $periodoActivo->id)
            ->get();

        if ($asignaciones->count() !== count($datos['materias'])) {
            return back()
                ->withInput()
                ->with('error', 'Una o más materias no pertenecen al grupo y periodo escolar del alumno.');
        }

        $calificaciones = $datos['calificaciones_originales'];

        if (
            count($calificaciones) !== count($datos['materias']) ||
            count(array_diff(
                array_map('strval', $datos['materias']),
                array_map('strval', array_keys($calificaciones))
            )) > 0
        ) {
            return back()
                ->withInput()
                ->with('error', 'Cada materia seleccionada debe tener su propia calificación original.');
        }

        try {
            $inscripcion = DB::transaction(function () use (
                $alumno,
                $periodoActivo,
                $asignaciones,
                $calificaciones
            ) {
                $inscripcion = InscripcionRecuperacion::firstOrCreate(
                    [
                        'alumno_id' => $alumno->id,
                        'ciclo_escolar_id' => $periodoActivo->id,
                    ],
                    [
                        'user_id' => Auth::id(),
                    ]
                );

                foreach ($asignaciones as $asignacion) {
                    $calificacionOriginal = $calificaciones[$asignacion->id];

                    $inscripcion->materias()->firstOrCreate(
                        [
                            'asignacion_materia_id' => $asignacion->id,
                        ],
                        [
                            'calificacion_original' => $calificacionOriginal,
                            'estado' => 'pendiente',
                        ]
                    );
                }

                return $inscripcion;
            });
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'No fue posible registrar la inscripción. Verifica que no existan registros duplicados.');
        }

        return redirect()
            ->route('recuperacion-ordinario.mostrar', $inscripcion->id)
            ->with('success', 'La inscripción, las materias y sus calificaciones originales se registraron correctamente.');
    }

    /**
     * Mostrar el formulario para editar una inscripción.
     */
    public function editar(InscripcionRecuperacion $inscripcion)
    {
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes editar una inscripción de otro periodo escolar.');
        }

        $inscripcion->load([
            'alumno.grupo',
            'materias.asignacionMateria.materia',
        ]);

        return view('recuperacion-ordinario.editar', compact(
            'inscripcion',
            'periodoActivo'
        ));
    }

    /**
     * Actualizar los datos de una inscripción.
     *
     * Las materias que no se envíen no se eliminan automáticamente.
     * Para eliminarlas se utiliza la acción individual.
     */
    public function actualizarInscripcion(
        Request $request,
        InscripcionRecuperacion $inscripcion
    ) {
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes modificar una inscripción de otro periodo escolar.');
        }

        $datos = $request->validate([
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
            'materias' => ['required', 'array', 'min:1'],
            'materias.*' => [
                'required',
                'integer',
                'distinct',
                'exists:asignaciones_materias,id',
            ],
            'calificaciones_originales' => ['required', 'array'],
            'calificaciones_originales.*' => [
                'required',
                'numeric',
                'min:0',
                'max:69',
            ],
        ]);

        $alumno = Alumno::with('grupo')
            ->whereRaw('LOWER(estado) = ?', ['activo'])
            ->find($datos['alumno_id']);

        if (!$alumno || !$alumno->grupo) {
            return back()
                ->withInput()
                ->with('error', 'El alumno seleccionado no existe, no está activo o no tiene grupo asignado.');
        }

        // Si ya existen calificaciones, no se permite cambiar al alumno
        // para evitar trasladar el historial académico a otra persona.
        $tieneResultados = $inscripcion->materias()
            ->where(function ($query) {
                $query->whereNotNull('calificacion_recuperacion')
                    ->orWhereNotNull('calificacion_ordinario');
            })
            ->exists();

        if ($inscripcion->alumno_id != $alumno->id && $tieneResultados) {
            return back()
                ->withInput()
                ->with('error', 'No puedes cambiar el alumno porque la inscripción ya contiene calificaciones capturadas.');
        }

        $asignaciones = AsignacionMateria::whereIn('id', $datos['materias'])
            ->where('grupo_id', $alumno->grupo_id)
            ->where('ciclo_escolar_id', $periodoActivo->id)
            ->get();

        if ($asignaciones->count() !== count($datos['materias'])) {
            return back()
                ->withInput()
                ->with('error', 'Una o más materias no corresponden al grupo y periodo escolar del alumno.');
        }

        $calificaciones = $datos['calificaciones_originales'];

        if (
            count($calificaciones) !== count($datos['materias']) ||
            count(array_diff(
                array_map('strval', $datos['materias']),
                array_map('strval', array_keys($calificaciones))
            )) > 0
        ) {
            return back()
                ->withInput()
                ->with('error', 'Cada materia seleccionada debe tener una calificación original.');
        }

        DB::transaction(function () use (
            $inscripcion,
            $alumno,
            $asignaciones,
            $calificaciones
        ) {
            $inscripcion->update([
                'alumno_id' => $alumno->id,
            ]);

            foreach ($asignaciones as $asignacion) {
                $materiaRecuperacion = $inscripcion->materias()
                    ->where('asignacion_materia_id', $asignacion->id)
                    ->first();

                if ($materiaRecuperacion) {
                    $materiaRecuperacion->update([
                        'calificacion_original' => $calificaciones[$asignacion->id],
                    ]);
                } else {
                    $inscripcion->materias()->create([
                        'asignacion_materia_id' => $asignacion->id,
                        'calificacion_original' => $calificaciones[$asignacion->id],
                        'estado' => 'pendiente',
                    ]);
                }
            }
        });

        return redirect()
            ->route('recuperacion-ordinario.mostrar', $inscripcion->id)
            ->with('success', 'La inscripción se actualizó correctamente.');
    }

    /**
     * Eliminar una inscripción y sus materias.
     *
     * Las materias se eliminan en cascada por la relación de la base de datos.
     */
    public function eliminarInscripcion(InscripcionRecuperacion $inscripcion)
    {
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (!$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes eliminar una inscripción de otro periodo escolar.');
        }

        DB::transaction(function () use ($inscripcion) {
            $inscripcion->delete();
        });

        return redirect()
            ->route('recuperacion-ordinario.index')
            ->with('success', 'La inscripción y sus materias registradas se eliminaron correctamente.');
    }

    /**
     * Mostrar el formulario para editar una materia.
     */
    public function editarMateria(MateriaRecuperacion $materiaRecuperacion)
    {
        $periodoActivo = $this->obtenerPeriodoActivo();

        $materiaRecuperacion->load([
            'inscripcion.alumno.grupo',
            'asignacionMateria.materia',
        ]);

        $inscripcion = $materiaRecuperacion->inscripcion;

        if (
            !$inscripcion ||
            !$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)
        ) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes editar una materia de otro periodo escolar.');
        }

        return view('recuperacion-ordinario.editar-materia', compact(
            'materiaRecuperacion',
            'inscripcion',
            'periodoActivo'
        ));
    }

    /**
     * Actualizar calificaciones y fechas de una materia.
     */
    public function actualizarMateria(
        Request $request,
        MateriaRecuperacion $materiaRecuperacion
    ) {
        $materiaRecuperacion->load('inscripcion');

        $inscripcion = $materiaRecuperacion->inscripcion;
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (
            !$inscripcion ||
            !$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)
        ) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes modificar una materia de otro periodo escolar.');
        }

        $datos = $request->validate([
            'calificacion_original' => [
                'required',
                'numeric',
                'min:0',
                'max:69',
            ],
            'calificacion_recuperacion' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
            'fecha_recuperacion' => [
                'nullable',
                'date',
            ],
            'calificacion_ordinario' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
            'fecha_ordinario' => [
                'nullable',
                'date',
            ],
        ]);

        if (
            $datos['calificacion_recuperacion'] !== null &&
            empty($datos['fecha_recuperacion'])
        ) {
            throw ValidationException::withMessages([
                'fecha_recuperacion' => 'Debes indicar la fecha en que se presentó Recuperación.',
            ]);
        }

        if (
            $datos['calificacion_ordinario'] !== null &&
            empty($datos['fecha_ordinario'])
        ) {
            throw ValidationException::withMessages([
                'fecha_ordinario' => 'Debes indicar la fecha en que se presentó Ordinario.',
            ]);
        }

        if (
            $datos['calificacion_ordinario'] !== null &&
            (
                $datos['calificacion_recuperacion'] === null ||
                $datos['calificacion_recuperacion'] >= 70
            )
        ) {
            throw ValidationException::withMessages([
                'calificacion_ordinario' => 'Ordinario requiere una calificación de Recuperación menor de 70.',
            ]);
        }

        // Recalcular el estado sin borrar el historial capturado.
        if ($datos['calificacion_ordinario'] !== null) {
            $estado = $datos['calificacion_ordinario'] >= 70
                ? 'aprobada_ordinario'
                : 'reprobada';
        } elseif ($datos['calificacion_recuperacion'] !== null) {
            $estado = $datos['calificacion_recuperacion'] >= 70
                ? 'aprobada_recuperacion'
                : 'pendiente_ordinario';
        } else {
            $estado = 'pendiente';
        }

        $materiaRecuperacion->update([
            'calificacion_original' => $datos['calificacion_original'],
            'calificacion_recuperacion' => $datos['calificacion_recuperacion'],
            'fecha_recuperacion' => $datos['calificacion_recuperacion'] !== null
                ? $datos['fecha_recuperacion']
                : null,
            'calificacion_ordinario' => $datos['calificacion_ordinario'],
            'fecha_ordinario' => $datos['calificacion_ordinario'] !== null
                ? $datos['fecha_ordinario']
                : null,
            'estado' => $estado,
        ]);

        return redirect()
            ->route('recuperacion-ordinario.mostrar', $inscripcion->id)
            ->with('success', 'La materia y sus calificaciones se actualizaron correctamente.');
    }

    /**
     * Eliminar una materia individual de una inscripción.
     */
    public function eliminarMateria(MateriaRecuperacion $materiaRecuperacion)
    {
        $materiaRecuperacion->load('inscripcion');

        $inscripcion = $materiaRecuperacion->inscripcion;
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (
            !$inscripcion ||
            !$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)
        ) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes eliminar una materia de otro periodo escolar.');
        }

        $materiaRecuperacion->delete();

        return redirect()
            ->route('recuperacion-ordinario.mostrar', $inscripcion->id)
            ->with('success', 'La materia se eliminó correctamente de la inscripción.');
    }

    /**
     * Registrar una calificación de Recuperación u Ordinario.
     */
    public function actualizarCalificacion(
        Request $request,
        MateriaRecuperacion $materiaRecuperacion
    ) {
        $request->validate([
            'tipo' => ['required', 'in:recuperacion,ordinario'],
            'calificacion' => ['required', 'numeric', 'min:0', 'max:100'],
            'fecha' => ['required', 'date'],
        ]);

        $materiaRecuperacion->load('inscripcion');

        $inscripcion = $materiaRecuperacion->inscripcion;
        $periodoActivo = $this->obtenerPeriodoActivo();

        if (
            !$inscripcion ||
            !$this->comprobarInscripcionActiva($inscripcion, $periodoActivo)
        ) {
            return redirect()
                ->route('recuperacion-ordinario.index')
                ->with('error', 'No puedes registrar calificaciones en una inscripción de otro periodo escolar.');
        }

        $tipo = $request->tipo;
        $calificacion = $request->calificacion;

        if ($tipo === 'recuperacion') {
            if ($materiaRecuperacion->estado !== 'pendiente') {
                return back()->with('error', 'Esta materia no está pendiente de Recuperación.');
            }

            $materiaRecuperacion->calificacion_recuperacion = $calificacion;
            $materiaRecuperacion->fecha_recuperacion = $request->fecha;

            if ($calificacion >= 70) {
                $materiaRecuperacion->estado = 'aprobada_recuperacion';
            } else {
                $materiaRecuperacion->estado = 'pendiente_ordinario';
            }
        } else {
            if ($materiaRecuperacion->estado !== 'pendiente_ordinario') {
                return back()->with('error', 'Esta materia no está pendiente de Ordinario.');
            }

            $materiaRecuperacion->calificacion_ordinario = $calificacion;
            $materiaRecuperacion->fecha_ordinario = $request->fecha;

            if ($calificacion >= 70) {
                $materiaRecuperacion->estado = 'aprobada_ordinario';
            } else {
                $materiaRecuperacion->estado = 'reprobada';
            }
        }

        $materiaRecuperacion->save();

        return back()->with('success', 'La calificación se registró correctamente.');
    }


/**
 * Consultar el historial de Recuperación y Ordinario.
 * Incluye inscripciones de todos los periodos escolares.
 */
public function historial(Request $request)
{
    $buscar = trim($request->input('buscar', ''));

    $inscripciones = InscripcionRecuperacion::with([
        'alumno.grupo',
        'cicloEscolar',
        'materias.asignacionMateria.materia',
    ])
    ->when($buscar !== '', function ($query) use ($buscar) {
        $query->whereHas('alumno', function ($alumnoQuery) use ($buscar) {
            $alumnoQuery->where('matricula', 'LIKE', "%{$buscar}%")
                ->orWhere('nombres', 'LIKE', "%{$buscar}%")
                ->orWhere('apellidos', 'LIKE', "%{$buscar}%");
        });
    })
    ->orderByDesc('ciclo_escolar_id')
    ->orderByDesc('created_at')
    ->paginate(15)
    ->withQueryString();

    return view('recuperacion-ordinario.historial', compact(
        'inscripciones',
        'buscar'
    ));
}

public function historialDetalle(int $inscripcion)
{
    $inscripcion = InscripcionRecuperacion::with([
        'alumno.grupo',
        'cicloEscolar',
        'materias.asignacionMateria.materia',
    ])->findOrFail($inscripcion);

    return view('recuperacion-ordinario.historial-detalle', compact(
        'inscripcion'
    ));
}

}
