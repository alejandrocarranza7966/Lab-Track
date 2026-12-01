
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Órdenes | LAB-TRACK</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #718096;
        }

        .btn {
            background: #246b80;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            white-space: nowrap;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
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
            min-width: 850px;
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

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e8f1f5;
            color: #246b80;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #718096;
        }

        @media(max-width: 650px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
            }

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

    <div class="header">
        <div>
            <h1>Órdenes de trabajo</h1>
            <p class="subtitle">
                Gestión y seguimiento de las órdenes de {{ $clinica->nombre }}.
            </p>
        </div>

        <a href="{{ route('admin.clinica.ordenes.crear') }}" class="btn">
            + Nueva orden
        </a>
    </div>

    <div class="panel">

        <input
            type="text"
            id="buscador"
            class="search"
            placeholder="Buscar por código, paciente o laboratorio..."
        >

        @if($ordenes->isEmpty())

            <div class="empty">
                <h3>No hay órdenes registradas</h3>
                <p>Cuando registres una orden, aparecerá aquí.</p>
            </div>

        @else

            <div class="table-wrapper">
                <table id="tablaOrdenes">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Paciente</th>
                            <th>Odontólogo</th>
                            <th>Prótesis</th>
                            <th>Laboratorio</th>
                            <th>Estado</th>
                            <th>Entrega estimada</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($ordenes as $orden)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.clinica.ordenes.detalle', $orden->id_orden) }}"
                                       style="color:#246b80;font-weight:bold;text-decoration:none;">
                                        {{ $orden->codigo }}
                                    </a>
                                </td>

                                <td>
                                    {{ $orden->paciente->usuario->nombre ?? '' }}
                                    {{ $orden->paciente->usuario->apellido ?? '' }}
                                </td>

                                <td>
                                    {{ $orden->odontologo->usuario->nombre ?? '' }}
                                    {{ $orden->odontologo->usuario->apellido ?? '' }}
                                </td>

                                <td>{{ $orden->tipoProtesis->nombre ?? '—' }}</td>

                                <td>{{ $orden->laboratorio->nombre ?? '—' }}</td>

                                <td>
                                    <span class="status">
                                        {{ $orden->estado->nombre ?? 'Sin estado' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $orden->fecha_entrega_estimada
                                        ? \Carbon\Carbon::parse($orden->fecha_entrega_estimada)->format('d/m/Y')
                                        : '—' }}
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

        document.querySelectorAll('#tablaOrdenes tbody tr').forEach(function (fila) {
            fila.style.display = fila.textContent.toLowerCase().includes(filtro)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>
