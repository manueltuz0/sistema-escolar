<?php

namespace App\Http\Controllers;

use App\Models\CicloAnual;
use App\Models\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CicloAnualController extends Controller
{
    /**
     * Mostrar los ciclos anuales registrados.
     */
    public function index()
    {
        $ciclosAnuales = CicloAnual::withCount('ciclosEscolares')
            ->orderByDesc('fecha_inicio')
            ->get();

        return view('ciclos_anuales.index', compact('ciclosAnuales'));
    }

    /**
     * Mostrar formulario para registrar un ciclo anual.
     */
    public function create()
    {
        return view('ciclos_anuales.create');
    }

    /**
     * Guardar un nuevo ciclo anual.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:20',
                'unique:ciclos_anuales,nombre',
            ],
            'fecha_inicio' => [
                'required',
                'date',
            ],
            'fecha_fin' => [
                'required',
                'date',
                'after:fecha_inicio',
            ],
        ]);

        $this->validarFechasCicloAnual($datos);

        // Los ciclos nuevos se registran inactivos.
        $datos['activo'] = false;

        CicloAnual::create($datos);

        return redirect()
            ->route('ciclos-anuales.index')
            ->with('success', 'Ciclo anual registrado correctamente.');
    }

    /**
     * Mostrar formulario para editar un ciclo anual.
     */
    public function edit(string $id)
    {
        $cicloAnual = CicloAnual::findOrFail($id);

        return view('ciclos_anuales.edit', compact('cicloAnual'));
    }

    /**
     * Actualizar un ciclo anual.
     */
    public function update(Request $request, string $id)
    {
        $cicloAnual = CicloAnual::findOrFail($id);

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:20',
                Rule::unique('ciclos_anuales', 'nombre')
                    ->ignore($cicloAnual->id),
            ],
            'fecha_inicio' => [
                'required',
                'date',
            ],
            'fecha_fin' => [
                'required',
                'date',
                'after:fecha_inicio',
            ],
        ]);

        $this->validarFechasCicloAnual($datos, $cicloAnual->id);

        // Comprobar que ningún periodo escolar quede fuera
        // del nuevo rango de fechas del ciclo anual.
        $periodosFueraDeRango = $cicloAnual->ciclosEscolares()
            ->where(function ($query) use ($datos) {
                $query->whereDate(
                    'fecha_inicio',
                    '<',
                    $datos['fecha_inicio']
                )
                ->orWhereDate(
                    'fecha_fin',
                    '>',
                    $datos['fecha_fin']
                );
            })
            ->exists();

        if ($periodosFueraDeRango) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'No se pueden modificar estas fechas porque uno o más periodos escolares quedarían fuera del nuevo rango del ciclo anual. Primero revisa las fechas de los periodos relacionados.',
            ]);
        }

        DB::transaction(function () use ($cicloAnual, $datos) {
            $cicloAnual->update($datos);
        });

        return redirect()
            ->route('ciclos-anuales.index')
            ->with('success', 'Ciclo anual actualizado correctamente.');
    }

    /**
     * Activar un ciclo anual.
     */
    public function activar(string $id)
    {
        $cicloAnual = CicloAnual::findOrFail($id);

        DB::transaction(function () use ($cicloAnual) {

            // Desactivar los periodos activos que pertenecen
            // a otros ciclos anuales.
            CicloEscolar::where('activo', true)
    ->where(function ($query) use ($cicloAnual) {
        $query->whereNull('ciclo_anual_id')
            ->orWhere('ciclo_anual_id', '!=', $cicloAnual->id);
    })
    ->update(['activo' => false]);

            // Desactivar los demás ciclos anuales.
            CicloAnual::where('id', '!=', $cicloAnual->id)
                ->where('activo', true)
                ->update(['activo' => false]);

            // Activar el ciclo anual seleccionado.
            $cicloAnual->update(['activo' => true]);
        });

        return redirect()
            ->route('ciclos-anuales.index')
            ->with(
                'success',
                'Ciclo anual activado correctamente. Ahora puedes seleccionar el periodo escolar que deseas utilizar.'
            );
    }

    /**
     * Eliminar un ciclo anual sin periodos relacionados.
     */
    public function destroy(string $id)
    {
        $cicloAnual = CicloAnual::findOrFail($id);

        if ($cicloAnual->activo) {
            return back()->with(
                'error',
                'No se puede eliminar el ciclo anual activo. Primero activa otro ciclo anual.'
            );
        }

        if ($cicloAnual->ciclosEscolares()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar este ciclo porque tiene periodos escolares relacionados.'
            );
        }

        $cicloAnual->delete();

        return redirect()
            ->route('ciclos-anuales.index')
            ->with('success', 'Ciclo anual eliminado correctamente.');
    }

    /**
     * Validar el formato, las fechas y los traslapes
     * de un ciclo anual.
     *
     * Formato esperado:
     * 2026-2027
     *
     * Fechas esperadas:
     * 01 de agosto de 2026 al 31 de julio de 2027.
     */
    private function validarFechasCicloAnual(
        array $datos,
        ?int $cicloAnualId = null
    ): void {

        $nombre = $datos['nombre'];

        if (!preg_match('/^(\d{4})-(\d{4})$/', $nombre, $coincidencias)) {
            throw ValidationException::withMessages([
                'nombre' => 'El nombre debe tener el formato AAAA-AAAA. Ejemplo: 2026-2027.',
            ]);
        }

        $anioInicio = (int) $coincidencias[1];
        $anioFin = (int) $coincidencias[2];

        if ($anioFin !== $anioInicio + 1) {
            throw ValidationException::withMessages([
                'nombre' => 'El segundo año debe ser exactamente un año posterior al primero. Ejemplo: 2026-2027.',
            ]);
        }

        $fechaInicioEsperada = sprintf('%04d-08-01', $anioInicio);
        $fechaFinEsperada = sprintf('%04d-07-31', $anioFin);

        if ($datos['fecha_inicio'] !== $fechaInicioEsperada) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'La fecha de inicio debe ser el 1 de agosto del primer año. Para este ciclo corresponde: ' . $fechaInicioEsperada . '.',
            ]);
        }

        if ($datos['fecha_fin'] !== $fechaFinEsperada) {
            throw ValidationException::withMessages([
                'fecha_fin' => 'La fecha de finalización debe ser el 31 de julio del segundo año. Para este ciclo corresponde: ' . $fechaFinEsperada . '.',
            ]);
        }

        // Evitar que dos ciclos anuales tengan fechas superpuestas.
        $ciclosSuperpuestos = CicloAnual::query()
            ->when($cicloAnualId, function ($query) use ($cicloAnualId) {
                $query->where('id', '!=', $cicloAnualId);
            })
            ->whereDate('fecha_inicio', '<=', $datos['fecha_fin'])
            ->whereDate('fecha_fin', '>=', $datos['fecha_inicio'])
            ->exists();

        if ($ciclosSuperpuestos) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'Las fechas se superponen con otro ciclo anual registrado. Revisa los ciclos existentes.',
            ]);
        }
    }
}
