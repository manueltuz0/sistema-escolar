<?php

namespace App\Http\Controllers;

use App\Models\CargaAcademica;
use App\Models\CargaAcademicaMateria;
use App\Models\DistribucionCarga;
use App\Models\AsignacionMateria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistribucionCargaController extends Controller
{
    /**
     * Mostrar la distribución de una materia de la carga académica.
     */
    public function show(
        CargaAcademica $carga_academica,
        CargaAcademicaMateria $carga_academica_materia
    ) {
        abort_unless(
            $carga_academica_materia->carga_academica_id == $carga_academica->id,
            404
        );

        $carga_academica->load([
            'docente',
            'cicloEscolar',
        ]);

        $carga_academica_materia->load([
            'materia',
            'distribuciones.asignacionMateria.grupo',
        ]);

        $asignacionesDisponibles = AsignacionMateria::with('grupo')
            ->where('docente_id', $carga_academica->docente_id)
            ->where('materia_id', $carga_academica_materia->materia_id)
            ->where('ciclo_escolar_id', $carga_academica->ciclo_escolar_id)
            ->orderBy('grupo_id')
            ->get();

        $distribuciones = $carga_academica_materia->distribuciones;

        $horasOficiales = (int) $carga_academica_materia->horas_oficiales;

        $horasDistribuidas = (int) $distribuciones->sum('horas_semanales');

        $horasPendientes = max(0, $horasOficiales - $horasDistribuidas);

        return view('distribuciones_carga.show', compact(
            'carga_academica',
            'carga_academica_materia',
            'asignacionesDisponibles',
            'distribuciones',
            'horasOficiales',
            'horasDistribuidas',
            'horasPendientes'
        ));
    }

    /**
     * Registrar una distribución de horas para un grupo.
     */
    public function store(
        Request $request,
        CargaAcademica $carga_academica,
        CargaAcademicaMateria $carga_academica_materia
    ) {
        abort_unless(
            $carga_academica_materia->carga_academica_id == $carga_academica->id,
            404
        );

        $datos = $request->validate([
            'asignacion_materia_id' => [
                'required',
                'integer',
                'exists:asignaciones_materias,id',
            ],
            'horas_semanales' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use (
            $datos,
            $carga_academica,
            $carga_academica_materia
        ) {
            // Bloquear la materia de la carga mientras se calcula
            // y registra la distribución.
            $cargaMateria = CargaAcademicaMateria::whereKey(
                $carga_academica_materia->id
            )->lockForUpdate()->firstOrFail();

            abort_unless(
                $cargaMateria->carga_academica_id == $carga_academica->id,
                404
            );

            // Verificar que la asignación corresponda al docente,
            // materia y periodo de esta carga académica.
            $asignacion = AsignacionMateria::whereKey(
                $datos['asignacion_materia_id']
            )
                ->where('docente_id', $carga_academica->docente_id)
                ->where('materia_id', $cargaMateria->materia_id)
                ->where('ciclo_escolar_id', $carga_academica->ciclo_escolar_id)
                ->first();

            if (!$asignacion) {
                throw ValidationException::withMessages([
                    'asignacion_materia_id' =>
                        'El grupo seleccionado no corresponde a esta materia, docente y periodo escolar.',
                ]);
            }

            // Evitar distribuir dos veces la misma asignación.
            $duplicada = DistribucionCarga::where(
                'carga_academica_materia_id',
                $cargaMateria->id
            )
                ->where('asignacion_materia_id', $asignacion->id)
                ->exists();

            if ($duplicada) {
                throw ValidationException::withMessages([
                    'asignacion_materia_id' =>
                        'Este grupo ya tiene una distribución registrada para esta materia.',
                ]);
            }

            // Calcular las horas disponibles dentro del bloqueo.
            $horasDistribuidas = (int) $cargaMateria
                ->distribuciones()
                ->sum('horas_semanales');

            $horasDisponibles = (int) $cargaMateria->horas_oficiales
                - $horasDistribuidas;

            if ($datos['horas_semanales'] > $horasDisponibles) {
                throw ValidationException::withMessages([
                    'horas_semanales' =>
                        "Solo puedes distribuir {$horasDisponibles} horas adicionales para esta materia.",
                ]);
            }

            DistribucionCarga::create([
                'carga_academica_materia_id' => $cargaMateria->id,
                'asignacion_materia_id' => $asignacion->id,
                'horas_semanales' => $datos['horas_semanales'],
            ]);
        });

        return redirect()
            ->route('distribucion-carga.show', [
                'carga_academica' => $carga_academica->id,
                'carga_academica_materia' => $carga_academica_materia->id,
            ])
            ->with('success', 'La distribución de horas se registró correctamente.');
    }

    /**
     * Actualizar una distribución existente.
     */
    public function update(
        Request $request,
        DistribucionCarga $distribucion
    ) {
        $datos = $request->validate([
            'horas_semanales' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $distribucionId = $distribucion->id;
        $cargaMateriaId = $distribucion->carga_academica_materia_id;

        $datosCarga = DB::transaction(function () use (
            $datos,
            $distribucionId,
            $cargaMateriaId
        ) {
            // Bloquear primero la materia para coordinar
            // las modificaciones de sus distribuciones.
            $cargaMateria = CargaAcademicaMateria::whereKey(
                $cargaMateriaId
            )->lockForUpdate()->firstOrFail();

            $registro = DistribucionCarga::whereKey(
                $distribucionId
            )
                ->where('carga_academica_materia_id', $cargaMateria->id)
                ->lockForUpdate()
                ->firstOrFail();

            $otrasHoras = (int) $cargaMateria->distribuciones()
                ->where('id', '!=', $registro->id)
                ->sum('horas_semanales');

            $horasDisponibles = (int) $cargaMateria->horas_oficiales
                - $otrasHoras;

            if ($datos['horas_semanales'] > $horasDisponibles) {
                throw ValidationException::withMessages([
                    'horas_semanales' =>
                        "Solo puedes asignar hasta {$horasDisponibles} horas a esta distribución.",
                ]);
            }

            $registro->update([
                'horas_semanales' => $datos['horas_semanales'],
            ]);

            return [
                'carga_academica_id' => $cargaMateria->carga_academica_id,
                'carga_academica_materia_id' => $cargaMateria->id,
            ];
        });

        return redirect()
            ->route('distribucion-carga.show', [
                'carga_academica' => $datosCarga['carga_academica_id'],
                'carga_academica_materia' => $datosCarga['carga_academica_materia_id'],
            ])
            ->with('success', 'La distribución se actualizó correctamente.');
    }

    /**
     * Eliminar una distribución.
     */
    public function destroy(DistribucionCarga $distribucion)
    {
        $distribucionId = $distribucion->id;
        $cargaMateriaId = $distribucion->carga_academica_materia_id;

        $datosCarga = DB::transaction(function () use (
            $distribucionId,
            $cargaMateriaId
        ) {
            $cargaMateria = CargaAcademicaMateria::whereKey(
                $cargaMateriaId
            )->lockForUpdate()->firstOrFail();

            $registro = DistribucionCarga::whereKey(
                $distribucionId
            )
                ->where('carga_academica_materia_id', $cargaMateria->id)
                ->lockForUpdate()
                ->firstOrFail();

            $registro->delete();

            return [
                'carga_academica_id' => $cargaMateria->carga_academica_id,
                'carga_academica_materia_id' => $cargaMateria->id,
            ];
        });

        return redirect()
            ->route('distribucion-carga.show', [
                'carga_academica' => $datosCarga['carga_academica_id'],
                'carga_academica_materia' => $datosCarga['carga_academica_materia_id'],
            ])
            ->with('success', 'La distribución se eliminó correctamente.');
    }
}
