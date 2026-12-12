{{-- resources/views/auth/register.blade.php — Guía 07 (8.2) --}}
@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<h2>Crear cuenta</h2>

<form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="name">Nombre</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}">
        @error('name') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="email">Correo electrónico</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">
        @error('email') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="password">Contraseña</label>
        {{-- Nota: password NO se repuebla con old() por seguridad --}}
        <input type="password" name="password" id="password">
        @error('password') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="password_confirmation">Repite la contraseña</label>
        {{-- Este nombre EXACTO es el que espera la regla "confirmed" --}}
        <input type="password" name="password_confirmation" id="password_confirmation">
    </div>

    <div>
        <label for="bio">Biografía (opcional)</label>
        <textarea name="bio" id="bio" rows="3">{{ old('bio') }}</textarea>
        @error('bio') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="avatar">Foto de perfil (opcional)</label>
        <input type="file" name="avatar" id="avatar" accept="image/*">
        @error('avatar') <span style="color:red">{{ $message }}</span> @enderror
    </div>

    <button type="submit">Registrarme</button>
</form>

<p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
@endsection
