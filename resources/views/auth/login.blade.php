@extends('layouts.auth')

@section('titulo', 'Ingresar')

@section('contenido')
    <div class="acceso">
        <div class="acceso__formulario">
            <div class="acceso__caja">
                <h1>Ingresar a la oficina</h1>
                <p>Acceso para administración y espectadores del torneo.</p>

                <form method="POST" action="{{ route('login') }}" data-validar novalidate>
                    @csrf

                    <div class="stack">
                        <div class="campo">
                            <label for="email">Correo electrónico</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nombre@torneo.test" aria-describedby="email-error">
                            <p class="campo__error" id="email-error" data-error-campo>@error('email'){{ $message }}@enderror</p>
                        </div>

                        <div class="campo">
                            <label for="password">Contraseña</label>
                            <input id="password" name="password" type="password" required autocomplete="current-password" aria-describedby="password-error">
                            <p class="campo__error" id="password-error" data-error-campo>@error('password'){{ $message }}@enderror</p>
                        </div>

                        <label style="display: flex; align-items: center; gap: 9px; font-size: 13px; color: var(--tinta-suave);">
                            <input type="checkbox" name="recordar" value="1" style="width: 16px; height: 16px; min-height: 0; accent-color: var(--tinta);">
                            Mantener la sesión abierta
                        </label>
                    </div>

                    <button class="boton boton--ancho" type="submit" style="margin-top: 22px;">Ingresar</button>
                </form>

                <p class="acceso__pie">
                    ¿Todavía no tenés cuenta? <a href="{{ route('registro') }}">Registrate como espectador</a>.
                </p>

                <div style="margin-top: 28px; border-top: 1px solid var(--regla); padding-top: 16px;">
                    <p class="texto-gris texto-chico" style="margin-bottom: 8px;">Cuentas de demostración</p>
                    <dl class="datos" style="border-top: 0;">
                        <div><dt>Administración</dt><dd>admin@torneo.test · password</dd></div>
                        <div><dt>Espectador</dt><dd>espectador@torneo.test · password</dd></div>
                    </dl>
                </div>
            </div>
        </div>

        <aside class="acceso__panel" aria-label="Torneo">
            <div class="acceso__sello" aria-hidden="true">天</div>
            <div>
                <h2>Cada combate queda asentado.</h2>
                <p>La cartelera, los contendientes y los resultados del Torneo 27, en un solo registro.</p>
            </div>
            <div class="acceso__datos">
                <div><span>Arena principal</span><b>Pabellón central</b></div>
                <div><span>Rondas</span><b>Octavos a final</b></div>
                <div><span>Registro</span><b>Laravel · SQLite</b></div>
            </div>
        </aside>
    </div>
@endsection
