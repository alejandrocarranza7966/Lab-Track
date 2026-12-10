
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crear orden | LAB-TRACK</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #263445;
            padding: 35px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #246b80;
            text-decoration: none;
            font-weight: bold;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d7dee7;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #246b80;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-cancel {
            background: #edf0f4;
            color: #455468;
        }

        .btn-save {
            background: #246b80;
            color: white;
        }

        .alert {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
            background: #fff0ef;
            color: #a93226;
        }

        .alert-success {
            background: #eaf7ef;
            color: #216e39;
        }

        select:disabled {
            background: #f0f2f5;
            cursor: not-allowed;
        }

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .form-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('odontologo') }}" class="back">
        ← Volver al panel
    </a>

    <div class="form-card">

        <h1>Registrar nueva orden</h1>

        <p class="subtitle">
            Completa los datos para crear una orden de prótesis dental.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert">
                <strong>Revisa los siguientes campos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('odontologo.ordenes.store') }}">
            @csrf

            <div class="form-grid">

                <div class="field full">
                    <label for="id_paciente">Paciente</label>

                    <select name="id_paciente" id="id_paciente" required>
                        <option value="">Selecciona un paciente</option>

                        @foreach ($pacientes as $paciente)
                            <option
                                value="{{ $paciente->id_paciente }}"
                                @selected(old('id_paciente') == $paciente->id_paciente)
                            >
                                {{ $paciente->usuario->nombre }}
                                {{ $paciente->usuario->apellido }}
                                — {{ $paciente->documento }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label for="id_clinica">Clínica</label>

                    <select name="id_clinica" id="id_clinica" required>
                        <option value="">Selecciona una clínica</option>

                        @foreach ($clinicas as $clinica)
                            <option
                                value="{{ $clinica->id_clinica }}"
                                @selected(old('id_clinica') == $clinica->id_clinica)
                            >
                                {{ $clinica->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="id_protesis">Tipo de prótesis</label>

                    <select name="id_protesis" id="id_protesis" required>
                        <option value="">Selecciona el tipo</option>

                        @foreach ($tiposProtesis as $tipo)
                            <option
                                value="{{ $tipo->id_protesis }}"
                                @selected(old('id_protesis') == $tipo->id_protesis)
                            >
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="id_laboratorio">Laboratorio</label>

                    <select
                        name="id_laboratorio"
                        id="id_laboratorio"
                        required
                        disabled
                    >
                        <option value="">Primero selecciona una clínica</option>
                    </select>

                    <span id="mensaje-laboratorio" class="error"></span>
                </div>

                <div class="field full">
                    <label for="fecha_entrega_estimada">
                        Fecha estimada de entrega
                    </label>

                    <input
                        type="date"
                        name="fecha_entrega_estimada"
                        id="fecha_entrega_estimada"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('fecha_entrega_estimada') }}"
                        required
                    >
                </div>

                <div class="field full">
                    <label for="especificaciones">
                        Especificaciones de la orden
                    </label>

                    <textarea
                        name="especificaciones"
                        id="especificaciones"
                        placeholder="Describe el trabajo, materiales, colores u otras indicaciones..."
                    >{{ old('especificaciones') }}</textarea>
                </div>

            </div>

            <div class="actions">

                <a href="{{ route('odontologo') }}" class="btn btn-cancel">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-save">
                    Registrar orden
                </button>

            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const clinicaSelect = document.getElementById('id_clinica');
    const laboratorioSelect = document.getElementById('id_laboratorio');
    const mensaje = document.getElementById('mensaje-laboratorio');

    const laboratorioAnterior = @json(old('id_laboratorio'));

    const urlBase = @json(
        route('odontologo.clinicas.laboratorios', ['id' => '__ID__'])
    );

    async function cargarLaboratorios(idClinica) {

        laboratorioSelect.innerHTML =
            '<option value="">Cargando laboratorios...</option>';

        laboratorioSelect.disabled = true;
        mensaje.textContent = '';

        if (!idClinica) {
            laboratorioSelect.innerHTML =
                '<option value="">Primero selecciona una clínica</option>';
            return;
        }

        try {
            const url = urlBase.replace('__ID__', encodeURIComponent(idClinica));

            const respuesta = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!respuesta.ok) {
                throw new Error('No fue posible consultar los laboratorios.');
            }

            const laboratorios = await respuesta.json();

            laboratorioSelect.innerHTML =
                '<option value="">Selecciona un laboratorio</option>';

            if (laboratorios.length === 0) {
                laboratorioSelect.innerHTML =
                    '<option value="">No hay laboratorios asociados</option>';

                mensaje.textContent =
                    'Esta clínica no tiene laboratorios asociados.';

                return;
            }

            laboratorios.forEach(function (laboratorio) {

                const opcion = document.createElement('option');

                opcion.value = laboratorio.id_laboratorio;
                opcion.textContent = laboratorio.nombre;

                if (
                    laboratorioAnterior &&
                    laboratorioAnterior == laboratorio.id_laboratorio
                ) {
                    opcion.selected = true;
                }

                laboratorioSelect.appendChild(opcion);
            });

            laboratorioSelect.disabled = false;

        } catch (error) {

            laboratorioSelect.innerHTML =
                '<option value="">Error al cargar laboratorios</option>';

            mensaje.textContent = error.message;
        }
    }

    clinicaSelect.addEventListener('change', function () {
        cargarLaboratorios(this.value);
    });

    if (clinicaSelect.value) {
        cargarLaboratorios(clinicaSelect.value);
    }
});
</script>

</body>
</html>
