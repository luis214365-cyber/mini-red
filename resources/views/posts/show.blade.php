{{-- resources/views/posts/show.blade.php — armada con las piezas de las Guías 03, 07 y 08 --}}
@extends('layouts.app')

@section('titulo', 'Publicación de ' . $post->user->name)

@section('contenido')
    <x-tarjeta-post :post="$post" />

    {{-- Editar / borrar: solo el autor (el middleware "owner" lo vuelve a comprobar) --}}
    @auth
        @if (auth()->id() === $post->user_id)
            <a href="{{ route('posts.edit', $post) }}">Editar</a>

            <form method="POST" action="{{ route('posts.destroy', $post) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar publicación</button>
            </form>
        @endif
    @endauth

    <h3>Comentarios</h3>

    @forelse ($post->comments as $comment)
        <p>
            <strong>{{ $comment->user->name }}</strong>: {{ $comment->body }}
            <small>{{ $comment->created_at->diffForHumans() }}</small>

            @auth
                @if (auth()->id() === $comment->user_id)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Borrar</button>
                    </form>
                @endif
            @endauth
        </p>
    @empty
        <p>Todavía no hay comentarios.</p>
    @endforelse

    {{-- Formulario de comentario — Guía 07 (8.3) --}}
    @auth
        <form action="{{ route('comments.store', $post) }}" method="POST">
            @csrf
            {{-- Campo oculto que indica a qué post pertenece el comentario --}}
            <input type="hidden" name="post_id" value="{{ $post->id }}">

            <input type="text" name="body"
                   value="{{ old('body') }}"
                   placeholder="Escribe un comentario...">

            @error('body')
                <span style="color:red">{{ $message }}</span>
            @enderror

            <button type="submit">Comentar</button>
        </form>
    @endauth
@endsection
