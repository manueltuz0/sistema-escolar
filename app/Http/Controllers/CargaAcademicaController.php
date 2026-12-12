<?php

namespace App\Http\Controllers;

use App\Models\CargaAcademica;
use App\Models\CargaAcademicaMateria;
use App\Models\Docente;
use App\Models\CicloEscolar;
use App\Models\AsignacionMateria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CargaAcademicaController extends Controller
{
    /**
     * Mostrar las cargas académicas registradas.
     */
    
/**
 * Mostrar las cargas académicas registradas.
 */
public function index(Request $request)
{
    $consulta = CargaAcademica::with([
        'docente',
        'cicloEscolar',
        'materias.materia',
        'materias.distribuciones',
    ]);

    if ($request->filled('ciclo_escolar_id')) {
        $consulta->where(
            'ciclo_escolar_id',
            $request->ciclo_escolar_id
        );
    }

    if ($request->filled('docente_id')) {
        $consulta->where(
            'docente_id',
            $request->docente_id
        );
    }

    $cargas = $consulta
        ->orderByDesc('ciclo_escolar_id')
        ->get();

    // Calcular el avance de distribución de cada docente.
    $cargas->each(function ($carga) {

        $horasOficiales = (int) $carga->total_horas_oficiales;

        $horasDistribuidas = (int) $carga->materias
            ->sum(function ($materia) {
                return $materia->distribuciones
                    ->sum('horas_semanales');
            });

        $horasPendientes = max(
            0,
            $horasOficiales - $horasDistribuidas
        );

        $materiasTotales = $carga->materias->count();

        $materiasCompletas = $carga->materias->filter(
            function ($materia) {
                $distribuidas = (int) $materia->distribuciones
                    ->sum('horas_semanales');

                return $distribuidas === (int) $materia->horas_oficiales;
            }
        )->count();

        if ($horasDistribuidas === 0) {
            $estado = 'Pendiente';
        } elseif (
            $materiasTotales > 0 &&
            $materiasCompletas === $materiasTotales
        ) {
            $estado = 'Completa';
        } else {
            $estado = 'En proceso';
        }

        $carga->horas_distribuidas = $horasDistribuidas;
        $carga->horas_pendientes = $horasPendientes;

        $carga->porcentaje_distribucion = $horasOficiales > 0
            ? min(100, round(
                ($horasDistribuidas / $horasOficiales) * 100
            ))
            : 0;

        $carga->materias_completas = $materiasCompletas;
        $carga->estado_distribucion = $estado;
    });

    $ciclosEscolares = CicloEscolar::orderByDesc('fecha_inicio')
        ->get();

    $docentes = Docente::orderBy('apellidos')
        ->orderBy('nombres')
        ->get();

    return view('cargas_academicas.index', compact(
        'cargas',
        'ciclosEscolares',
        'docentes'
    ));
}

    /**
     * Mostrar formulario para registrar una carga.
     */
    public function create()
    {
        $docentes = Docente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $ciclosEscolares = CicloEscolar::orderByDesc('activo')
            ->orderByDesc('fecha_inicio')
            ->get();

        // Obtener las materias que ya están asignadas
        // a docentes en sus respectivos periodos escolares.
        $asignacionesDisponibles = AsignacionMateria::with('materia')
            ->get([
                'id',
                'docente_id',
                'materia_id',
                'ciclo_escolar_id',
            ]);

        return view('cargas_academicas.create', compact(
            'docentes',
            'ciclosEscolares',
            'asignacionesDisponibles'
        ));
    }

    /**
     * Guardar una carga académica oficial.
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

            'total_horas_oficiales' => [
                'required',
                'integer',
                'min:1',
            ],

            'materias' => [
                'required',
                'array',
                'min:1',
            ],

            'materias.*.materia_id' => [
                'required',
                'integer',
                'distinct',
                'exists:materias,id',
            ],

            'materias.*.horas_oficiales' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        // Comprobar que el docente no tenga
        // una carga registrada en el mismo periodo.
        $existeCarga = CargaAcademica::where(
            'docente_id',
            $datos['docente_id']
        )
            ->where(
                'ciclo_escolar_id',
                $datos['ciclo_escolar_id']
            )
            ->exists();

        if ($existeCarga) {
            throw ValidationException::withMessages([
                'docente_id' =>
                    'Este docente ya tiene una carga académica registrada para el periodo escolar seleccionado.',
            ]);
        }

        // Comprobar que la suma de las materias
        // coincida con el total oficial del docente.
        $totalMaterias = collect($datos['materias'])
            ->sum('horas_oficiales');

        if ($totalMaterias !== (int) $datos['total_horas_oficiales']) {
            throw ValidationException::withMessages([
                'total_horas_oficiales' =>
                    'La suma de las horas oficiales de las materias debe coincidir con el total de horas del docente.',
            ]);
        }

        // Comprobar que cada materia esté asignada
        // al docente en el periodo seleccionado.
        foreach ($datos['materias'] as $indice => $materia) {

            $asignada = AsignacionMateria::where(
                'docente_id',
                $datos['docente_id']
            )
                ->where(
                    'materia_id',
                    $materia['materia_id']
                )
                ->where(
                    'ciclo_escolar_id',
                    $datos['ciclo_escolar_id']
                )
                ->exists();

            if (!$asignada) {
                throw ValidationException::withMessages([
                    "materias.$indice.materia_id" =>
                        'Esta materia no está asignada al docente en el periodo escolar seleccionado.',
                ]);
            }
        }

        // Guardar la carga y sus materias en una transacción.
        DB::transaction(function () use ($datos) {

            $carga = CargaAcademica::create([
                'docente_id' => $datos['docente_id'],
                'ciclo_escolar_id' => $datos['ciclo_escolar_id'],
                'total_horas_oficiales' => $datos['total_horas_oficiales'],
            ]);

            foreach ($datos['materias'] as $materia) {

                CargaAcademicaMateria::create([
                    'carga_academica_id' => $carga->id,
                    'materia_id' => $materia['materia_id'],
                    'horas_oficiales' => $materia['horas_oficiales'],
                ]);
            }
        });

        return redirect()
            ->route('cargas-academicas.index')
            ->with(
                'success',
                'La carga académica oficial se registró correctamente.'
            );
    }

    /**
     * Consultar el detalle de una carga académica.
     */
    public function show(CargaAcademica $carga_academica)
    {
        $carga = $carga_academica->load([
            'docente',
            'cicloEscolar',
            'materias.materia',
            'materias.distribuciones.asignacionMateria.grupo',
        ]);

        return view('cargas_academicas.show', compact('carga'));
    }
}
