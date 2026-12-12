
from ortools.sat.python import cp_model

from restricciones import (
    DIAS,
    BLOQUES,
    DOCENTES_EXCLUIDOS_GENERACION,
)


def generar_horarios(datos):

    modelo = cp_model.CpModel()

    # =====================================================
    # 1. OBTENER LOS DATOS
    # =====================================================

    grupos = datos["grupos"]
    asignaciones_originales = datos["asignaciones"]

    disponibilidades = datos.get("disponibilidades", [])
    cargas_docentes = datos.get("cargas_docentes", [])

    # Excluir a los docentes que se administran manualmente.
    asignaciones = [
        a for a in asignaciones_originales
        if a["docente_id"] not in DOCENTES_EXCLUIDOS_GENERACION
    ]

    cargas_automaticas = [
        carga for carga in cargas_docentes
        if carga["docente_id"] not in DOCENTES_EXCLUIDOS_GENERACION
    ]

    # =====================================================
    # 2. VALIDAR CARGAS ACADÉMICAS OFICIALES
    # =====================================================

    cargas_por_docente = {}

    for carga in cargas_automaticas:

        docente_id = carga["docente_id"]
        horas_oficiales = carga["horas_oficiales"]

        if docente_id in cargas_por_docente:
            return {
                "exito": False,
                "estado": "carga_duplicada",
                "mensaje": (
                    f"El docente {docente_id} tiene "
                    "más de un registro de carga oficial."
                )
            }

        if (
            not isinstance(horas_oficiales, int)
            or isinstance(horas_oficiales, bool)
            or horas_oficiales < 0
        ):
            return {
                "exito": False,
                "estado": "carga_invalida",
                "mensaje": (
                    f"La carga oficial del docente "
                    f"{docente_id} debe ser un entero "
                    "mayor o igual a cero."
                )
            }

        cargas_por_docente[docente_id] = horas_oficiales

    # =====================================================
    # 3. VALIDAR LAS HORAS DISTRIBUIDAS
    # =====================================================

    horas_distribuidas = {
        docente_id: 0
        for docente_id in cargas_por_docente
    }

    for asignacion in asignaciones:

        docente_id = asignacion["docente_id"]

        if docente_id not in cargas_por_docente:
            return {
                "exito": False,
                "estado": "carga_no_registrada",
                "mensaje": (
                    f"No se encontró la carga académica "
                    f"oficial del docente {docente_id}."
                )
            }

        horas = asignacion["horas_semanales"]

        if (
            not isinstance(horas, int)
            or isinstance(horas, bool)
            or horas < 0
        ):
            return {
                "exito": False,
                "estado": "horas_asignacion_invalidas",
                "mensaje": (
                    f"La asignación {asignacion['id']} "
                    "tiene horas semanales inválidas."
                )
            }

        horas_distribuidas[docente_id] += horas

    # Comparar las horas oficiales con las distribuidas.
    for docente_id, horas_oficiales in cargas_por_docente.items():

        horas = horas_distribuidas[docente_id]

        if horas != horas_oficiales:
            return {
                "exito": False,
                "estado": "carga_incompleta",
                "mensaje": (
                    f"El docente {docente_id} tiene "
                    f"{horas_oficiales} horas oficiales, "
                    f"pero sus asignaciones suman {horas} horas."
                )
            }

    # =====================================================
    # 4. CREAR VARIABLES DE DECISIÓN
    # =====================================================

    clases = {}

    for asignacion in asignaciones:

        asignacion_id = asignacion["id"]

        for dia in range(len(DIAS)):
            for bloque in range(len(BLOQUES)):

                clases[asignacion_id, dia, bloque] = (
                    modelo.new_bool_var(
                        f"a{asignacion_id}_d{dia}_b{bloque}"
                    )
                )

    # =====================================================
    # 5. COMPLETAR LAS HORAS SEMANALES DE CADA ASIGNACIÓN
    # =====================================================

    for asignacion in asignaciones:

        asignacion_id = asignacion["id"]

        modelo.add(
            sum(
                clases[asignacion_id, dia, bloque]
                for dia in range(len(DIAS))
                for bloque in range(len(BLOQUES))
            ) == asignacion["horas_semanales"]
        )

    # =====================================================
    # 6. RESPETAR LA DISPONIBILIDAD DE LOS DOCENTES
    # =====================================================

    for asignacion in asignaciones:

        docente_id = asignacion["docente_id"]

        for dia in range(len(DIAS)):

            nombre_dia = DIAS[dia]

            disponibilidad_dia = [
                d for d in disponibilidades
                if d["docente_id"] == docente_id
                and d["dia"] == nombre_dia
            ]

            for bloque in range(len(BLOQUES)):

                hora_inicio, hora_fin = BLOQUES[bloque]

                permitido = any(
                    hora_inicio >= d["hora_inicio"]
                    and hora_fin <= d["hora_fin"]
                    for d in disponibilidad_dia
                )

                if not permitido:
                    modelo.add(
                        clases[asignacion["id"], dia, bloque] == 0
                    )

    # =====================================================
    # 7. MÁXIMO DOS BLOQUES DIARIOS POR MATERIA Y GRUPO
    # =====================================================

    combinaciones = set(
        (a["grupo_id"], a["materia_id"])
        for a in asignaciones
    )

    for grupo_id, materia_id in combinaciones:

        tareas = [
            a for a in asignaciones
            if a["grupo_id"] == grupo_id
            and a["materia_id"] == materia_id
        ]

        for dia in range(len(DIAS)):

            modelo.add(
                sum(
                    clases[a["id"], dia, bloque]
                    for a in tareas
                    for bloque in range(len(BLOQUES))
                ) <= 2
            )

    # =====================================================
    # 8. MÁXIMO DOS BLOQUES CONSECUTIVOS POR MATERIA
    # =====================================================

    for grupo_id, materia_id in combinaciones:

        tareas = [
            a for a in asignaciones
            if a["grupo_id"] == grupo_id
            and a["materia_id"] == materia_id
        ]

        for dia in range(len(DIAS)):

            # Revisar cada ventana de tres bloques consecutivos.
            for inicio in range(len(BLOQUES) - 2):

                modelo.add(
                    sum(
                        clases[a["id"], dia, bloque]
                        for a in tareas
                        for bloque in range(inicio, inicio + 3)
                    ) <= 2
                )

    # =====================================================
    # 8. EVITAR EMPALMES DE DOCENTES
    # =====================================================

    docentes = set(
        a["docente_id"] for a in asignaciones
    )

    for docente_id in docentes:

        tareas = [
            a for a in asignaciones
            if a["docente_id"] == docente_id
        ]

        for dia in range(len(DIAS)):
            for bloque in range(len(BLOQUES)):

                modelo.add(
                    sum(
                        clases[a["id"], dia, bloque]
                        for a in tareas
                    ) <= 1
                )

    # =====================================================
    # 9. EVITAR EMPALMES DE GRUPOS
    # =====================================================

    for grupo in grupos:

        grupo_id = grupo["id"]

        tareas = [
            a for a in asignaciones
            if a["grupo_id"] == grupo_id
        ]

        for dia in range(len(DIAS)):
            for bloque in range(len(BLOQUES)):

                modelo.add(
                    sum(
                        clases[a["id"], dia, bloque]
                        for a in tareas
                    ) <= 1
                )

    # =====================================================
    # 10. EVITAR HUECOS INTERNOS EN LAS JORNADAS
    # =====================================================

    for grupo in grupos:

        grupo_id = grupo["id"]

        tareas = [
            a for a in asignaciones
            if a["grupo_id"] == grupo_id
        ]

        for dia in range(len(DIAS)):

            ocupacion = []

            for bloque in range(len(BLOQUES)):

                variable = modelo.new_bool_var(
                    f"g{grupo_id}_d{dia}_b{bloque}"
                )

                modelo.add(
                    variable == sum(
                        clases[a["id"], dia, bloque]
                        for a in tareas
                    )
                )

                ocupacion.append(variable)

            # Si hay una clase antes y otra después,
            # todos los bloques intermedios deben ocuparse.
            # El receso no se considera un bloque.

            for primero in range(len(BLOQUES)):

                for ultimo in range(primero + 2, len(BLOQUES)):

                    for medio in range(primero + 1, ultimo):

                        modelo.add(
                            ocupacion[medio] >= (
                                ocupacion[primero]
                                + ocupacion[ultimo]
                                - 1
                            )
                        )

    # =====================================================
    # 11. EJECUTAR EL SOLUCIONADOR
    # =====================================================

    solver = cp_model.CpSolver()
    solver.parameters.max_time_in_seconds = 30

    estado = solver.solve(modelo)

    # =====================================================
    # 12. DIFERENCIAR LOS RESULTADOS
    # =====================================================

    if estado == cp_model.INFEASIBLE:
        return {
            "exito": False,
            "estado": "inviable",
            "mensaje": (
                "No existe una distribución que cumpla "
                "todas las restricciones."
            )
        }

    if estado == cp_model.UNKNOWN:
        return {
            "exito": False,
            "estado": "sin_confirmar",
            "mensaje": (
                "Se agotó el tiempo de búsqueda. "
                "No se pudo confirmar una solución."
            )
        }

    if estado == cp_model.MODEL_INVALID:
        return {
            "exito": False,
            "estado": "modelo_invalido",
            "mensaje": (
                "El modelo contiene restricciones "
                "o datos inválidos."
            )
        }

    if estado not in (cp_model.OPTIMAL, cp_model.FEASIBLE):
        return {
            "exito": False,
            "estado": "error",
            "mensaje": (
                "El solucionador devolvió un estado inesperado."
            )
        }

    # =====================================================
    # 13. CONSTRUIR EL RESULTADO
    # =====================================================

    resultado = []

    for asignacion in asignaciones:

        for dia in range(len(DIAS)):
            for bloque in range(len(BLOQUES)):

                if solver.value(
                    clases[asignacion["id"], dia, bloque]
                ):

                    resultado.append({
                        "asignacion_materia_id": asignacion["id"],
                        "grupo_id": asignacion["grupo_id"],
                        "docente_id": asignacion["docente_id"],
                        "materia_id": asignacion["materia_id"],
                        "dia": DIAS[dia],
                        "hora_inicio": BLOQUES[bloque][0],
                        "hora_fin": BLOQUES[bloque][1],
                    })

    # =====================================================
    # 14. DEVOLVER EL RESULTADO
    # =====================================================

    return {
        "exito": True,
        "estado": (
            "optimo"
            if estado == cp_model.OPTIMAL
            else "factible"
        ),
        "mensaje": "Distribución encontrada.",
        "total_bloques": len(resultado),
        "detalles": resultado,
        "cargas_verificadas": {
            docente_id: {
                "horas_oficiales": horas_oficiales,
                "horas_distribuidas": horas_distribuidas[docente_id],
            }
            for docente_id, horas_oficiales in cargas_por_docente.items()
        },
    }


if __name__ == "__main__":
    print("Solucionador COBAY preparado.")
