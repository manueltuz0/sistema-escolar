<?php

namespace App\Imports;
use App\Models\Inscripcion;

use App\Models\Alumno;
use App\Models\Grupo;
use App\Models\CicloEscolar;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class AlumnosImport implements ToCollection, WithHeadingRow, WithMultipleSheets
{
    public int $importados = 0;

    public array $errores = [];

    /**
     * IMPORTANTE:
     * Solo se procesa esta hoja del archivo Excel.
     * La hoja "Resumen" será ignorada.
     */
    public function sheets(): array
    {
        return [
            'Alumnos para importar' => $this,
        ];
    }

    public function collection(Collection $rows): void
    {
        // Obtener el periodo escolar activo.
        $cicloActivo = CicloEscolar::where('activo', true)->first();

        if (!$cicloActivo) {
            $this->errores[] = 'No existe un periodo escolar activo.';
            return;
        }

        // Obtener grupos del periodo activo.
        $grupos = Grupo::where('ciclo_escolar_id', $cicloActivo->id)
            ->get()
            ->keyBy(function ($grupo) {
                return (int) $grupo->grado . '|' .
                    mb_strtolower(trim($grupo->nombre));
            });

        // Consultar matrículas existentes.
        $matriculas = Alumno::pluck('matricula')
            ->map(fn ($valor) => mb_strtolower(trim($valor)))
            ->flip()
            ->all();

        // Consultar correos existentes.
        $correos = Alumno::pluck('email')
            ->map(fn ($valor) => mb_strtolower(trim($valor)))
            ->flip()
            ->all();

        // Semestres permitidos en el periodo activo.
        $semestresDisponibles = array_map(
            'intval',
            $cicloActivo->semestres ?? []
        );

        foreach ($rows as $indice => $fila) {

            $numeroFila = $indice + 2;

            // Datos del alumno.
            $matricula = trim((string) ($fila['matricula'] ?? ''));
            $nombres = trim((string) ($fila['nombres'] ?? ''));
            $apellidos = trim((string) ($fila['apellidos'] ?? ''));

            $email = mb_strtolower(
                trim((string) ($fila['email'] ?? ''))
            );

            $telefono = trim(
                (string) ($fila['telefono'] ?? '')
            );

            $grado = trim(
                (string) ($fila['grado'] ?? '')
            );

            $nombreGrupo = trim(
                (string) ($fila['grupo'] ?? '')
            );

            // Datos del responsable.
            $responsableNombre = trim(
                (string) ($fila['responsable_nombre'] ?? '')
            );

            $responsableParentesco = trim(
                (string) ($fila['responsable_parentesco'] ?? '')
            );

            $responsableTelefono = trim(
                (string) ($fila['responsable_telefono'] ?? '')
            );

            // Ignorar filas completamente vacías.
            if (
                $matricula === '' &&
                $nombres === '' &&
                $apellidos === '' &&
                $email === '' &&
                $telefono === '' &&
                $grado === '' &&
                $nombreGrupo === '' &&
                $responsableNombre === '' &&
                $responsableParentesco === '' &&
                $responsableTelefono === ''
            ) {
                continue;
            }

            // Validar datos.
            $datos = [
                'matricula' => $matricula,
                'nombres' => $nombres,
                'apellidos' => $apellidos,
                'email' => $email,
                'telefono' => $telefono,
                'grado' => $grado,
                'grupo' => $nombreGrupo,
                'responsable_nombre' => $responsableNombre,
                'responsable_parentesco' => $responsableParentesco,
                'responsable_telefono' => $responsableTelefono,
            ];

            $validador = Validator::make($datos, [
                'matricula' => ['required', 'string', 'max:20'],
                'nombres' => ['required', 'string', 'max:100'],
                'apellidos' => ['required', 'string', 'max:150'],
                'email' => ['required', 'email', 'max:150'],
                'telefono' => ['nullable', 'string', 'max:20'],
                'grado' => ['required', 'integer', 'min:1', 'max:6'],
                'grupo' => ['required', 'string', 'max:20'],

                'responsable_nombre' => ['nullable', 'string', 'max:150'],
                'responsable_parentesco' => ['nullable', 'string', 'max:30'],
                'responsable_telefono' => ['nullable', 'string', 'max:20'],
            ]);

            if ($validador->fails()) {
                $this->errores[] =
                    "Fila {$numeroFila}: " .
                    implode(' ', $validador->errors()->all());

                continue;
            }

            // Validar responsable.
            if (
                $responsableNombre === '' &&
                (
                    $responsableParentesco !== '' ||
                    $responsableTelefono !== ''
                )
            ) {
                $this->errores[] =
                    "Fila {$numeroFila}: proporciona el nombre del responsable para registrar sus demás datos.";

                continue;
            }

            // Validar semestre.
            $gradoNumero = (int) $grado;

            if (!in_array($gradoNumero, $semestresDisponibles, true)) {
                $this->errores[] =
                    "Fila {$numeroFila}: el semestre {$gradoNumero} no está habilitado en el periodo {$cicloActivo->nombre}.";

                continue;
            }

            // Buscar grupo del periodo activo.
            $claveGrupo = $gradoNumero . '|' .
                mb_strtolower($nombreGrupo);

            $grupo = $grupos->get($claveGrupo);

            if (!$grupo) {
                $this->errores[] =
                    "Fila {$numeroFila}: no existe el grupo {$gradoNumero} {$nombreGrupo} en el periodo {$cicloActivo->nombre}.";

                continue;
            }
            // Validar matrícula duplicada.
            $matriculaClave = mb_strtolower($matricula);

            if (isset($matriculas[$matriculaClave])) {
                $this->errores[] =
                    "Fila {$numeroFila}: la matrícula {$matricula} ya existe o está repetida.";

                continue;
            }

            // Validar correo duplicado.
            $correoClave = mb_strtolower($email);

            if (isset($correos[$correoClave])) {
                $this->errores[] =
                    "Fila {$numeroFila}: el correo {$email} ya existe o está repetido.";

                continue;
            }

            // Guardar alumno y responsable.
            try {

                DB::transaction(function () use (
    $matricula,
    $nombres,
    $apellidos,
    $email,
    $telefono,
    $grupo,
    $cicloActivo,
    $responsableNombre,
    $responsableParentesco,
    $responsableTelefono
) {

                    $alumno = Alumno::create([
    'matricula' => $matricula,
    'nombres' => $nombres,
    'apellidos' => $apellidos,
    'email' => $email,
    'telefono' => $telefono !== ''
        ? $telefono
        : null,
    'grupo_id' => $grupo->id,
]);
                      
                     // Registrar inscripción del alumno en el periodo activo.
Inscripcion::create([
    'alumno_id' => $alumno->id,
    'grupo_id' => $grupo->id,
    'ciclo_escolar_id' => $cicloActivo->id,
    'estado' => 'Inscrito',
]);

                    // Registrar responsable si tiene nombre.
                    if ($responsableNombre !== '') {

                        $alumno->responsables()->create([
                            'nombre' => $responsableNombre,

                            'parentesco' => $responsableParentesco !== ''
                                ? $responsableParentesco
                                : 'Tutor',

                            'telefono' => $responsableTelefono !== ''
                                ? $responsableTelefono
                                : null,

                            'es_principal' => true,
                        ]);
                    }
                });

                // Evitar duplicados dentro del mismo archivo.
                $matriculas[$matriculaClave] = true;
                $correos[$correoClave] = true;

                $this->importados++;

            } catch (\Throwable $e) {

                Log::error(
                    "Error al importar alumno en la fila {$numeroFila}: " .
                    $e->getMessage(),
                    [
                        'matricula' => $matricula,
                        'email' => $email,
                    ]
                );

                $this->errores[] =
                    "Fila {$numeroFila}: no se pudo guardar el alumno y su responsable. Revisa los datos.";
            }
        }
    }
}
