
from ortools.sat.python import cp_model

# Crear modelo
modelo = cp_model.CpModel()

# Crear variables para 5 días y 8 bloques
clases = {}

for dia in range(5):
    for bloque in range(8):
        clases[dia, bloque] = modelo.new_bool_var(
            f"clase_{dia}_{bloque}"
        )

# Ejemplo: asignar exactamente 4 bloques
modelo.add(sum(clases.values()) == 4)

# Resolver
solver = cp_model.CpSolver()
solver.parameters.max_time_in_seconds = 10

estado = solver.solve(modelo)

if estado in (cp_model.OPTIMAL, cp_model.FEASIBLE):
    print("¡Motor de optimización funcionando!")

    for (dia, bloque), variable in clases.items():
        if solver.value(variable):
            print(f"Día {dia + 1}, bloque {bloque + 1}")
else:
    print("No se encontró una solución.")
