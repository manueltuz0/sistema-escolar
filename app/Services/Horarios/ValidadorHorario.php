<?php

namespace App\Services\Horarios;

class ValidadorHorario
{
    private const DOCENTE_ERICK_ID = 39;
    private const DOCENTE_ALEXANDER_ID = 47;

    private const DIAS = [
        'Lunes',
        'Martes',
        'Miércoles',
        'Jueves',
        'Viernes',
    ];

    private const BLOQUES = [
        ['07:00', '07:50'],
        ['07:50', '08:40'],
        ['08:40', '09:30'],
        ['10:00', '10:50'],
        ['10:50', '11:40'],
        ['11:40', '12:30'],
        ['12:30', '13:20'],
        ['13:20', '14:10'],
    ];

    /**
     */
   
public function validar(
    array $detalles,
    array $asignaciones,
    bool $exigirCompleto = true
): array {
    $errores = [];
    $mapa = [];

    foreach ($asignaciones as $asignacion) {
        if (!isset($asignacion['asignacion_materia_id'])) {
            $errores[] = 'Existe una asignación sin identificador.';
            continue;
        }

        $id = (int) $asignacion['asignacion_materia_id'];
        $mapa[$id] = $asignacion;
    }

    $porGrupo = [];
    $porDocente = [];
    $porMateriaDia = [];
    $bloquesPorAsignacion = [];

    foreach ($detalles as $detalle) {
        $id = (int) ($detalle['asignacion_materia_id'] ?? 0);

        if (!isset($mapa[$id])) {
            $errores[] = "Asignación inexistente: {$id}.";
            continue;
        }

        $asignacion = $mapa[$id];

        $dia = $detalle['dia'] ?? '';

        $inicio = substr(
            (string) ($detalle['hora_inicio'] ?? ''),
            0,
            5
        );

        $fin = substr(
            (string) ($detalle['hora_fin'] ?? ''),
            0,
            5
        );

        $bloques = (int) ($detalle['bloques'] ?? 1);

        // Validar el día.
        if (!in_array($dia, self::DIAS, true)) {
            $errores[] = "Día inválido en asignación {$id}.";
            continue;
        }

        // Validar que el horario corresponda a un bloque permitido.
        if (!$this->horarioValido($inicio, $fin, $bloques)) {
            $errores[] =
                "Horario inválido en asignación {$id}: {$dia} {$inicio}-{$fin}.";

            continue;
        }

        // Obtener el docente de la asignación original.
        $docenteAsignado = (int) ($asignacion['docente_id'] ?? 0);

        // Alexander (47) únicamente puede impartir en 1C, 3C y 5C.
        if ($docenteAsignado === self::DOCENTE_ALEXANDER_ID) {
            $grupoNombre = strtoupper(trim(
                (string) ($asignacion['grupo'] ?? '')
            ));

            if (!in_array($grupoNombre, ['1C', '3C', '5C'], true)) {
                $errores[] =
                    "Alexander (47) tiene una asignación no autorizada para el grupo {$grupoNombre}. Solo puede impartir en 1C, 3C y 5C.";

                continue;
            }
        }

        // Validar el turno autorizado del docente.
        if (!$this->turnoPermitido(
            $docenteAsignado,
            $inicio,
            $fin
        )) {
            $errores[] =
                "El docente {$docenteAsignado} tiene un horario fuera de su turno autorizado en la asignación {$id}: {$dia} {$inicio}-{$fin}.";

            continue;
        }

        // Validar disponibilidad del docente.
        if (!$this->disponibilidadCubre(
            $asignacion,
            $dia,
            $inicio,
            $fin
        )) {
            $errores[] =
                "La disponibilidad del docente no cubre {$dia} {$inicio}-{$fin} en la asignación {$id}.";
        }

        $grupo = (int) ($detalle['grupo_id'] ?? 0);
        $docente = (int) ($detalle['docente_id'] ?? 0);
        $materia = (int) ($detalle['materia_id'] ?? 0);

        // Comprobar que los datos del detalle coincidan
        // con la asignación original.
        if (
            $grupo !== (int) ($asignacion['grupo_id'] ?? 0) ||
            $docente !== (int) ($asignacion['docente_id'] ?? 0) ||
            $materia !== (int) ($asignacion['materia_id'] ?? 0)
        ) {
            $errores[] =
                "Los datos del detalle no coinciden con la asignación {$id}.";
        }

        $detalle['_asignacion'] = $asignacion;

        $detalle['hora_inicio'] = $inicio;
        $detalle['hora_fin'] = $fin;

        $porGrupo[$grupo][] = $detalle;
        $porDocente[$docente][] = $detalle;

        $porMateriaDia[$grupo][$materia][$dia][] = $detalle;

        $bloquesPorAsignacion[$id] =
            ($bloquesPorAsignacion[$id] ?? 0) + $bloques;
    }

   // Validar empalmes de grupos y exigir los cuatro bloques diarios.
    // Los huecos posteriores al cuarto bloque no invalidan la distribución.
    foreach ($porGrupo as $grupoId => $clases) {
        $this->validarEmpalmes(
            $clases,
            "Grupo {$grupoId}",
            $errores
        );

        $ocupacionPorDia = [];

        foreach ($clases as $clase) {
            $indice = $this->obtenerIndice($clase['hora_inicio']);

            if ($indice !== null) {
                $ocupacionPorDia[$clase['dia']][$indice] = true;
            }
        }

        foreach (self::DIAS as $dia) {
            foreach ([0, 1, 2, 3] as $indiceObligatorio) {
                if (empty($ocupacionPorDia[$dia][$indiceObligatorio])) {
                    $bloque = self::BLOQUES[$indiceObligatorio];

                    $errores[] =
                        "El grupo {$grupoId} no tiene ocupado el bloque obligatorio {$bloque[0]}-{$bloque[1]} el {$dia}.";
                }
            }
        }
    }

    // Validar únicamente empalmes de docentes.
    // La continuidad de su jornada es una preferencia, no una condición.
    foreach ($porDocente as $docenteId => $clases) {
        $this->validarEmpalmesDocente(
            $clases,
            (int) $docenteId,
            $errores
        );
    }

    // Validar máximo de tres bloques diarios y máximo dos consecutivos.
    foreach ($porMateriaDia as $grupoId => $materias) {
        foreach ($materias as $materiaId => $dias) {
            foreach ($dias as $dia => $clases) {
                $total = 0;
                $indices = [];

                foreach ($clases as $clase) {
                    $total += (int) ($clase['bloques'] ?? 1);

                    $indice = $this->obtenerIndice(
                        $clase['hora_inicio']
                    );

                    if ($indice !== null) {
                        $indices[] = $indice;
                    }
                }

                if ($total > 3) {
                    $errores[] =
                        "El grupo {$grupoId} tiene más de dos bloques de la materia {$materiaId} el {$dia}.";
                }

                sort($indices);

                if ($this->tieneMasDeDosConsecutivos($indices)) {
                    $errores[] =
                        "Hay más de dos bloques consecutivos de la materia {$materiaId}, grupo {$grupoId}, el {$dia}.";
                }
            }
        }
    }

    // Exigir todas las horas únicamente en la validación final.
    if ($exigirCompleto) {
        foreach ($asignaciones as $asignacion) {
            if (!isset($asignacion['asignacion_materia_id'])) {
                continue;
            }

            $id = (int) $asignacion['asignacion_materia_id'];

            $esperados = (int) ($asignacion['horas_semanales'] ?? 0);
            $programados = $bloquesPorAsignacion[$id] ?? 0;

            if ($programados !== $esperados) {
                $errores[] =
                    "La asignación {$id} requiere {$esperados} bloques y tiene {$programados}.";
            }
        }
    }

    return [
        'valido' => empty($errores),
        'total_detalles' => count($detalles),
        'total_bloques' => array_sum($bloquesPorAsignacion),
        'errores' => array_values(array_unique($errores)),
    ];
}

