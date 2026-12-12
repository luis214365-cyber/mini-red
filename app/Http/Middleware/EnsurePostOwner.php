<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePostOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1) Obtener el post desde los parámetros de la ruta.
        //    Gracias al "route model binding", {post} ya viene como objeto Post.
        $post = $request->route('post');

        // 2) Comparar el dueño del post con el usuario autenticado.
        //    Si no coinciden, cortamos con un 403 (Prohibido).
        if (! $request->user() || $post->user_id !== $request->user()->id) {
            abort(403, 'No puedes modificar un post que no es tuyo.');
        }

        // 3) Todo correcto: dejar continuar al controlador.
        return $next($request);
    }
}
