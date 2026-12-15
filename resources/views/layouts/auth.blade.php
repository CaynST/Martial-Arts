<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Tenkaichi</title>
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
            <div class="sesion">
                <a href="{{ route('cartelera') }}">Volver a la cartelera</a>
            </div>
        </div>
    </header>

    <main id="contenido">
        @yield('contenido')
    </main>

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
