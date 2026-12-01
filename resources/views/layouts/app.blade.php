{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Importante para peticiones AJAX: expone el token CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MiniRed — @yield('titulo', 'Red social')</title>
</head>
<body>
    <header>
        <h1><a href="{{ url('/') }}">MiniRed</a></h1>

        {{-- Menú que cambia según si hay sesión o no --}}
        <nav>
            @auth
                {{-- El usuario ESTÁ logueado --}}
                <span>Hola, {{ Auth::user()->name }}</span>

                {{-- Avatar del usuario logueado (si tiene) --}}
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                         alt="avatar" width="32" height="32">
                @endif

                <a href="{{ route('inicio') }}">Inicio</a>

                {{-- Logout: SIEMPRE como formulario POST + @csrf --}}
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @endauth

            @guest
                {{-- El usuario NO está logueado --}}
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest
        </nav>
    </header>

    <main>
        {{-- Mensaje flash (ej. "Sesión cerrada correctamente") --}}
        @if(session('status'))
            <p style="color:green">{{ session('status') }}</p>
        @endif

        @yield('contenido')
    </main>
</body>
</html>