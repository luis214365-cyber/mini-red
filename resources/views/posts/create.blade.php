{{-- resources/views/posts/create.blade.php — Guía 07 (8.1) / Guía 08 (10.4) --}}
@extends('layouts.app')

@section('titulo', 'Nueva publicación')

@section('contenido')
<h2>Nueva publicación</h2>

{{-- Bloque de errores general --}}
@if ($errors->any())
    <div>
        <strong>Revisa el formulario:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- enctype es necesario para subir la imagen --}}
<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="body">¿Qué estás pensando?</label>
        {{-- old('body') repuebla el texto si hubo error --}}
        <textarea name="body" id="body" rows="4">{{ old('body') }}</textarea>

        @error('body')
            <span style="color:red">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="image">Imagen (opcional)</label>
        <input type="file" name="image" id="image" accept="image/*">

        @error('image')
            <span style="color:red">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit">Publicar</button>
</form>
@endsection
