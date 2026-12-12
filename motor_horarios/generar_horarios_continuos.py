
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
    # 3.1. DIAGNÓSTICO PREVIO DE LOS CUATRO BLOQUES OBLIGATORIOS
    # =====================================================
    # Antes de construir el modelo, comprobar que cada grupo tenga
    # al menos una asignación cuyo docente esté disponible en cada
    # uno de los cuatro horarios obligatorios, todos los días.
    #
    # Esta revisión no modifica ni relaja restricciones. Si detecta
    # un espacio imposible por disponibilidad, informa exactamente
    # el grupo, día y horario que lo provoca.

    bloques_obligatorios = BLOQUES[:4]

    if len(bloques_obligatorios) != 4:
        return {
            "exito": False,
            "estado": "configuracion_bloques_invalida",
            "mensaje": (
                "La configuración BLOQUES debe comenzar con los "
                "cuatro horarios obligatorios de la jornada."
            ),
        }

    faltantes_disponibilidad = []

    for grupo in grupos:
        grupo_id = grupo["id"]

        tareas_grupo = [
            a for a in asignaciones
            if a["grupo_id"] == grupo_id
        ]

        for dia in DIAS:
            disponibilidad_docentes_dia = [
                d for d in disponibilidades
                if d["dia"] == dia
            ]

            for bloque_indice, (hora_inicio, hora_fin) in enumerate(
                bloques_obligatorios
            ):
                existe_docente_disponible = False

                for asignacion in tareas_grupo:
                    docente_id = asignacion["docente_id"]

                    if any(
                        d["docente_id"] == docente_id
                        and hora_inicio >= d["hora_inicio"]
                        and hora_fin <= d["hora_fin"]
                        for d in disponibilidad_docentes_dia
                    ):
                        existe_docente_disponible = True
                        break

                if not existe_docente_disponible:
                    faltantes_disponibilidad.append({
                        "grupo_id": grupo_id,
                        "dia": dia,
                        "bloque": bloque_indice + 1,
                        "hora_inicio": hora_inicio,
                        "hora_fin": hora_fin,
                        "motivo": (
                            "Ningún docente asignado al grupo tiene "
                            "disponibilidad registrada para este horario."
                        ),
                    })

    if faltantes_disponibilidad:
        return {
            "exito": False,
            "estado": "jornada_obligatoria_sin_disponibilidad",
            "mensaje": (
                "Hay bloques obligatorios sin ningún docente "
                "disponible. Revisa el diagnóstico antes de generar."
            ),
            "faltantes_disponibilidad": faltantes_disponibilidad,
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
    # 7. MÁXIMO TRES BLOQUES DIARIOS POR MATERIA Y GRUPO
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
                ) <= 3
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
    # 10. REGLAS OBLIGATORIAS DE JORNADA GRUPAL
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

            # Los cuatro primeros bloques son obligatorios.
            for bloque_obligatorio in range(4):
                modelo.add(
                    ocupacion[bloque_obligatorio] == 1
                )

                ocupacion.append(variable)

            # Si el docente tiene una clase antes y otra después,
            # todos los bloques intermedios deben estar ocupados.
            # El receso no se considera un bloque porque no aparece
            # dentro de BLOQUES.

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
    # 12. PRIORIZAR LA ENTRADA TEMPRANA DE LOS GRUPOS
    # =====================================================

    penalizacion_entradas_tardias = []
    penalizacion_entradas_despues_0750 = []
    penalizacion_indice_entrada = []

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
                    f"inicio_g{grupo_id}_d{dia}_b{bloque}"
                )

                modelo.add(
                    variable == sum(
                        clases[a["id"], dia, bloque]
                        for a in tareas
                    )
                )

                ocupacion.append(variable)

            hay_clase = modelo.new_bool_var(
                f"hay_clase_g{grupo_id}_d{dia}"
            )

            modelo.add(
                sum(ocupacion) >= hay_clase
            )

            modelo.add(
                sum(ocupacion) <= len(BLOQUES) * hay_clase
            )

            primeros_bloques = []

            for bloque in range(len(BLOQUES)):

                primero = modelo.new_bool_var(
                    f"primer_g{grupo_id}_d{dia}_b{bloque}"
                )

                primeros_bloques.append(primero)

                # La primera clase debe ocupar ese bloque.
                modelo.add(primero <= ocupacion[bloque])

                # No puede existir una clase anterior.
                for anterior in range(bloque):

                    modelo.add(
                        primero + ocupacion[anterior] <= 1
                    )

            # Exactamente una primera clase si hay clases ese día.
            modelo.add(
                sum(primeros_bloques) == hay_clase
            )

            for bloque, primero in enumerate(primeros_bloques):

                # Penalizar cualquier entrada posterior a las 07:00.
                if bloque >= 1:
                    penalizacion_entradas_tardias.append(primero)

                # Penalizar especialmente las entradas posteriores a las 07:50.
                if bloque >= 2:
                    penalizacion_entradas_despues_0750.append(primero)

                # Desempate: favorecer el bloque de entrada más temprano.
                penalizacion_indice_entrada.append(
                    bloque * primero
                )

    # =====================================================
    # 12. CÁLCULO DE PESOS DEL OBJETIVO
    # =====================================================

    max_grupo_dias = len(grupos) * len(DIAS)

    max_suma_indices = (
        max_grupo_dias * (len(BLOQUES) - 1)
    )

    peso_despues_0750 = max_suma_indices + 1

    peso_entrada_tardia = (
        max_grupo_dias * peso_despues_0750
        + max_suma_indices
        + 1
    )


    # =====================================================
    # 13. DEFINIR EL OBJETIVO DE OPTIMIZACIÓN
    # =====================================================

    modelo.minimize(
        sum(penalizacion_entradas_tardias) * peso_entrada_tardia
        + sum(penalizacion_entradas_despues_0750) * peso_despues_0750
        + sum(penalizacion_indice_entrada)
    )

    # =====================================================
    # 14. EJECUTAR EL SOLUCIONADOR
    # =====================================================

    solver = cp_model.CpSolver()
    solver.parameters.max_time_in_seconds = 30

    estado = solver.solve(modelo)

    # =====================================================
    # 15. DIFERENCIAR LOS RESULTADOS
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
    # 14. CONSTRUIR EL RESULTADO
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
    # 15. VALIDAR LOS CUATRO BLOQUES OBLIGATORIOS DEL RESULTADO
    # =====================================================
    # Comprobación adicional de seguridad: no devolver una solución
    # si por cualquier cambio futuro del modelo falta un bloque
    # obligatorio de algún grupo o día.

    faltantes_resultado = []

    for grupo in grupos:
        grupo_id = grupo["id"]

        for dia in DIAS:
            for bloque_indice, (hora_inicio, hora_fin) in enumerate(
                bloques_obligatorios
            ):
                existe = any(
                    detalle["grupo_id"] == grupo_id
                    and detalle["dia"] == dia
                    and detalle["hora_inicio"] == hora_inicio
                    and detalle["hora_fin"] == hora_fin
                    for detalle in resultado
                )

                if not existe:
                    faltantes_resultado.append({
                        "grupo_id": grupo_id,
                        "dia": dia,
                        "bloque": bloque_indice + 1,
                        "hora_inicio": hora_inicio,
                        "hora_fin": hora_fin,
                    })

    if faltantes_resultado:
        return {
            "exito": False,
            "estado": "solucion_no_cumple_jornada",
            "mensaje": (
                "El solucionador devolvió una distribución que no "
                "cumple los cuatro bloques obligatorios."
            ),
            "faltantes": faltantes_resultado,
        }

    # =====================================================
    # 16. DEVOLVER EL RESULTADO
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

import json
import sys
if __name__ == "__main__":
    try:
        sys.stdin.reconfigure(encoding="utf-8")
        sys.stdout.reconfigure(encoding="utf-8")

        datos = json.load(sys.stdin)

        resultado = generar_horarios(datos)

        print(json.dumps(resultado, ensure_ascii=False))

    except Exception as e:
        print(json.dumps({
            "exito": False,
            "estado": "error",
            "mensaje": str(e),
        }, ensure_ascii=False))

        sys.exit(1)