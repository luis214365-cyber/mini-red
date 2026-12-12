<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;

class CommentController extends Controller
{
    /** POST /posts/{post}/comments — Guía 07 */
    public function store(StoreCommentRequest $request)
    {
        $datos = $request->validated();

        Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $datos['post_id'],
            'body'    => $datos['body'],
        ]);

        // Volvemos a la página anterior (donde está el post).
        return back()->with('status', 'Comentario publicado.');
    }

    /**
     * DELETE /comments/{comment}
     * (No viene en las diapositivas: misma idea que EnsurePostOwner de la Guía 06.)
     */
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403, 'No puedes borrar un comentario que no es tuyo.');
        }

        $comment->delete();

        return back()->with('status', 'Comentario eliminado.');
    }
}
