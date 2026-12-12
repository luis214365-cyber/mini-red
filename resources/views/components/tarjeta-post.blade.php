{{-- resources/views/components/tarjeta-post.blade.php — Guía 03 (9.2) con rutas con nombre --}}
@props(['post'])

<article>
    <header>
        {{-- Avatar y nombre del autor --}}
        <img src="{{ $post->user->avatar_url }}" alt="Avatar" width="40" height="40">
        <a href="{{ route('profiles.show', $post->user) }}"><strong>{{ $post->user->name }}</strong></a>
        <small>{{ $post->created_at->diffForHumans() }}</small>
    </header>

    {{-- Cuerpo del post. SIEMPRE con {{ }} para evitar XSS --}}
    <p>{{ $post->body }}</p>

    {{-- Imagen opcional del post (Guía 08: Storage::url) --}}
    @if ($post->image)
        <img src="{{ Storage::url($post->image) }}" alt="Imagen de la publicación" width="300">
        <a href="{{ route('posts.image.download', $post) }}">Descargar imagen</a>
    @endif

    <footer>
        {{-- likes_count puede venir de withCount('likes') en el controlador --}}
        <span>{{ $post->likes_count ?? $post->likes->count() }} me gusta</span>

        @auth
            {{-- Dar o quitar "me gusta" (rutas likes.store / likes.destroy) --}}
            @if ($post->likes->contains(auth()->id()))
                <form method="POST" action="{{ route('likes.destroy', $post) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Ya no me gusta</button>
                </form>
            @else
                <form method="POST" action="{{ route('likes.store', $post) }}" style="display:inline">
                    @csrf
                    <button type="submit">Me gusta</button>
                </form>
            @endif
        @endauth

        <a href="{{ route('posts.show', $post) }}">
            Ver {{ $post->comments_count ?? $post->comments->count() }} comentarios
        </a>
    </footer>
</article>
