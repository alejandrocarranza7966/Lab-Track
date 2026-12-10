
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes | LAB-TRACK</title>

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
            max-width: 1200px;
            margin: auto;
        }

        .back {
            display: inline-block;
            color: #246b80;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: bold;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .summary {
            margin-bottom: 20px;
            color: #526178;
            font-size: 14px;
        }

        .search {
            width: 100%;
            max-width: 380px;
            padding: 12px;
            border: 1px solid #d7dee7;
            border-radius: 7px;
            margin-bottom: 22px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f4;
            text-align: left;
            font-size: 13px;
        }

        th {
            color: #718096;
            background: #f8fafc;
        }

        .count {
            display: inline-block;
            background: #e8f1f5;
            color: #246b80;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #718096;
        }

        @media(max-width: 650px) {
            .panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.clinica') }}" class="back">
        ← Volver al panel
    </a>

    <h1>Pacientes</h1>

    <p class="subtitle">
        Pacientes que tienen órdenes registradas en {{ $clinica->nombre }}.
    </p>

    <div class="panel">

        <p class="summary">
            Total de pacientes: <strong>{{ $pacientes->count() }}</strong>
        </p>

        <input
            type="text"
            id="buscador"
            class="search"
            placeholder="Buscar por nombre, documento o correo..."
        >

        @if($pacientes->isEmpty())

            <div class="empty">
                <h3>No hay pacientes registrados</h3>
                <p>Los pacientes aparecerán aquí cuando tengan órdenes en esta clínica.</p>
            </div>

        @else

            <div class="table-wrapper">

                <table id="tablaPacientes">

                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Documento</th>
                            <th>Correo electrónico</th>
                            <th>Teléfono</th>
                            <th>Órdenes en la clínica</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($pacientes as $paciente)

                            <tr>
                                <td>
                                    {{ $paciente->usuario->nombre ?? '' }}
                                    {{ $paciente->usuario->apellido ?? '' }}
                                </td>

                                <td>
                                    {{ $paciente->documento ?? '—' }}
                                </td>

                                <td>
                                    {{ $paciente->usuario->correo ?? '—' }}
                                </td>

                                <td>
                                    {{ $paciente->usuario->telefono ?? '—' }}
                                </td>

                                <td>
                                    <span class="count">
                                        {{ $paciente->ordenes_clinica_count }}
                                    </span>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</div>

<script>
    document.getElementById('buscador').addEventListener('input', function () {

        const filtro = this.value.toLowerCase();

        document.querySelectorAll('#tablaPacientes tbody tr').forEach(function (fila) {

            fila.style.display = fila.textContent.toLowerCase().includes(filtro)
                ? ''
                : 'none';

        });

    });
</script>

</body>
</html>
