{{-- resources/views/profiles/edit.blade.php — Guía 08 (10.3) + bio --}}
@extends('layouts.app')

@section('titulo', 'Mi perfil')

@section('contenido')
<h2>Mi perfil</h2>

{{-- Avatar actual (o por defecto) --}}
<img src="{{ auth()->user()->avatar_url }}" alt="Mi avatar" width="120" height="120">

<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')             {{-- actualizar es semánticamente un PUT --}}

    <div>
        <label for="bio">Biografía</label>
        <textarea name="bio" id="bio" rows="3">{{ old('bio', auth()->user()->bio) }}</textarea>
        @error('bio') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="avatar">Cambiar foto de perfil</label>
        <input type="file" name="avatar" id="avatar" accept="image/*">
        @error('avatar') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <button type="submit">Guardar perfil</button>
</form>
@endsection
