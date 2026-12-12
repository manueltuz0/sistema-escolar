
from generar_horarios import generar_horarios

datos = {
    "grupos": [
        {"id": 1, "nombre": "1A"},
        {"id": 2, "nombre": "1B"},
    ],

    "asignaciones": [
        {
            "id": 101,
            "grupo_id": 1,
            "docente_id": 10,
            "materia_id": 1,
            "horas_semanales": 4,
        },
        {
            "id": 102,
            "grupo_id": 2,
            "docente_id": 10,
            "materia_id": 1,
            "horas_semanales": 4,
        },
    ],

    # Carga académica oficial del docente.
    "cargas_docentes": [
        {
            "docente_id": 10,
            "horas_oficiales": 8,
        }
    ],

    # Disponibilidad del docente.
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

# Generar propuesta.
resultado = generar_horarios(datos)

print("Éxito:", resultado["exito"])
print("Estado:", resultado.get("estado"))
print("Mensaje:", resultado["mensaje"])

if resultado["exito"]:

    print("\nTotal de bloques:", resultado["total_bloques"])

    print("\nCargas verificadas:")
    print(resultado["cargas_verificadas"])

    bloques_docente = {}

    print("\nHORARIOS GENERADOS:")

    for clase in resultado["detalles"]:

        print(clase)

        clave = (
            clase["dia"],
            clase["hora_inicio"],
            clase["hora_fin"],
        )

        bloques_docente.setdefault(clave, []).append(
            clase["grupo_id"]
        )

    # Comprobar que el docente no tenga empalmes.
    for horario, grupos in bloques_docente.items():

        assert len(grupos) <= 1, (
            f"Empalme detectado en {horario}"
        )

    # Comprobar que se generaron los ocho bloques.
    assert resultado["total_bloques"] == 8

    # Comprobar las cargas oficiales.
    assert (
        resultado["cargas_verificadas"][10]["horas_oficiales"] == 8
    )

    assert (
        resultado["cargas_verificadas"][10]["horas_distribuidas"] == 8
    )

    print("\nPRUEBA SUPERADA:")
    print("- Se distribuyeron los 8 bloques.")
    print("- El docente no tiene empalmes.")
    print("- Las cargas oficiales coinciden.")
