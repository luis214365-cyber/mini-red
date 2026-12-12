<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /** Muestra el formulario de login (GET /login) — Guía 05: showLogin() */
    public function create()
    {
        return view('auth.login');
    }

    /** Procesa el login (POST /login) — Guía 05: login() */
    public function store(Request $request)
    {
        // 1) Validar la entrada.
        $credenciales = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2) ¿Marcó "recordarme"? (checkbox opcional)
        $remember = $request->boolean('remember');

        // 3) Intentar autenticar (Auth::attempt usa Hash::check por dentro).
        if (Auth::attempt($credenciales, $remember)) {

            // 4) Login correcto: regenerar la sesión (seguridad).
            $request->session()->regenerate();

            // 5) Redirigir a donde el usuario quería ir, o al inicio.
            return redirect()->intended(route('home'));
        }

        // 6) Credenciales inválidas: volver atrás con un error.
        return back()
            ->withErrors([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ])
            ->onlyInput('email');
    }

    /** Cierra la sesión (POST /logout) — Guía 05: logout() */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Sesión cerrada correctamente.');
    }
}
