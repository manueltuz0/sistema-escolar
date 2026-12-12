
from generar_horarios_continuos import generar_horarios


# ==========================================================
# PRUEBA CONJUNTA REAL - PERIODO ESCOLAR 2026B
# 11 DOCENTES, 72 ASIGNACIONES, 9 GRUPOS Y 246 HORAS
# ==========================================================

grupos = [
    {"id": 94, "nombre": "1A"},
    {"id": 95, "nombre": "1B"},
    {"id": 96, "nombre": "1C"},
    {"id": 97, "nombre": "3A"},
    {"id": 98, "nombre": "3B"},
    {"id": 99, "nombre": "3C"},
    {"id": 100, "nombre": "5A"},
    {"id": 101, "nombre": "5B"},
    {"id": 102, "nombre": "5C"},
]


# ==========================================================
# ASIGNACIONES REALES
# Formato: id, docente_id, materia_id, grupo_id, horas
# ==========================================================

registros = [
    # DOCENTE 35 - MONICA AGUILAR NOVELO
    (234, 35, 71, 100, 3),
    (235, 35, 91, 100, 7),
    (233, 35, 71, 101, 3),
    (232, 35, 99, 97, 7),

    # DOCENTE 36 - ADDY FLOR BALAM RIVERO
    (236, 36, 72, 94, 3),
    (239, 36, 73, 98, 7),
    (237, 36, 72, 95, 3),
    (238, 36, 72, 96, 3),
    (240, 36, 121, 101, 7),

    # DOCENTE 37 - ARGELIA DEL SOCORRO CHE TUN
    (241, 37, 74, 94, 4),
    (248, 37, 100, 94, 4),
    (245, 37, 93, 98, 4),
    (246, 37, 93, 99, 4),
    (242, 37, 74, 95, 4),
    (249, 37, 100, 95, 4),
    (247, 37, 101, 100, 4),
    (243, 37, 74, 96, 4),
    (250, 37, 100, 96, 4),
    (244, 37, 93, 97, 4),

    # DOCENTE 38 - GRACIELA FISCAL TEMICH
    (253, 38, 108, 97, 5),
    (258, 38, 88, 102, 3),
    (251, 38, 75, 94, 2),
    (254, 38, 108, 98, 5),
    (255, 38, 108, 99, 5),
    (252, 38, 75, 95, 2),
    (256, 38, 88, 100, 3),
    (257, 38, 88, 101, 3),

    # DOCENTE 40 - DANIEL ARTURO PINZON SOMOHANO
    (268, 40, 94, 97, 3),
    (265, 40, 77, 94, 3),
    (269, 40, 94, 98, 3),
    (270, 40, 94, 99, 3),
    (266, 40, 77, 95, 3),
    (271, 40, 78, 100, 3),
    (267, 40, 77, 96, 3),

    # DOCENTE 41 - MARIA VERONICA PUC TUZ
    (273, 41, 95, 97, 3),
    (272, 41, 79, 94, 3),
    (274, 41, 95, 98, 3),
    (275, 41, 95, 99, 3),
    (277, 41, 81, 100, 3),
    (301, 41, 80, 100, 3),
    (276, 41, 82, 101, 3),

    # DOCENTE 42 - BENITO ATOCHA TAMAYO SILVA
    (309, 42, 89, 101, 1),
    (311, 42, 84, 101, 3),
    (305, 42, 96, 97, 1),
    (310, 42, 89, 102, 1),
    (312, 42, 84, 102, 3),
    (306, 42, 96, 98, 1),
    (302, 42, 83, 94, 1),
    (307, 42, 96, 99, 1),
    (303, 42, 83, 95, 1),
    (308, 42, 89, 100, 1),
    (304, 42, 83, 96, 1),

    # DOCENTE 43 - ADRIANA BEATRIZ CAAMAL TUZ
    (278, 43, 76, 94, 4),
    (279, 43, 76, 95, 4),
    (280, 43, 79, 95, 3),
    (281, 43, 79, 96, 3),
    (282, 43, 75, 96, 2),
    (283, 43, 78, 101, 3),

    # DOCENTE 44 - RUDY FERNANDO PUC NAHUAT
    (287, 44, 97, 97, 4),
    (289, 44, 101, 102, 4),
    (288, 44, 97, 98, 4),
    (284, 44, 85, 94, 4),
    (285, 44, 85, 95, 4),
    (286, 44, 85, 96, 4),

    # DOCENTE 45 - JUAN DE DIOS TUN TUZ
    (291, 45, 101, 101, 4),
    (292, 45, 87, 102, 3),
    (293, 45, 90, 102, 7),
    (290, 45, 86, 99, 7),

    # DOCENTE 46 - STEPHANIE DEL ROSARIO CHE CAHUM
    (296, 46, 78, 102, 3),
    (297, 46, 109, 102, 3),
    (295, 46, 97, 99, 4),
    (294, 46, 76, 96, 4),
]


