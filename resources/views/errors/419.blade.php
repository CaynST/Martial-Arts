@extends('layouts.app')

@section('titulo', 'Sesión expirada')

@section('contenido')
    <div style="max-width: 620px; margin: 0 auto; padding: 40px 0;">
        <h1 style="font-family: var(--display); font-size: 42px; line-height: 1.05;">La sesión expiró.</h1>
        <p class="texto-gris margen-arriba">El formulario estuvo abierto demasiado tiempo o la página se recargó. Volvé a intentarlo.</p>
        <div class="acciones margen-arriba">
            <a class="boton" href="{{ url()->previous() }}">Volver</a>
            <a class="boton boton--linea" href="{{ route('cartelera') }}">Ir a la cartelera</a>
        </div>
    </div>
@endsection
