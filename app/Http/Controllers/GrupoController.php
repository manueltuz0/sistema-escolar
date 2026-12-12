<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GrupoController extends Controller
{
    /**
     * Mostrar los grupos del periodo seleccionado.
     */
    public function index(Request $request)
    {
        $busqueda = trim($request->input('buscar', ''));
        $grado = $request->input('grado');

        // Obtener todos los periodos para el selector.
        $ciclosEscolares = CicloEscolar::orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get();

        // Si no se seleccionó un periodo, utilizar el activo.
        $cicloActivoId = CicloEscolar::where('activo', true)->value('id');

        $cicloId = $request->input('ciclo_escolar_id', $cicloActivoId);

        $query = Grupo::with('cicloEscolar')
            ->withCount('alumnos');

        // Filtrar por periodo escolar.
        if ($cicloId !== null && $cicloId !== '') {
            $query->where('ciclo_escolar_id', $cicloId);
        }

        // Buscar por nombre o especialidad.
        if ($busqueda !== '') {
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', "%{$busqueda}%")
                    ->orWhere('especialidad', 'like', "%{$busqueda}%");
            });
        }

        // Filtrar por semestre.
        if ($grado !== null && $grado !== '') {
            $query->where('grado', $grado);
        }

        $grupos = $query
            ->orderBy('grado')
            ->orderBy('nombre')
            ->get();

        // Mostrar solamente los semestres del periodo seleccionado.
        $gradosQuery = Grupo::query();

        if ($cicloId !== null && $cicloId !== '') {
            $gradosQuery->where('ciclo_escolar_id', $cicloId);
        }

        $grados = $gradosQuery
            ->select('grado')
            ->distinct()
            ->orderBy('grado')
            ->pluck('grado');

        return view('grupos.index', compact(
            'grupos',
            'grados',
            'busqueda',
            'grado',
            'ciclosEscolares',
            'cicloId'
        ));
    }

    /**
     * Mostrar formulario para crear grupo.
     */
    public function create()
    {
        $ciclosEscolares = CicloEscolar::where('activo', true)->get();

        return view('grupos.create', compact('ciclosEscolares'));
    }

    /**
     * Guardar nuevo grupo.
     */
    public function store(Request $request)
    {
        $cicloActivo = CicloEscolar::where('activo', true)->first();

        if (!$cicloActivo) {
            return redirect()
                ->route('grupos.index')
                ->with('error', 'No existe un periodo escolar activo.');
        }

        $semestresDisponibles = array_map(
            'intval',
            $cicloActivo->semestres ?? []
        );

        if (empty($semestresDisponibles)) {
            return redirect()
                ->route('grupos.index')
                ->with('error', 'El periodo activo no tiene semestres configurados.');
        }

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:20',
                'regex:/^[1-6][A-F]$/',
                Rule::unique('grupos', 'nombre')
                    ->where(function ($query) use ($cicloActivo) {
                        return $query->where(
                            'ciclo_escolar_id',
                            $cicloActivo->id
                        );
                    }),
            ],

            'grado' => [
                'required',
                'integer',
                Rule::in($semestresDisponibles),
            ],

            'especialidad' => [
                'nullable',
                'string',
                'max:100',
            ],
        ], [
            'nombre.regex' => 'El grupo debe tener un formato válido, por ejemplo 1A, 3B o 5C.',
            'nombre.unique' => 'Ese grupo ya existe en el periodo escolar activo.',
            'grado.in' => 'El semestre seleccionado no está habilitado en el periodo activo.',
        ]);

        if ((int) substr($datos['nombre'], 0, 1) !== (int) $datos['grado']) {
            return back()
                ->withInput()
                ->withErrors([
                    'nombre' => 'El nombre del grupo no corresponde al semestre seleccionado.',
                ]);
        }

        $datos['ciclo_escolar_id'] = $cicloActivo->id;

        Grupo::create($datos);

        return redirect()
            ->route('grupos.index')
            ->with('success', 'El grupo se registró correctamente.');
    }

    /**
     * Mostrar información del grupo.
     */
    public function show(Grupo $grupo)
    {
        $grupo->load([
            'cicloEscolar',
            'alumnos' => function ($query) {
                $query->orderBy('apellidos')->orderBy('nombres');
            },
            'asignacionesMaterias.materia',
            'asignacionesMaterias.docente',
        ]);

        return view('grupos.show', compact('grupo'));
    }

    /**
     * Mostrar formulario para editar grupo.
     */
    public function edit(Grupo $grupo)
    {
        $ciclosEscolares = CicloEscolar::orderByDesc('id')->get();

        return view('grupos.edit', compact('grupo', 'ciclosEscolares'));
    }

    /**
     * Actualizar grupo.
     */
    public function update(Request $request, Grupo $grupo)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:20'],
            'grado' => ['required', 'integer', 'min:1', 'max:12'],
            'especialidad' => ['nullable', 'string', 'max:100'],
            'ciclo_escolar_id' => [
                'required',
                'exists:ciclos_escolares,id',
            ],
        ]);

        $grupo->update($datos);

        return redirect()
            ->route('grupos.show', $grupo)
            ->with('success', 'El grupo se actualizó correctamente.');
    }

    /**
     * Eliminar grupo.
     */
    public function destroy(Grupo $grupo)
    {
        if ($grupo->alumnos()->exists()) {
            return redirect()
                ->route('grupos.index')
                ->with(
                    'error',
                    'No se puede eliminar este grupo porque tiene alumnos asignados.'
                );
        }

        $grupo->delete();

        return redirect()
            ->route('grupos.index')
            ->with('success', 'El grupo se eliminó correctamente.');
    }
}
