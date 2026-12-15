@extends('layouts.app')

@section('titulo', 'Acceso restringido')

@section('contenido')
    <div style="max-width: 620px; margin: 0 auto; padding: 40px 0;">
        <h1 style="font-family: var(--display); font-size: 42px; line-height: 1.05;">Esta acción es de la oficina.</h1>
        <p class="texto-gris margen-arriba">Tu cuenta puede consultar la cartelera, pero no administrar peleadores, duelos ni resultados. Si necesitás permisos, pedí una cuenta de administración.</p>
        <div class="acciones margen-arriba">
            <a class="boton" href="{{ route('cartelera') }}">Volver a la cartelera</a>
            <a class="boton boton--linea" href="{{ route('panel') }}">Ir a mi panel</a>
        </div>
    </div>
@endsection
