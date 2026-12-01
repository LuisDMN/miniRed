{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'MiniRed')</title>
    @stack('estilos')
</head>
<body>
    <header>
        <h1><a href="/">MiniRed</a></h1>
        <nav>
            <a href="/">Feed</a>
            @auth
                <a href="/posts/create">Publicar</a>
                <a href="/perfil/{{ auth()->id() }}">Mi perfil</a>
                {{-- El logout necesita un formulario POST por seguridad --}}
                <form method="POST" action="/logout" style="display:inline">
                    @csrf
                    <button type="submit">Salir</button>
                </form>
            @endauth
            @guest
                <a href="/login">Entrar</a>
                <a href="/register">Registrarse</a>
            @endguest
        </nav>
    </header>

    <main>
        {{-- Mensajes flash (por ejemplo, tras crear un post) --}}
        @if (session('exito'))
            <p>{{ session('exito') }}</p>
        @endif

        @yield('contenido')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} MiniRed</p>
    </footer>

    @stack('scripts')
</body>
</html>