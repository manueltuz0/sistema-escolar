<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\AsignacionMateria;
use App\Models\Grupo;
use App\Models\Docente;
use App\Models\Materia;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HorarioController extends Controller
{
    /**
     * Mostrar la pantalla de captura rápida semanal.
     */
    public function capturaRapida(Request $request)
    {
        $cicloActivoId = $this->cicloActivoId();

        $grupos = $cicloActivoId
            ? Grupo::where('ciclo_escolar_id', $cicloActivoId)
                ->orderBy('grado')
                ->orderBy('nombre')
                ->get()
            : collect();

        $grupoSeleccionado = null;
        $asignaciones = collect();
        $horarios = collect();

        if ($request->filled('grupo_id')) {
            $grupoSeleccionado = Grupo::where('id', $request->grupo_id)
                ->where('ciclo_escolar_id', $cicloActivoId)
                ->firstOrFail();

            $asignaciones = AsignacionMateria::with([
                'docente',
                'materia',
                'grupo',
                'cicloEscolar',
            ])
                ->where('grupo_id', $grupoSeleccionado->id)
                ->where('ciclo_escolar_id', $grupoSeleccionado->ciclo_escolar_id)
                ->get()
                ->sortBy(function ($asignacion) {
                    return $asignacion->materia->nombre ?? '';
                })
                ->values();

            $horarios = Horario::with([
                'asignacionMateria.docente',
                'asignacionMateria.materia',
                'asignacionMateria.grupo',
        
            ])
                ->whereHas('asignacionMateria', function ($query) use ($grupoSeleccionado) {
                    $query->where('grupo_id', $grupoSeleccionado->id)
                        ->where('ciclo_escolar_id', $grupoSeleccionado->ciclo_escolar_id);
                })
                ->get();
        }

        return view('horarios.captura-rapida', compact(
            'grupos',
            'grupoSeleccionado',
            'asignaciones',
            'horarios'
        ));
    }

    /**
     * Guardar la captura rápida de toda la semana.
     * Cada casilla seleccionada representa una clase de 50 minutos.
     * Las casillas vacías no eliminan ni modifican horarios existentes.
     */
    public function guardarCapturaRapida(Request $request)
    {
        $datos = $request->validate([
            'grupo_id' => ['required', 'integer', 'exists:grupos,id'],
            'clases' => ['nullable', 'array'],
            'clases.*' => ['nullable', 'array'],
            'clases.*.*' => ['nullable', 'integer', 'exists:asignaciones_materias,id'],
        ]);

        $cicloActivoId = $this->cicloActivoId();

        if (!$cicloActivoId) {
            throw ValidationException::withMessages([
                'grupo_id' => 'No hay un periodo escolar activo para registrar horarios.',
            ]);
        }

        $grupo = Grupo::where('id', $datos['grupo_id'])
            ->where('ciclo_escolar_id', $cicloActivoId)
            ->firstOrFail();

        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];

        $bloques = [
            ['inicio' => '07:00', 'fin' => '07:50'],
            ['inicio' => '07:50', 'fin' => '08:40'],
            ['inicio' => '08:40', 'fin' => '09:30'],
            ['inicio' => '10:00', 'fin' => '10:50'],
            ['inicio' => '10:50', 'fin' => '11:40'],
            ['inicio' => '11:40', 'fin' => '12:30'],
            ['inicio' => '12:30', 'fin' => '13:20'],
            ['inicio' => '13:20', 'fin' => '14:10'],
        ];

        $clases = $datos['clases'] ?? [];

        // Validar días y bloques recibidos desde el formulario.
        foreach ($clases as $dia => $selecciones) {
            if (!in_array($dia, $dias, true)) {
                throw ValidationException::withMessages([
                    'clases' => 'Se recibió un día no válido.',
                ]);
            }

            foreach ($selecciones as $indice => $asignacionId) {
                if (!ctype_digit((string) $indice) || !array_key_exists((int) $indice, $bloques)) {
                    throw ValidationException::withMessages([
                        'clases' => 'Se recibió un bloque de horario no válido.',
                    ]);
                }
            }
        }

        $guardados = 0;

        DB::transaction(function () use ($clases, $grupo, $dias, $bloques, &$guardados) {
            foreach ($dias as $dia) {
                foreach ($bloques as $indice => $bloque) {
                    $asignacionId = $clases[$dia][$indice] ?? null;

                    // No guardar casillas vacías.
                    if (!$asignacionId) {
                        continue;
                    }

                    // Asegurarse de que la materia pertenece al grupo y ciclo elegidos.
                    $asignacion = AsignacionMateria::with([
                        'docente',
                        'materia',
                        'grupo',
                    ])
                        ->where('id', $asignacionId)
                        ->where('grupo_id', $grupo->id)
                        ->where('ciclo_escolar_id', $grupo->ciclo_escolar_id)
                        ->first();

                    if (!$asignacion) {
                        throw ValidationException::withMessages([
                            'clases' => 'Una de las materias seleccionadas no pertenece al grupo elegido.',
                        ]);
                    }

                    $conflicto = $this->buscarConflicto(
                        $asignacion,
                        $dia,
                        $bloque['inicio'],
                        $bloque['fin']
                    );

                    if ($conflicto !== null) {
                        $nombreMateria = $asignacion->materia->nombre ?? 'la materia';

                        throw ValidationException::withMessages([
                            'clases' => $dia . ', ' . $bloque['inicio'] . '–' . $bloque['fin'] . ': ' . $nombreMateria . '. ' . $conflicto,
                        ]);
                    }

                    Horario::create([
                        'asignacion_materia_id' => $asignacion->id,
                        'dia' => $dia,
                        'hora_inicio' => $bloque['inicio'],
                        'hora_fin' => $bloque['fin'],
                    ]);

                    $guardados++;
                }
            }
        });

        return redirect()
            ->route('horarios.captura-rapida', ['grupo_id' => $grupo->id])
            ->with(
                'success',
                $guardados > 0
                    ? "Se registraron {$guardados} bloques de clase correctamente."
                    : 'No se registraron clases porque no seleccionaste ninguna casilla.'
            );
    }

    /**
     * Mostrar horarios y permitir consultarlos por semestre,
     * grado, grupo y docente.
     */
    public function index(Request $request)
    {
        $grado = $request->query('grado');
        $grupoId = $request->query('grupo_id');
        $docenteId = $request->query('docente_id');
        $semestre = $request->query('semestre');

        // Periodos disponibles y periodo seleccionado (por defecto, el activo).
        $ciclosEscolares = CicloEscolar::orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get();

        $cicloActivoId = $this->cicloActivoId();
        $cicloSolicitado = $request->query('ciclo_escolar_id', $cicloActivoId);
        $cicloSeleccionado = $cicloSolicitado
            ? $ciclosEscolares->firstWhere('id', (int) $cicloSolicitado)
            : null;

        if (!$cicloSeleccionado && $cicloActivoId) {
            $cicloSeleccionado = $ciclosEscolares->firstWhere('id', $cicloActivoId);
        }

        $cicloSeleccionadoId = $cicloSeleccionado?->id;

        $query = Horario::with([
            'asignacionMateria.docente',
            'asignacionMateria.materia',
            'asignacionMateria.grupo',
            'asignacionMateria.cicloEscolar',
        ]);

        if ($cicloSeleccionadoId) {
            $query->whereHas('asignacionMateria', function ($q) use ($cicloSeleccionadoId) {
                $q->where('ciclo_escolar_id', $cicloSeleccionadoId);
            });
        } else {
            $query->whereRaw('1 = 0');
        }

        if ($grado !== null && $grado !== '') {
            $query->whereHas('asignacionMateria.grupo', function ($q) use ($grado) {
                $q->where('grado', $grado);
            });
        }

        if ($grupoId !== null && $grupoId !== '') {
            $query->whereHas('asignacionMateria.grupo', function ($q) use ($grupoId) {
                $q->where('id', $grupoId);
            });
        }

        if ($docenteId !== null && $docenteId !== '') {
            $query->whereHas('asignacionMateria.docente', function ($q) use ($docenteId) {
                $q->where('id', $docenteId);
            });
        }

        if ($semestre !== null && $semestre !== '') {
            $query->whereHas('asignacionMateria.materia', function ($q) use ($semestre) {
                $q->where('semestre', $semestre);
            });
        }

        $horarios = $query
            ->orderByRaw("FIELD(dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes')")
            ->orderBy('hora_inicio')
            ->get();

        $grados = $cicloSeleccionadoId
            ? Grupo::where('ciclo_escolar_id', $cicloSeleccionadoId)
                ->select('grado')->distinct()->orderBy('grado')->pluck('grado')
            : collect();

        $grupos = $cicloSeleccionadoId
            ? Grupo::where('ciclo_escolar_id', $cicloSeleccionadoId)
                ->orderBy('grado')->orderBy('nombre')->get()
            : collect();

        $docentes = Docente::orderBy('apellidos')->orderBy('nombres')->get();

        // Mostrar los semestres configurados en el periodo seleccionado.
        $semestresConfigurados = $cicloSeleccionado?->semestres ?? [];
        $semestres = collect($semestresConfigurados)
            ->map(fn ($valor) => (int) $valor)
            ->filter(fn ($valor) => $valor >= 1 && $valor <= 6)
            ->unique()
            ->sort()
            ->values();

        return view('horarios.index', compact(
            'horarios',
            'grados',
            'grupos',
            'docentes',
            'grado',
            'grupoId',
            'docenteId',
            'semestre',
            'semestres',
            'ciclosEscolares',
            'cicloSeleccionado',
            'cicloSeleccionadoId',
            'cicloActivoId'
        ));
    }

    /**
     * Mostrar el formulario para registrar un horario.
     */
    public function create()
    {
        $cicloActivoId = $this->cicloActivoId();

        $docentes = Docente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $materias = Materia::orderBy('nombre')
            ->get();

        $grupos = $cicloActivoId
            ? Grupo::where('ciclo_escolar_id', $cicloActivoId)
                ->orderBy('grado')
                ->orderBy('nombre')
                ->get()
            : collect();

        $asignaciones = $cicloActivoId
            ? AsignacionMateria::with([
                'docente',
                'materia',
                'grupo',
                'cicloEscolar',
            ])
                ->where('ciclo_escolar_id', $cicloActivoId)
                ->get()
            ->sortBy(function ($asignacion) {
                return
                    ($asignacion->docente->apellidos ?? '') . ' ' .
                    ($asignacion->docente->nombres ?? '') . ' ' .
                    ($asignacion->materia->nombre ?? '') . ' ' .
                    ($asignacion->grupo->grado ?? '') . ' ' .
                    ($asignacion->grupo->nombre ?? '');
            })
                ->values()
            : collect();

        return view('horarios.create', compact(
            'docentes',
            'materias',
            'grupos',
            'asignaciones'
        ));
    }

    /**
     * Registrar un horario.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'asignacion_materia_id' => [
                'required',
                'exists:asignaciones_materias,id',
            ],
            'dia' => [
                'required',
                'in:Lunes,Martes,Miércoles,Jueves,Viernes',
            ],
            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],
            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],
        ], [
            'asignacion_materia_id.required' => 'Selecciona una asignación de materia.',
            'asignacion_materia_id.exists' => 'La asignación seleccionada no existe.',
            'dia.required' => 'Selecciona el día de la clase.',
            'dia.in' => 'El día seleccionado no es válido.',
            'hora_inicio.required' => 'Indica la hora de inicio.',
            'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:MM.',
            'hora_fin.required' => 'Indica la hora de finalización.',
            'hora_fin.date_format' => 'La hora de finalización debe tener el formato HH:MM.',
            'hora_fin.after' => 'La hora de finalización debe ser posterior a la hora de inicio.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $asignacion = AsignacionMateria::with([
            'docente',
            'materia',
            'grupo',
        ])->where('id', $request->asignacion_materia_id)
            ->where('ciclo_escolar_id', $this->cicloActivoId())
            ->firstOrFail();

        $conflicto = $this->buscarConflicto(
            $asignacion,
            $request->dia,
            $request->hora_inicio,
            $request->hora_fin
        );

        if ($conflicto !== null) {
            return back()
                ->withErrors(['horario' => $conflicto])
                ->withInput();
        }

        Horario::create([
            'asignacion_materia_id' => $asignacion->id,
            'dia' => $request->dia,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
        ]);

        return redirect()
            ->route('horarios.index')
            ->with(
                'success',
                'Horario registrado correctamente.'
            );
    }
     
/**
 * Generar el horario grupal para imprimir.
 */
