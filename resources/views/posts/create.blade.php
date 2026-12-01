{{-- resources/views/posts/create.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Nueva publicación')

@section('contenido')
    <h2>Crear publicación</h2>

    {{-- Resumen de errores (opcional) --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/posts">
        @csrf

        <label for="body">¿Qué estás pensando?</label>
        {{-- old('body') repuebla el campo si la validación falló --}}
        <textarea id="body" name="body">{{ old('body') }}</textarea>

        {{-- Error específico del campo body --}}
        @error('body')
            <p>{{ $message }}</p>
        @enderror

        <label for="image">URL de imagen (opcional)</label>
        <input type="text" id="image" name="image" value="{{ old('image') }}">
        @error('image')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Publicar</button>
    </form>
@endsection