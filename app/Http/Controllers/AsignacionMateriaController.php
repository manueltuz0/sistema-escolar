<?php

namespace App\Http\Controllers;

use App\Models\AsignacionMateria;
use App\Models\Docente;
use App\Models\Materia;
use App\Models\Grupo;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AsignacionMateriaController extends Controller
{
    /**
     * Mostrar asignaciones de todos los periodos
     * o de uno específico.
     */
   
public function index(Request $request)
{
    $consulta = AsignacionMateria::with([
        'docente',
        'materia',
        'grupo',
        'cicloEscolar',
    ]);

    // Filtrar por periodo escolar.
    if ($request->filled('ciclo_escolar_id')) {
        $consulta->where(
            'ciclo_escolar_id',
            $request->ciclo_escolar_id
        );
    }

    // Buscar por nombre del docente o materia.
   if ($request->filled('buscar')) {
    $buscar = trim($request->buscar);

    $consulta->where(function ($query) use ($buscar) {

        // Buscar por nombre o apellido.
        $query->whereHas('docente', function ($q) use ($buscar) {
            $q->where('nombres', 'like', "%{$buscar}%")
                ->orWhere('apellidos', 'like', "%{$buscar}%")
                ->orWhereRaw(
                    "CONCAT(nombres, ' ', apellidos) LIKE ?",
                    ["%{$buscar}%"]
                )
                ->orWhereRaw(
                    "CONCAT(LEFT(nombres, 1), LEFT(apellidos, 1)) LIKE ?",
                    [$buscar . '%']
                );
        })

        // Buscar también por materia.
        ->orWhereHas('materia', function ($q) use ($buscar) {
            $q->where('nombre', 'like', "%{$buscar}%");
        });
    });
}

    // Filtrar por semestre.
    if ($request->filled('semestre')) {
        $consulta->whereHas('materia', function ($query) use ($request) {
            $query->where('semestre', $request->semestre);
        });
    }

    // Filtrar por grupo.
    if ($request->filled('grupo')) {
        $consulta->whereHas('grupo', function ($query) use ($request) {
            $query->where('nombre', $request->grupo);
        });
    }

    // Ordenar y mostrar 15 asignaciones por página.
    $asignaciones = $consulta
        ->orderByDesc('ciclo_escolar_id')
        ->orderBy('grupo_id')
        ->orderBy('materia_id')
        ->paginate(15)
        ->withQueryString();

    $ciclosEscolares = CicloEscolar::orderByDesc('fecha_inicio')
        ->get();

    $cicloSeleccionado = $request->ciclo_escolar_id;
$grupos = Grupo::when($cicloSeleccionado, function ($query) use ($cicloSeleccionado) {
    $query->where('ciclo_escolar_id', $cicloSeleccionado);
})
    ->orderBy('grado')
    ->orderBy('nombre')
    ->get();

    return view('asignaciones_materias.index', compact(
    'asignaciones',
    'ciclosEscolares',
    'cicloSeleccionado',
    'grupos'
));
}

    /**
     * Mostrar formulario para registrar asignaciones.
     */
    public function create()
    {
        $docentes = Docente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $materias = Materia::where('activa', true)
            ->whereNotNull('semestre')
            ->orderBy('semestre')
            ->orderBy('nombre')
            ->get();

        $grupos = Grupo::orderBy('grado')
            ->orderBy('nombre')
            ->get();

        $ciclosEscolares = CicloEscolar::orderByDesc('activo')
            ->orderByDesc('fecha_inicio')
            ->get();

        $semestres = collect(range(1, 6));

        return view('asignaciones_materias.create', compact(
            'docentes',
            'materias',
            'grupos',
            'ciclosEscolares',
            'semestres'
        ));
    }

    /**
     * Guardar las asignaciones de materias.
     * Conserva los modos individual y rápido.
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

            'asignaciones' => [
                'required',
                'array',
                'min:1',
            ],

            'asignaciones.*.semestre' => [
                'required',
                'integer',
                'between:1,6',
            ],

            'asignaciones.*.materia_id' => [
                'required',
                'integer',
                Rule::exists('materias', 'id')
                    ->where('activa', true),
            ],

            'asignaciones.*.grupo_id' => [
                'required',
                'integer',
                'exists:grupos,id',
            ],
        ]);

        $ciclo = CicloEscolar::findOrFail(
            $datos['ciclo_escolar_id']
        );

        $semestresPermitidos = $this->obtenerSemestresPermitidos($ciclo);

        if (empty($semestresPermitidos)) {
            return back()->withErrors([
                'ciclo_escolar_id' =>
                    'El periodo seleccionado no tiene semestres configurados correctamente.',
            ])->withInput();
        }

        $combinaciones = [];

        foreach ($datos['asignaciones'] as $indice => $asignacion) {

            $materia = Materia::findOrFail(
                $asignacion['materia_id']
            );

            $grupo = Grupo::findOrFail(
                $asignacion['grupo_id']
            );

            $semestre = (int) $asignacion['semestre'];

            if (!in_array($semestre, $semestresPermitidos, true)) {
                return back()->withErrors([
                    "asignaciones.$indice.semestre" =>
                        'El semestre no corresponde a los semestres configurados en el periodo seleccionado.',
                ])->withInput();
            }

            if (
                (int) $materia->semestre !== $semestre ||
                (int) $grupo->grado !== $semestre
            ) {
                return back()->withErrors([
                    "asignaciones.$indice.grupo_id" =>
                        'La materia y el grupo deben corresponder al semestre seleccionado.',
                ])->withInput();
            }

            if (
                (int) $grupo->ciclo_escolar_id !==
                (int) $datos['ciclo_escolar_id']
            ) {
                return back()->withErrors([
                    "asignaciones.$indice.grupo_id" =>
                        'El grupo seleccionado no pertenece al periodo escolar indicado.',
                ])->withInput();
            }

            $clave = $asignacion['materia_id'] . '-' .
                $asignacion['grupo_id'] . '-' .
                $datos['ciclo_escolar_id'];

            if (isset($combinaciones[$clave])) {
                return back()->withErrors([
                    "asignaciones.$indice.materia_id" =>
                        'No puedes repetir la misma materia y grupo durante este periodo escolar.',
                ])->withInput();
            }

            $combinaciones[$clave] = true;

            $duplicada = AsignacionMateria::where(
                'materia_id',
                $asignacion['materia_id']
            )
                ->where('grupo_id', $asignacion['grupo_id'])
                ->where('ciclo_escolar_id', $datos['ciclo_escolar_id'])
                ->exists();

            if ($duplicada) {
                return back()->withErrors([
                    "asignaciones.$indice.materia_id" =>
                        'Esta materia ya está asignada a ese grupo durante el periodo seleccionado, aunque corresponda a otro docente.',
                ])->withInput();
            }
        }

        DB::transaction(function () use ($datos) {

            foreach ($datos['asignaciones'] as $asignacion) {

                AsignacionMateria::create([
                    'docente_id' => $datos['docente_id'],
                    'materia_id' => $asignacion['materia_id'],
                    'grupo_id' => $asignacion['grupo_id'],
                    'ciclo_escolar_id' => $datos['ciclo_escolar_id'],
                ]);
            }
        });

        return redirect()
            ->route('asignaciones_materias.index')
            ->with(
                'success',
                'Todas las asignaciones se registraron correctamente.'
            );
    }

    /**
     * Mostrar detalles de una asignación.
     * Permite consultar periodos anteriores.
     */
    public function show(AsignacionMateria $asignaciones_materia)
    {
        $asignacion = $asignaciones_materia->load([
            'docente',
            'materia',
            'grupo',
            'cicloEscolar',
        ]);

        return view('asignaciones_materias.show', compact(
            'asignacion'
        ));
    }

    /**
     * Mostrar formulario de edición.
     * Solo permite editar asignaciones del periodo activo.
     */
    public function edit(AsignacionMateria $asignaciones_materia)
    {
        $asignacion = $asignaciones_materia->load('cicloEscolar');

        if (!$this->perteneceAlPeriodoActivo($asignacion)) {
            return redirect()
                ->route('asignaciones_materias.index')
                ->with(
                    'error',
                    'Esta asignación pertenece a un periodo anterior y solo puede consultarse.'
                );
        }

        $ciclo = $asignacion->cicloEscolar;

        $semestresPermitidos = $this->obtenerSemestresPermitidos($ciclo);

        if (empty($semestresPermitidos)) {
            return redirect()
                ->route('asignaciones_materias.index')
                ->with(
                    'error',
                    'El periodo activo no tiene semestres configurados correctamente.'
                );
        }

        $docentes = Docente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $materias = Materia::where(function ($query) use ($asignacion) {
                $query->where('activa', true)
                    ->orWhere('id', $asignacion->materia_id);
            })
            ->whereIn('semestre', $semestresPermitidos)
            ->orderBy('semestre')
            ->orderBy('nombre')
            ->get();

        $grupos = Grupo::where(
            'ciclo_escolar_id',
            $asignacion->ciclo_escolar_id
        )
            ->whereIn('grado', $semestresPermitidos)
            ->orderBy('grado')
            ->orderBy('nombre')
            ->get();

        return view('asignaciones_materias.edit', compact(
            'asignacion',
            'docentes',
            'materias',
            'grupos',
            'ciclo'
        ));
    }

    /**
     * Actualizar asignación.
     * No permite cambiar el periodo escolar.
     */
    public function update(
        Request $request,
        AsignacionMateria $asignaciones_materia
    ) {
        $asignacion = $asignaciones_materia->load('cicloEscolar');

        if (!$this->perteneceAlPeriodoActivo($asignacion)) {
            return redirect()
                ->route('asignaciones_materias.index')
                ->with(
                    'error',
                    'No puedes modificar asignaciones de periodos anteriores.'
                );
        }

        $datos = $request->validate([
            'docente_id' => [
                'required',
                'integer',
                'exists:docentes,id',
            ],

            'materia_id' => [
                'required',
                'integer',
                Rule::exists('materias', 'id'),
            ],

            'grupo_id' => [
                'required',
                'integer',
                'exists:grupos,id',
            ],
        ]);

        $ciclo = $asignacion->cicloEscolar;

        $semestresPermitidos = $this->obtenerSemestresPermitidos($ciclo);

        if (empty($semestresPermitidos)) {
            return back()->withErrors([
                'materia_id' =>
                    'El periodo activo no tiene semestres configurados correctamente.',
            ])->withInput();
        }

        $materia = Materia::findOrFail($datos['materia_id']);
        $grupo = Grupo::findOrFail($datos['grupo_id']);

        if (
            !in_array((int) $materia->semestre, $semestresPermitidos, true) ||
            !in_array((int) $grupo->grado, $semestresPermitidos, true) ||
            (int) $materia->semestre !== (int) $grupo->grado
        ) {
            return back()->withErrors([
                'grupo_id' =>
                    'La materia y el grupo deben corresponder al mismo semestre permitido en el periodo activo.',
            ])->withInput();
        }

        if (
            (int) $grupo->ciclo_escolar_id !==
            (int) $asignacion->ciclo_escolar_id
        ) {
            return back()->withErrors([
                'grupo_id' =>
                    'El grupo seleccionado no pertenece al periodo de esta asignación.',
            ])->withInput();
        }

        $duplicada = AsignacionMateria::where(
            'materia_id',
            $datos['materia_id']
        )
            ->where('grupo_id', $datos['grupo_id'])
            ->where('ciclo_escolar_id', $asignacion->ciclo_escolar_id)
            ->where('id', '!=', $asignacion->id)
            ->exists();

        if ($duplicada) {
            return back()->withErrors([
                'materia_id' =>
                    'Esta materia ya está asignada a ese grupo durante el periodo activo.',
            ])->withInput();
        }

        // No modificar asignaciones que ya tengan horarios relacionados.
        $tieneHorarios = DB::table('horarios')
            ->where('asignacion_materia_id', $asignacion->id)
            ->exists();

        if ($tieneHorarios) {
            return redirect()
                ->route('asignaciones_materias.index', [
                    'ciclo_escolar_id' => $asignacion->ciclo_escolar_id,
                ])
                ->with(
                    'error',
                    'Esta asignación ya tiene horarios registrados. No se puede modificar para proteger la programación existente.'
                );
        }

        $asignacion->update([
            'docente_id' => $datos['docente_id'],
            'materia_id' => $datos['materia_id'],
            'grupo_id' => $datos['grupo_id'],
        ]);

        return redirect()
            ->route('asignaciones_materias.index', [
                'ciclo_escolar_id' => $asignacion->ciclo_escolar_id,
            ])
            ->with(
                'success',
                'La asignación se actualizó correctamente.'
            );
    }

    /**
     * Eliminar asignaciones únicamente del periodo activo.
     */
    public function destroy(AsignacionMateria $asignaciones_materia)
    {
        $asignacion = $asignaciones_materia;

        if (!$this->perteneceAlPeriodoActivo($asignacion)) {
            return redirect()
                ->route('asignaciones_materias.index')
                ->with(
                    'error',
                    'No puedes eliminar asignaciones de periodos anteriores.'
                );
        }

        $tieneHorarios = DB::table('horarios')
            ->where('asignacion_materia_id', $asignacion->id)
            ->exists();

        if ($tieneHorarios) {
            return redirect()
                ->route('asignaciones_materias.index', [
                    'ciclo_escolar_id' => $asignacion->ciclo_escolar_id,
                ])
                ->with(
                    'error',
                    'No puedes eliminar esta asignación porque tiene horarios registrados. Elimina o reasigna primero esos horarios desde el módulo correspondiente.'
                );
        }

        $cicloId = $asignacion->ciclo_escolar_id;

        $asignacion->delete();

        return redirect()
            ->route('asignaciones_materias.index', [
                'ciclo_escolar_id' => $cicloId,
            ])
            ->with(
                'success',
                'La asignación se eliminó correctamente.'
            );
    }

    /**
     * Comprobar si la asignación pertenece al periodo activo.
     */
    private function perteneceAlPeriodoActivo(
        AsignacionMateria $asignacion
    ): bool {
        $asignacion->loadMissing('cicloEscolar');

        return $asignacion->cicloEscolar !== null
            && (bool) $asignacion->cicloEscolar->activo;
    }

    /**
     * Obtener semestres permitidos desde el JSON del periodo.
     */
    private function obtenerSemestresPermitidos(
        ?CicloEscolar $ciclo
    ): array {
        if (!$ciclo || !is_array($ciclo->semestres)) {
            return [];
        }

        return collect($ciclo->semestres)
            ->map(fn ($semestre) => filter_var(
                $semestre,
                FILTER_VALIDATE_INT
            ))
            ->filter(fn ($semestre) =>
                $semestre !== false &&
                $semestre >= 1 &&
                $semestre <= 6
            )
            ->unique()
            ->sort()
            ->values()
            ->all();
    }
}