asignaciones = [
    {
        "id": id_asignacion,
        "docente_id": docente_id,
        "materia_id": materia_id,
        "grupo_id": grupo_id,
        "horas_semanales": horas,
    }
    for id_asignacion, docente_id, materia_id, grupo_id, horas in registros
]


# ==========================================================
# CARGAS OFICIALES DE LOS DOCENTES
# ==========================================================

cargas_docentes = [
    {"docente_id": 35, "horas_oficiales": 20},
    {"docente_id": 36, "horas_oficiales": 23},
    {"docente_id": 37, "horas_oficiales": 40},
    {"docente_id": 38, "horas_oficiales": 28},
    {"docente_id": 40, "horas_oficiales": 21},
    {"docente_id": 41, "horas_oficiales": 21},
    {"docente_id": 42, "horas_oficiales": 15},
    {"docente_id": 43, "horas_oficiales": 19},
    {"docente_id": 44, "horas_oficiales": 24},
    {"docente_id": 45, "horas_oficiales": 21},
    {"docente_id": 46, "horas_oficiales": 14},
]


# ==========================================================
# DISPONIBILIDADES REALES
# ==========================================================

disponibilidad_por_docente = {
    35: {
        "Lunes": ("07:00", "11:40"),
        "Martes": ("07:00", "11:40"),
        "Miércoles": ("07:00", "11:40"),
        "Jueves": ("07:00", "11:40"),
        "Viernes": ("07:00", "11:40"),
    },
    36: {
        dia: ("07:00", "14:10")
        for dia in ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"]
    },
    37: {
        dia: ("07:00", "14:10")
        for dia in ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"]
    },
    38: {
        dia: ("07:00", "14:10")
        for dia in ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"]
    },
    40: {
        "Martes": ("07:00", "12:30"),
        "Miércoles": ("07:00", "12:30"),
        "Jueves": ("07:00", "12:30"),
        "Viernes": ("07:00", "10:50"),
    },
    41: {
        "Lunes": ("07:00", "11:40"),
        "Martes": ("07:00", "11:40"),
        "Miércoles": ("07:00", "11:40"),
        "Jueves": ("07:00", "10:50"),
        "Viernes": ("07:00", "10:50"),
    },
    42: {
        "Lunes": ("07:00", "09:30"),
        "Martes": ("07:00", "14:10"),
        "Miércoles": ("07:00", "14:10"),
        "Viernes": ("07:00", "14:00"),
    },
    43: {
        dia: ("07:00", "12:30")
        for dia in ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"]
    },
    44: {
        dia: ("07:00", "13:10")
        for dia in ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"]
    },
    45: {
        "Lunes": ("07:00", "12:30"),
        "Martes": ("07:00", "12:30"),
        "Miércoles": ("07:00", "12:30"),
        "Viernes": ("07:00", "12:30"),
    },
    46: {
        dia: ("07:00", "12:30")
        for dia in ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"]
    },
}


disponibilidades = []

