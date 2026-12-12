<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Imports\DocentesImport;
use App\Exports\DocentesExport;
use App\Exports\DocentesPlantillaExport;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class DocenteController extends Controller
{
    /**
     * Mostrar docentes con búsqueda y paginación.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $docentes = Docente::query()
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($subquery) use ($buscar) {
                    $subquery->where('numero_empleado', 'like', "%{$buscar}%")
                        ->orWhere('nombres', 'like', "%{$buscar}%")
                        ->orWhere('apellidos', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%")
                        ->orWhere('telefono', 'like', "%{$buscar}%")
                        ->orWhere('grado_academico', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('docentes.index', compact('docentes', 'buscar'));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        return view('docentes.create');
    }

    /**
     * Registrar un docente.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'numero_empleado' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('docentes', 'numero_empleado'),
            ],

            'nombres' => [
                'required',
                'string',
                'max:100',
            ],

            'apellidos' => [
                'required',
                'string',
                'max:150',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('docentes', 'email'),
            ],

            'telefono' => [
                'nullable',
                'string',
                'max:20',
            ],

            'grado_academico' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        // Evitar guardar cadenas vacías en campos opcionales.
        $datos['numero_empleado'] = $datos['numero_empleado'] ?: null;
        $datos['email'] = $datos['email'] ?: null;

        // Si todavía no se conoce su grado académico.
        $datos['grado_academico'] = $datos['grado_academico'] ?: 'Por confirmar';

        Docente::create($datos);

        return redirect()
            ->route('docentes.index')
            ->with('success', 'Docente registrado correctamente.');
    }

    /**
     * Mostrar información de un docente.
     */
    public function show($id)
    {
        $docente = Docente::with([
            'asignacionesMaterias.materia',
            'asignacionesMaterias.grupo',
            'asignacionesMaterias.cicloEscolar',
        ])->findOrFail($id);

        return view('docentes.show', compact('docente'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(string $id)
    {
        $docente = Docente::findOrFail($id);

        return view('docentes.edit', compact('docente'));
    }

    /**
     * Actualizar información de un docente.
     */
    public function update(Request $request, string $id)
    {
        $docente = Docente::findOrFail($id);

        $datos = $request->validate([
            'numero_empleado' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('docentes', 'numero_empleado')
                    ->ignore($docente->id),
            ],

            'nombres' => [
                'required',
                'string',
                'max:100',
            ],

            'apellidos' => [
                'required',
                'string',
                'max:150',
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('docentes', 'email')
                    ->ignore($docente->id),
            ],

            'telefono' => [
                'nullable',
                'string',
                'max:20',
            ],

            'grado_academico' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $datos['numero_empleado'] = $datos['numero_empleado'] ?: null;
        $datos['email'] = $datos['email'] ?: null;

        $datos['grado_academico'] = $datos['grado_academico'] ?: 'Por confirmar';

        $docente->update($datos);

        return redirect()
            ->route('docentes.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    /**
     * Exportar docentes a Excel.
     */
    public function exportar()
    {
        return Excel::download(
            new DocentesExport(),
            'docentes.xlsx'
        );
    }

    /**
     * Descargar plantilla Excel.
     */
    public function descargarPlantilla()
    {
        return Excel::download(
            new DocentesPlantillaExport(),
            'plantilla_docentes.xlsx'
        );
    }

    /**
     * Importar docentes desde Excel.
     */
    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:5120',
            ],
        ], [
            'archivo.required' => 'Selecciona un archivo Excel para importar.',
            'archivo.file' => 'El archivo seleccionado no es válido.',
            'archivo.mimes' => 'El archivo debe ser Excel (.xlsx, .xls) o CSV.',
            'archivo.max' => 'El archivo no debe superar los 5 MB.',
        ]);

        $importacion = new DocentesImport();

        try {
            Excel::import(
                $importacion,
                $request->file('archivo')
            );

            $mensaje = "Importación terminada. Docentes registrados: {$importacion->importados}.";

            if (count($importacion->errores) > 0) {
                return redirect()
                    ->route('docentes.index')
                    ->with('warning', $mensaje)
                    ->with('errores_importacion', $importacion->errores);
            }

            return redirect()
                ->route('docentes.index')
                ->with('success', $mensaje);

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('docentes.index')
                ->with(
                    'error',
                    'No se pudo procesar el archivo Excel. Verifica que tenga las columnas correctas.'
                );
        }
    }

    /**
     * Eliminar un docente únicamente si no tiene asignaciones.
     */
    public function destroy(string $id)
    {
        $docente = Docente::findOrFail($id);

        if ($docente->asignacionesMaterias()->exists()) {
            return redirect()
                ->route('docentes.index')
                ->with(
                    'error',
                    'No se puede eliminar este docente porque tiene materias o grupos asignados.'
                );
        }

        try {
            $docente->delete();

        } catch (QueryException $e) {
            Log::warning('No se pudo eliminar un docente.', [
                'docente_id' => $docente->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('docentes.index')
                ->with(
                    'error',
                    'No se puede eliminar este docente porque tiene otros registros relacionados.'
                );
        }

        return redirect()
            ->route('docentes.index')
            ->with('success', 'Docente eliminado correctamente.');
    }
}