public function imprimirGrupo(string $grupo)
{
    $grupo = Grupo::where('id', $grupo)
        ->where('ciclo_escolar_id', $this->cicloActivoId())
        ->firstOrFail();

    $horarios = Horario::with([
        'asignacionMateria.docente',
        'asignacionMateria.materia',
        'asignacionMateria.grupo',
        'asignacionMateria.cicloEscolar',
    ])
        ->whereHas('asignacionMateria', function ($query) use ($grupo) {
            $query->where('grupo_id', $grupo->id)
                ->where('ciclo_escolar_id', $grupo->ciclo_escolar_id);
        })
        ->orderBy('hora_inicio')
        ->get()
        ->sortBy(function ($horario) {
            $ordenDias = [
                'Lunes' => 1,
                'Martes' => 2,
                'Miércoles' => 3,
                'Jueves' => 4,
                'Viernes' => 5,
            ];

            return ($ordenDias[$horario->dia] ?? 99)
                . '-' . $horario->hora_inicio;
        })
        ->values();

    $diasSemana = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
    ];

    $bloques = [
        ['inicio' => '07:00', 'fin' => '07:50'],
        ['inicio' => '07:50', 'fin' => '08:40'],
        ['inicio' => '08:40', 'fin' => '09:30'],
        ['inicio' => '10:00', 'fin' => '10:50'],
        ['inicio' => '10:50', 'fin' => '11:40'],
        ['inicio' => '11:40', 'fin' => '12:30'],
        ['inicio' => '12:30', 'fin' => '13:20'],
        ['inicio' => '13:20', 'fin' => '14:10'],
    ];

    return view('horarios.imprimir-grupo', compact(
        'grupo',
        'horarios',
        'diasSemana',
        'bloques'
    ));
}
/**
 * Generar el horario semanal de un docente para imprimir.
 * Incluye todas sus materias, grupos y semestres.
 */
