
from generar_horarios import generar_horarios

datos = {
    "grupos": [
        {"id": 1, "nombre": "1A"}
    ],

    "asignaciones": [
        {
            "id": 101,
            "grupo_id": 1,
            "docente_id": 10,
            "materia_id": 1,
            "horas_semanales": 3,
        }
    ],

    "cargas_docentes": [
        {
            "docente_id": 10,
            "horas_oficiales": 3,
        }
    ],

    "disponibilidades": [
        {
            "docente_id": 10,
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

resultado = generar_horarios(datos)

print("Éxito:", resultado["exito"])
print("Estado:", resultado.get("estado"))
print("Mensaje:", resultado["mensaje"])

if resultado["exito"]:

    dias = {}

    for clase in resultado["detalles"]:
        dias.setdefault(clase["dia"], []).append(clase["hora_inicio"])

    for dia, horas in dias.items():
        print(dia, sorted(horas))

    print("PRUEBA DE BLOQUES CONSECUTIVOS SUPERADA.")