for docente_id, dias in disponibilidad_por_docente.items():
    for dia, horario in dias.items():
        disponibilidades.append({
            "docente_id": docente_id,
            "dia": dia,
            "hora_inicio": horario[0],
            "hora_fin": horario[1],
        })


# ==========================================================
# DATOS COMPLETOS PARA EL MOTOR
# ==========================================================

datos = {
    "grupos": grupos,
    "asignaciones": asignaciones,
    "disponibilidades": disponibilidades,
    "cargas_docentes": cargas_docentes,
}


# ==========================================================
# VALIDACIONES PREVIAS
# ==========================================================

print("\n==============================================")
print(" PRUEBA CONJUNTA REAL - PERIODO 2026B")
print("==============================================")

print(f"Grupos: {len(grupos)}")
print(f"Asignaciones: {len(asignaciones)}")
print(f"Docentes: {len(cargas_docentes)}")
print(f"Disponibilidades: {len(disponibilidades)}")

total_horas = sum(a["horas_semanales"] for a in asignaciones)
total_oficial = sum(c["horas_oficiales"] for c in cargas_docentes)

print(f"Horas de asignaciones: {total_horas}")
print(f"Horas oficiales: {total_oficial}")

assert len(grupos) == 9, "Cantidad incorrecta de grupos."
assert len(asignaciones) == 72, "Cantidad incorrecta de asignaciones."
assert len(cargas_docentes) == 11, "Cantidad incorrecta de docentes."
assert total_horas == 246, "Las asignaciones no suman 246 horas."
assert total_oficial == 246, "Las cargas oficiales no suman 246 horas."

print("\nValidaciones previas superadas.")


# ==========================================================
# EJECUTAR GENERADOR
# ==========================================================

print("\nGenerando horarios de todos los docentes...")
print("El motor puede tardar hasta 30 segundos.\n")

resultado = generar_horarios(datos)

print("==============================================")
print(" RESULTADO DEL GENERADOR")
print("==============================================")

print("Éxito:", resultado.get("exito"))
print("Estado:", resultado.get("estado"))
print("Mensaje:", resultado.get("mensaje"))
print("Total de bloques:", resultado.get("total_bloques"))


# ==========================================================
# VALIDAR RESULTADO
# ==========================================================

if not resultado.get("exito"):
    print("\nNO SE PUDO GENERAR EL HORARIO.")
    print("Revisaremos el mensaje del motor antes de modificarlo.")
    raise SystemExit(1)


detalles = resultado.get("detalles", [])

print("\nBloques recibidos:", len(detalles))

# ==========================================================
# VALIDACION INDEPENDIENTE DE CONTINUIDAD
# DOCENTES Y GRUPOS SIN HUECOS INTERNOS
# ==========================================================

from restricciones import DIAS, BLOQUES

indice_bloques = {
    (inicio, fin): indice
    for indice, (inicio, fin) in enumerate(BLOQUES)
}


def detectar_huecos(detalles, campo_id):
    errores = []

    entidades = set(bloque[campo_id] for bloque in detalles)

    for entidad_id in entidades:
        for dia in DIAS:

            bloques_ocupados = sorted({
                indice_bloques[
                    (bloque["hora_inicio"], bloque["hora_fin"])
                ]
                for bloque in detalles
                if bloque[campo_id] == entidad_id
                and bloque["dia"] == dia
            })

            if len(bloques_ocupados) < 2:
                continue

            primero = bloques_ocupados[0]
            ultimo = bloques_ocupados[-1]

            for indice in range(primero, ultimo + 1):
                if indice not in bloques_ocupados:
                    errores.append({
                        "id": entidad_id,
                        "dia": dia,
                        "bloque_libre": BLOQUES[indice],
                    })

    return errores


huecos_docentes = detectar_huecos(
    detalles,
    "docente_id"
)

huecos_grupos = detectar_huecos(
    detalles,
    "grupo_id"
)


# ==========================================================
# VALIDAR DISPONIBILIDAD REAL
# ==========================================================

