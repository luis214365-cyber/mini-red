{{-- resources/views/profiles/show.blade.php — Guía 03 (9.4) con las rutas de la tabla --}}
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
                @if (auth()->user()->following->contains($usuario->id))
                    <form method="POST" action="{{ route('follow.destroy', $usuario) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Dejar de seguir</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('follow.store', $usuario) }}">
                        @csrf
                        <button type="submit">Seguir</button>
                    </form>
                @endif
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
