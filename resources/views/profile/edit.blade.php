@extends('layouts.app')

@section('contenido')
<h1>Mi perfil</h1>

{{-- Avatar actual (o por defecto) --}}
@if (auth()->user()->avatar)
    <img src="{{ Storage::url(auth()->user()->avatar) }}"
         alt="Mi avatar" width="120" height="120">
@else
    <img src="{{ asset('img/avatar-default.png') }}"
         alt="Sin avatar" width="120" height="120">
@endif

<form action="{{ route('profile.avatar') }}" method="POST"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')  {{-- actualizar es semánticamente un PUT --}}

    <label for="avatar">Cambiar foto de perfil</label>
    <input type="file" name="avatar" id="avatar" accept="image/*">

    @error('avatar')
        <span class="text-red-500">{{ $message }}</span>
    @enderror

    <button type="submit">Actualizar avatar</button>
</form>
@endsection