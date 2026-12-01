{{-- resources/views/perfil/show.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Perfil de ' . $usuario->name)

@section('contenido')
    <section>
        <img src="{{ $usuario->avatar_url }}" alt="Avatar" width="80" height="80">
        <h2>{{ $usuario->name }}</h2>

        {{-- La bio es opcional --}}
        @isset($usuario->bio)
            <p>{{ $usuario->bio }}</p>
        @endisset

        <ul>
            <li>{{ $usuario->posts->count() }} publicaciones</li>
            <li>{{ $usuario->followers->count() }} seguidores</li>
            <li>{{ $usuario->following->count() }} siguiendo</li>
        </ul>

        {{-- Botón de seguir/dejar de seguir, solo si no es mi propio perfil --}}
        @auth
            @if (auth()->id() !== $usuario->id)
                <form method="POST" action="/usuarios/{{ $usuario->id }}/seguir">
                    @csrf
                    @if (auth()->user()->following->contains($usuario->id))
                        @method('DELETE')
                        <button type="submit">Dejar de seguir</button>
                    @else
                        <button type="submit">Seguir</button>
                    @endif
                </form>
            @endif
        @endauth
    </section>

    <h3>Sus publicaciones</h3>

    @forelse ($usuario->posts as $post)
        <x-tarjeta-post :post="$post" />
    @empty
        <p>{{ $usuario->name }} todavía no ha publicado nada.</p>
    @endforelse
@endsection