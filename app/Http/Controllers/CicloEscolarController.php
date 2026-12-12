<?php

namespace App\Http\Controllers;

use App\Models\CicloEscolar;
use App\Models\CicloAnual;
use App\Models\Grupo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;

class CicloEscolarController extends Controller
{
    /**
     * Mostrar todos los periodos escolares.
     */
    public function index()
    {
        $ciclosEscolares = CicloEscolar::with('cicloAnual')
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get();

        return view('ciclos_escolares.index', compact('ciclosEscolares'));
    }

    /**
     * Mostrar formulario para registrar un periodo.
     */
    public function create()
    {
        $ciclosAnuales = CicloAnual::orderByDesc('fecha_inicio')
            ->get();

        return view('ciclos_escolares.create', compact('ciclosAnuales'));
    }

    /**
     * Registrar un periodo escolar y generar sus grupos.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'ciclo_anual_id' => [
                'required',
                'integer',
                'exists:ciclos_anuales,id',
            ],
            'nombre' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}[AB]$/',
                'unique:ciclos_escolares,nombre',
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
            'semestres' => [
                'required',
                'array',
                'min:1',
            ],
            'semestres.*' => [
                'required',
                'integer',
                'distinct',
                'between:1,6',
            ],
        ], [
            'nombre.regex' => 'El nombre debe tener el formato AAAAB. Ejemplos: 2026B o 2027A.',
        ]);

        // Normalizar los semestres recibidos.
        $datos['semestres'] = array_map(
            'intval',
            $datos['semestres']
        );

        sort($datos['semestres']);

        // Validar nombre, fechas, ciclo anual y semestres.
        $this->validarReglasPeriodo($datos);

        DB::transaction(function () use ($datos) {

            $cicloEscolar = CicloEscolar::create([
                'ciclo_anual_id' => $datos['ciclo_anual_id'],
                'nombre' => $datos['nombre'],
                'fecha_inicio' => $datos['fecha_inicio'],
                'fecha_fin' => $datos['fecha_fin'],
                'semestres' => $datos['semestres'],
                'activo' => false,
            ]);

            // Cada semestre tendrá los grupos A, B y C.
            $letras = ['A', 'B', 'C'];

            foreach ($datos['semestres'] as $semestre) {

                foreach ($letras as $letra) {

                    $nombreGrupo = $semestre . $letra;

                    Grupo::firstOrCreate(
                        [
                            'nombre' => $nombreGrupo,
                            'grado' => $semestre,
                            'ciclo_escolar_id' => $cicloEscolar->id,
                        ],
                        [
                            'especialidad' => null,
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('ciclos-escolares.index')
            ->with(
                'success',
                'Periodo escolar registrado correctamente. Sus grupos fueron generados automáticamente.'
            );
    }

    /**
     * Mostrar formulario para editar un periodo.
     */
    public function edit(string $id)
    {
        $cicloEscolar = CicloEscolar::findOrFail($id);

        $ciclosAnuales = CicloAnual::orderByDesc('fecha_inicio')
            ->get();

        return view(
            'ciclos_escolares.edit',
            compact('cicloEscolar', 'ciclosAnuales')
        );
    }