errores_disponibilidad = []

for bloque in detalles:

    permitido = any(
        disponibilidad["docente_id"] == bloque["docente_id"]
        and disponibilidad["dia"] == bloque["dia"]
        and bloque["hora_inicio"] >= disponibilidad["hora_inicio"]
        and bloque["hora_fin"] <= disponibilidad["hora_fin"]
        for disponibilidad in disponibilidades
    )

    if not permitido:
        errores_disponibilidad.append(bloque)


# ==========================================================
# MOSTRAR RESULTADOS
# ==========================================================

print("\n==============================================")
print(" VALIDACION INDEPENDIENTE DE CONTINUIDAD")
print("==============================================")

print("Huecos internos en docentes:", len(huecos_docentes))
print("Huecos internos en grupos:", len(huecos_grupos))
print("Bloques fuera de disponibilidad:", len(errores_disponibilidad))

if huecos_docentes:
    print("\nHUECOS EN DOCENTES:")
    for error in huecos_docentes:
        print(error)

if huecos_grupos:
    print("\nHUECOS EN GRUPOS:")
    for error in huecos_grupos:
        print(error)

if errores_disponibilidad:
    print("\nERRORES DE DISPONIBILIDAD:")
    for error in errores_disponibilidad:
        print(error)


if (
    not huecos_docentes
    and not huecos_grupos
    and not errores_disponibilidad
):
    print("\nVALIDACION INDEPENDIENTE SUPERADA")
    print("Docentes sin huecos internos.")
    print("Grupos sin huecos internos.")
    print("Todas las clases respetan las disponibilidades.")
else:
    print("\nVALIDACION INDEPENDIENTE NO SUPERADA")


# 1. COMPROBAR CARGA POR ASIGNACION

conteo_asignaciones = {}

for bloque in detalles:
    asignacion_id = bloque["asignacion_materia_id"]
    conteo_asignaciones[asignacion_id] = (
        conteo_asignaciones.get(asignacion_id, 0) + 1
    )

errores_carga = []

for asignacion in asignaciones:
    asignacion_id = asignacion["id"]
    esperados = asignacion["horas_semanales"]
    obtenidos = conteo_asignaciones.get(asignacion_id, 0)

    if esperados != obtenidos:
        errores_carga.append(
            f"Asignación {asignacion_id}: "
            f"esperados {esperados}, obtenidos {obtenidos}"
        )


# 2. COMPROBAR EMPALMES DE DOCENTES

ocupacion_docentes = {}
empalmes_docentes = []

for bloque in detalles:
    clave = (
        bloque["docente_id"],
        bloque["dia"],
        bloque["hora_inicio"],
        bloque["hora_fin"],
    )

    if clave in ocupacion_docentes:
        empalmes_docentes.append(clave)
    else:
        ocupacion_docentes[clave] = bloque


# 3. COMPROBAR EMPALMES DE GRUPOS

ocupacion_grupos = {}
empalmes_grupos = []

for bloque in detalles:
    clave = (
        bloque["grupo_id"],
        bloque["dia"],
        bloque["hora_inicio"],
        bloque["hora_fin"],
    )

    if clave in ocupacion_grupos:
        empalmes_grupos.append(clave)
    else:
        ocupacion_grupos[clave] = bloque


# 4. COMPROBAR CARGA TOTAL

total_generado = len(detalles)


# ==========================================================
# INFORME FINAL
# ==========================================================

print("\n==============================================")
print(" INFORME DE VALIDACION")
print("==============================================")

print(
    "Carga por asignación:",
    "CORRECTA" if not errores_carga else "ERROR"
)

print(
    "Empalmes de docentes:",
    len(empalmes_docentes)
)

print(
    "Empalmes de grupos:",
    len(empalmes_grupos)
)

print(
    "Total de bloques:",
    total_generado
)

print(
    "Total esperado:",
    246
)

if errores_carga:
    print("\nERRORES DE CARGA:")
    for error in errores_carga:
        print("-", error)

