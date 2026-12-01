<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>LAB-TRACK</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div id="app"></div>
    <div id="modal-root"></div>
    <div id="toast-root" aria-live="polite"></div>
    <script>
        window.labTrackAuthenticatedUser =
        @json($pacienteAutenticado ?? null);
    </script>
    <script src="{{ asset('js/script.js') }}" defer></script>
</body>
</html>
