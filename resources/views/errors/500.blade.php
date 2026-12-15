@extends('layouts.app')

@section('titulo', 'Error del servidor')

@section('contenido')
    <div style="max-width: 620px; margin: 0 auto; padding: 40px 0;">
        <h1 style="font-family: var(--display); font-size: 42px; line-height: 1.05;">Algo se rompió en la oficina.</h1>
        <p class="texto-gris margen-arriba">El torneo sigue en pie, pero esta página no pudo cargarse. Probá de nuevo desde la cartelera.</p>
        <div class="acciones margen-arriba">
            <a class="boton" href="{{ route('cartelera') }}">Volver a la cartelera</a>
        </div>
    </div>
@endsection
