<?php

namespace App\Http\Controllers;

use App\Models\Post;

class LikeController extends Controller
{
    /**
     * POST /posts/{post}/like — dar "me gusta" (Guía 04, sección 8.2).
     * syncWithoutDetaching (igual que en FollowController, Guía 02) evita
     * el error del índice único si el usuario ya había dado like.
     */
    public function store(Post $post)
    {
        auth()->user()->likedPosts()->syncWithoutDetaching([$post->id]);

        return back(); // vuelve a la página anterior
    }

    /**
     * DELETE /posts/{post}/like — quitar "me gusta" (Guía 04: detach).
     */
    public function destroy(Post $post)
    {
        auth()->user()->likedPosts()->detach($post->id);

        return back();
    }
}
