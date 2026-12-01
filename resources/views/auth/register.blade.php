{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <h2>Crear una cuenta en MiniRed</h2>

    {{-- Bloque para mostrar TODOS los errores de validación juntos --}}
    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf  {{-- protección CSRF obligatoria --}}

        <p>
            <label for="name">Nombre</label><br>
            {{-- old('name') repone lo que el usuario había escrito si falla la validación --}}
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </p>

        <p>
            <label for="email">Correo electrónico</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </p>

        <p>
            <label for="password">Contraseña</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label for="password_confirmation">Confirmar contraseña</label><br>
            {{-- este campo DEBE llamarse password_confirmation para la regla 'confirmed' --}}
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </p>

        <button type="submit">Registrarme</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
@endsection