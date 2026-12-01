
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB-TRACK | Odontólogos</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f8fc;
            font-family: 'Inter', sans-serif;
            color: #172033;
        }

        .page {
            max-width: 1200px;
            margin: auto;
            padding: 35px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            color: #08085b;
            font-size: 27px;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #526178;
            font-size: 13px;
            margin: 0;
        }

        .back {
            text-decoration: none;
            color: #0875e1;
            font-size: 13px;
            font-weight: 700;
        }

        .section {
            background: white;
            border: 1px solid #e4eaf2;
            border-radius: 15px;
            padding: 24px;
            margin-bottom: 25px;
            box-shadow: 0 8px 24px rgba(25,43,75,.04);
        }

        .section h2 {
            color: #08085b;
            font-size: 17px;
            margin: 0 0 8px;
        }

        .section-description {
            color: #526178;
            font-size: 12px;
            margin: 0 0 22px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            background: #f5f8fc;
            color: #526178;
            font-size: 11px;
            padding: 14px;
        }

        td {
            padding: 16px 14px;
            border-bottom: 1px solid #e4eaf2;
            font-size: 12px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .name {
            color: #172033;
            font-weight: 700;
        }

        .muted {
            color: #526178;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #526178;
            font-size: 13px;
        }

        .count {
            display: inline-block;
            background: #edf5ff;
            color: #0875e1;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-left: 7px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-action {
            border: none;
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .btn-approve {
            background: #e7f8ee;
            color: #16834a;
        }

        .btn-reject {
            background: #fff0f0;
            color: #d13b3b;
        }

        .btn-remove {
            background: #fff0f0;
            color: #d13b3b;
        }

        .btn-action:hover {
            opacity: .8;
        }

        .action-form {
            display: inline;
        }


        @media(max-width: 650px) {
            .page { padding: 22px 15px; }
            .top { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 22px; }
            .section { padding: 17px; }
        }
    </style>
</head>

<body>

<div class="page">

    <header class="top">
        <div>
            <h1>Gestión de odontólogos</h1>
            <p class="subtitle">
                Administra las solicitudes y vinculaciones de tu clínica:
                {{ $clinica->nombre }}
            </p>
        </div>

        <a href="{{ route('admin.clinica') }}" class="back">
            ← Volver al resumen
        </a>
    </header>

    <section class="section">

        <h2>
            Solicitudes pendientes
            <span class="count">{{ $solicitudes->count() }}</span>
        </h2>

        <p class="section-description">
            Odontólogos que desean vincularse a tu clínica.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Odontólogo</th>
                        <th>Documento</th>
                        <th>Especialidad</th>
                        <th>Correo electrónico</th>
                        <th>Fecha de solicitud</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($solicitudes as $solicitud)
                        <tr>
                            <td class="name">
                                {{ $solicitud->odontologo->usuario->nombre ?? '' }}
                                {{ $solicitud->odontologo->usuario->apellido ?? '' }}
                            </td>

                            <td>
                                {{ $solicitud->odontologo->documento ?? 'No registrado' }}
                            </td>

                            <td>
                                {{ $solicitud->odontologo->especialidad ?? 'No registrada' }}
                            </td>

                            <td>
                                {{ $solicitud->odontologo->usuario->correo ?? 'No registrado' }}
                            </td>

                            <td>
                                {{ $solicitud->fecha_solicitud?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <div class="actions">

                                    <form class="action-form"
                                        action="{{ route('admin.clinica.odontologos.aprobar', $solicitud->id_solicitud) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-approve">
                                            Aprobar
                                        </button>
                                    </form>

                                    <form class="action-form"
                                        action="{{ route('admin.clinica.odontologos.rechazar', $solicitud->id_solicitud) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-reject">
                                            Rechazar
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                No tienes solicitudes pendientes por el momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <section class="section">

        <h2>
            Odontólogos vinculados
            <span class="count">{{ $odontologos->count() }}</span>
        </h2>

        <p class="section-description">
            Profesionales que ya pertenecen a tu clínica.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Odontólogo</th>
                        <th>Documento</th>
                        <th>Especialidad</th>
                        <th>Correo electrónico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($odontologos as $odontologo)
                        <tr>
                            <td class="name">
                                {{ $odontologo->usuario->nombre ?? '' }}
                                {{ $odontologo->usuario->apellido ?? '' }}
                            </td>

                            <td>
                                {{ $odontologo->documento ?? 'No registrado' }}
                            </td>

                            <td>
                                {{ $odontologo->especialidad ?? 'No registrada' }}
                            </td>

                            <td>
                                {{ $odontologo->usuario->correo ?? 'No registrado' }}
                            </td>

                            <td>
                                <form class="action-form"
                                    action="{{ route('admin.clinica.odontologos.retirar', $odontologo->pivot->id_solicitud) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Estás seguro de retirar este odontólogo de tu clínica?');">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-action btn-remove">
                                        Retirar vínculo
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Todavía no tienes odontólogos vinculados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>

</body>
</html>

