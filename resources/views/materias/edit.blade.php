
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

        .campo {
            margin-bottom: 18px;
        }

        .campo label {
            display: block;
            color: #33262B;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .campo input,
        .campo textarea,
        .campo select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #D8C8CE;
            border-radius: 7px;
            background: #FFFFFF;
            color: #33262B;
            font-size: 13px;
            box-sizing: border-box;
        }

        .campo input:focus,
        .campo textarea:focus,
        .campo select:focus {
            outline: 2px solid #E8C8D3;
            border-color: #7B1E3A;
        }

        .campo input[readonly] {
            background: #F5F0F2;
            color: #786A70;
            cursor: not-allowed;
        }

        .campo textarea {
            min-height: 95px;
            resize: vertical;
        }

        .ayuda {
            display: block;
            color: #786A70;
            font-size: 11px;
            margin-top: 5px;
        }

        .errores {
            background: #FCEBEC;
            border: 1px solid #E9B8C1;
            color: #842029;
            border-radius: 7px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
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

        .actualizar {
            background: #7B1E3A;
            color: #FFFFFF;
        }

        .actualizar:hover {
            background: #5D142B;
        }

        .cancelar {
            background: #FFFFFF;
            color: #7B1E3A;
        }

        .cancelar:hover {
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

            <h1>Editar materia</h1>

            <p class="descripcion-pagina">
                Modifica la información de la materia registrada.
            </p>

            @if($errors->any())
                <div class="errores">
                    <strong>Revisa los siguientes datos:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('materias.update', $materia->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="campo">
                    <label for="clave">Clave de la materia</label>

                    <input
                        type="text"
                        id="clave"
                        value="{{ $materia->clave }}"
                        readonly>

                    <small class="ayuda">
                        Clave interna generada automáticamente. No se puede modificar.
                    </small>
                </div>

                <div class="campo">
                    <label for="nombre">Nombre de la materia</label>

                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        value="{{ old('nombre', $materia->nombre) }}"
                        maxlength="100"
                        required>
                </div>

<div class="campo">
    <label for="semestre">Semestre</label>

    <select name="semestre" id="semestre">
        <option value="">Pendiente de asignar</option>

        @for($i = 1; $i <= 6; $i++)
            <option
                value="{{ $i }}"
                {{ old('semestre', $materia->semestre) == $i ? 'selected' : '' }}>
                {{ $i }}° semestre
            </option>
        @endfor
    </select>

    <small class="ayuda">
        Puedes asignar o cambiar el semestre cuando tengas
        la información oficial.
    </small>
</div>

                <div class="campo">
                    <label for="descripcion">Descripción (opcional)</label>

                    <textarea
                        name="descripcion"
                        id="descripcion"
                        placeholder="Descripción de la materia">{{ old('descripcion', $materia->descripcion) }}</textarea>
                </div>

                <div class="botones">
                    <button type="submit" class="boton actualizar">
                        Actualizar materia
                    </button>

                    <a
                        href="{{ route('materias.index') }}"
                        class="boton cancelar">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
