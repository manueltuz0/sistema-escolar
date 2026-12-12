
from generar_horarios import generar_horarios

datos = {
    "grupos": [
        {"id": 1, "nombre": "1A"},
        {"id": 2, "nombre": "1B"},
        {"id": 3, "nombre": "1C"},
    ],

    "asignaciones": [
        {
            "id": 101,
            "grupo_id": 1,
            "docente_id": 10,
            "materia_id": 1,
            "horas_semanales": 2,
        },
        {
            "id": 102,
            "grupo_id": 2,
            "docente_id": 39,
            "materia_id": 2,
            "horas_semanales": 2,
        },
        {
            "id": 103,
            "grupo_id": 3,
            "docente_id": 47,
            "materia_id": 3,
            "horas_semanales": 2,
        },
    ],

    "cargas_docentes": [
        {
            "docente_id": 10,
            "horas_oficiales": 2,
        }
    ],

    "disponibilidades": [
        {
            "docente_id": 10,
            "dia": dia,
            "hora_inicio": "07:00",
            "hora_fin": "11:40",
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

resultado = generar_horarios(datos)

print("Éxito:", resultado["exito"])
print("Estado:", resultado.get("estado"))
print("Mensaje:", resultado["mensaje"])

if resultado["exito"]:

    print("Total de bloques:", resultado["total_bloques"])

    docentes_generados = set()

    for clase in resultado["detalles"]:
        print(clase)
        docentes_generados.add(clase["docente_id"])

    print("Docentes incluidos:", docentes_generados)

    assert 39 not in docentes_generados
    assert 47 not in docentes_generados

    print("PRUEBA SUPERADA: Erick y Alexander fueron excluidos.")
