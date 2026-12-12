<?php

namespace App\Imports;

use App\Models\Docente;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DocentesImport implements ToCollection, WithHeadingRow
{
    public int $importados = 0;

    public array $errores = [];

    public function collection(Collection $rows): void
    {
        // Obtener números de empleado existentes.
        // Ignorar valores NULL y vacíos.
        $numerosEmpleado = Docente::whereNotNull('numero_empleado')
            ->where('numero_empleado', '<>', '')
            ->pluck('numero_empleado')
            ->map(fn ($valor) => mb_strtolower(trim($valor)))
            ->flip()
            ->all();

        // Obtener correos existentes.
        // Ignorar valores NULL y vacíos.
        $correos = Docente::whereNotNull('email')
            ->where('email', '<>', '')
            ->pluck('email')
            ->map(fn ($valor) => mb_strtolower(trim($valor)))
            ->flip()
            ->all();

        foreach ($rows as $indice => $fila) {

            $numeroFila = $indice + 2;

            $numeroEmpleado = trim(
                (string) ($fila['numero_empleado'] ?? '')
            );

            $nombres = trim(
                (string) ($fila['nombres'] ?? '')
            );

            $apellidos = trim(
                (string) ($fila['apellidos'] ?? '')
            );

            $email = mb_strtolower(
                trim((string) ($fila['email'] ?? ''))
            );

            $telefono = trim(
                (string) ($fila['telefono'] ?? '')
            );

            $gradoAcademico = trim(
                (string) ($fila['grado_academico'] ?? '')
            );

            // Ignorar filas completamente vacías.
            if (
                $numeroEmpleado === '' &&
                $nombres === '' &&
                $apellidos === '' &&
                $email === '' &&
                $telefono === '' &&
                $gradoAcademico === ''
            ) {
                continue;
            }

            // Preparar los datos del docente.
            $datos = [
                'numero_empleado' => $numeroEmpleado !== ''
                    ? $numeroEmpleado
                    : null,

                'nombres' => $nombres,

                'apellidos' => $apellidos,

                'email' => $email !== ''
                    ? $email
                    : null,

                'telefono' => $telefono !== ''
                    ? $telefono
                    : null,

                'grado_academico' => $gradoAcademico !== ''
                    ? $gradoAcademico
                    : 'Por confirmar',
            ];

            // Validar información.
            $validador = Validator::make($datos, [
                'numero_empleado' => [
                    'nullable',
                    'string',
                    'max:20',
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

            if ($validador->fails()) {
                $this->errores[] = "Fila {$numeroFila}: " .
                    implode(' ', $validador->errors()->all());

                continue;
            }

            // Comprobar número de empleado duplicado.
            if ($numeroEmpleado !== '') {

                $numeroClave = mb_strtolower($numeroEmpleado);

                if (isset($numerosEmpleado[$numeroClave])) {
                    $this->errores[] =
                        "Fila {$numeroFila}: el número de empleado " .
                        "{$numeroEmpleado} ya existe o está repetido.";

                    continue;
                }
            }

            // Comprobar correo duplicado.
            if ($email !== '') {

                $correoClave = mb_strtolower($email);

                if (isset($correos[$correoClave])) {
                    $this->errores[] =
                        "Fila {$numeroFila}: el correo {$email} " .
                        "ya existe o está repetido.";

                    continue;
                }
            }

            try {

                Docente::create($datos);

                // Registrar los datos para evitar duplicados
                // dentro del mismo archivo Excel.
                if ($numeroEmpleado !== '') {
                    $numerosEmpleado[
                        mb_strtolower($numeroEmpleado)
                    ] = true;
                }

                if ($email !== '') {
                    $correos[
                        mb_strtolower($email)
                    ] = true;
                }

                $this->importados++;

            } catch (\Throwable $e) {

                report($e);

                $this->errores[] =
                    "Fila {$numeroFila}: no se pudo guardar el docente. " .
                    "Revisa los datos de esa fila.";
            }
        }
    }
}