public function imprimirDocente(string $docente)
{
    $docente = Docente::findOrFail($docente);

    $horarios = Horario::with([
        'asignacionMateria.docente',
        'asignacionMateria.materia',
        'asignacionMateria.grupo',
        'asignacionMateria.cicloEscolar',
    ])
        ->whereHas('asignacionMateria', function ($query) use ($docente) {
            $query->where('docente_id', $docente->id)
                ->where('ciclo_escolar_id', $this->cicloActivoId());
        })
        ->get()
        ->sortBy(function ($horario) {
            $ordenDias = [
                'Lunes' => 1,
                'Martes' => 2,
                'Miércoles' => 3,
                'Jueves' => 4,
                'Viernes' => 5,
            ];

            return ($ordenDias[$horario->dia] ?? 99)
                . '-' . $horario->hora_inicio;
        })
        ->values();

    $diasSemana = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
    ];

    $bloques = [
        ['inicio' => '07:00', 'fin' => '07:50'],
        ['inicio' => '07:50', 'fin' => '08:40'],
        ['inicio' => '08:40', 'fin' => '09:30'],
        ['inicio' => '10:00', 'fin' => '10:50'],
        ['inicio' => '10:50', 'fin' => '11:40'],
        ['inicio' => '11:40', 'fin' => '12:30'],
        ['inicio' => '12:30', 'fin' => '13:20'],
        ['inicio' => '13:20', 'fin' => '14:10'],
    ];

    return view('horarios.imprimir-docente', compact(
        'docente',
        'horarios',
        'diasSemana',
        'bloques'
    ));
}
    /**
     * Mostrar los detalles de un horario.
     */
    public function show(string $id)
    {
        $horario = Horario::with([
            'asignacionMateria.docente',
            'asignacionMateria.materia',
            'asignacionMateria.grupo',
            'asignacionMateria.cicloEscolar',
        ])->findOrFail($id);

        return view('horarios.show', compact('horario'));
    }

    /**
     * Mostrar el formulario de edición.
     */
    public function edit(string $id)
    {
        $cicloActivoId = $this->cicloActivoId();

        $horario = Horario::with([
            'asignacionMateria.docente',
            'asignacionMateria.materia',
            'asignacionMateria.grupo',
            'asignacionMateria.cicloEscolar',
        ])
            ->whereHas('asignacionMateria', function ($query) use ($cicloActivoId) {
                $query->where('ciclo_escolar_id', $cicloActivoId);
            })
            ->findOrFail($id);

        $docentes = Docente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $materias = Materia::orderBy('nombre')
            ->get();

        $grupos = $cicloActivoId
            ? Grupo::where('ciclo_escolar_id', $cicloActivoId)
                ->orderBy('grado')
                ->orderBy('nombre')
                ->get()
            : collect();

        $asignaciones = AsignacionMateria::with([
            'docente',
            'materia',
            'grupo',
            'cicloEscolar',
        ])->where('ciclo_escolar_id', $cicloActivoId)->get();

        return view('horarios.edit', compact(
            'horario',
            'docentes',
            'materias',
            'grupos',
            'asignaciones'
        ));
    }

    /**
     * Actualizar un horario conservando las validaciones.
     */
    public function update(Request $request, string $id)
    {
        $cicloActivoId = $this->cicloActivoId();

        $horario = Horario::whereHas('asignacionMateria', function ($query) use ($cicloActivoId) {
            $query->where('ciclo_escolar_id', $cicloActivoId);
        })->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'asignacion_materia_id' => [
                'required',
                'exists:asignaciones_materias,id',
            ],
            'dia' => [
                'required',
                'in:Lunes,Martes,Miércoles,Jueves,Viernes',
            ],
            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],
            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
            ],
        ], [
            'asignacion_materia_id.required' => 'Selecciona una asignación de materia.',
            'asignacion_materia_id.exists' => 'La asignación seleccionada no existe.',
            'dia.required' => 'Selecciona el día de la clase.',
            'dia.in' => 'El día seleccionado no es válido.',
            'hora_inicio.required' => 'Indica la hora de inicio.',
            'hora_inicio.date_format' => 'La hora de inicio debe tener el formato HH:MM.',
            'hora_fin.required' => 'Indica la hora de finalización.',
            'hora_fin.date_format' => 'La hora de finalización debe tener el formato HH:MM.',
            'hora_fin.after' => 'La hora de finalización debe ser posterior a la hora de inicio.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $asignacion = AsignacionMateria::with([
            'docente',
            'materia',
            'grupo',
        ])->where('id', $request->asignacion_materia_id)
            ->where('ciclo_escolar_id', $cicloActivoId)
            ->firstOrFail();

        $conflicto = $this->buscarConflicto(
            $asignacion,
            $request->dia,
            $request->hora_inicio,
            $request->hora_fin,
            $horario->id
        );

        if ($conflicto !== null) {
            return back()
                ->withErrors(['horario' => $conflicto])
                ->withInput();
        }

        $horario->update([
            'asignacion_materia_id' => $asignacion->id,
            'dia' => $request->dia,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin,
        ]);

        return redirect()
            ->route('horarios.index')
            ->with('success', 'Horario actualizado correctamente.');
    }

    /**
     * Eliminar un horario.
     */
    public function destroy(string $id)
    {
        $cicloActivoId = $this->cicloActivoId();

        $horario = Horario::whereHas('asignacionMateria', function ($query) use ($cicloActivoId) {
            $query->where('ciclo_escolar_id', $cicloActivoId);
        })->findOrFail($id);

        $horario->delete();

        return redirect()
            ->route('horarios.index')
            ->with('success', 'Horario eliminado correctamente.');
    }
    
