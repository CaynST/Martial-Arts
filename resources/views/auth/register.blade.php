@extends('layouts.auth')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <div class="acceso">
        <div class="acceso__formulario">
            <div class="acceso__caja">
                <h1>Crear una cuenta</h1>
                <p>Las cuentas nuevas son de espectador: consultan la cartelera y los resultados.</p>

                <form method="POST" action="{{ route('registro') }}" data-validar novalidate>
                    @csrf

                    <div class="stack">
                        <div class="campo">
                            <label for="name">Nombre</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required minlength="3" maxlength="80" autofocus autocomplete="name" placeholder="Tu nombre" aria-describedby="name-error">
                            <p class="campo__error" id="name-error" data-error-campo>@error('name'){{ $message }}@enderror</p>
                        </div>

                        <div class="campo">
                            <label for="email">Correo electrónico</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nombre@correo.com" aria-describedby="email-error">
                            <p class="campo__error" id="email-error" data-error-campo>@error('email'){{ $message }}@enderror</p>
                        </div>

                        <div class="campo">
                            <label for="password">Contraseña</label>
                            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" aria-describedby="password-error password-ayuda">
                            <p class="campo__ayuda" id="password-ayuda">Al menos 8 caracteres.</p>
                            <p class="campo__error" id="password-error" data-error-campo>@error('password'){{ $message }}@enderror</p>
                        </div>

                        <div class="campo">
                            <label for="password_confirmation">Repetir contraseña</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
                        </div>
                    </div>

                    <button class="boton boton--ancho" type="submit" style="margin-top: 22px;">Crear cuenta</button>
                </form>

                <p class="acceso__pie">
                    ¿Ya tenés cuenta? <a href="{{ route('login') }}">Ingresá</a>.
                </p>
            </div>
        </div>

        <aside class="acceso__panel" aria-label="Torneo">
            <div class="acceso__sello" aria-hidden="true">天</div>
            <div>
                <h2>La cartelera abierta.</h2>
                <p>Consultá peleadores, duelos programados y cada resultado del torneo.</p>
            </div>
            <div class="acceso__datos">
                <div><span>Peleadores</span><b>12 inscriptos</b></div>
                <div><span>Duelos</span><b>10 en cartelera</b></div>
                <div><span>Acceso</span><b>Espectador</b></div>
            </div>
        </aside>
    </div>
@endsection