    /**
     * Actualizar un periodo escolar.
     */
    
public function update(Request $request, string $id)
{
    $cicloEscolar = CicloEscolar::findOrFail($id);

    $datos = $request->validate([
        'ciclo_anual_id' => [
            'required',
            'integer',
            'exists:ciclos_anuales,id',
        ],
        'nombre' => [
            'required',
            'string',
            'max:20',
            'regex:/^\d{4}[AB]$/',
            Rule::unique('ciclos_escolares', 'nombre')
                ->ignore($cicloEscolar->id),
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
        'semestres' => [
            'required',
            'array',
            'min:1',
        ],
        'semestres.*' => [
            'required',
            'integer',
            'distinct',
            'between:1,6',
        ],
    ], [
        'nombre.regex' => 'El nombre debe tener el formato 2026B o 2027A.',
    ]);

    $datos['semestres'] = array_map('intval', $datos['semestres']);
    sort($datos['semestres']);

    // Obtener y normalizar los datos actuales.
    $semestresActuales = array_map(
        'intval',
        $cicloEscolar->semestres ?? []
    );

    sort($semestresActuales);

    $fechaInicioActual = Carbon::parse(
        $cicloEscolar->fecha_inicio
    )->format('Y-m-d');

    $fechaFinActual = Carbon::parse(
        $cicloEscolar->fecha_fin
    )->format('Y-m-d');

    $fechaInicioNueva = Carbon::parse(
        $datos['fecha_inicio']
    )->format('Y-m-d');

    $fechaFinNueva = Carbon::parse(
        $datos['fecha_fin']
    )->format('Y-m-d');

    // Detectar cualquier cambio en la estructura del periodo.
    $estructuraCambio =
        (int) $datos['ciclo_anual_id'] !== (int) $cicloEscolar->ciclo_anual_id ||
        $datos['nombre'] !== $cicloEscolar->nombre ||
        $fechaInicioNueva !== $fechaInicioActual ||
        $fechaFinNueva !== $fechaFinActual ||
        $datos['semestres'] !== $semestresActuales;

    // No permitir modificar la estructura cuando existen relaciones.
    if ($estructuraCambio) {

        if (
            $cicloEscolar->grupos()->exists() ||
            $cicloEscolar->asignacionesMaterias()->exists() ||
            $cicloEscolar->actividadesTutorias()->exists()
        ) {
            throw ValidationException::withMessages([
                'nombre' => 'No se puede modificar la estructura de este periodo porque ya tiene grupos o información relacionada. Se deben conservar sus datos históricos.',
            ]);
        }
    }

    // Validar las reglas académicas y las fechas.
    $this->validarReglasPeriodo(
        $datos,
        (int) $cicloEscolar->id
    );

    DB::transaction(function () use ($cicloEscolar, $datos) {

        $cicloEscolar->update([
            'ciclo_anual_id' => $datos['ciclo_anual_id'],
            'nombre' => $datos['nombre'],
            'fecha_inicio' => $datos['fecha_inicio'],
            'fecha_fin' => $datos['fecha_fin'],
            'semestres' => $datos['semestres'],
        ]);

    });

    return redirect()
        ->route('ciclos-escolares.index')
        ->with(
            'success',
            'Periodo escolar actualizado correctamente.'
        );
}

    /**
     * Activar un periodo escolar.
     *
     * El ciclo anual al que pertenece debe estar activo.
     * Solo puede existir un periodo escolar activo.
     */
    public function activar(string $id)
    {
        $cicloEscolar = CicloEscolar::with('cicloAnual')
            ->findOrFail($id);

        if (!$cicloEscolar->cicloAnual) {
            return back()->with(
                'error',
                'No se puede activar este periodo porque no tiene un ciclo anual relacionado.'
            );
        }

        if (!$cicloEscolar->cicloAnual->activo) {
            return back()->with(
                'error',
                'Primero debes activar el ciclo anual al que pertenece este periodo escolar.'
            );
        }

        DB::transaction(function () use ($cicloEscolar) {

            // Desactivar todos los periodos anteriores.
            CicloEscolar::where('activo', true)
                ->update(['activo' => false]);

            // Activar solamente el periodo seleccionado.
            $cicloEscolar->update([
                'activo' => true,
            ]);
        });

        return redirect()
            ->route('ciclos-escolares.index')
            ->with(
                'success',
                'Periodo escolar activado correctamente.'
            );
    }

    /**
     * Eliminar un periodo escolar.
     */
    public function destroy(string $id)
    {
        $cicloEscolar = CicloEscolar::findOrFail($id);

        if ($cicloEscolar->activo) {
            return back()->with(
                'error',
                'No se puede eliminar el periodo escolar activo. Primero activa otro periodo.'
            );
        }

        // Proteger la información relacionada.
        if (
            $cicloEscolar->asignacionesMaterias()->exists() ||
            $cicloEscolar->actividadesTutorias()->exists() ||
            $cicloEscolar->grupos()->exists()
        ) {
            return back()->with(
                'error',
                'No se puede eliminar este periodo porque tiene grupos, asignaciones de materias o actividades de tutoría relacionadas.'
            );
        }

        $cicloEscolar->delete();

        return redirect()
            ->route('ciclos-escolares.index')
            ->with(
                'success',
                'Periodo escolar eliminado correctamente.'
            );
    }

    /**
     * Validar que el nombre, las fechas y los semestres
     * correspondan al ciclo anual seleccionado.
     *
     * Distribución oficial:
     * B = agosto a enero, semestres 1, 3 y 5.
     * A = febrero a julio, semestres 2, 4 y 6.
     */
    private function validarReglasPeriodo(
        array $datos,
        ?int $periodoId = null
    ): void {

        $nombre = strtoupper(trim($datos['nombre']));

        if (!preg_match('/^(\d{4})([AB])$/', $nombre, $coincidencias)) {
            throw ValidationException::withMessages([
                'nombre' => 'El nombre debe tener el formato 2026B o 2027A.',
            ]);
        }

        $anioNombre = (int) $coincidencias[1];
        $tipoPeriodo = $coincidencias[2];

        // Distribución correcta de semestres.
        if ($tipoPeriodo === 'B') {
            $semestresPermitidos = [1, 3, 5];

            $fechaInicioEsperada = sprintf(
                '%04d-08-01',
                $anioNombre
            );

            $fechaFinEsperada = sprintf(
                '%04d-01-31',
                $anioNombre + 1
            );

        } else {
            $semestresPermitidos = [2, 4, 6];

            $fechaInicioEsperada = sprintf(
                '%04d-02-01',
                $anioNombre
            );

            $fechaFinEsperada = sprintf(
                '%04d-07-31',
                $anioNombre
            );
        }

        // Exigir los tres semestres correspondientes.
        $semestresRecibidos = array_map(
            'intval',
            $datos['semestres']
        );

        sort($semestresRecibidos);

        if ($semestresRecibidos !== $semestresPermitidos) {
            throw ValidationException::withMessages([
                'semestres' => 'El periodo ' . $tipoPeriodo .
                    ' debe incluir exactamente los semestres ' .
                    implode(', ', $semestresPermitidos) . '.',
            ]);
        }

        // Validar las fechas exactas del periodo.
        $fechaInicio = Carbon::parse(
            $datos['fecha_inicio']
        )->format('Y-m-d');

        $fechaFin = Carbon::parse(
            $datos['fecha_fin']
        )->format('Y-m-d');

        if ($fechaInicio !== $fechaInicioEsperada) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'La fecha de inicio correcta para ' .
                    $nombre . ' es ' . $fechaInicioEsperada . '.',
            ]);
        }

        if ($fechaFin !== $fechaFinEsperada) {
            throw ValidationException::withMessages([
                'fecha_fin' => 'La fecha de finalización correcta para ' .
                    $nombre . ' es ' . $fechaFinEsperada . '.',
            ]);
        }

        // Obtener el ciclo anual relacionado.
        $cicloAnual = CicloAnual::findOrFail(
            $datos['ciclo_anual_id']
        );

        // Comprobar que el ciclo anual tenga el formato correcto
        // de agosto a julio.
        $anioInicioAnual = (int) Carbon::parse(
            $cicloAnual->fecha_inicio
        )->format('Y');

        $fechaInicioAnualEsperada = sprintf(
            '%04d-08-01',
            $anioInicioAnual
        );

        $fechaFinAnualEsperada = sprintf(
            '%04d-07-31',
            $anioInicioAnual + 1
        );

        $fechaInicioAnual = Carbon::parse(
            $cicloAnual->fecha_inicio
        )->format('Y-m-d');

        $fechaFinAnual = Carbon::parse(
            $cicloAnual->fecha_fin
        )->format('Y-m-d');
         // Comprobar que el nombre del ciclo anual coincida con sus fechas.
