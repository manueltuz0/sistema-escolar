
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar docente | Sistema Escolar COBAY</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px 16px;
            background-color: #f4f3f5;
            color: #333333;
        }

        .contenedor {
            max-width: 850px;
            margin: auto;
        }

        .encabezado {
            background: #7b1e3a;
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .encabezado h1 {
            margin: 0;
            font-size: 25px;
        }

        .encabezado p {
            margin: 8px 0 0;
            color: #f5e8ed;
            font-size: 14px;
        }

        .navegacion {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-listado {
            background: white;
            color: #7b1e3a;
        }

        .btn-listado:hover {
            background: #f5e8ed;
        }

        .btn-modulos {
            background: rgba(255,255,255,.15);
            color: white;
            border: 1px solid rgba(255,255,255,.4);
        }

        .btn-modulos:hover {
            background: rgba(255,255,255,.28);
        }

        .tarjeta {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e5e1e4;
            border-top: 4px solid #7b1e3a;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .titulo-seccion {
            color: #7b1e3a;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 22px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .campo {
            margin-bottom: 18px;
        }

        .campo.completo {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #374151;
        }

        input {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            background: white;
            color: #333333;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #7b1e3a;
            box-shadow: 0 0 0 3px rgba(123, 30, 58, 0.12);
        }

        input.invalido {
            border-color: #dc2626;
        }

        .ayuda {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
            line-height: 1.5;
        }

        .nota {
            background: #f8f5f6;
            border: 1px solid #ead8df;
            color: #684052;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 5px;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
            margin-top: 6px;
        }

        .resumen-errores {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .resumen-errores ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .botones {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eeeeee;
        }

        button,
        .btn-cancelar {
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }

        button {
            border: none;
            background: #7b1e3a;
            color: white;
        }

        button:hover {
            background: #64162e;
        }

        .btn-cancelar {
            background: white;
            color: #7b1e3a;
            border: 1px solid #7b1e3a;
        }

        .btn-cancelar:hover {
            background: #f8f5f6;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .encabezado {
                padding: 20px;
            }

            .navegacion {
                width: 100%;
                flex-direction: column;
            }

            .btn-nav {
                width: 100%;
            }

            .tarjeta {
                padding: 18px;
            }

            .grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .campo.completo {
                grid-column: auto;
            }

            .botones {
                flex-direction: column-reverse;
            }

            .botones button,
            .botones a {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    {{-- ENCABEZADO Y NAVEGACIÓN --}}
    <div class="encabezado">

        <div>
            <h1>Registrar docente</h1>
            <p>Registro de personal académico del COBAY Plantel Chichimilá.</p>
        </div>

        <div class="navegacion">

            <a href="{{ route('docentes.index') }}"
               class="btn-nav btn-listado"
               onclick="return navegarSinHistorial(event, this.href)">
                ← Volver al listado
            </a>

            <a href="{{ route('dashboard') }}"
               class="btn-nav btn-modulos"
               onclick="return navegarSinHistorial(event, this.href)">
                ⌂ Regresar a módulos
            </a>

        </div>

    </div>

    {{-- FORMULARIO --}}
    <div class="tarjeta">

        <h2 class="titulo-seccion">
            Datos generales del docente
        </h2>

        {{-- ERRORES --}}
        @if ($errors->any())
            <div class="resumen-errores" role="alert">

                <strong>Revisa los siguientes errores:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form action="{{ route('docentes.store') }}" method="POST">
            @csrf

            <div class="grid">

                {{-- NOMBRES --}}
                <div class="campo">

                    <label for="nombres">
                        Nombres *
                    </label>

                    <input
                        type="text"
                        id="nombres"
                        name="nombres"
                        value="{{ old('nombres') }}"
                        maxlength="100"
                        required
                        autocomplete="given-name"
                        class="@error('nombres') invalido @enderror"
                    >

                    @error('nombres')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- APELLIDOS --}}
                <div class="campo">

                    <label for="apellidos">
                        Apellidos *
                    </label>

                    <input
                        type="text"
                        id="apellidos"
                        name="apellidos"
                        value="{{ old('apellidos') }}"
                        maxlength="150"
                        required
                        autocomplete="family-name"
                        class="@error('apellidos') invalido @enderror"
                    >

                    @error('apellidos')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- NUMERO DE EMPLEADO --}}
                <div class="campo">

                    <label for="numero_empleado">
                        Número de empleado
                    </label>

                    <input
                        type="text"
                        id="numero_empleado"
                        name="numero_empleado"
                        value="{{ old('numero_empleado') }}"
                        maxlength="20"
                        autocomplete="off"
                        placeholder="Opcional"
                        class="@error('numero_empleado') invalido @enderror"
                    >

                    <p class="ayuda">
                        Puedes dejarlo vacío si todavía no tienes este dato.
                    </p>

                    @error('numero_empleado')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- CORREO --}}
                <div class="campo">

                    <label for="email">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="150"
                        autocomplete="email"
                        placeholder="Opcional"
                        class="@error('email') invalido @enderror"
                    >

                    <p class="ayuda">
                        Puedes registrarlo posteriormente.
                    </p>

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- TELEFONO --}}
                <div class="campo">

                    <label for="telefono">
                        Teléfono
                    </label>

                    <input
                        type="tel"
                        id="telefono"
                        name="telefono"
                        value="{{ old('telefono') }}"
                        maxlength="20"
                        autocomplete="tel"
                        placeholder="Opcional"
                        class="@error('telefono') invalido @enderror"
                    >

                    @error('telefono')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- GRADO ACADEMICO --}}
                <div class="campo">

                    <label for="grado_academico">
                        Grado académico
                    </label>

                    <input
                        type="text"
                        id="grado_academico"
                        name="grado_academico"
                        value="{{ old('grado_academico', 'Por confirmar') }}"
                        maxlength="100"
                        placeholder="Ej. Licenciatura, Maestría"
                        class="@error('grado_academico') invalido @enderror"
                    >

                    @error('grado_academico')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <div class="nota">
                <strong>Importante:</strong>
                Los nombres y apellidos son obligatorios. El número de empleado,
                correo electrónico, teléfono y grado académico pueden
                completarse posteriormente.
            </div>

            {{-- BOTONES --}}
            <div class="botones">

                <a href="{{ route('docentes.index') }}"
                   class="btn-cancelar"
                   onclick="return navegarSinHistorial(event, this.href)">
                    Cancelar y volver
                </a>

                <button type="submit">
                    Guardar docente
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    /*
     * Navegación sin conservar el formulario anterior
     * en la entrada inmediata del historial del navegador.
     */
    function navegarSinHistorial(event, url) {

        event.preventDefault();

        window.location.replace(url);

        return false;
    }
</script>

</body>
</html>