if empalmes_docentes:
    print("\nEMPALMES DE DOCENTES:")
    for error in empalmes_docentes:
        print("-", error)

if empalmes_grupos:
    print("\nEMPALMES DE GRUPOS:")
    for error in empalmes_grupos:
        print("-", error)


if (
    not errores_carga
    and not empalmes_docentes
    and not empalmes_grupos
    and total_generado == 246
):
    print("\n==============================================")
    print(" PRUEBA CONJUNTA SUPERADA")
    print("==============================================")
    print("Los 11 docentes fueron distribuidos correctamente.")
    print("Las 72 asignaciones tienen sus bloques completos.")
    print("No existen empalmes de docentes ni de grupos.")
else:
    print("\n==============================================")
    print(" PRUEBA CONJUNTA NO SUPERADA")
    print("==============================================")
    print("Hay condiciones que debemos revisar.")
    
    
# ==========================================================
#  REPORTE COMPLETO DE HORARIOS - COBAY 2026B
# ==========================================================

from pathlib import Path

nombres_grupos = {
    94: "1A",
    95: "1B",
    96: "1C",
    97: "3A",
    98: "3B",
    99: "3C",
    100: "5A",
    101: "5B",
    102: "5C",
}

nombres_docentes = {
    35: "MONICA AGUILAR NOVELO",
    36: "ADDY FLOR BALAM RIVERO",
    37: "ARGELIA DEL SOCORRO CHE TUN",
    38: "GRACIELA FISCAL TEMICH",
    40: "DANIEL ARTURO PINZON SOMOHANO",
    41: "MARIA VERONICA PUC TUZ",
    42: "BENITO ATOCHA TAMAYO SILVA",
    43: "ADRIANA BEATRIZ CAAMAL TUZ",
    44: "RUDY FERNANDO PUC NAHUAT",
    45: "JUAN DE DIOS TUN TUZ",
    46: "STEPHANIE DEL ROSARIO CHE CAHUM",
}

lineas = []
nombres_materias = {
    71: "Fundamentos de la Administración I",
    72: "Cultura Digital I. Ciudadanía Digital",
    73: "Tecnologías de la Información y la Comunicación I",
    74: "Pensamiento Matemático I. Pensamiento Aritmético",
    75: "Ciencias Sociales I. Estado, Ciudadanía y Relaciones de Poder",
    76: "Pensamiento Filosófico y Humanidades I. El Ejercicio de Filosofar y la Perspectiva Humanista",
    77: "Lengua y Comunicación I. Leer y Escribir para Pensarnos Juntos",
    78: "Raíces Etimológicas del Español I",
    79: "Inglés I. To Be, or Not to Be, That Is the Question",
    80: "Pensamiento Matemático Aplicado a las Finanzas I",
    81: "Procesos Contables I",
    82: "Derecho y Sociedad I",
    83: "Formación Socioemocional (Recursos Socioemocionales I)",
    84: "Psicología I",
    85: "Ciencias Naturales, Experimentales y Tecnología I. Invitación a la Ciencia. Naturaleza de la Materia",
    86: "Higiene y Salud Comunitaria I",
    87: "Salud Integral I",
    88: "Conciencia Histórica II. México durante el Expansionismo Capitalista",
    89: "Formación Socioemocional V. Recursos Socioemocionales V",
    90: "Higiene y Salud Comunitaria III",
    91: "Administración III",
    93: "Pensamiento Matemático III. Pensamiento Algebraico e Introducción a Geometría Plana",
    94: "Lengua y Comunicación III. Describir Culturas, Apropiarse de las Palabras",
    95: "Inglés III. What We Were, We Share",
    96: "Formación Socioemocional. Recursos Socioemocionales III",
    97: "Ciencias Naturales, Experimentales y Tecnología III. Nuestro Hogar. El Sistema Terrestre",
    98: "Pensamiento Filosófico y Humanidades III. Las Reflexiones Filosóficas sobre el Hacer",
    99: "Administración I",
    100: "Laboratorio de Investigación",
    101: "La Energía en los Procesos de la Vida Diaria",
    102: "Basquetbol (74)",
    103: "Futbol (76)",
    104: "Futbol (76.1)",
    105: "Escolta (92)",
    106: "Banda de Guerra (91)",
    108: "Pensamiento Filosófico y Humanidades III. Las Reflexiones Filosóficas sobre el Hacer",
    109: "Taller de Probabilidad y Estadística I",
    110: "Danza Folklórica (83)",
    111: "Formación Socioemocional I. Actividades Físicas Deportivas Artísticas Culturales",
    112: "Formación Socioemocional III. Actividades Físicas Deportivas Artísticas Culturales",
    113: "Intervención en la Educación Obligatoria I",
    114: "Turismo",
    115: "Formación Socioemocional V. Actividades Físicas Deportivas Artísticas Culturales",
    116: "Organización del Flujo de Materia y Energía en los Organismos I",
    117: "Análisis de Fenómenos y Procesos Biológicos",
    118: "Taller de Pensamiento Variacional",
    119: "Análisis de Fenómenos Físicos I",
    120: "Intervención en la Educación Obligatoria III",
    121: "Tecnologías de la Información y la Comunicación III",
    122: "Turismo III",
}
def escribir(texto=""):
    lineas.append(str(texto))


