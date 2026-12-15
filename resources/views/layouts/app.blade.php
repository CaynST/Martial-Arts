<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Tenkaichi') · Oficina del torneo</title>
    <meta name="description" content="Cartelera, peleadores y resultados del Torneo de Artes Marciales Tenkaichi.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    <a class="solo-lectores" href="#contenido">Saltar al contenido</a>

    <header class="cabecera">
        <div class="cabecera__interior">
            <a class="marca" href="{{ route('cartelera') }}">
                <span class="marca__sello" aria-hidden="true">天</span>
                <span class="marca__texto">
                    <b>Tenkaichi</b>
                    <small>Oficina del torneo</small>
                </span>
            </a>

            <nav class="navegacion" aria-label="Navegación principal">
                @auth
                    <a href="{{ route('panel') }}" @if(request()->routeIs('panel')) aria-current="page" @endif>Panel</a>
                @endauth
                <a href="{{ route('cartelera') }}" @if(request()->routeIs('cartelera')) aria-current="page" @endif>Cartelera</a>
                <a href="{{ route('peleadores.index') }}" @if(request()->routeIs('peleadores.*')) aria-current="page" @endif>Peleadores</a>
                <a href="{{ route('duelos.index') }}" @if(request()->routeIs('duelos.*')) aria-current="page" @endif>Duelos</a>
                <a href="{{ route('resultados.index') }}" @if(request()->routeIs('resultados.*')) aria-current="page" @endif>Resultados</a>
            </nav>

            <div class="sesion">
                @auth
                    <span><b>{{ auth()->user()->name }}</b> · {{ auth()->user()->rolEtiqueta() }}</span>
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button class="enlace-salir" type="submit">Cerrar sesión</button>
                    </form>
                @else
                    <a class="sesion__ingreso" href="{{ route('login') }}">Ingresar</a>
                @endauth
            </div>
        </div>
    </header>

    <main id="contenido" class="contenedor @yield('ancho')">
        @include('partials.aviso')
        @yield('contenido')
    </main>

    <footer class="pie">
        <div class="pie__interior">
            <span><b>Tenkaichi</b> · Sistema de torneos de artes marciales</span>
            <span>Proyecto académico · Laravel {{ Illuminate\Foundation\Application::VERSION }} · SQLite</span>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
