@extends('layouts.app')

@section('titulo', 'Resultados')

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>Resultados</h1>
            <p class="texto-gris texto-chico" style="margin-top: 6px;">Combates cerrados por la oficina del torneo</p>
        </div>
        <div class="contexto">
            <b>{{ $resultados->total() }} {{ $resultados->total() === 1 ? 'resultado' : 'resultados' }}</b>
            <a href="{{ route('duelos.index') }}">Ver la cartelera</a>
        </div>
    </div>

    <div class="tabla-envoltorio">
        <table class="tabla">
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Combate</th>
                    <th scope="col">Ganador</th>
                    <th scope="col" class="oculto-movil">Victoria</th>
                    <th scope="col" class="der oculto-movil">Duración</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($resultados as $resultado)
                    <tr>
                        <td class="fecha">{{ ucfirst($resultado->duelo->fecha->locale('es')->isoFormat('D MMM YYYY')) }}</td>
                        <td class="principal">
                            <a href="{{ route('duelos.show', $resultado->duelo) }}">
                                {{ $resultado->duelo->peleador1->nombre }} vs {{ $resultado->duelo->peleador2->nombre }}
                            </a>
                            <span class="secundario">{{ $resultado->duelo->ronda }} · {{ $resultado->duelo->arena }}</span>
                            <span class="secundario solo-movil">{{ $resultado->tipo_etiqueta }} · {{ $resultado->duracion_humana }}</span>
                        </td>
                        <td class="principal">{{ $resultado->ganador->nombre }}</td>
                        <td class="oculto-movil">{{ $resultado->tipo_etiqueta }}</td>
                        <td class="der fecha oculto-movil">{{ $resultado->duracion_humana }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="tabla__vacia">Todavía no hay resultados registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.paginacion', ['paginador' => $resultados])
@endsection
