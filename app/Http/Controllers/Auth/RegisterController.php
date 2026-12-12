<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /** Muestra el formulario de registro (GET /register) — Guía 05: showRegister() */
    public function create()
    {
        return view('auth.register');
    }

    /** Procesa el registro (POST /register) — Guía 07 (RegisterRequest) + Guía 05 */
    public function store(RegisterRequest $request)
    {
        $datos = $request->validated();

        $user = User::create([
            'name'     => $datos['name'],
            'email'    => $datos['email'],
            // SIEMPRE hasheamos la contraseña, nunca la guardamos en texto plano.
            'password' => Hash::make($datos['password']),
            'bio'      => $datos['bio'] ?? null,
            // Avatar opcional (Guía 08): guardamos la RUTA que devuelve store().
            'avatar'   => $request->hasFile('avatar')
                ? $request->file('avatar')->store('avatars', 'public')
                : null,
        ]);

        // INICIAR SESIÓN automáticamente tras registrarse.
        Auth::login($user);

        // Regenerar la sesión por seguridad (previene fijación de sesión).
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('status', '¡Bienvenido a MiniRed, ' . $user->name . '!');
    }
}