    /**
     * Comprueba empalmes de un mismo grupo.
     */
    private function validarEmpalmes(
        array $clases,
        string $recurso,
        array &$errores
    ): void {
        $cantidad = count($clases);

        for ($i = 0; $i < $cantidad; $i++) {
            for ($j = $i + 1; $j < $cantidad; $j++) {
                $a = $clases[$i];
                $b = $clases[$j];

                if ($a['dia'] !== $b['dia']) {
                    continue;
                }

                if ($this->seCruzan($a, $b)) {
                    $errores[] =
                        "Empalme de {$recurso} el {$a['dia']}: {$a['hora_inicio']}-{$a['hora_fin']}.";
                }
            }
        }
    }

    /**
     * Comprueba empalmes de un docente.
     */
    private function validarEmpalmesDocente(
        array $clases,
        int $docenteId,
        array &$errores
    ): void {
        $cantidad = count($clases);

        for ($i = 0; $i < $cantidad; $i++) {
            for ($j = $i + 1; $j < $cantidad; $j++) {
                $a = $clases[$i];
                $b = $clases[$j];

                if (
                    $a['dia'] !== $b['dia'] ||
                    !$this->seCruzan($a, $b)
                ) {
                    continue;
                }

                // Permitir únicamente las sesiones compartidas autorizadas.
                if ($this->esSesionCompartida($a, $b)) {
                    continue;
                }

                $errores[] =
                    "Empalme del docente {$docenteId} el {$a['dia']}: {$a['hora_inicio']}-{$a['hora_fin']}.";
            }
        }
    }

