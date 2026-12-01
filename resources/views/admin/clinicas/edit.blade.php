
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar clínica | LAB-TRACK</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .edit-container {
            max-width: 750px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border: 1px solid #e4eaf2;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(8, 8, 91, .05);
        }

        .edit-container h1 {
            color: #08085b;
            font-size: 24px;
            margin-top: 0;
        }

        .edit-container p {
            color: #64748b;
            font-size: 14px;
        }

        .edit-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 25px;
        }

        .edit-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .edit-field label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .edit-field input {
            padding: 12px;
            border: 1px solid #dbe3ed;
            border-radius: 9px;
            font-size: 14px;
        }

        .edit-actions {
            grid-column: 1 / -1;
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .edit-button {
            padding: 12px 20px;
            background: #08085b;
            color: white;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
        }

        .edit-cancel {
            padding: 12px 20px;
            background: #eaf0f7;
            color: #334155;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
        }

        .edit-error {
            color: #dc2626;
            font-size: 12px;
        }

        @media(max-width: 600px) {
            .edit-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <main class="edit-container">

        <h1>Editar clínica</h1>

        <p>Modifica la información de la clínica seleccionada.</p>

        @if ($errors->any())
            <div style="background:#fee2e2; color:#991b1b; padding:14px; border-radius:9px; margin-top:15px;">
                <strong>Revisa los siguientes datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="edit-form"
            method="POST"
            action="{{ route('admin.clinicas.update', $clinica->id_clinica) }}">

            @csrf
            @method('PUT')

            <div class="edit-field">
                <label for="nombre">Nombre de la clínica</label>
                <input type="text" id="nombre" name="nombre"
                    value="{{ old('nombre', $clinica->nombre) }}" required>
            </div>

            <div class="edit-field">
                <label for="nit">NIT</label>
                <input type="text" id="nit" name="nit"
                    value="{{ old('nit', $clinica->nit) }}" required>
            </div>

            <div class="edit-field">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion"
                    value="{{ old('direccion', $clinica->direccion) }}" required>
            </div>

            <div class="edit-field">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono"
                    value="{{ old('telefono', $clinica->telefono) }}" required>
            </div>

            <div class="edit-actions">
                <button type="submit" class="edit-button">
                    Guardar cambios
                </button>

                <a href="{{ route('admin.general') }}" class="edit-cancel">
                    Cancelar
                </a>
            </div>

        </form>

    </main>

</body>
</html>