/**
 * Actualiza la materia asignada a una clase desde la captura rápida.
 */
public function actualizarCapturaRapida(Request $request, string $horario)
{
    $datos = $request->validate([
        'grupo_id' => ['required', 'exists:grupos,id'],
        'asignacion_materia_id' => [
            'required',
            'exists:asignaciones_materias,id',
        ],
    ]);

    $cicloActivoId = $this->cicloActivoId();

    $registro = Horario::whereHas('asignacionMateria', function ($query) use ($cicloActivoId) {
        $query->where('ciclo_escolar_id', $cicloActivoId);
    })->findOrFail($horario);

    $grupo = Grupo::where('id', $datos['grupo_id'])
        ->where('ciclo_escolar_id', $cicloActivoId)
        ->firstOrFail();

    // Verificar que la clase pertenezca al grupo seleccionado.
    $perteneceAlGrupo = AsignacionMateria::where(
        'id',
        $registro->asignacion_materia_id
    )
        ->where('grupo_id', $grupo->id)
        ->where('ciclo_escolar_id', $cicloActivoId)
        ->exists();

    if (!$perteneceAlGrupo) {
        return redirect()
            ->route('horarios.captura-rapida', [
                'grupo_id' => $grupo->id,
            ])
            ->withErrors([
                'clase' => 'La clase seleccionada no pertenece a este grupo.',
            ]);
    }

    // Verificar que la nueva asignación corresponda al mismo grupo.
    $asignacion = AsignacionMateria::where(
        'id',
        $datos['asignacion_materia_id']
    )
        ->where('grupo_id', $grupo->id)
        ->where('ciclo_escolar_id', $cicloActivoId)
        ->first();

    if (!$asignacion) {
        return redirect()
            ->route('horarios.captura-rapida', [
                'grupo_id' => $grupo->id,
            ])
            ->withErrors([
                'clase' => 'La materia seleccionada no corresponde a este grupo.',
            ]);
    }

    // Comprobar empalmes con el docente o el grupo.
    $conflicto = $this->buscarConflicto(
        $asignacion,
        $registro->dia,
        substr((string) $registro->hora_inicio, 0, 5),
        substr((string) $registro->hora_fin, 0, 5),
        $registro->id
    );

    if ($conflicto) {
        return redirect()
            ->route('horarios.captura-rapida', [
                'grupo_id' => $grupo->id,
            ])
            ->withErrors(['clase' => $conflicto]);
    }
    $registro->asignacion_materia_id = $asignacion->id;
    $registro->save();

    return redirect()
        ->route('horarios.captura-rapida', [
            'grupo_id' => $grupo->id,
        ])
        ->with('success', 'La clase se actualizó correctamente.');
}

