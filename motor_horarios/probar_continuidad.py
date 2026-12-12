
from ortools.sat.python import cp_model

modelo = cp_model.CpModel()

DIAS = 5
BLOQUES = 8

# Un grupo tiene 25 clases semanales.
ocupacion = {}

for dia in range(DIAS):
    for bloque in range(BLOQUES):
        ocupacion[dia, bloque] = modelo.new_bool_var(
            f"ocupacion_{dia}_{bloque}"
        )

# Exactamente 25 bloques semanales.
modelo.add(
    sum(ocupacion.values()) == 25
)

# No permitir huecos internos.
for dia in range(DIAS):
    for primero in range(BLOQUES):
        for ultimo in range(primero + 2, BLOQUES):
            for medio in range(primero + 1, ultimo):
                modelo.add(
                    ocupacion[dia, medio]
                    >= ocupacion[dia, primero]
                    + ocupacion[dia, ultimo] - 1
                )

# Resolver.
solver = cp_model.CpSolver()
solver.parameters.max_time_in_seconds = 10

estado = solver.solve(modelo)

if estado in (cp_model.OPTIMAL, cp_model.FEASIBLE):
    print("¡Distribución continua encontrada!")

    for dia in range(DIAS):
        bloques = [
            bloque + 1
            for bloque in range(BLOQUES)
            if solver.value(ocupacion[dia, bloque])
        ]

        print(f"Día {dia + 1}: {bloques}")

    print("Total semanal:", sum(
        solver.value(variable)
        for variable in ocupacion.values()
    ))
else:
    print("No se encontró una distribución.")
