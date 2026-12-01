{{-- resources/views/posts/index.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Feed — MiniRed')

@section('contenido')
    <h2>Publicaciones recientes</h2>

    @auth
        {{-- Mini formulario para publicar rápido desde el feed --}}
        <form method="POST" action="/posts">
            @csrf
            <textarea name="body" placeholder="¿Qué estás pensando?">{{ old('body') }}</textarea>
            @error('body')
                <p>{{ $message }}</p>
            @enderror
            <button type="submit">Publicar</button>
        </form>
    @endauth

    {{-- Recorremos los posts. Si no hay, mostramos un mensaje --}}
    @forelse ($posts as $post)
        <x-tarjeta-post :post="$post" />
    @empty
        <p>Aún no hay publicaciones. ¡Sé el primero!</p>
    @endforelse

    {{-- Paginación (si el controlador usó ->paginate()) --}}
    @isset($posts)
        <div>
            {{ $posts->links() }}
        </div>
    @endisset
@endsection