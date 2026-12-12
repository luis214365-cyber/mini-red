{{-- resources/views/posts/edit.blade.php — Guía 03 (sección 5: @method('PUT')) --}}
@extends('layouts.app')

@section('titulo', 'Editar publicación')

@section('contenido')
<h2>Editar publicación</h2>

<form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <textarea name="body" rows="4">{{ old('body', $post->body) }}</textarea>
    @error('body') <span style="color:red">{{ $message }}</span> @enderror

    @if ($post->image)
        <p><img src="{{ Storage::url($post->image) }}" alt="Imagen actual" width="200"></p>
    @endif

    <label for="image">Cambiar imagen (opcional)</label>
    <input type="file" name="image" id="image" accept="image/*">
    @error('image') <span style="color:red">{{ $message }}</span> @enderror

    <button type="submit">Guardar cambios</button>
</form>
@endsection