def generar_reporte(tipo, identificador, nombre):

    escribir("=" * 75)
    escribir(f"{tipo}: {nombre} (ID: {identificador})")
    escribir("=" * 75)

    for dia in DIAS:

        escribir(f"\n{dia.upper()}")

        bloques_dia = [
            b for b in detalles
            if b["dia"] == dia
            and b[f"{tipo.lower()}_id"] == identificador
        ]

        if not bloques_dia:
            escribir("  SIN CLASES")
            continue

        por_hora = {
            (b["hora_inicio"], b["hora_fin"]): b
            for b in bloques_dia
        }

        for inicio, fin in BLOQUES:

            bloque = por_hora.get((inicio, fin))

            if bloque is None:
                escribir(f"  {inicio}-{fin}  LIBRE")
                continue

            if tipo == "GRUPO":
                otro = nombres_docentes.get(
                    bloque["docente_id"],
                    f'Docente {bloque["docente_id"]}'
                )
                escribir(
                    f"  {inicio}-{fin}  "
                    f"{nombres_materias.get(bloque['materia_id'], f'Materia {bloque['materia_id']}')} | {otro}"
                )
            else:
                grupo = nombres_grupos.get(
                    bloque["grupo_id"],
                    f'Grupo {bloque["grupo_id"]}'
                )
                escribir(
                    f"  {inicio}-{fin}  "
                    f"Grupo {grupo} | {nombres_materias.get(bloque['materia_id'], f'Materia {bloque['materia_id']}')}"
                )

        escribir("  Receso: 09:30-10:00")


# HORARIOS DE LOS GRUPOS

escribir("\n")
escribir("#" * 75)
escribir("HORARIOS POR GRUPO - PERIODO 2026B")
escribir("#" * 75)

for grupo_id, nombre in nombres_grupos.items():
    generar_reporte("GRUPO", grupo_id, nombre)


# HORARIOS DE LOS DOCENTES

escribir("\n")
escribir("#" * 75)
escribir("HORARIOS POR DOCENTE - PERIODO 2026B")
escribir("#" * 75)

for docente_id, nombre in nombres_docentes.items():
    generar_reporte("DOCENTE", docente_id, nombre)


# GUARDAR ARCHIVO

ruta_reporte = (
    Path(__file__).resolve().parent
    / "reporte_horarios_2026B.txt"
)

ruta_reporte.write_text(
    "\n".join(lineas),
    encoding="utf-8"
)

print("\n==============================================")
print("REPORTE DE HORARIOS GENERADO")
print("==============================================")
print(f"Archivo: {ruta_reporte}")

