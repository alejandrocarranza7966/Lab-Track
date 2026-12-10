
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LAB-TRACK | Panel del odontólogo</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .od-layout {
            display: flex;
            min-height: 100vh;
            background: #f5f7fb;
        }

        .od-sidebar {
            width: 250px;
            min-width: 250px;
            background: #172b4d;
            color: white;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
        }

        .od-brand {
            padding: 0 12px 30px;
        }

        .od-logo {
            width: 110px;
            max-width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
        }

        .od-brand span {
            color: #55c5b0;
        }

        .od-nav-title {
            color: #9eafc9;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px;
        }

        .od-nav a {
            display: block;
            color: #dce5f3;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .od-nav a:hover,
        .od-nav a.active {
            background: #29466e;
            color: white;
        }

        .od-main {
            flex: 1;
            min-width: 0;
        }

        .od-topbar {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e8edf3;
        }

        .od-content {
            padding: 30px;
        }

        .od-section {
            display: none;
        }

        .od-section.active {
            display: block;
        }

        .od-heading {
            margin-bottom: 25px;
        }

        .od-heading h1 {
            margin: 0 0 7px;
            color: #172b4d;
            font-size: 25px;
        }

        .od-heading p {
            color: #718096;
            margin: 0;
        }

        .od-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .od-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e9edf3;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .od-card h3 {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
            margin: 0 0 12px;
        }

        .od-number {
            color: #172b4d;
            font-size: 28px;
            font-weight: 750;
        }

        .od-panel {
            background: white;
            border-radius: 12px;
            border: 1px solid #e9edf3;
            padding: 22px;
            margin-bottom: 20px;
            overflow-x: auto;
        }

        .od-panel h2 {
            color: #172b4d;
            font-size: 17px;
            margin: 0 0 18px;
        }

        .od-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .od-table th,
        .od-table td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        .od-table th {
            color: #718096;
            font-weight: 600;
        }

        .od-table td {
            color: #344054;
        }

        .od-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #edf2f7;
            color: #475569;
        }

        .od-status.pendiente {
            background: #fff4d6;
            color: #996500;
        }

        .od-status.aprobada {
            background: #dcfce7;
            color: #167443;
        }

        .od-status.rechazada {
            background: #fee2e2;
            color: #b42318;
        }

        .od-empty {
            padding: 25px;
            text-align: center;
            color: #8793a5;
            font-size: 14px;
        }

        .od-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .od-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dff5ef;
            color: #167c68;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .od-mobile-menu {
            display: none;
        }

        @media(max-width: 850px) {
            .od-sidebar {
                width: 210px;
                min-width: 210px;
            }

            .od-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            .od-layout {
                display: block;
            }

            .od-sidebar {
                width: 100%;
                min-width: 0;
                padding: 15px;
            }

            .od-brand {
                padding-bottom: 12px;
            }

            .od-nav {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .od-nav a {
                white-space: nowrap;
                margin: 0;
            }

            .od-nav-title {
                display: none;
            }

            .od-content {
                padding: 18px;
            }

            .od-grid {
                grid-template-columns: 1fr;
            }

            .od-topbar {
                padding: 15px 18px;
            }
        }

        /* Encabezado y botón para crear órdenes */
        .od-heading-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .od-heading-actions .od-heading {
            margin-bottom: 0;
        }

        .od-btn-create {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 20px;
            background: #55c5b0;
            color: #172b4d;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(85, 197, 176, .20);
            transition: all .2s ease;
            cursor: pointer;
        }

        .od-btn-create:hover {
            background: #42b39e;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(85, 197, 176, .30);
        }

        .od-btn-create svg {
            width: 19px;
            height: 19px;
        }

        @media(max-width: 600px) {
            .od-heading-actions {
                align-items: stretch;
            }

            .od-btn-create {
                width: 100%;
            }
        }


        .od-tracking-list {
            display: grid;
            gap: 20px;
        }

        .od-tracking-card {
            background: white;
            border: 1px solid #e9edf3;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .od-tracking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .od-tracking-code {
            color: #172b4d;
            font-size: 17px;
            font-weight: 750;
        }

        .od-tracking-status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 700;
        }

        .od-tracking-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .od-tracking-info p {
            margin: 0;
            color: #718096;
            font-size: 13px;
        }

        .od-tracking-info strong {
            display: block;
            color: #344054;
            margin-top: 5px;
        }

        .od-timeline-title {
            color: #172b4d;
            font-size: 15px;
            font-weight: 700;
            margin: 20px 0;
        }

        .od-timeline {
            position: relative;
            padding-left: 28px;
        }

        .od-timeline-item {
            position: relative;
            padding: 0 0 23px 18px;
            border-left: 2px solid #dce5ed;
        }

        .od-timeline-item:last-child {
            border-left-color: transparent;
            padding-bottom: 0;
        }

        .od-timeline-item::before {
            content: "";
            position: absolute;
            left: -8px;
            top: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #55c5b0;
            border: 2px solid white;
            box-shadow: 0 0 0 2px #55c5b0;
        }

        .od-timeline-item h4 {
            margin: 0 0 5px;
            color: #172b4d;
            font-size: 14px;
        }

        .od-timeline-item small {
            color: #8793a5;
            font-size: 12px;
        }

        .od-timeline-item p {
            margin: 8px 0 0;
            color: #536174;
            font-size: 13px;
            line-height: 1.5;
        }

        .od-tracking-empty {
            background: white;
            border: 1px solid #e9edf3;
            border-radius: 12px;
            padding: 35px 20px;
            text-align: center;
            color: #8793a5;
        }

        @media(max-width: 600px) {
            .od-tracking-info {
                grid-template-columns: 1fr;
            }

            .od-tracking-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="od-layout">

    <aside class="od-sidebar">

        <div class="od-brand">
            <img
                src="{{ asset('lab-track-logo.jpg') }}"
                alt="LAB-TRACK"
                class="od-logo"
            >
        </div>

        <div class="od-nav-title">Menú principal</div>

        <nav class="od-nav">
            <a href="#inicio" class="active" data-section="inicio">⌂ Inicio</a>
            <a href="#clinicas" data-section="clinicas">▣ Mis clínicas</a>
            <a href="#solicitudes" data-section="solicitudes">✉ Solicitudes</a>
            <a href="#ordenes" data-section="ordenes">▤ Mis órdenes</a>
            <a href="#seguimiento" data-section="seguimiento">◷ Seguimiento</a>
            <a href="#perfil" data-section="perfil">◎ Mi perfil</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:25px; padding:0 12px;">
            @csrf
            <button type="submit" style="
                width:100%;
                padding:12px;
                border:none;
                border-radius:8px;
                background:#fee2e2;
                color:#b91c1c;
                font-weight:600;
                cursor:pointer;
                text-align:left;
            ">
                ↪ Cerrar sesión
            </button>
        </form>

    </aside>

    <main class="od-main">

        <header class="od-topbar">

            <div>
                <strong>Panel del odontólogo</strong>
            </div>

            <div class="od-profile">
                <div class="od-avatar">
                    {{ strtoupper(substr($odontologo->usuario->nombre ?? 'O', 0, 1)) }}
                </div>

                <div>
                    <strong>
                        {{ $odontologo->usuario->nombre ?? 'Odontólogo' }}
                        {{ $odontologo->usuario->apellido ?? '' }}
                    </strong>
                    <div style="font-size:12px;color:#718096">
                        Odontólogo
                    </div>
                </div>
            </div>

        </header>

        <div class="od-content">

            @if(session('success'))
                <div style="padding:12px;background:#dcfce7;color:#166534;border-radius:8px;margin-bottom:18px">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="padding:12px;background:#fee2e2;color:#991b1b;border-radius:8px;margin-bottom:18px">
                    {{ session('error') }}
                </div>
            @endif

            <section id="inicio" class="od-section active">

                <div class="od-heading">
                    <h1>¡Bienvenido, {{ $odontologo->usuario->nombre ?? 'odontólogo' }}!</h1>
                    <p>Este es el resumen de tu actividad en LAB-TRACK.</p>
                </div>

                <div class="od-grid">

                    <div class="od-card">
                        <h3>Clínicas vinculadas</h3>
                        <div class="od-number">
                            {{ $clinicasVinculadas->count() }}
                        </div>
                    </div>

                    <div class="od-card">
                        <h3>Solicitudes pendientes</h3>
                        <div class="od-number">
                            {{ $solicitudes->where('estado', 'pendiente')->count() }}
                        </div>
                    </div>

                    <div class="od-card">
                        <h3>Solicitudes registradas</h3>
                        <div class="od-number">
                            {{ $solicitudes->count() }}
                        </div>
                    </div>

                </div>

                <div class="od-panel">
                    <h2>Mis clínicas vinculadas</h2>

                    @forelse($clinicasVinculadas as $clinica)
                        <p>
                            <strong>{{ $clinica->nombre }}</strong>
                            <span class="od-status aprobada">Vinculación activa</span>
                        </p>
                    @empty
                        <div class="od-empty">
                            Todavía no tienes clínicas vinculadas.
                        </div>
                    @endforelse
                </div>

            </section>

            <section id="clinicas" class="od-section">

                <div class="od-heading">
                    <h1>Mis clínicas</h1>
                    <p>Consulta las clínicas con las que tienes una vinculación aprobada.</p>
                </div>

                <div class="od-panel">

                    @forelse($clinicasVinculadas as $clinica)
                        <div style="padding:15px 0;border-bottom:1px solid #edf0f5">
                            <strong>{{ $clinica->nombre }}</strong>
                            <span class="od-status aprobada">Activa</span>
                        </div>
                    @empty
                        <div class="od-empty">
                            No tienes clínicas vinculadas actualmente.
                        </div>
                    @endforelse

                </div>

            </section>

            <section id="solicitudes" class="od-section">

                <div class="od-heading">
                    <h1>Mis solicitudes</h1>
                    <p>Consulta el estado de tus solicitudes de vinculación con las clínicas.</p>
                </div>

                <div class="od-panel">

                    <h2>Historial de solicitudes</h2>

                    @if($solicitudes->isNotEmpty())

                        <table class="od-table">
                            <thead>
                                <tr>
                                    <th>Clínica</th>
                                    <th>Fecha de solicitud</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($solicitudes as $solicitud)
                                    <tr>
                                        <td>{{ $solicitud->clinica->nombre ?? 'Clínica' }}</td>

                                        <td>
                                            {{ $solicitud->fecha_solicitud
                                                ? \Carbon\Carbon::parse($solicitud->fecha_solicitud)->format('d/m/Y')
                                                : '—' }}
                                        </td>

                                        <td>
                                            <span class="od-status {{ $solicitud->estado }}">
                                                {{ ucfirst($solicitud->estado) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @else

                        <div class="od-empty">
                            Aún no has realizado solicitudes de vinculación.
                        </div>

                    @endif

                </div>

                <div class="od-panel">
                    <h2>Clínicas disponibles</h2>

                    @forelse($clinicas as $clinica)

                        @php
                            $solicitudActual = $solicitudes
                                ->where('id_clinica', $clinica->id_clinica)
                                ->sortByDesc('fecha_solicitud')
                                ->first();

                            $puedeSolicitar = !$solicitudActual ||
                                in_array($solicitudActual->estado, ['rechazada', 'retirada']);
                        @endphp

                        <div style="padding:15px 0;border-bottom:1px solid #edf0f5">

                            <strong>{{ $clinica->nombre }}</strong>

                            @if($solicitudActual && $solicitudActual->estado === 'aprobada')
                                <span class="od-status aprobada">Vinculado</span>

                            @elseif($solicitudActual && $solicitudActual->estado === 'pendiente')
                                <span class="od-status pendiente">Solicitud pendiente</span>

                            @elseif($puedeSolicitar)

                                <form
                                    method="POST"
                                    action="{{ route('odontologo.solicitar-vinculacion', $clinica->id_clinica) }}"
                                    style="margin-top:10px"
                                >
                                    @csrf

                                    <button type="submit">
                                        Solicitar vinculación
                                    </button>
                                </form>

                            @endif

                        </div>

                    @empty

                        <div class="od-empty">
                            No hay clínicas disponibles actualmente.
                        </div>

                    @endforelse

                    <p style="font-size:12px;color:#8793a5">
                        Próximamente podrás enviar solicitudes de vinculación desde esta sección.
                    </p>
                </div>

            </section>

            <section id="ordenes" class="od-section">

                <div class="od-heading-actions">
                    <div class="od-heading">
                        <h1>Mis órdenes</h1>
                        <p>Consulta las órdenes de prótesis que tienes asignadas.</p>
                    </div>

                    <a href="{{ url('/odontologo/ordenes/crear') }}" class="od-btn-create">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                            <path d="M12 18v-6"/>
                            <path d="M9 15h6"/>
                        </svg>
                        Crear nueva orden
                    </a>
                </div>

                <div class="od-grid">
                    <div class="od-card">
                        <h3>Total de órdenes</h3>
                        <div class="od-number">{{ $ordenes->count() }}</div>
                    </div>

                    <div class="od-card">
                        <h3>Órdenes pendientes</h3>
                        <div class="od-number">
                            {{ $ordenes->filter(fn($orden) => strtolower($orden->estado->nombre ?? '') === 'pendiente')->count() }}
                        </div>
                    </div>

                    <div class="od-card">
                        <h3>Órdenes finalizadas</h3>
                        <div class="od-number">
                            {{ $ordenes->filter(fn($orden) => strtolower($orden->estado->nombre ?? '') === 'finalizada')->count() }}
                        </div>
                    </div>
                </div>

                <div class="od-panel">

                    <h2>Listado de órdenes</h2>

                    @if($ordenes->isNotEmpty())

                        <table class="od-table">

                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Paciente</th>
                                    <th>Clínica</th>
                                    <th>Tipo de prótesis</th>
                                    <th>Ingreso</th>
                                    <th>Entrega estimada</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($ordenes as $orden)

                                    <tr>
                                        <td>{{ $orden->codigo }}</td>

                                        <td>
                                            {{ $orden->paciente->usuario->nombre ?? '—' }}
                                            {{ $orden->paciente->usuario->apellido ?? '' }}
                                        </td>

                                        <td>{{ $orden->clinica->nombre ?? '—' }}</td>

                                        <td>{{ $orden->tipoProtesis->nombre ?? '—' }}</td>

                                        <td>
                                            {{ $orden->fecha_ingreso
                                                ? $orden->fecha_ingreso->format('d/m/Y')
                                                : '—' }}
                                        </td>

                                        <td>
                                            {{ $orden->fecha_entrega_estimada
                                                ? $orden->fecha_entrega_estimada->format('d/m/Y')
                                                : '—' }}
                                        </td>

                                        <td>
                                            <span class="od-status">
                                                {{ $orden->estado->nombre ?? 'Sin estado' }}
                                            </span>
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>

                        </table>

                    @else

                        <div class="od-empty">
                            Actualmente no tienes órdenes asignadas.
                        </div>

                    @endif

                </div>

            </section>  
            <section id="seguimiento" class="od-section">

                <div class="od-heading">
                    <h1>Seguimiento de trabajos</h1>
                    <p>
                        Consulta el avance, los estados y las actualizaciones
                        de tus órdenes.
                    </p>
                </div>

                @if($ordenes->isNotEmpty())

                    <div class="od-tracking-list">

                        @foreach($ordenes as $orden)

                            <div class="od-tracking-card">

                                <div class="od-tracking-header">

                                    <div class="od-tracking-code">
                                        Orden {{ $orden->codigo }}
                                    </div>

                                    <span class="od-tracking-status">
                                        {{ $orden->estado->nombre ?? 'Sin estado' }}
                                    </span>

                                </div>

                                <div class="od-tracking-info">

                                    <p>
                                        Paciente:
                                        <strong>
                                            {{ $orden->paciente->usuario->nombre ?? 'No disponible' }}
                                            {{ $orden->paciente->usuario->apellido ?? '' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Clínica:
                                        <strong>
                                            {{ $orden->clinica->nombre ?? 'No disponible' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Tipo de prótesis:
                                        <strong>
                                            {{ $orden->tipoProtesis->nombre ?? 'No especificado' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Fecha de ingreso:
                                        <strong>
                                            {{ $orden->fecha_ingreso
                                                ? $orden->fecha_ingreso->format('d/m/Y')
                                                : '—' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Entrega estimada:
                                        <strong>
                                            {{ $orden->fecha_entrega_estimada
                                                ? $orden->fecha_entrega_estimada->format('d/m/Y')
                                                : '—' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Laboratorio:
                                        <strong>
                                            {{ $orden->laboratorio->nombre ?? 'No especificado' }}
                                        </strong>
                                    </p>

                                </div>

                                <h3 class="od-timeline-title">
                                    Historial de actualizaciones
                                </h3>

                                @if($orden->historiales->isNotEmpty())

                                    <div class="od-timeline">

                                        @foreach($orden->historiales->sortBy('fecha_cambio') as $registro)

                                            <div class="od-timeline-item">

                                                <h4>
                                                    {{ $registro->estado->nombre ?? 'Actualización de orden' }}
                                                </h4>

                                                <small>
                                                    {{ $registro->fecha_cambio
                                                        ? \Carbon\Carbon::parse($registro->fecha_cambio)->format('d/m/Y - h:i A')
                                                        : 'Fecha no disponible' }}
                                                </small>

                                                @if($registro->usuario)
                                                    <p>
                                                        Actualizado por:
                                                        {{ $registro->usuario->nombre ?? 'Usuario' }}
                                                        {{ $registro->usuario->apellido ?? '' }}
                                                    </p>
                                                @endif

                                                @if($registro->observacion)
                                                    <p>
                                                        {{ $registro->observacion }}
                                                    </p>
                                                @endif

                                            </div>

                                        @endforeach

                                    </div>

                                @else

                                    <div class="od-empty">
                                        Esta orden todavía no tiene actualizaciones registradas.
                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="od-tracking-empty">
                        <h3>No tienes trabajos para consultar</h3>
                        <p>
                            Cuando registres una orden, aquí podrás consultar
                            su avance y las actualizaciones de la clínica.
                        </p>
                    </div>

                @endif

            </section>


            <section id="notificaciones" class="od-section">

                <div class="od-heading">
                    <h1>Notificaciones</h1>
                    <p>Mantente informado sobre tus solicitudes y órdenes.</p>
                </div>

                <div class="od-panel">
                    <div class="od-empty">
                        No hay notificaciones para mostrar.
                    </div>
                </div>

            </section>

            <section id="perfil" class="od-section">

                <div class="od-heading">
                    <h1>Mi perfil</h1>
                    <p>Consulta tu información personal y profesional.</p>
                </div>

                <div class="od-panel">

                    <h2>Información personal</h2>

                    <p>
                        <strong>Nombre:</strong>
                        {{ $odontologo->usuario->nombre ?? '—' }}
                        {{ $odontologo->usuario->apellido ?? '' }}
                    </p>

                    <p>
                        <strong>Documento:</strong>
                        {{ $odontologo->documento ?? '—' }}
                    </p>

                    <p>
                        <strong>Especialidad:</strong>
                        {{ $odontologo->especialidad ?? 'No registrada' }}
                    </p>

                </div>

            </section>

        </div>

    </main>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const links = document.querySelectorAll('[data-section]');
        const sections = document.querySelectorAll('.od-section');

        links.forEach(function (link) {

            link.addEventListener('click', function (event) {

                event.preventDefault();

                const target = this.dataset.section;

                sections.forEach(function (section) {
                    section.classList.toggle(
                        'active',
                        section.id === target
                    );
                });

                links.forEach(function (item) {
                    item.classList.toggle(
                        'active',
                        item === link
                    );
                });

            });

        });

    });
</script>

</body>
</html>
