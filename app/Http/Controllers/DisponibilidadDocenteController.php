<?php

namespace App\Http\Controllers;

use App\Models\DisponibilidadDocente;
use App\Models\Docente;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DisponibilidadDocenteController extends Controller
{
    /**
     * Días permitidos para registrar disponibilidad.
     */
    private const DIAS = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
    ];

    /**
     * Mostrar las disponibilidades registradas.
     */
    
public function index(Request $request)
{
    $query = DisponibilidadDocente::with([
        'docente',
        'cicloEscolar',
    ]);

    // Filtrar por periodo escolar.
    if ($request->filled('ciclo_escolar_id')) {
        $query->where('ciclo_escolar_id', $request->ciclo_escolar_id);
    }

    // Filtrar por docente.
    if ($request->filled('docente_id')) {
        $query->where('docente_id', $request->docente_id);
    }

    // Filtrar por día.
    if ($request->filled('dia')) {
        $query->where('dia', $request->dia);
    }

    // Obtener todos los registros que coinciden con los filtros.
    $registros = $query->get();

    // Orden de los días de la semana.
    $ordenDias = array_flip(self::DIAS);

    // Agrupar por docente y periodo escolar.
    $gruposDisponibilidad = $registros
        ->groupBy(function ($registro) {
            return $registro->docente_id . '-' . $registro->ciclo_escolar_id;
        })
        ->map(function ($registrosGrupo) use ($ordenDias) {

            $primero = $registrosGrupo->first();

            // Agrupar días que comparten el mismo horario.
            $horarios = $registrosGrupo
                ->groupBy(function ($registro) {
                    return $registro->hora_inicio . '-' . $registro->hora_fin;
                })
                ->map(function ($registrosHorario) use ($ordenDias) {

                    return [
                        'hora_inicio' => $registrosHorario->first()->hora_inicio,
                        'hora_fin' => $registrosHorario->first()->hora_fin,

                        'dias' => $registrosHorario
                            ->sortBy(function ($registro) use ($ordenDias) {
                                return $ordenDias[$registro->dia] ?? 99;
                            })
                            ->values(),

                        'registros' => $registrosHorario->values(),
                    ];
                })
                ->values()
                ->sortBy('hora_inicio')
                ->values();

            return [
                'docente' => $primero->docente,
                'cicloEscolar' => $primero->cicloEscolar,
                'horarios' => $horarios,
                'total_dias' => $registrosGrupo->count(),
            ];
        })
        ->values();

    $totalDisponibilidades = $registros->count();

    $docentes = Docente::orderBy('apellidos')
        ->orderBy('nombres')
        ->get();

    $ciclosEscolares = CicloEscolar::orderByDesc('id')
        ->get();

    $dias = self::DIAS;

    return view('disponibilidades.index', compact(
        'gruposDisponibilidad',
        'totalDisponibilidades',
        'docentes',
        'ciclosEscolares',
        'dias'
    ));
}

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        $docentes = Docente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $ciclosEscolares = CicloEscolar::orderByDesc('id')
            ->get();

        $dias = self::DIAS;

        return view('disponibilidades.create', compact(
            'docentes',
            'ciclosEscolares',
            'dias'
        ));
    }

    /**
     * Guardar una nueva disponibilidad.
     */
    
