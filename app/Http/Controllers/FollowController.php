<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class FollowController extends Controller
{
    /**
     * POST /users/{user}/follow
     * El usuario autenticado empieza a seguir a $user.
     *
     * Ruta: Route::post('/users/{user}/follow', FollowController::class);
     */
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        $actual = $request->user();

        // Regla 1: no puedes seguirte a ti mismo.
        if ($actual->is($user)) {
            return back()->with('error', 'No puedes seguirte a ti mismo.');
        }

        // Regla 2: evitar duplicados. syncWithoutDetaching agrega la
        // relación en la tabla pivote "follows" sin borrar las existentes.
        // La relación following() es un belongsToMany auto-referencial.
        $actual->following()->syncWithoutDetaching([$user->id]);

        return back()->with('ok', "Ahora sigues a {$user->name}.");
    }

    /**
     * DELETE /users/{user}/follow
     * Dejar de seguir. (Método extra; la ruta lo apunta explícitamente.)
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->user()->following()->detach($user->id);

        return back()->with('ok', "Dejaste de seguir a {$user->name}.");
    }
}
