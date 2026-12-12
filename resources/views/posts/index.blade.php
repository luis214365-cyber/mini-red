{{-- resources/views/posts/index.blade.php — Guía 03 (9.3) --}}
@extends('layouts.app')

@section('titulo', 'Feed')

@section('contenido')
    <h2>Publicaciones recientes</h2>

    @auth
        {{-- Mini formulario para publicar rápido desde el feed --}}
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf
            <textarea name="body" placeholder="¿Qué estás pensando?">{{ old('body') }}</textarea>
            @error('body')
                <p>{{ $message }}</p>
            @enderror

            <input type="file" name="image" accept="image/*">
            @error('image')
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

    {{-- Paginación (el controlador usó ->paginate()) --}}
    <div>
        {{ $posts->links() }}
    </div>
@endsection
