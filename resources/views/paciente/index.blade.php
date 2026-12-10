```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LAB-TRACK | Portal del paciente</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #173c57;
            --primary-light: #285b7c;
            --accent: #18a6a6;
            --background: #f3f7fa;
            --text: #263445;
            --muted: #8291a1;
            --border: #e8eef3;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #173c57, #102f46);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            width: 175px;
            max-width: 100%;
            margin: 0 auto 42px;
            display: block;
            border-radius: 9px;
        }

        .menu-label {
            font-size: 11px;
            color: #9eb9ca;
            margin: 0 12px 15px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 700;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar nav a {
            color: #d9e6ed;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: .2s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #285b7c;
            color: white;
        }

        .nav-icon {
            font-size: 18px;
            width: 23px;
            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .help-card {
            background: #ffffff12;
            border: 1px solid #ffffff20;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .help-card strong {
            font-size: 13px;
            display: block;
            margin-bottom: 7px;
        }

        .help-card p {
            color: #c3d4df;
            font-size: 11px;
            line-height: 1.5;
        }

        .logout button {
            width: 100%;
            border: 1px solid #7797ad;
            color: white;
            background: transparent;
            padding: 13px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            transition: .2s;
        }

        .logout button:hover {
            background: #ffffff18;
        }

        /* CONTENIDO */

        .main {
            flex: 1;
            min-width: 0;
            padding: 35px 40px;
            max-width: 1600px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
        }

        .eyebrow {
            color: var(--accent);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .topbar h1 {
            font-size: 28px;
            color: var(--primary);
            font-weight: 700;
        }

        .welcome {
            color: var(--muted);
            margin-top: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .profile-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 16px;
            border-radius: 12px;
            box-shadow: 0 3px 14px #172b3d0a;
        }

        .avatar {
            width: 42px;
            height: 42px;
            background: #dff3f2;
            color: #168c8c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
        }

        .profile-badge strong {
            display: block;
            color: var(--primary);
            font-size: 13px;
        }

        .profile-badge small {
            color: var(--muted);
            font-size: 11px;
        }

        .section-title {
            font-size: 19px;
            color: var(--primary);
            margin: 34px 0 17px;
            font-weight: 700;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 18px;
        }

        /* NAVEGACIÓN ENTRE SECCIONES */

        .content-section {
            display: none;
        }

        .content-section.active-section {
            display: block;
        }

        #inicio.active-section {
            display: flex;
        }

        /* ESTADÍSTICAS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 3px 14px #172b3d0a;
            border: 1px solid #edf1f5;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover,
        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px #172b3d12;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .stat-card span {
            color: var(--muted);
            font-size: 13px;
            font-weight: 500;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .icon-blue {
            background: #e9f2f8;
        }

        .icon-orange {
            background: #fff3e5;
        }

        .icon-green {
            background: #e6f6ef;
        }

        .stat-card strong {
            font-size: 32px;
            color: var(--primary);
            display: block;
        }

        /* ÓRDENES */

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .order-card {
            background: white;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 3px 14px #172b3d0a;
            border: 1px solid #edf1f5;
            transition: .2s;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--border);
        }

        .order-label {
            color: var(--muted);
            font-size: 11px;
            display: block;
            margin-bottom: 5px;
        }

        .order-code {
            color: var(--primary);
            font-size: 16px;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #edf2f6;
            color: #52687a;
            text-align: center;
        }

        .status-pendiente {
            background: #fff3df;
            color: #b7791f;
        }

        .status-proceso {
            background: #e8f2fb;
            color: #28618c;
        }

        .status-finalizada {
            background: #e5f5ed;
            color: #23805a;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px 12px;
        }

        .info-item span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-item strong {
            color: #34485a;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .specifications {
            margin-top: 18px;
            padding: 13px;
            background: #f6f9fb;
            border-radius: 9px;
        }

        .specifications span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 6px;
        }

        .specifications p {
            color: #526477;
            font-size: 13px;
            line-height: 1.5;
        }

        .empty {
            background: white;
            padding: 45px 25px;
            border-radius: 14px;
            color: var(--muted);
            text-align: center;
            grid-column: 1 / -1;
            border: 1px dashed #cbd8e2;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 13px;
        }

        .empty h3 {
            color: var(--primary);
            margin-bottom: 9px;
            font-size: 16px;
        }

        .empty p {
            font-size: 13px;
            line-height: 1.5;
        }

        /* SEGUIMIENTO DE ÓRDENES */

        .order-tracking {
            margin-top: 20px;
            border-top: 1px solid #e8edf2;
            padding-top: 15px;
        }

        .order-tracking details summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            list-style: none;
            color: #245b80;
            font-weight: 600;
            font-size: 14px;
        }

        .order-tracking details summary::-webkit-details-marker {
            display: none;
        }

        .order-tracking details summary::after {
            content: "＋";
            font-size: 18px;
            color: #245b80;
        }

        .order-tracking details[open] summary::after {
            content: "−";
        }

        .tracking-count {
            margin-left: auto;
            color: #718096;
            font-size: 12px;
            font-weight: 500;
        }

        .tracking-content {
            margin-top: 20px;
            padding-left: 8px;
        }

        .tracking-item {
            position: relative;
            display: flex;
            gap: 14px;
            padding-bottom: 22px;
        }

        .tracking-item:not(:last-child)::before {
            content: "";
            position: absolute;
            left: 5px;
            top: 13px;
            bottom: 0;
            width: 2px;
            background: #dce6ee;
        }

        .tracking-marker {
            width: 12px;
            height: 12px;
            min-width: 12px;
            margin-top: 3px;
            border-radius: 50%;
            background: #3182ce;
            position: relative;
            z-index: 1;
        }

        .tracking-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .tracking-details strong {
            color: #263849;
            font-size: 14px;
        }

        .tracking-date {
            color: #718096;
            font-size: 12px;
        }

        .tracking-details p {
            margin: 3px 0 0;
            color: #536273;
            font-size: 13px;
            line-height: 1.5;
        }

        .tracking-empty {
            color: #718096;
            font-size: 13px;
            padding: 10px 0;
        }

        /* PERFIL */

        .panel {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 14px #172b3d0a;
            border: 1px solid #edf1f5;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .profile-field {
            padding: 13px 0;
            border-bottom: 1px solid var(--border);
        }

        .profile-field:last-child {
            border-bottom: none;
        }

        .profile-field span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .profile-field strong {
            font-size: 14px;
            color: var(--primary);
            overflow-wrap: anywhere;
        }

        .footer {
            color: #9aa7b3;
            font-size: 11px;
            text-align: center;
            padding: 40px 0 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 1050px) {
            .main {
                padding: 28px 24px;
            }

            .orders-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 210px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .logo {
                width: 140px;
                margin-bottom: 20px;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 5px;
            }

            .sidebar nav a {
                padding: 11px 5px;
                justify-content: center;
                flex-direction: column;
                gap: 5px;
                font-size: 11px;
                text-align: center;
            }

            .nav-icon {
                font-size: 17px;
            }

            .menu-label,
            .help-card {
                display: none;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main {
                padding: 25px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar h1 {
                font-size: 24px;
            }

            .profile-badge {
                width: 100%;
            }

            .profile-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .order-info {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

@php
    $nombre = $paciente->usuario->nombre ?? '';
    $apellido = $paciente->usuario->apellido ?? '';

    $iniciales = mb_strtoupper(
        mb_substr($nombre, 0, 1) . mb_substr($apellido, 0, 1)
    );

    $totalOrdenes = $ordenes->count();

    $ordenesPendientes = $ordenes->filter(function ($orden) {
        return strtolower($orden->estado->nombre ?? '') === 'pendiente';
    })->count();

    $ordenesFinalizadas = $ordenes->filter(function ($orden) {
        return in_array(
            strtolower($orden->estado->nombre ?? ''),
            ['entregada', 'finalizada', 'completada']
        );
    })->count();
@endphp

<div class="layout">

    <!-- MENÚ LATERAL -->

    <aside class="sidebar">

        <img src="{{ asset('lab-track-logo.jpg') }}" alt="LAB-TRACK" class="logo">

        <p class="menu-label">Menú principal</p>

        <nav>
            <a href="#inicio" class="active" data-section="inicio">
                <span class="nav-icon">⌂</span>
                Inicio
            </a>

            <a href="#ordenes" data-section="ordenes">
                <span class="nav-icon">▤</span>
                Mis órdenes
            </a>

            <a href="#perfil" data-section="perfil">
                <span class="nav-icon">♙</span>
                Mi perfil
            </a>
        </nav>

        <div class="sidebar-bottom">

            <div class="help-card">
                <strong>Tu seguimiento dental</strong>
                <p>
                    Consulta aquí el estado y la información
                    de tus órdenes de prótesis dentales.
                </p>
            </div>

            <div class="logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">↪ &nbsp; Cerrar sesión</button>
                </form>
            </div>

        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="main">

        <!-- INICIO: SALUDO -->

        <header class="topbar content-section active-section" id="inicio">

            <div>
                <p class="eyebrow">Portal del paciente</p>

                <h1>¡Hola, {{ $nombre }}!</h1>

                <p class="welcome">
                    Aquí puedes consultar tus órdenes dentales
                    y revisar su estado.
                </p>
            </div>

            <div class="profile-badge">

                <div class="avatar">
                    {{ $iniciales }}
                </div>

                <div>
                    <strong>{{ $nombre }} {{ $apellido }}</strong>
                    <small>Paciente LAB-TRACK</small>
                </div>

            </div>

        </header>

        <!-- INICIO: RESUMEN -->

        <section id="resumen" class="content-section active-section">

            <h2 class="section-title">Resumen de mis órdenes</h2>

            <section class="stats">

                <div class="stat-card">

                    <div class="stat-top">
                        <span>Total de órdenes</span>
                        <div class="stat-icon icon-blue">▤</div>
                    </div>

                    <strong>{{ $totalOrdenes }}</strong>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <span>Órdenes pendientes</span>
                        <div class="stat-icon icon-orange">◷</div>
                    </div>

                    <strong>{{ $ordenesPendientes }}</strong>

                </div>

                <div class="stat-card">

                    <div class="stat-top">
                        <span>Órdenes finalizadas</span>
                        <div class="stat-icon icon-green">✓</div>
                    </div>

                    <strong>{{ $ordenesFinalizadas }}</strong>

                </div>

            </section>

        </section>

        <!-- MIS ÓRDENES -->

        <section id="ordenes" class="content-section">

            <h2 class="section-title">Mis órdenes</h2>

            <p class="section-subtitle">
                Consulta la información de tus trabajos dentales.
            </p>

            <div class="orders-grid">

                @forelse($ordenes as $orden)

                    @php
                        $estado = strtolower($orden->estado->nombre ?? '');
                        $claseEstado = 'status';

                        if (in_array($estado, ['entregada', 'finalizada', 'completada'])) {
                            $claseEstado .= ' status-finalizada';
                        } elseif ($estado === 'pendiente') {
                            $claseEstado .= ' status-pendiente';
                        } elseif (in_array($estado, ['en proceso', 'en_proceso', 'proceso'])) {
                            $claseEstado .= ' status-proceso';
                        }
                    @endphp

                    <article class="order-card">

                        <div class="order-header">

                            <div>
                                <span class="order-label">Código de orden</span>
                                <span class="order-code">{{ $orden->codigo }}</span>
                            </div>

                            <span class="{{ $claseEstado }}">
                                {{ $orden->estado->nombre ?? 'Sin estado' }}
                            </span>

                        </div>

                        <div class="order-info">

                            <div class="info-item">
                                <span>Clínica</span>
                                <strong>
                                    {{ $orden->clinica->nombre ?? 'No disponible' }}
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Odontólogo</span>
                                <strong>
                                    {{ $orden->odontologo->usuario->nombre ?? 'No disponible' }}
                                    {{ $orden->odontologo->usuario->apellido ?? '' }}
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Tipo de prótesis</span>
                                <strong>
                                    {{ $orden->tipoProtesis->nombre ?? 'No disponible' }}
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Laboratorio</span>
                                <strong>
                                    {{ $orden->laboratorio->nombre ?? 'No asignado' }}
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Fecha de ingreso</span>
                                <strong>
                                    {{ $orden->fecha_ingreso
                                        ? \Carbon\Carbon::parse($orden->fecha_ingreso)->format('d/m/Y')
                                        : 'No disponible' }}
                                </strong>
                            </div>

                            <div class="info-item">
                                <span>Entrega estimada</span>
                                <strong>
                                    {{ $orden->fecha_entrega_estimada
                                        ? \Carbon\Carbon::parse($orden->fecha_entrega_estimada)->format('d/m/Y')
                                        : 'No definida' }}
                                </strong>
                            </div>

                        </div>

                        @if($orden->especificaciones)

                            <div class="specifications">
                                <span>Especificaciones</span>
                                <p>{{ $orden->especificaciones }}</p>
                            </div>

                        @endif

                        <!-- SEGUIMIENTO INDIVIDUAL DE ESTA ORDEN -->

                        <div class="order-tracking">

                            <details>

                                <summary>

                                    <span>Ver seguimiento de esta orden</span>

                                    <span class="tracking-count">
                                        {{ $orden->historiales->count() }}
                                        {{ $orden->historiales->count() === 1 ? 'registro' : 'registros' }}
                                    </span>

                                </summary>

                                <div class="tracking-content">

                                    @forelse($orden->historiales as $evento)

                                        <div class="tracking-item">

                                            <div class="tracking-marker"></div>

                                            <div class="tracking-details">

                                                <strong>
                                                    {{ $evento->estado->nombre ?? 'Actualización de orden' }}
                                                </strong>

                                                <span class="tracking-date">
                                                    {{ $evento->fecha_cambio
                                                        ? \Carbon\Carbon::parse($evento->fecha_cambio)->format('d/m/Y - h:i A')
                                                        : 'Fecha no disponible' }}
                                                </span>

                                                @if($evento->observacion)
                                                    <p>{{ $evento->observacion }}</p>
                                                @endif

                                            </div>

                                        </div>

                                    @empty

                                        <p class="tracking-empty">
                                            Esta orden todavía no tiene registros de seguimiento.
                                        </p>

                                    @endforelse

                                </div>

                            </details>

                        </div>

                    </article>

                @empty

                    <div class="empty">

                        <div class="empty-icon">▤</div>

                        <h3>Aún no tienes órdenes disponibles</h3>

                        <p>
                            Cuando una clínica habilite una orden para ti,
                            aparecerá aquí toda su información.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- MI PERFIL -->

        <section id="perfil" class="content-section">

            <h2 class="section-title">Mi perfil</h2>

            <p class="section-subtitle">
                Información de tu cuenta de paciente.
            </p>

            <div class="panel profile-grid">

                <div>

                    <div class="profile-field">
                        <span>Nombre</span>
                        <strong>
                            {{ $paciente->usuario->nombre ?? 'No disponible' }}
                        </strong>
                    </div>

                    <div class="profile-field">
                        <span>Apellido</span>
                        <strong>
                            {{ $paciente->usuario->apellido ?? 'No disponible' }}
                        </strong>
                    </div>

                    <div class="profile-field">
                        <span>Documento</span>
                        <strong>
                            {{ $paciente->documento ?? 'No disponible' }}
                        </strong>
                    </div>

                </div>

                <div>

                    <div class="profile-field">
                        <span>Correo electrónico</span>
                        <strong>
                            {{ $paciente->usuario->correo ?? 'No disponible' }}
                        </strong>
                    </div>

                    <div class="profile-field">
                        <span>Teléfono</span>
                        <strong>
                            {{ $paciente->usuario->telefono ?? 'No registrado' }}
                        </strong>
                    </div>

                    <div class="profile-field">
                        <span>Identificación de paciente</span>
                        <strong>
                            {{ $paciente->id_paciente }}
                        </strong>
                    </div>

                </div>

            </div>

        </section>

        <footer class="footer">
            LAB-TRACK · Seguimiento y trazabilidad odontológica
        </footer>

    </main>

</div>

<!-- NAVEGACIÓN ENTRE SECCIONES -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const enlaces = document.querySelectorAll('.sidebar nav a');

    const secciones = document.querySelectorAll('.content-section');

    const encabezado = document.getElementById('inicio');

    const resumen = document.getElementById('resumen');

    function mostrarSeccion(nombre) {

        // Ocultar todas las secciones
        secciones.forEach(function (seccion) {
            seccion.classList.remove('active-section');
        });

        // Mostrar la sección seleccionada
        if (nombre === 'inicio') {

            encabezado.classList.add('active-section');
            resumen.classList.add('active-section');

        } else {

            const seleccionada = document.getElementById(nombre);

            if (seleccionada) {
                seleccionada.classList.add('active-section');
            }

        }

        // Actualizar el botón activo del menú
        enlaces.forEach(function (enlace) {

            enlace.classList.toggle(
                'active',
                enlace.dataset.section === nombre
            );

        });

    }

    // Escuchar los clics del menú
    enlaces.forEach(function (enlace) {

        enlace.addEventListener('click', function (evento) {

            evento.preventDefault();

            const nombreSeccion = this.dataset.section;

            mostrarSeccion(nombreSeccion);

        });

    });

    // Mostrar Inicio al cargar el portal
    mostrarSeccion('inicio');

});
</script>

</body>
</html>
