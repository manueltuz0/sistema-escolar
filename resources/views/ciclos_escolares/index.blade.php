
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Periodos Escolares | COBAY</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f3f4;
            color: #333;
        }

        .contenedor {
            max-width: 1250px;
            margin: auto;
            padding: 35px 25px;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
            color: #751f35;
            font-size: 30px;
        }

        .subtitulo {
            color: #777;
            margin-top: 8px;
        }

        /* Botones generales */
        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 11px 17px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-principal {
            background: #751f35;
        }

        .btn-principal:hover {
            background: #5e182a;
        }

        .btn-editar {
            background: #2563eb;
        }

        .btn-editar:hover {
            background: #1d4ed8;
        }

        .btn-activar {
            background: #15803d;
        }

        .btn-activar:hover {
            background: #166534;
        }

        .btn-eliminar {
            background: #b91c1c;
        }

        .btn-eliminar:hover {
            background: #991b1b;
        }

        .btn-regresar {
            background: #475569;
        }

        .btn-regresar:hover {
            background: #334155;
        }

        /* Botones del encabezado */
        .acciones-encabezado {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tarjeta {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .mensaje {
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .exito {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #751f35;
            color: white;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover td {
            background: #faf7f8;
        }

        .estado {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .activo {
            background: #dcfce7;
            color: #166534;
        }

        .inactivo {
            background: #e5e7eb;
            color: #475569;
        }

        .semestre {
            display: inline-block;
            background: #f3e5e9;
            color: #751f35;
            padding: 5px 9px;
            border-radius: 5px;
            margin: 2px;
            font-size: 12px;
            font-weight: bold;
        }

        .ciclo-anual {
            display: inline-block;
            background: #f3e5e9;
            color: #751f35;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .sin-ciclo {
            color: #999;
            font-size: 13px;
        }

        .acciones {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            align-items: center;
        }

        .acciones form {
            margin: 0;
        }

        .acciones .btn {
            padding: 8px 11px;
            font-size: 12px;
        }

        .vacio {
            padding: 40px 15px;
            text-align: center;
            color: #777;
        }

        @media(max-width: 650px) {
            .contenedor {
                padding: 20px 12px;
            }

            h1 {
                font-size: 24px;
            }

            .tarjeta {
                padding: 15px;
            }

            .acciones-encabezado {
                width: 100%;
                justify-content: flex-start;
            }

            .acciones-encabezado .btn {
                font-size: 12px;
                padding: 10px 12px;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <!-- ENCABEZADO -->
    <div class="encabezado">

        <div>
            <h1>Periodos Escolares</h1>

            <p class="subtitulo">
                Administración de periodos y semestres disponibles del COBAY.
            </p>
        </div>

        <div class="acciones-encabezado">
<!-- REGRESAR A GESTIÓN DE ALUMNOS -->
<a href="{{ route('alumnos.index') }}"
   class="btn btn-regresar">
    ← Regresar
</a>

    <a href="{{ route('ciclos-escolares.create') }}"
       class="btn btn-principal">
        + Nuevo periodo
    </a>

</div>

    </div>

    <!-- MENSAJES -->
    @if(session('success'))
        <div class="mensaje exito">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mensaje error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mensaje error">
            <strong>Se encontraron errores:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TABLA DE PERIODOS -->
    <div class="tarjeta">

        <h2 style="color:#751f35; margin-top:0;">
            Periodos registrados
        </h2>

        <div class="tabla-contenedor">

            <table>

                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Ciclo anual</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha de fin</th>
                        <th>Semestres</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($ciclosEscolares as $ciclo)

                        <tr>

                            <td>
                                <strong>{{ $ciclo->nombre }}</strong>
                            </td>

                            <td>
                                @if($ciclo->cicloAnual)

                                    <span class="ciclo-anual">
                                        {{ $ciclo->cicloAnual->nombre }}
                                    </span>

                                @else

                                    <span class="sin-ciclo">
                                        Sin ciclo anual asignado
                                    </span>

                                @endif
                            </td>

                            <td>
                                {{ $ciclo->fecha_inicio?->format('d/m/Y') ?? 'Sin fecha' }}
                            </td>

                            <td>
                                {{ $ciclo->fecha_fin?->format('d/m/Y') ?? 'Sin fecha' }}
                            </td>

                            <td>

                                @forelse($ciclo->semestres ?? [] as $semestre)

                                    <span class="semestre">
                                        {{ $semestre }}°
                                    </span>

                                @empty

                                    <span style="color:#999;">
                                        Sin configurar
                                    </span>

                                @endforelse

                            </td>

                            <td>

                                @if($ciclo->activo)

                                    <span class="estado activo">
                                        ACTIVO
                                    </span>

                                @else

                                    <span class="estado inactivo">
                                        INACTIVO
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="acciones">

                                    <!-- EDITAR -->
                                    <a href="{{ route('ciclos-escolares.edit', $ciclo->id) }}"
                                       class="btn btn-editar">
                                        Editar
                                    </a>

                                    <!-- ACTIVAR -->
                                    @if(!$ciclo->activo)

                                        <form action="{{ route('ciclos-escolares.activar', $ciclo->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-activar">
                                                Activar
                                            </button>

                                        </form>

                                    @endif

                                    <!-- ELIMINAR -->
                                    <form action="{{ route('ciclos-escolares.destroy', $ciclo->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este periodo escolar?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-eliminar">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="vacio">

                                <h3>No hay periodos escolares registrados.</h3>

                                <p>
                                    Comienza registrando el primer periodo escolar.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
