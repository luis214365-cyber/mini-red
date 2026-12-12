{{-- resources/views/auth/login.blade.php — Guía 05 (5.3) --}}
@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <h2>Iniciar sesión en MiniRed</h2>

    {{-- Mostrar el error de "credenciales inválidas" (lo mandamos con withErrors) --}}
    @error('email')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <p>
            <label for="email">Correo electrónico</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </p>

        <p>
            <label for="password">Contraseña</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label>
                {{-- checkbox "recordarme": mantiene la sesión más tiempo --}}
                <input type="checkbox" name="remember"> Recordarme
            </label>
        </p>

        <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
@endsection
