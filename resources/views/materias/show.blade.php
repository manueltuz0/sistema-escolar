
<x-app-layout>
    <style>
        .materia-container {
            max-width: 850px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .materia-card {
            background: #FFFFFF;
            border: 1px solid #E7D9DE;
            border-top: 5px solid #7B1E3A;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(65, 18, 36, .05);
        }

        .materia-card h1 {
            color: #7B1E3A;
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .descripcion-pagina {
            color: #786A70;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .dato {
            padding: 15px 0;
            border-bottom: 1px solid #E7D9DE;
        }

        .dato strong {
            display: block;
            color: #786A70;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .dato span {
            display: block;
            color: #33262B;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .clave {
            display: inline-block !important;
            width: fit-content;
            padding: 6px 12px;
            border-radius: 20px;
            background: #F8EDF0;
            color: #7B1E3A !important;
            font-weight: 800 !important;
        }

        .botones {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .boton {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 18px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #7B1E3A;
        }

        .editar {
            background: #7B1E3A;
            color: #FFFFFF;
        }

        .editar:hover {
            background: #5D142B;
        }

        .regresar {
            background: #FFFFFF;
            color: #7B1E3A;
        }

        .regresar:hover {
            background: #F8F4F5;
        }

        @media(max-width: 600px) {
            .materia-container {
                padding: 18px 12px;
            }

            .materia-card {
                padding: 20px 16px;
            }

            .boton {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>

    <div class="materia-container">
        <div class="materia-card">

            <h1>Detalles de la materia</h1>

            <p class="descripcion-pagina">
                Consulta la información registrada en el catálogo académico.
            </p>

            <div class="dato">
                <strong>ID del registro</strong>
                <span>{{ $materia->id }}</span>
            </div>

            <div class="dato">
                <strong>Clave de la materia</strong>
                <span class="clave">
                    {{ $materia->clave }}
                </span>
            </div>

            <div class="dato">
                <strong>Nombre de la materia</strong>
                <span>{{ $materia->nombre }}</span>
            </div>

            <div class="dato">
                <strong>Semestre</strong>
                <span>
    {{ $materia->semestre
        ? $materia->semestre . '° semestre'
        : 'Pendiente de asignar' }}
</span>
            </div>

            <div class="dato">
                <strong>Descripción</strong>
                <span>{{ $materia->descripcion ?: 'Sin descripción' }}</span>
            </div>

            <div class="botones">

                <a
                    href="{{ route('materias.edit', $materia->id) }}"
                    class="boton editar">
                    Editar materia
                </a>

                <a
                    href="{{ route('materias.index') }}"
                    class="boton regresar">
                    Regresar
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
