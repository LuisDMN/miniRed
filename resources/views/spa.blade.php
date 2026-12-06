{{-- spa.blade.php: la "cáscara" donde Vue monta toda la interfaz (Guías 00 y 06) --}}
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MiniRed</title>

    {{-- spa.blade.php: el servidor inyecta datos al cliente --}}
    <script>
        window.MiniRed = {
            user: @json($user),       // el usuario autenticado
            csrfToken: @json(csrf_token()), // token de seguridad
        };
    </script>

    {{-- spa.blade.php: Vite inyecta aquí el CSS y el JS --}}
    @vite(['resources/css/app.css', 'resources/js/spa/main.js'])
</head>
<body class="h-full bg-gray-50">
    {{-- Aquí monta Vue la aplicación (createApp(App).mount('#app')) --}}
    <div id="app"></div>
</body>
</html>