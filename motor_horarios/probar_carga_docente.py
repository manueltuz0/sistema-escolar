
from generar_horarios_continuos import generar_horarios

datos = {
    "grupos": [
        {"id": 94, "nombre": "1A"},
        {"id": 95, "nombre": "1B"},
        {"id": 96, "nombre": "1C"},
        {"id": 97, "nombre": "3A"},
        {"id": 98, "nombre": "3B"},
        {"id": 99, "nombre": "3C"},
        {"id": 100, "nombre": "5A"},
    ],

    "asignaciones": [
        {"id": 241, "grupo_id": 94, "docente_id": 37, "materia_id": 74, "horas_semanales": 4},
        {"id": 242, "grupo_id": 95, "docente_id": 37, "materia_id": 74, "horas_semanales": 4},
        {"id": 243, "grupo_id": 96, "docente_id": 37, "materia_id": 74, "horas_semanales": 4},
        {"id": 244, "grupo_id": 97, "docente_id": 37, "materia_id": 93, "horas_semanales": 4},
        {"id": 245, "grupo_id": 98, "docente_id": 37, "materia_id": 93, "horas_semanales": 4},
        {"id": 246, "grupo_id": 99, "docente_id": 37, "materia_id": 93, "horas_semanales": 4},
        {"id": 247, "grupo_id": 100, "docente_id": 37, "materia_id": 101, "horas_semanales": 4},
        {"id": 248, "grupo_id": 94, "docente_id": 37, "materia_id": 100, "horas_semanales": 4},
        {"id": 249, "grupo_id": 95, "docente_id": 37, "materia_id": 100, "horas_semanales": 4},
        {"id": 250, "grupo_id": 96, "docente_id": 37, "materia_id": 100, "horas_semanales": 4},
    ],

    "cargas_docentes": [
        {
            "docente_id": 37,
            "horas_oficiales": 40,
        }
    ],

    "disponibilidades": [
        {
            "docente_id": 37,
            "dia": dia,
            "hora_inicio": "07:00",
            "hora_fin": "14:10",
        }
        for dia in [
            "Lunes",
            "Martes",
            "Miércoles",
            "Jueves",
            "Viernes",
        ]
    ],
}

print("INICIANDO PRUEBA REAL DE ARGELIA")
print("Docente: 37")
print("Asignaciones: 10")
print("Carga oficial: 40 horas")

resultado = generar_horarios(datos)

print("\nÉxito:", resultado["exito"])
print("Estado:", resultado.get("estado"))
print("Mensaje:", resultado["mensaje"])

if resultado["exito"]:

    print("\nTotal de bloques:", resultado["total_bloques"])

    print("Cargas verificadas:", resultado["cargas_verificadas"])

    bloques_docente = {}
    bloques_grupo = {}
    bloques_asignacion = {}

    for clase in resultado["detalles"]:

        print(clase)

        clave = (
            clase["dia"],
            clase["hora_inicio"],
            clase["hora_fin"],
        )

        bloques_docente.setdefault(clave, []).append(
            clase["asignacion_materia_id"]
        )

        bloques_grupo.setdefault(
            (clase["grupo_id"], clave), []
        ).append(clase["asignacion_materia_id"])

        bloques_asignacion[
            clase["asignacion_materia_id"]
        ] = bloques_asignacion.get(
            clase["asignacion_materia_id"], 0
        ) + 1

    # Verificar empalmes del docente.
    for horario, asignaciones in bloques_docente.items():
        assert len(asignaciones) <= 1, (
            f"Empalme docente: {horario}"
        )

    # Verificar empalmes de grupos.
    for horario, asignaciones in bloques_grupo.items():
        assert len(asignaciones) <= 1, (
            f"Empalme de grupo: {horario}"
        )

    # Verificar las 4 horas de cada asignación.
    for asignacion in datos["asignaciones"]:
        asignacion_id = asignacion["id"]

        assert bloques_asignacion.get(asignacion_id, 0) == 4, (
            f"Carga incorrecta en asignación {asignacion_id}"
        )

    # ================================================
    # VERIFICAR CONTINUIDAD DE DOCENTES Y GRUPOS
    # ================================================

    from restricciones import BLOQUES

    indices = {
        bloque[0]: i
        for i, bloque in enumerate(BLOQUES)
    }

    ocupacion_docente = {}
    ocupacion_grupo = {}

    for clase in resultado["detalles"]:

        dia = clase["dia"]
        bloque = indices[clase["hora_inicio"]]

        ocupacion_docente.setdefault(
            (clase["docente_id"], dia), set()
        ).add(bloque)

        ocupacion_grupo.setdefault(
            (clase["grupo_id"], dia), set()
        ).add(bloque)

    def verificar_continuidad(ocupaciones, tipo):

        for clave, bloques_ocupados in ocupaciones.items():

            if not bloques_ocupados:
                continue

            primero = min(bloques_ocupados)
            ultimo = max(bloques_ocupados)

            esperados = set(range(primero, ultimo + 1))

            assert bloques_ocupados == esperados, (
                f"Hueco interno en {tipo}: {clave}. "
                f"Bloques ocupados: {sorted(bloques_ocupados)}"
            )

    verificar_continuidad(
        ocupacion_docente,
        "docente"
    )

    verificar_continuidad(
        ocupacion_grupo,
        "grupo"
    )

    print("Sin huecos internos en jornadas docentes")
    print("Sin huecos internos en jornadas grupales")
    # Verificar las 40 horas totales.
    assert resultado["total_bloques"] == 40

    print("\n================================")
    print("PRUEBA REAL DE ARGELIA SUPERADA")
    print("10 asignaciones verificadas")
    print("40 bloques distribuidos")
    print("Sin empalmes docentes")
    print("Sin empalmes de grupos")
    print("4 bloques por asignación")
    print("================================")

else:
    print("\nLA PRUEBA NO SE PUDO COMPLETAR")
    print("Revisar el mensaje del solucionador.")
