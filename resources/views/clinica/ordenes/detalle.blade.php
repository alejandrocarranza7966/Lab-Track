
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de orden | LAB-TRACK</title>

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
            padding: 30px 20px;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .back {
            display: inline-block;
            color: #246b80;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 7px;
        }

        .muted {
            color: #718096;
        }

        .status {
            background: #e5f1f5;
            color: #246b80;
            padding: 9px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        h2 {
            font-size: 18px;
            margin-bottom: 22px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .label {
            display: block;
            font-size: 12px;
            color: #718096;
            margin-bottom: 7px;
        }

        .value {
            font-size: 15px;
            font-weight: bold;
        }

        .description {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf0f4;
        }

        .timeline {
            border-left: 2px solid #dce6eb;
            margin-left: 8px;
            padding-left: 24px;
        }

        .event {
            position: relative;
            padding-bottom: 27px;
        }

        .event:last-child {
            padding-bottom: 0;
        }

        .event::before {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #246b80;
            left: -31px;
            top: 3px;
        }

        .event h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .event p {
            font-size: 13px;
            color: #718096;
            margin-bottom: 5px;
        }

        .empty {
            color: #718096;
            font-size: 14px;
        }

        @media(max-width: 600px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <a href="{{ route('admin.clinica.ordenes') }}" class="back">
        ← Volver a las órdenes
    </a>

    <div class="header">
        <div>
            <h1>Orden {{ $orden->codigo }}</h1>
            <p class="muted">Detalle y seguimiento de la orden</p>
        </div>

        <span class="status">
            {{ $orden->estado->nombre ?? 'Sin estado' }}
        </span>
    </div>

    <div class="card">
        <h2>Información general</h2>

        <div class="grid">
            <div>
                <span class="label">Paciente</span>
                <span class="value">
                    {{ $orden->paciente->usuario->nombre ?? '' }}
                    {{ $orden->paciente->usuario->apellido ?? '' }}
                </span>
            </div>

            <div>
                <span class="label">Documento</span>
                <span class="value">
                    {{ $orden->paciente->documento ?? '—' }}
                </span>
            </div>

            <div>
                <span class="label">Odontólogo</span>
                <span class="value">
                    {{ $orden->odontologo->usuario->nombre ?? '' }}
                    {{ $orden->odontologo->usuario->apellido ?? '' }}
                </span>
            </div>

            <div>
                <span class="label">Tipo de prótesis</span>
                <span class="value">
                    {{ $orden->tipoProtesis->nombre ?? '—' }}
                </span>
            </div>

            <div>
                <span class="label">Laboratorio</span>
                <span class="value">
                    {{ $orden->laboratorio->nombre ?? '—' }}
                </span>
            </div>

            <div>
                <span class="label">Fecha de ingreso</span>
                <span class="value">
                    {{ $orden->fecha_ingreso
                        ? \Carbon\Carbon::parse($orden->fecha_ingreso)->format('d/m/Y H:i')
                        : '—' }}
                </span>
            </div>

            <div>
                <span class="label">Entrega estimada</span>
                <span class="value">
                    {{ $orden->fecha_entrega_estimada
                        ? \Carbon\Carbon::parse($orden->fecha_entrega_estimada)->format('d/m/Y')
                        : '—' }}
                </span>
            </div>
        </div>

        <div class="description">
            <span class="label">Especificaciones</span>
            <p>{{ $orden->especificaciones ?: 'Sin especificaciones adicionales.' }}</p>
        </div>
    </div>
    <div class="card">
    <h2>Actualizar estado de la orden</h2>

    @if(session('success'))
        <p style="color:green; margin-bottom:15px;">
            {{ session('success') }}
        </p>
    @endif

    <form method="POST"
          action="{{ route('admin.clinica.ordenes.estado', $orden->id_orden) }}">

        @csrf
        @method('PATCH')

        <label for="id_estado">Nuevo estado</label>

        <select name="id_estado" id="id_estado" required
                style="display:block;width:100%;padding:12px;margin:10px 0 18px;">
            @foreach($estados as $estado)
                <option value="{{ $estado->id_estado }}"
                    @selected($orden->id_estado == $estado->id_estado)>
                    {{ $estado->nombre }}
                </option>
            @endforeach
        </select>

        <label for="observacion">Observación</label>

        <textarea name="observacion" id="observacion"
                  placeholder="Describe el avance de la orden..."
                  style="display:block;width:100%;padding:12px;margin:10px 0 18px;"></textarea>

        <button type="submit"
                style="background:#246b80;color:white;padding:12px 20px;border:0;border-radius:7px;cursor:pointer;">
            Guardar cambio
        </button>
    </form>
</div>
    <div class="card">
        <h2>Historial de seguimiento</h2>

        @forelse($historial as $evento)
            <div class="timeline">
                <div class="event">
                    <h3>{{ $evento->estado->nombre ?? 'Cambio de estado' }}</h3>

                    <p>
                        {{ $evento->fecha_cambio
                            ? \Carbon\Carbon::parse($evento->fecha_cambio)->format('d/m/Y H:i')
                            : 'Fecha no disponible' }}
                    </p>

                    <p>
                        Responsable:
                        {{ $evento->usuario->nombre ?? 'Usuario' }}
                        {{ $evento->usuario->apellido ?? '' }}
                    </p>

                    @if($evento->observacion)
                        <p>Observación: {{ $evento->observacion }}</p>
                    @endif
                </div>
            </div>
        @empty
            <p class="empty">
                Todavía no hay movimientos registrados para esta orden.
            </p>
        @endforelse
    </div>

</div>
</body>
</html>
