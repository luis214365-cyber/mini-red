<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    /** GET / y GET /posts — el muro. */
    public function index(): View
    {
        $posts = Post::with('user')
            ->withCount(['likes', 'comments'])      // likes_count y comments_count (evita N+1)
            ->when(auth()->check(), fn ($q) => $q->withExists([
                'likes as liked_by_me' => fn ($l) => $l->where('users.id', auth()->id()),
            ]))
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /** GET /posts/create */
    public function create(): View
    {
        return view('posts.create');
    }

    /** POST /posts */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        if ($request->hasFile('image')) {
            $datos['image'] = $request->file('image')->store('posts', 'public');
        }

        // La relación posts() asigna user_id automáticamente.
        $request->user()->posts()->create($datos);

        return redirect()->route('home')->with('status', 'Publicación creada con éxito.');
    }

    /** GET /posts/{post} */
    public function show(Post $post): View
    {
        $post->load(['user', 'comments.user'])->loadCount(['likes', 'comments']);
        $post->setAttribute('liked_by_me', $post->isLikedBy(auth()->user()));

        return view('posts.show', compact('post'));
    }

    /** GET /posts/{post}/edit  (middleware: auth + owner) */
    public function edit(Post $post): View
    {
        return view('posts.edit', compact('post'));
    }

    /** PUT/PATCH /posts/{post}  (middleware: auth + owner) */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $datos = $request->validated();
        unset($datos['remove_image']);

        if ($request->hasFile('image')) {
            // Reemplazar: borramos la anterior del disco.
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $datos['image'] = $request->file('image')->store('posts', 'public');
        } elseif ($request->boolean('remove_image') && $post->image) {
            Storage::disk('public')->delete($post->image);
            $datos['image'] = null;
        }

        $post->update($datos);

        return redirect()->route('posts.show', $post)->with('status', 'Publicación actualizada.');
    }

    /** DELETE /posts/{post}  (middleware: auth + owner) */
    public function destroy(Post $post): RedirectResponse
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('home')->with('status', 'Publicación eliminada.');
    }

    /** GET /posts/{post}/image/download — fuerza la descarga de la imagen. */
    public function downloadImage(Post $post): StreamedResponse
    {
        abort_unless($post->image && Storage::disk('public')->exists($post->image), 404, 'Este post no tiene imagen.');

        $extension = pathinfo($post->image, PATHINFO_EXTENSION) ?: 'jpg';

        return Storage::disk('public')->download($post->image, 'minired-post-' . $post->id . '.' . $extension);
    }
}

