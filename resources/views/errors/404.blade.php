@extends('layouts.app')

@section('titulo', 'Página no encontrada')

@section('contenido')
    <div class="contenedor--angosto" style="max-width: 620px; margin: 0 auto; padding: 40px 0;">
        <h1 style="font-family: var(--display); font-size: 42px; line-height: 1.05;">Esa página no existe.</h1>
        <p class="texto-gris margen-arriba">El combate que buscás no está en la cartelera. Revisá la dirección o volvé al panel.</p>
        <div class="acciones margen-arriba">
            <a class="boton" href="{{ route('cartelera') }}">Volver a la cartelera</a>
            <a class="boton boton--linea" href="{{ route('duelos.index') }}">Ver duelos</a>
        </div>
    </div>
@endsection
