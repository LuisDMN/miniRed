{{-- resources/views/inicio.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <h2>Muro de MiniRed</h2>
    <p>Esta página solo es visible si has iniciado sesión.</p>
    <p>Estás viendo esto como: <strong>{{ Auth::user()->name }}</strong>
       (ID {{ auth()->id() }})</p>
@endsection