public function store(Request $request)
{
    $datos = $request->validate([
        'docente_id' => [
            'required',
            'integer',
            'exists:docentes,id',
        ],

        'ciclo_escolar_id' => [
            'required',
            'integer',
            'exists:ciclos_escolares,id',
        ],

        'bloques' => [
            'required',
            'array',
            'min:1',
        ],

        'bloques.*.dia' => [
            'required',
            Rule::in(self::DIAS),
        ],

        'bloques.*.hora_inicio' => [
            'required',
            'date_format:H:i',
        ],

        'bloques.*.hora_fin' => [
            'required',
            'date_format:H:i',
            'after:bloques.*.hora_inicio',
        ],
    ]);

    $bloques = $datos['bloques'];

    // Validar cruces entre los bloques enviados.
    foreach ($bloques as $i => $bloque) {
        foreach ($bloques as $j => $otro) {

            if ($i >= $j || $bloque['dia'] !== $otro['dia']) {
                continue;
            }

            $seCruzan =
                $bloque['hora_inicio'] < $otro['hora_fin'] &&
                $bloque['hora_fin'] > $otro['hora_inicio'];

            if ($seCruzan) {
                throw ValidationException::withMessages([
                    "bloques.$j.hora_inicio" =>
                        'Hay horarios superpuestos en el día ' . $bloque['dia'] . '.',
                ]);
            }
        }
    }

    // Guardar todos los bloques en una sola transacción.
    DB::transaction(function () use ($datos, $bloques) {

        foreach ($bloques as $bloque) {

            if ($this->existeCruce(
                (int) $datos['docente_id'],
                (int) $datos['ciclo_escolar_id'],
                $bloque['dia'],
                $bloque['hora_inicio'],
                $bloque['hora_fin']
            )) {
                throw ValidationException::withMessages([
                    'bloques' =>
                        'El docente ya tiene disponibilidad registrada que se cruza con uno de los horarios seleccionados.',
                ]);
            }

            DisponibilidadDocente::create([
                'docente_id' => $datos['docente_id'],
                'ciclo_escolar_id' => $datos['ciclo_escolar_id'],
                'dia' => $bloque['dia'],
                'hora_inicio' => $bloque['hora_inicio'],
                'hora_fin' => $bloque['hora_fin'],
            ]);
        }
    });

    return redirect()
        ->route('disponibilidades-docentes.index')
        ->with('success', 'Las disponibilidades del docente se registraron correctamente.');
}

    /**
     * Mostrar formulario de edición.
     */
   
public function edit(int $id)
{
    // El registro seleccionado identifica al docente y periodo.
    $disponibilidad = DisponibilidadDocente::with([
        'docente',
        'cicloEscolar',
    ])->findOrFail($id);

    // Obtener todas las disponibilidades de ese docente en ese periodo.
    $registros = DisponibilidadDocente::where(
        'docente_id',
        $disponibilidad->docente_id
    )
        ->where('ciclo_escolar_id', $disponibilidad->ciclo_escolar_id)
        ->get();

    // Agrupar los días que comparten el mismo horario.
    $bloques = $registros
        ->groupBy(function ($registro) {
            return substr($registro->hora_inicio, 0, 5)
                . '-' .
                substr($registro->hora_fin, 0, 5);
        })
        ->map(function ($grupo) {
            return [
                'dias' => $grupo->pluck('dia')->values()->all(),
                'hora_inicio' => substr($grupo->first()->hora_inicio, 0, 5),
                'hora_fin' => substr($grupo->first()->hora_fin, 0, 5),
            ];
        })
        ->values()
        ->all();

    $dias = self::DIAS;

    return view('disponibilidades.edit', compact(
        'disponibilidad',
        'bloques',
        'dias'
    ));
}
    /**
     * Actualizar una disponibilidad.
     */
    
