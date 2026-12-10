<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LAB-TRACK | Panel de clínica</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .clinic-dashboard {
            --clinic-navy: #08085b;
            --clinic-blue: #0875e1;
            --clinic-cyan: #08bfe8;
            --clinic-ink: #172033;
            --clinic-muted: #526178;
            --clinic-line: #e4eaf2;
            --clinic-bg: #f5f8fc;

            font-family: 'Inter', sans-serif;
            color: var(--clinic-ink);
            background: var(--clinic-bg);
            min-height: 100vh;
            display: flex;
            margin: 0;
        }

        .clinic-dashboard * {
            box-sizing: border-box;
        }

       

        .clinic-sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #08085b, #111172);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .clinic-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 32px;
            border-bottom: 1px solid rgba(255,255,255,.14);
        }

        .clinic-brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
            border-radius: 10px;
        }

        .clinic-brand strong {
            font-size: 19px;
            letter-spacing: .5px;
        }

        .clinic-brand small {
            display: block;
            color: #aebce4;
            font-size: 11px;
            margin-top: 4px;
        }

        .clinic-menu-label {
            color: #9ca9d3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 28px 12px 12px;
        }

        .clinic-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .clinic-nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 10px;
            color: #d7def4;
            font-size: 13px;
            font-weight: 500;
        }

        .clinic-nav-item.active {
            color: white;
            background: linear-gradient(90deg, #0875e1, #0869c9);
            box-shadow: 0 6px 18px rgba(0,0,0,.15);
        }

        .clinic-nav-item svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .clinic-nav-item.muted {
            opacity: .65;
        }

        .clinic-sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .clinic-help-card {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            padding: 16px;
            border-radius: 13px;
        }

        .clinic-help-card strong {
            font-size: 12px;
        }

        .clinic-help-card p {
            color: #bdc9eb;
            font-size: 11px;
            line-height: 1.6;
            margin: 8px 0 0;
        }

        

        .clinic-main {
            flex: 1;
            min-width: 0;
        }

        .clinic-topbar {
            height: 76px;
            padding: 0 38px;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid var(--clinic-line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .clinic-breadcrumb {
            font-size: 13px;
            color: var(--clinic-muted);
        }

        .clinic-breadcrumb strong {
            color: var(--clinic-navy);
        }

        .clinic-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .clinic-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e5efff;
            color: var(--clinic-blue);
            font-weight: 800;
            font-size: 14px;
        }

        .clinic-user-info strong {
            display: block;
            font-size: 12px;
        }

        .clinic-user-info span {
            display: block;
            font-size: 11px;
            color: var(--clinic-muted);
            margin-top: 3px;
        }

        

        .clinic-content {
            max-width: 1350px;
            padding: 36px 38px;
            margin: auto;
        }

        .clinic-welcome {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
        }

        .clinic-welcome h1 {
            font-size: 27px;
            color: var(--clinic-navy);
            margin: 0 0 9px;
            font-weight: 800;
        }

        .clinic-welcome p {
            font-size: 13px;
            color: var(--clinic-muted);
            margin: 0;
        }

        .clinic-status {
            background: #e6f7ef;
            color: #168451;
            padding: 9px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .clinic-status::before {
            content: '';
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #22a06b;
            border-radius: 50%;
            margin-right: 7px;
        }

        

        .clinic-hero {
            background: linear-gradient(115deg, #08085b, #0875e1);
            border-radius: 18px;
            padding: 30px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .clinic-hero::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border: 40px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -65px;
            top: -105px;
        }

        .clinic-hero span {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #c6eaff;
            font-weight: 600;
        }

        .clinic-hero h2 {
            font-size: 25px;
            margin: 13px 0 9px;
            position: relative;
            z-index: 1;
        }

        .clinic-hero p {
            color: #dceaff;
            font-size: 13px;
            margin: 0;
            position: relative;
            z-index: 1;
        }

       

        .clinic-section-title {
            font-size: 16px;
            color: var(--clinic-navy);
            font-weight: 700;
            margin: 0 0 17px;
        }

        .clinic-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .clinic-info-card {
            background: white;
            border: 1px solid var(--clinic-line);
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(25,43,75,.04);
        }

        .clinic-card-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: #edf5ff;
            color: var(--clinic-blue);
            border-radius: 11px;
            margin-bottom: 17px;
        }

        .clinic-card-icon svg {
            width: 20px;
            height: 20px;
        }

        .clinic-info-card span {
            display: block;
            font-size: 11px;
            color: var(--clinic-muted);
            margin-bottom: 9px;
        }

        .clinic-info-card strong {
            font-size: 14px;
            color: var(--clinic-ink);
            overflow-wrap: anywhere;
        }

        

        .clinic-detail-panel {
            background: white;
            border: 1px solid var(--clinic-line);
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(25,43,75,.04);
        }

        .clinic-detail-panel h3 {
            color: var(--clinic-navy);
            font-size: 15px;
            margin: 0 0 20px;
        }

        .clinic-detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid var(--clinic-line);
            font-size: 12px;
        }

        .clinic-detail-row:last-child {
            border-bottom: none;
        }

        .clinic-detail-row span {
            color: var(--clinic-muted);
        }

        .clinic-detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .clinic-logout {
            width: 100%;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 10px;
            padding: 12px;
            margin-top: 18px;
            background: rgba(255,255,255,.08);
            color: white;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .clinic-logout:hover {
            background: rgba(255,255,255,.16);
        }

        

        @media (max-width: 950px) {
            .clinic-sidebar {
                width: 215px;
            }

            .clinic-content {
                padding: 28px 22px;
            }

            .clinic-topbar {
                padding: 0 22px;
            }

            .clinic-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .clinic-dashboard {
                display: block;
            }

            .clinic-sidebar {
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .clinic-brand {
                padding-bottom: 12px;
            }

            .clinic-menu-label,
            .clinic-sidebar-bottom {
                display: none;
            }

            .clinic-nav {
                flex-direction: row;
                overflow-x: auto;
                padding-top: 12px;
            }

            .clinic-nav-item {
                white-space: nowrap;
                font-size: 11px;
                padding: 10px;
            }

            .clinic-nav-item.muted {
                display: none;
            }

            .clinic-topbar {
                height: 65px;
                padding: 0 16px;
            }

            .clinic-content {
                padding: 25px 16px;
            }

            .clinic-welcome {
                flex-direction: column;
            }

            .clinic-welcome h1 {
                font-size: 22px;
            }

            .clinic-info-grid {
                grid-template-columns: 1fr;
            }

            .clinic-hero {
                padding: 24px;
            }

            .clinic-hero h2 {
                font-size: 20px;
            }

            .clinic-user-info {
                display: none;
            }
        }
    </style>
</head>

<body>

@php
    $usuario = auth()->user();
    $iniciales = strtoupper(substr($usuario->nombre ?? 'A', 0, 1) . substr($usuario->apellido ?? '', 0, 1));
@endphp

<div class="clinic-dashboard">

    

    <aside class="clinic-sidebar">

        <div class="clinic-brand">
            <img src="{{ asset('lab-track-logo.jpg') }}" alt="LAB-TRACK">
            <div>
                <strong>LAB-TRACK</strong>
                <small>Gestión odontológica</small>
            </div>
        </div>

        <div class="clinic-menu-label">MENÚ PRINCIPAL</div>

        <nav class="clinic-nav">

            <div class="clinic-nav-item active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                    <rect x="13" y="3" width="8" height="5" rx="2"/>
                    <rect x="13" y="10" width="8" height="11" rx="2"/>
                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                </svg>
                Resumen
            </div>

            <a href="{{ route('admin.clinica.odontologos') }}"
             class="clinic-nav-item"
                    style="text-decoration: none;">

                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>

                Odontólogos
            </a>

            <a href="{{ route('admin.clinica.pacientes') }}"
                class="clinic-nav-item"
                style="text-decoration: none;">

                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="8" r="4"/>
                    <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                    <path d="M19 8v6M16 11h6"/>
                </svg>

                Pacientes
            </a>
           <a href="{{ route('admin.clinica.ordenes') }}"
                class="clinic-nav-item"
                style="text-decoration:none;">

            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                 <path d="M14 2v6h6M8 13h8M8 17h8"/>
            </svg>
            Órdenes
            </a>
        </nav>
        <div class="clinic-sidebar-bottom">
            <div class="clinic-help-card">
                <strong>LAB-TRACK</strong>
                <p>Plataforma de gestión y seguimiento de órdenes de prótesis dentales.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="clinic-logout">
                    Cerrar sesión
                </button>
            </form>
        </div>

    </aside>

    

    <main class="clinic-main">

        <header class="clinic-topbar">

            <div class="clinic-breadcrumb">
                Panel de administración / <strong>Resumen</strong>
            </div>

            <div class="clinic-user">

                <div class="clinic-avatar">
                    {{ $iniciales }}
                </div>

                <div class="clinic-user-info">
                    <strong>{{ $usuario->nombre }} {{ $usuario->apellido }}</strong>
                    <span>Administrador de clínica</span>
                </div>

            </div>

        </header>

        <div class="clinic-content">

            

            <section class="clinic-welcome">

                <div>
                    <h1>¡Bienvenido a LAB-TRACK!</h1>
                    <p>Administra y consulta la información de tu clínica.</p>
                </div>

                <div class="clinic-status">
                    Clínica activa
                </div>

            </section>

            

            <section class="clinic-hero">

                <span>Panel de tu clínica</span>

                <h2>{{ $clinica->nombre }}</h2>

                <p>
                    Gestiona la información y las actividades de tu clínica
                    desde un solo lugar.
                </p>

            </section>

            

            <h3 class="clinic-section-title">
                Información de la clínica
            </h3>

            <section class="clinic-info-grid">

                <article class="clinic-info-card">

                    <div class="clinic-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M7 9h10M7 13h6"/>
                        </svg>
                    </div>

                    <span>NIT de la clínica</span>
                    <strong>{{ $clinica->nit }}</strong>

                </article>

                <article class="clinic-info-card">

                    <div class="clinic-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div>

                    <span>Dirección</span>
                    <strong>{{ $clinica->direccion ?: 'No registrada' }}</strong>

                </article>

                <article class="clinic-info-card">

                    <div class="clinic-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.2 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.28-1.27a2 2 0 0 1 2.11-.45c.9.35 1.84.58 2.8.7a2 2 0 0 1 1.72 2.03Z"/>
                        </svg>
                    </div>

                    <span>Teléfono</span>
                    <strong>{{ $clinica->telefono ?: 'No registrado' }}</strong>

                </article>

            </section>

            

            <section class="clinic-detail-panel">

                <h3>Detalles de tu clínica</h3>

                <div class="clinic-detail-row">
                    <span>Nombre de la clínica</span>
                    <strong>{{ $clinica->nombre }}</strong>
                </div>

                <div class="clinic-detail-row">
                    <span>NIT</span>
                    <strong>{{ $clinica->nit }}</strong>
                </div>

                <div class="clinic-detail-row">
                    <span>Dirección</span>
                    <strong>{{ $clinica->direccion ?: 'No registrada' }}</strong>
                </div>

                <div class="clinic-detail-row">
                    <span>Teléfono</span>
                    <strong>{{ $clinica->telefono ?: 'No registrado' }}</strong>
                </div>

            </section>

        </div>

    </main>

</div>

</body>
</html>
