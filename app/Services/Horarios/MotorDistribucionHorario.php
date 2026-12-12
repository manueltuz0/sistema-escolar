<?php

namespace App\Services\Horarios;

class MotorDistribucionHorario
{
    private int $nodos = 0;
    private int $limiteNodos = 250000;
    private bool $busquedaIncompleta = false;

    /**
     * Busca una distribución completa en memoria.
     *
     * $obtenerOpciones recibe:
     * tarea, propuesta actual y referencia al contador de nodos.
     *
     * $validarParcial recibe:
     * propuesta temporal y devuelve true si no viola restricciones.
     *
     * $validarCompleta recibe:
     * distribución final y devuelve true si está completamente validada.
     */
    public function generar(
        array $tareas,
        array $asignaciones,
        callable $obtenerOpciones,
        callable $validarParcial,
        callable $validarCompleta,
        int $limiteNodos = 250000
    ): array {
        $this->nodos = 0;
        $this->limiteNodos = max(1, $limiteNodos);
        $this->busquedaIncompleta = false;

        if (empty($tareas)) {
            return $this->resultado(
                false,
                [],
                'No existen tareas para distribuir.'
            );
        }

        $indices = array_keys($tareas);

        $solucion = $this->buscar(
            $tareas,
            $indices,
            [],
            $obtenerOpciones,
            $validarParcial,
            $validarCompleta
        );

        if ($solucion !== null) {
            return $this->resultado(
                true,
                $solucion,
                'Se encontró una distribución completa y validada.'
            );
        }

        return $this->resultado(
            false,
            [],
            $this->busquedaIncompleta
                ? 'Se alcanzó el límite de búsqueda. No se puede confirmar si existe una distribución completa.'
                : 'No se encontró una distribución completa que cumpla todas las restricciones.'
        );
    }

    private function buscar(
        array $tareas,
        array $pendientes,
        array $propuesta,
        callable $obtenerOpciones,
        callable $validarParcial,
        callable $validarCompleta
    ): ?array {
        if (empty($pendientes)) {
            return $validarCompleta($propuesta)
                ? $propuesta
                : null;
        }

        if ($this->nodos >= $this->limiteNodos) {
            $this->busquedaIncompleta = true;
            return null;
        }

        /*
         * Selección dinámica MRV:
         * se elige la tarea que conserva menos alternativas.
         */
        $mejorIndice = null;
        $mejoresOpciones = null;
        $menorCantidad = PHP_INT_MAX;

        foreach ($pendientes as $indice) {
            $opciones = $obtenerOpciones(
                $tareas[$indice],
                $propuesta,
                $this->nodos
            );

            $cantidad = count($opciones);

            if ($cantidad === 0) {
                return null;
            }

            if ($cantidad < $menorCantidad) {
                $menorCantidad = $cantidad;
                $mejorIndice = $indice;
                $mejoresOpciones = $opciones;
            }

            // No hay necesidad de seguir buscando:
            // esta tarea no tiene alternativas.
            if ($cantidad === 1) {
                break;
            }
        }

        if ($mejorIndice === null) {
            return null;
        }

        $siguientes = array_values(array_filter(
            $pendientes,
            fn ($indice) => $indice !== $mejorIndice
        ));

        foreach ($mejoresOpciones as $detalles) {
            if ($this->nodos >= $this->limiteNodos) {
                $this->busquedaIncompleta = true;
                return null;
            }

            $this->nodos++;

            $siguiente = array_merge(
                $propuesta,
                $detalles
            );

            if (!$validarParcial($siguiente)) {
                continue;
            }

            $solucion = $this->buscar(
                $tareas,
                $siguientes,
                $siguiente,
                $obtenerOpciones,
                $validarParcial,
                $validarCompleta
            );

            if ($solucion !== null) {
                return $solucion;
            }
        }

        return null;
    }

    private function resultado(
        bool $exito,
        array $detalles,
        string $mensaje
    ): array {
        return [
            'exito' => $exito,
            'detalles' => $detalles,
            'mensaje' => $mensaje,
            'nodos_explorados' => $this->nodos,
            'busqueda_incompleta' => $this->busquedaIncompleta,
        ];
    }
}
