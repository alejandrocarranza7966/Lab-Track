<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador General | LAB-TRACK</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .admin-welcome {
            background: linear-gradient(120deg, #08085b, #0875e1);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        .admin-welcome h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .admin-welcome p {
            margin: 0;
            opacity: .9;
        }

        .admin-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .admin-card {
            background: white;
            border: 1px solid #e4eaf2;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(8, 8, 91, .04);
        }

        .admin-card span {
            color: #64748b;
            font-size: 14px;
        }

        .admin-card h2 {
            color: #08085b;
            font-size: 30px;
            margin: 12px 0 0;
        }

        .admin-section {
            background: white;
            border: 1px solid #e4eaf2;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .admin-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .admin-section-header h2 {
            margin: 0;
            color: #172033;
            font-size: 19px;
        }

        .admin-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .admin-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .admin-field label {
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .admin-field input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            border: 1px solid #dbe3ed;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        .admin-field input:focus {
            border-color: #0875e1;
            box-shadow: 0 0 0 3px rgba(8, 117, 225, .1);
        }

        .admin-form-subtitle {
            color: #08085b;
            font-size: 15px;
            font-weight: 700;
            margin: 24px 0 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e4eaf2;
        }

        .admin-button {
            border: 0;
            background: #08085b;
            color: white;
            padding: 12px 20px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 22px;
        }

        .admin-button:hover {
            background: #0875e1;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th,
        .admin-table td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #e4eaf2;
        }

        .admin-table th {
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
        }

        .admin-table td {
            color: #172033;
            font-size: 14px;
        }

        .admin-empty {
            text-align: center;
            padding: 30px 12px;
            color: #64748b;
        }

        .admin-logout {
            border: 0;
            background: #fff;
            color: #08085b;
            padding: 10px 16px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
        }

        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .admin-alert {
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .admin-success {
            background: #dcfce7;
            color: #166534;
        }

        .admin-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .admin-field-error {
            color: #dc2626;
            font-size: 12px;
        }

        @media (max-width: 700px) {

            .admin-metrics,
            .admin-form-grid {
                grid-template-columns: 1fr;
            }

            .admin-section {
                overflow-x: auto;
            }

            .admin-topbar,
            .admin-section-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <main style="max-width: 1200px; margin: 0 auto; padding: 28px 22px;">

        <header class="admin-topbar">
            <div>
                <strong style="color:#08085b; font-size:20px;">LAB-TRACK</strong>
                <div style="color:#64748b; font-size:13px;">
                    Administración general
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-logout">
                    Cerrar sesión
                </button>
            </form>
        </header>

        <section class="admin-welcome">
            <h1>¡Bienvenido al panel de administración!</h1>
            <p>
                Desde aquí puedes supervisar la información general
                y gestionar las clínicas registradas en LAB-TRACK.
            </p>
        </section>


        @if (session('success'))
            <div class="admin-alert admin-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-alert admin-error">
                <strong>Hay algunos datos que debes revisar:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="admin-metrics">
            <article class="admin-card">
                <span>Clínicas registradas</span>
                <h2>{{ $totalClinicas }}</h2>
            </article>

            <article class="admin-card">
                <span>Usuarios registrados</span>
                <h2>{{ $totalUsuarios }}</h2>
            </article>

            <article class="admin-card">
                <span>Órdenes registradas</span>
                <h2>{{ $totalOrdenes }}</h2>
            </article>
        </section>


        <section class="admin-section">
            <div class="admin-section-header">
                <div>
                    <h2>Registrar nueva clínica</h2>
                    <p style="color:#64748b; font-size:13px; margin:6px 0 0;">
                        Registra una clínica y crea la cuenta de su administrador.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.clinicas.store') }}">
                @csrf

                <h3 class="admin-form-subtitle">Datos de la clínica</h3>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="nombre">Nombre de la clínica</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="nit">NIT</label>
                        <input type="text" id="nit" name="nit" value="{{ old('nit') }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="telefono">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}" required>
                    </div>
                </div>

                <h3 class="admin-form-subtitle">Administrador de la clínica</h3>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="nombre_admin">Nombre</label>
                        <input type="text" id="nombre_admin" name="nombre_admin" value="{{ old('nombre_admin') }}"
                            required>
                    </div>

                    <div class="admin-field">
                        <label for="apellido_admin">Apellido</label>
                        <input type="text" id="apellido_admin" name="apellido_admin"
                            value="{{ old('apellido_admin') }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="contrasena">Contraseña</label>
                        <input type="password" id="contrasena" name="contrasena" required>
                    </div>

                    <div class="admin-field">
                        <label for="contrasena_confirmation">
                            Confirmar contraseña
                        </label>
                        <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" required>
                    </div>
                </div>

                <button type="submit" class="admin-button">
                    Registrar clínica
                </button>
            </form>
        </section>


        <section class="admin-section">
            <div class="admin-section-header">
                <div>
                    <h2>Clínicas registradas</h2>
                    <p style="color:#64748b; font-size:13px; margin:6px 0 0;">
                        Consulta las clínicas y sus administradores.
                    </p>
                </div>
            </div>

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>NIT</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Administrador</th>
                        <th>Acciones</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($clinicas as $clinica)
                        <tr>
                            <td>{{ $clinica->nombre }}</td>
                            <td>{{ $clinica->nit }}</td>
                            <td>{{ $clinica->direccion }}</td>
                            <td>{{ $clinica->telefono }}</td>
                            <td>
                                {{ $clinica->administrador?->nombre ?? 'Sin asignar' }}
                            </td>

                            <td>
                                <div style="display:flex; gap:8px; align-items:center;">

                                    <a href="{{ route('admin.clinicas.edit', $clinica->id_clinica) }}"
                                        style="
                                        background:#e0efff;
                                        color:#0759a8;
                                        padding:8px 12px;
                                        border-radius:7px;
                                        text-decoration:none;
                                        font-size:13px;
                                        font-weight:600;
                                         ">
                                        Editar
                                    </a>

                                    <form method="POST"
                                        action="{{ route('admin.clinicas.estado', $clinica->id_clinica) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            style="
                                            border:0;
                                            background:{{ $clinica->activo ? '#fee2e2' : '#dcfce7' }};
                                            color:{{ $clinica->activo ? '#991b1b' : '#166534' }};
                                            padding:8px 12px;
                                            border-radius:7px;
                                            cursor:pointer;
                                            font-size:13px;
                                            font-weight:600;
                                         ">
                                            {{ $clinica->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                </div>
                            </td>

                            <td>
                                {{ $clinica->activo ? 'Activa' : 'Inactiva' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">
                                Todavía no hay clínicas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

    </main>
</body>

</html>