    /**
     * Reconoce exclusivamente las parejas compartidas autorizadas.
     */
    private function esSesionCompartida(
        array $a,
        array $b
    ): bool {
        $x = $a['_asignacion'] ?? [];
        $y = $b['_asignacion'] ?? [];

        if (
            (int) ($x['docente_id'] ?? 0) !== self::DOCENTE_ERICK_ID ||
            (int) ($y['docente_id'] ?? 0) !== self::DOCENTE_ERICK_ID ||
            (int) ($x['materia_id'] ?? 0) !== (int) ($y['materia_id'] ?? 0) ||
            (int) ($x['semestre'] ?? 0) !== (int) ($y['semestre'] ?? 0) ||
            (int) ($x['ciclo_escolar_id'] ?? 0) !== (int) ($y['ciclo_escolar_id'] ?? 0) ||
            (int) $a['asignacion_materia_id'] ===
                (int) $b['asignacion_materia_id']
        ) {
            return false;
        }

        // Ambas asignaciones deben representar exactamente
        // el mismo intervalo de la sesión compartida.
        if (
            $a['hora_inicio'] !== $b['hora_inicio'] ||
            $a['hora_fin'] !== $b['hora_fin']
        ) {
            return false;
        }

        $semestre = (int) ($x['semestre'] ?? 0);

        $grupoA = strtoupper(trim((string) ($x['grupo'] ?? '')));
        $grupoB = strtoupper(trim((string) ($y['grupo'] ?? '')));

        if (!in_array($semestre, [1, 3, 5], true)) {
            return false;
        }

        return (
            $grupoA === "{$semestre}A" &&
            $grupoB === "{$semestre}B"
        ) || (
            $grupoA === "{$semestre}B" &&
            $grupoB === "{$semestre}A"
        );
    }

    /**
     * Comprueba si dos intervalos se cruzan.
     */
    private function seCruzan(
        array $a,
        array $b
    ): bool {
        return $a['hora_inicio'] < $b['hora_fin']
            && $a['hora_fin'] > $b['hora_inicio'];
    }

    /**
     * Comprueba la disponibilidad del docente.
     */
    private function disponibilidadCubre(
        array $asignacion,
        string $dia,
        string $inicio,
        string $fin
    ): bool {
        foreach ($asignacion['disponibilidades'] ?? [] as $d) {
            if (
                ($d['dia'] ?? '') === $dia &&
                substr((string) ($d['hora_inicio'] ?? ''), 0, 5) <= $inicio &&
                substr((string) ($d['hora_fin'] ?? ''), 0, 5) >= $fin
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Comprueba que el intervalo corresponda
     * a un bloque matutino o sesión vespertina válida.
     */
    private function horarioValido(
        string $inicio,
        string $fin,
        int $bloques
    ): bool {
        foreach (self::BLOQUES as [$desde, $hasta]) {
            if (
                $inicio === $desde &&
                $fin === $hasta &&
                $bloques === 1
            ) {
                return true;
            }
        }

        return (
            $inicio === '16:00' &&
            $fin === '17:40' &&
            $bloques === 2
        );
    }

    /**
     * Valida los turnos autorizados del personal docente.
     *
     * Erick (39) y Alexander (47): únicamente vespertino.
     * Los demás docentes: únicamente matutino.
     */
    private function turnoPermitido(
        int $docenteId,
        string $inicio,
        string $fin
    ): bool {
        $esVespertino = (
            $inicio === '16:00' &&
            $fin === '17:40'
        );

        $esDocenteVespertino = in_array(
            $docenteId,
            [
                self::DOCENTE_ERICK_ID,
                self::DOCENTE_ALEXANDER_ID,
            ],
            true
        );

        return $esDocenteVespertino
            ? $esVespertino
            : !$esVespertino;
    }

    /**
     * Obtiene el índice de un bloque matutino.
     */
    private function obtenerIndice(
        string $inicio
    ): ?int {
        foreach (self::BLOQUES as $indice => [$desde, $hasta]) {
            if ($inicio === $desde) {
                return $indice;
            }
        }

        return null;
    }

    /**
     * Impide más de dos bloques consecutivos.
     * El receso separa los índices 2 y 3.
     */
    private function tieneMasDeDosConsecutivos(
        array $indices
    ): bool {
        if (count($indices) < 3) {
            return false;
        }

        $indices = array_values(array_unique($indices));

        sort($indices);

        $racha = 1;

        for ($i = 1; $i < count($indices); $i++) {
            $anterior = $indices[$i - 1];
            $actual = $indices[$i];

            if ($actual === $anterior + 1 && $anterior !== 2) {
                $racha++;
            } else {
                $racha = 1;
            }

            if ($racha > 2) {
                return true;
            }
        }

        return false;
    }
}
    