public function update(Request $request, int $id)
{
    $disponibilidad = DisponibilidadDocente::findOrFail($id);

    $datos = $request->validate([
        'bloques' => [
            'required',
            'array',
            'min:1',
        ],

        'bloques.*.dias' => [
            'required',
            'array',
            'min:1',
        ],

        'bloques.*.dias.*' => [
            'required',
            Rule::in(self::DIAS),
        ],

        'bloques.*.hora_inicio' => [
            'required',
            'date_format:H:i',
        ],

        'bloques.*.hora_fin' => [
            'required',
            'date_format:H:i',
        ],
    ], [
        'bloques.required' => 'Debes registrar al menos un bloque de horario.',
        'bloques.*.dias.required' => 'Selecciona al menos un día para cada bloque.',
        'bloques.*.hora_inicio.required' => 'Indica la hora de entrada.',
        'bloques.*.hora_fin.required' => 'Indica la hora de salida.',
    ]);

    $bloques = $datos['bloques'];

    // Validar horarios y evitar cruces entre días.
    $horariosPorDia = [];

    foreach ($bloques as $indice => $bloque) {

        if ($bloque['hora_fin'] <= $bloque['hora_inicio']) {
            throw ValidationException::withMessages([
                "bloques.$indice.hora_fin" =>
                    'La hora de salida debe ser posterior a la hora de entrada.',
            ]);
        }

        foreach ($bloque['dias'] as $dia) {

            $nuevoHorario = [
                'inicio' => $bloque['hora_inicio'],
                'fin' => $bloque['hora_fin'],
            ];

            foreach ($horariosPorDia[$dia] ?? [] as $existente) {

                $seCruzan =
                    $nuevoHorario['inicio'] < $existente['fin'] &&
                    $nuevoHorario['fin'] > $existente['inicio'];

                if ($seCruzan) {
                    throw ValidationException::withMessages([
                        "bloques.$indice.dias" =>
                            "Hay horarios superpuestos para el día $dia.",
                    ]);
                }
            }

            $horariosPorDia[$dia][] = $nuevoHorario;
        }
    }

    // Actualizar todos los registros del docente y periodo.
    DB::transaction(function () use ($disponibilidad, $bloques) {

        DisponibilidadDocente::where('docente_id', $disponibilidad->docente_id)
            ->where('ciclo_escolar_id', $disponibilidad->ciclo_escolar_id)
            ->delete();

        foreach ($bloques as $bloque) {

            foreach ($bloque['dias'] as $dia) {

                DisponibilidadDocente::create([
                    'docente_id' => $disponibilidad->docente_id,
                    'ciclo_escolar_id' => $disponibilidad->ciclo_escolar_id,
                    'dia' => $dia,
                    'hora_inicio' => $bloque['hora_inicio'],
                    'hora_fin' => $bloque['hora_fin'],
                ]);
            }
        }
    });

    return redirect()
        ->route('disponibilidades-docentes.index')
        ->with('success', 'La disponibilidad completa del docente se actualizó correctamente.');
}
    /**
     * Eliminar una disponibilidad.
     */
    public function destroy(int $id)
    {
        $disponibilidad = DisponibilidadDocente::findOrFail($id);

        $disponibilidad->delete();

        return redirect()
            ->route('disponibilidades-docentes.index')
            ->with('success', 'La disponibilidad se eliminó correctamente.');
    }

    /**
     * Validar los datos del formulario.
     */
    private function validarDisponibilidad(Request $request): array
    {
        return $request->validate([
            'docente_id' => [
                'required',
                'integer',
                Rule::exists('docentes', 'id'),
            ],

            'ciclo_escolar_id' => [
                'required',
                'integer',
                Rule::exists('ciclos_escolares', 'id'),
            ],

            'dia' => [
                'required',
                Rule::in(self::DIAS),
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
            'docente_id.required' => 'Debes seleccionar un docente.',
            'docente_id.exists' => 'El docente seleccionado no existe.',

            'ciclo_escolar_id.required' => 'Debes seleccionar un periodo escolar.',
            'ciclo_escolar_id.exists' => 'El periodo escolar seleccionado no existe.',

            'dia.required' => 'Debes seleccionar un día.',
            'dia.in' => 'El día seleccionado no es válido.',

            'hora_inicio.required' => 'Debes indicar la hora de inicio.',
            'hora_inicio.date_format' => 'La hora de inicio no tiene un formato válido.',

            'hora_fin.required' => 'Debes indicar la hora de finalización.',
            'hora_fin.date_format' => 'La hora de finalización no tiene un formato válido.',
            'hora_fin.after' => 'La hora de finalización debe ser posterior a la hora de inicio.',
        ]);
    }

    /**
     * Comprobar si existe una disponibilidad superpuesta.
     */
    private function existeCruce(
        int $docenteId,
        int $cicloEscolarId,
        string $dia,
        string $horaInicio,
        string $horaFin,
        ?int $excluirId = null
    ): bool {
        $query = DisponibilidadDocente::where('docente_id', $docenteId)
            ->where('ciclo_escolar_id', $cicloEscolarId)
            ->where('dia', $dia)

            // Existe cruce cuando el inicio del registro anterior
            // es menor que el nuevo fin y su fin es mayor
            // que el nuevo inicio.
            ->where('hora_inicio', '<', $horaFin)
            ->where('hora_fin', '>', $horaInicio);

        if ($excluirId !== null) {
            $query->where('id', '!=', $excluirId);
        }

        return $query->exists();
    }
    
}