$nombreCicloAnualEsperado = sprintf(
    '%04d-%04d',
    $anioInicioAnual,
    $anioInicioAnual + 1
);

if ($cicloAnual->nombre !== $nombreCicloAnualEsperado) {
    throw ValidationException::withMessages([
        'ciclo_anual_id' => 'El nombre del ciclo anual no corresponde con sus fechas. Debe utilizar el formato AAAA-AAAA.',
    ]);
}
        if (
            $fechaInicioAnual !== $fechaInicioAnualEsperada ||
            $fechaFinAnual !== $fechaFinAnualEsperada
        ) {
            throw ValidationException::withMessages([
                'ciclo_anual_id' => 'El ciclo anual seleccionado debe comenzar el 1 de agosto y finalizar el 31 de julio del año siguiente.',
            ]);
        }

        // Comprobar que el periodo pertenezca al ciclo anual correcto.
        if (
            $fechaInicio < $fechaInicioAnual ||
            $fechaFin > $fechaFinAnual
        ) {
            throw ValidationException::withMessages([
                'ciclo_anual_id' => 'Las fechas del periodo no corresponden al ciclo anual seleccionado.',
            ]);
        }

        // Evitar traslapes entre todos los periodos escolares,
        // incluso si pertenecen a ciclos anuales diferentes.
        $periodosTraslapados = CicloEscolar::query()
            ->when($periodoId !== null, function ($query) use ($periodoId) {
                $query->where('id', '!=', $periodoId);
            })
            ->whereDate('fecha_inicio', '<=', $fechaFin)
            ->whereDate('fecha_fin', '>=', $fechaInicio)
            ->exists();

        if ($periodosTraslapados) {
            throw ValidationException::withMessages([
                'fecha_inicio' => 'Las fechas seleccionadas se traslapan con otro periodo escolar registrado. Revisa los periodos existentes.',
            ]);
        }
    }
}