/**
 * Elimina una clase desde la captura rápida.
 */
public function eliminarCapturaRapida(Request $request, string $horario)
{
    $datos = $request->validate([
        'grupo_id' => ['required', 'exists:grupos,id'],
    ]);

    $cicloActivoId = $this->cicloActivoId();

    $registro = Horario::whereHas('asignacionMateria', function ($query) use ($cicloActivoId) {
        $query->where('ciclo_escolar_id', $cicloActivoId);
    })->findOrFail($horario);

    $grupo = Grupo::where('id', $datos['grupo_id'])
        ->where('ciclo_escolar_id', $cicloActivoId)
        ->firstOrFail();

    // Impedir que se elimine una clase de otro grupo.
    $perteneceAlGrupo = AsignacionMateria::where(
        'id',
        $registro->asignacion_materia_id
    )
        ->where('grupo_id', $grupo->id)
        ->where('ciclo_escolar_id', $cicloActivoId)
        ->exists();

    if (!$perteneceAlGrupo) {
        return redirect()
            ->route('horarios.captura-rapida', [
                'grupo_id' => $grupo->id,
            ])
            ->withErrors([
                'clase' => 'La clase seleccionada no pertenece a este grupo.',
            ]);
    }

    $registro->delete();

    return redirect()
        ->route('horarios.captura-rapida', [
            'grupo_id' => $grupo->id,
        ])
        ->with('success', 'La clase se eliminó correctamente.');
}

    /**
     * Obtener el identificador del periodo escolar activo.
     */
    private function cicloActivoId(): ?int
    {
        return CicloEscolar::where('activo', true)
            ->orderByDesc('fecha_inicio')
            ->value('id');
    }

    /**
     * Comprobar que el docente y el grupo no tengan
     * otra clase traslapada en el mismo ciclo escolar.
     */
    private function buscarConflicto(
        AsignacionMateria $asignacion,
        string $dia,
        string $horaInicio,
        string $horaFin,
        ?int $excluirHorarioId = null
    ): ?string {
        $consultaBase = Horario::query()
            ->where('dia', $dia)
            ->where('hora_inicio', '<', $horaFin)
            ->where('hora_fin', '>', $horaInicio)
            ->when($excluirHorarioId, function ($query) use ($excluirHorarioId) {
                $query->where('id', '!=', $excluirHorarioId);
            });

        $conflictoDocente = (clone $consultaBase)
            ->whereHas('asignacionMateria', function ($query) use ($asignacion) {
                $query->where('docente_id', $asignacion->docente_id)
                    ->where('ciclo_escolar_id', $asignacion->ciclo_escolar_id);
            })
            ->exists();

        if ($conflictoDocente) {
            return 'El docente ya tiene otra clase programada durante ese horario.';
        }

        $conflictoGrupo = (clone $consultaBase)
            ->whereHas('asignacionMateria', function ($query) use ($asignacion) {
                $query->where('grupo_id', $asignacion->grupo_id)
                    ->where('ciclo_escolar_id', $asignacion->ciclo_escolar_id);
            })
            ->exists();

        if ($conflictoGrupo) {
            return 'El grupo ya tiene otra materia programada durante ese horario.';
        }

        return null;
    }
}