<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * GET / y GET /posts — el muro (Guía 03, sección 9.3).
     */
    public function index(): View
    {
        // withCount evita el problema N+1 para los conteos.
        // with('user') carga el autor de cada post de una sola vez (eager loading).
        $posts = Post::with('user')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * GET /posts/create — formulario (Guía 02).
     */
    public function create(): View
    {
        return view('posts.create');
    }

    /**
     * POST /posts — Guía 07 (StorePostRequest) + Guía 02/08 (imagen).
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        // validated() devuelve SOLO los campos validados.
        $datos = $request->validated();

        // Si subieron imagen, la guardamos y nos quedamos con su ruta.
        if ($request->hasFile('image')) {
            $datos['image'] = $request->file('image')->store('posts', 'public');
        }

        // Creamos el post asociado al usuario logueado.
        // La relación posts() asigna user_id automáticamente.
        $request->user()->posts()->create($datos);

        // Patrón PRG: redirigimos con mensaje de éxito.
        return redirect()->route('posts.index')
            ->with('status', 'Publicación creada con éxito.');
    }

    /**
     * GET /posts/{post} — Guía 02.
     */
    public function show(Post $post): View
    {
        $post->load(['user', 'comments.user'])
             ->loadCount('likes');

        return view('posts.show', ['post' => $post]);
    }

    /**
     * GET /posts/{post}/edit — Guía 02.
     * La seguridad (solo el autor) la pone el middleware "owner" (Guía 06).
     */
    public function edit(Post $post): View
    {
        return view('posts.edit', ['post' => $post]);
    }

    /**
     * PUT/PATCH /posts/{post} — Guía 02 (protegida con "owner").
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $datos = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        // Reemplazar imagen: borramos la anterior si llega una nueva.
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $datos['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($datos);

        return redirect()->route('posts.show', $post)
            ->with('status', 'Publicación actualizada.');
    }

    /**
     * DELETE /posts/{post} — Guía 02/08 (protegida con "owner").
     */
    public function destroy(Post $post): RedirectResponse
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('status', 'Publicación eliminada.');
    }

    /**
     * GET /posts/{post}/image/download — Guía 08: descargarImagenPost().
     */
    public function downloadImage(Post $post)
    {
        // Si el post no tiene imagen, devolvemos 404.
        abort_unless($post->image, 404, 'Este post no tiene imagen.');

        return Storage::disk('public')->download(
            $post->image,
            'minired-post-' . $post->id . '.jpg'
        );
    }
}
