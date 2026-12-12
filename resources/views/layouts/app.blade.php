{{-- resources/views/layouts/app.blade.php — Guía 05 (5.1) + menú de la Guía 03 (9.1) --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Importante para peticiones AJAX: expone el token CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MiniRed — @yield('titulo', 'Red social')</title>
    @stack('estilos')
</head>
<body>
    <header>
        <h1><a href="{{ route('home') }}">MiniRed</a></h1>

        {{-- Menú que cambia según si hay sesión o no --}}
        <nav>
            <a href="{{ route('home') }}">Feed</a>

            @auth
                <span>Hola, {{ Auth::user()->name }}</span>

                {{-- Avatar del usuario logueado (si tiene) --}}
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                         alt="avatar" width="32" height="32">
                @endif

                <a href="{{ route('posts.create') }}">Publicar</a>
                <a href="{{ route('profiles.show', auth()->user()) }}">Mi perfil</a>
                <a href="{{ route('profile.edit') }}">Editar perfil</a>

                {{-- Logout: SIEMPRE como formulario POST + @csrf --}}
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endguest
        </nav>
    </header>

    <main>
        {{-- Mensajes flash: los controladores del maestro usan 'status', 'ok' y 'error' --}}
        @if(session('status'))
            <p style="color:green">{{ session('status') }}</p>
        @endif
        @if(session('ok'))
            <p style="color:green">{{ session('ok') }}</p>
        @endif
        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        @yield('contenido')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} MiniRed</p>
    </footer>

    @stack('scripts')
</body>
</html>
