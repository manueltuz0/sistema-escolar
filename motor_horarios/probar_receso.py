
from generar_horarios import generar_horarios

datos = {
    "grupos": [
        {"id": 1, "nombre": "1A"},
    ],

    "asignaciones": [
        {
            "id": 201,
            "grupo_id": 1,
            "docente_id": 20,
            "materia_id": 5,
            "horas_semanales": 2,
        },
    ],

    "disponibilidades": [
        {
            "docente_id": 20,
            "dia": "Lunes",
            "hora_inicio": "08:40",
            "hora_fin": "10:50",
        },
    ],
    "cargas_docentes": [
    {"docente_id": 20, "horas_oficiales": 2}
],
}

resultado = generar_horarios(datos)

print("Éxito:", resultado["exito"])
print("Estado:", resultado.get("estado"))
print("Mensaje:", resultado["mensaje"])

if resultado["exito"]:
    print("Total de bloques:", resultado["total_bloques"])

    for clase in resultado["detalles"]:
        print(clase)
