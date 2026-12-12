<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MateriaController extends Controller
{
    /**
     * Mostrar todas las materias.
     */
    public function index()
    {
        $materias = Materia::orderByRaw('semestre IS NULL')
            ->orderBy('semestre')
            ->orderBy('nombre')
            ->get();

        return view('materias.index', compact('materias'));
    }

    /**
     * Mostrar formulario para registrar una materia.
     */
    public function create()
    {
        return view('materias.create');
    }

    /**
     * Guardar una nueva materia con clave automática.
     */
    public function store(Request $request)
    {
        // Normalizar espacios del nombre.
        if (is_string($request->input('nombre'))) {
            $request->merge([
                'nombre' => trim(
                    preg_replace('/\s+/', ' ', $request->input('nombre'))
                ),
            ]);
        }

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('materias', 'nombre'),
            ],
            'descripcion' => [
                'nullable',
                'string',
            ],
            'semestre' => [
                'nullable',
                'integer',
                'min:1',
                'max:6',
            ],
        ], [
            'nombre.unique' => 'Esta materia ya se encuentra registrada en el catálogo.',
            'nombre.required' => 'El nombre de la materia es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'semestre.min' => 'El semestre debe estar entre 1 y 6.',
            'semestre.max' => 'El semestre debe estar entre 1 y 6.',
        ]);

        DB::transaction(function () use ($datos) {

            $claveTemporal = 'T' . Str::random(19);

            $materia = Materia::create([
                'clave' => $claveTemporal,
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'] ?? null,
                'semestre' => $datos['semestre'] ?? null,
            ]);

            $claveDefinitiva = 'MAT-' . str_pad(
                $materia->id,
                3,
                '0',
                STR_PAD_LEFT
            );

            $materia->forceFill([
                'clave' => $claveDefinitiva,
            ])->save();
        });

        return redirect()
            ->route('materias.index')
            ->with('success', 'Materia registrada correctamente.');
    }

    /**
     * Mostrar información de una materia.
     */
    public function show(Materia $materia)
    {
        return view('materias.show', compact('materia'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Materia $materia)
    {
        return view('materias.edit', compact('materia'));
    }

    /**
     * Actualizar una materia.
     */
    public function update(Request $request, Materia $materia)
    {
        if (is_string($request->input('nombre'))) {
            $request->merge([
                'nombre' => trim(
                    preg_replace('/\s+/', ' ', $request->input('nombre'))
                ),
            ]);
        }

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('materias', 'nombre')
                    ->ignore($materia->id),
            ],
            'descripcion' => [
                'nullable',
                'string',
            ],
            'semestre' => [
                'nullable',
                'integer',
                'min:1',
                'max:6',
            ],
        ], [
            'nombre.unique' => 'Esta materia ya se encuentra registrada en el catálogo.',
            'nombre.required' => 'El nombre de la materia es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'semestre.min' => 'El semestre debe estar entre 1 y 6.',
            'semestre.max' => 'El semestre debe estar entre 1 y 6.',
        ]);

        $materia->update($datos);

        return redirect()
            ->route('materias.index')
            ->with('success', 'Materia actualizada correctamente.');
    }

    /**
     * Eliminar una materia.
     */
    public function destroy(Materia $materia)
    {
        if (
            $materia->asignaciones()->exists() ||
            $materia->cargasAcademicas()->exists()
        ) {
            return redirect()
                ->route('materias.index')
                ->with(
                    'error',
                    'No se puede eliminar esta materia porque ya está relacionada con asignaciones o cargas académicas.'
                );
        }

        $materia->delete();

        return redirect()
            ->route('materias.index')
            ->with('success', 'Materia eliminada correctamente.');
    }
}
