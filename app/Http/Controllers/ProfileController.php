<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /** GET /users/{user} — perfil público (vista de la Guía 03, sección 9.4) */
    public function show(User $user)
    {
        // La vista del maestro usa la variable $usuario.
        return view('profiles.show', ['usuario' => $user]);
    }

    /** GET /profile/edit — formulario del perfil (Guía 08, sección 10.3) */
    public function edit()
    {
        return view('profiles.edit');
    }

    /**
     * PUT /profile — Guía 08: updateAvatar(), ampliado con la bio.
     */
    public function update(Request $request)
    {
        // 1) Validamos (avatar ahora es opcional porque también se puede cambiar solo la bio).
        $datos = $request->validate([
            'bio'    => 'nullable|string|max:200',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('avatar')) {
            // 2) Borramos el avatar anterior, si lo tenía.
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // 3) Guardamos el nuevo en storage/app/public/avatars.
            $ruta = $request->file('avatar')->store('avatars', 'public');

            // 4) Guardamos la RUTA en la BD.
            $user->update(['avatar' => $ruta]);
        }

        $user->update(['bio' => $datos['bio'] ?? null]);

        return back()->with('status', 'Perfil actualizado.');
    }
}
