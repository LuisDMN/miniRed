@extends('layouts.app')

@section('contenido')
<h1>Nueva publicación</h1>

{{-- Bloque de errores general --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa el formulario:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- enctype es necesario porque luego subiremos imagen --}}
<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="body">¿Qué estás pensando?</label>
        {{-- old('body') repuebla el texto si hubo error --}}
        <textarea name="body" id="body" rows="4">{{ old('body') }}</textarea>

        @error('body')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="image">Imagen (opcional)</label>
        <input type="file" name="image" id="image">

        @error('image')
            <span class="text-red-500">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit">Publicar</button>
</form>
@endsection