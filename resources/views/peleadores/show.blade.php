@extends('layouts.app')

@section('titulo', $peleador->nombre)

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>{{ $peleador->nombre }}</h1>
            <p class="texto-gris texto-chico" style="margin-top: 6px;">{{ $peleador->alias }} · {{ $peleador->universo }}</p>
        </div>
        <div class="encabezado-pagina__acciones">
            <x-sello :estado="$peleador->estado" />
            @if (auth()->user()?->esAdmin())
                <a class="boton boton--linea boton--chico" href="{{ route('peleadores.edit', $peleador) }}">Editar ficha</a>
                <form method="POST" action="{{ route('peleadores.estado', $peleador) }}">
                    @csrf
                    @method('PATCH')
                    <button class="boton boton--linea boton--chico" type="submit">
                        {{ $peleador->estado === 'activo' ? 'Dar de baja' : 'Reactivar' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('peleadores.destroy', $peleador) }}" data-confirmar="¿Eliminar la ficha de {{ $peleador->nombre }}? Si tiene duelos, quedará inactivo.">
                    @csrf
                    @method('DELETE')
                    <button class="boton boton--peligro boton--chico" type="submit">Eliminar</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grilla-ficha">
        <div>
            <section aria-labelledby="historial-titulo">
                <div class="seccion__cabeza">
                    <h2 id="historial-titulo">Historial de combates</h2>
                    <span class="texto-gris texto-chico">{{ $combates }} {{ $combates === 1 ? 'duelo' : 'duelos' }}</span>
                </div>
                <div class="tabla-envoltorio">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Fecha</th>
                                <th scope="col">Rival</th>
                                <th scope="col">Resultado</th>
                                <th scope="col" class="oculto-movil">Arena</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($duelos as $duelo)
                                @php
                                    $rival = $duelo->peleador_1_id === $peleador->id ? $duelo->peleador2 : $duelo->peleador1;
                                    $gano = $duelo->resultado?->ganador_id === $peleador->id;
                                @endphp
                                <tr>
                                    <td class="fecha">{{ ucfirst($duelo->fecha->locale('es')->isoFormat('D MMM YYYY')) }}</td>
                                    <td class="principal">
                                        <a href="{{ route('duelos.show', $duelo) }}">{{ $rival->nombre }}</a>
                                        <span class="secundario">{{ $duelo->ronda }}<span class="solo-movil"> · {{ $duelo->arena }}</span></span>
                                    </td>
                                    <td>
                                        @if ($duelo->estado === 'cancelado')
                                            <x-sello estado="cancelado" />
                                        @elseif ($duelo->resultado)
                                            <span class="principal">{{ $gano ? 'Victoria' : 'Derrota' }}</span>
                                            <span class="secundario">{{ $duelo->resultado->tipo_etiqueta }}</span>
                                        @else
                                            <x-sello :estado="$duelo->estado" />
                                        @endif
                                    </td>
                                    <td class="oculto-movil">{{ $duelo->arena }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="tabla__vacia">Todavía no tiene combates registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside>
            <div class="seccion__cabeza">
                <h2>Ficha</h2>
            </div>
            <dl class="ficha" style="margin-top: 0;">
                <div>
                    <dt>Alias de combate</dt>
                    <dd>{{ $peleador->alias }}</dd>
                </div>
                <div>
                    <dt>Universo o planeta</dt>
                    <dd>{{ $peleador->universo }}</dd>
                </div>
                <div>
                    <dt>Raza o especie</dt>
                    <dd>{{ $peleador->raza }}</dd>
                </div>
                <div>
                    <dt>Edad</dt>
                    <dd>{{ $peleador->edad }} años</dd>
                </div>
                <div>
                    <dt>Categoría de combate</dt>
                    <dd>{{ $peleador->categoria }}</dd>
                </div>
                <div>
                    <dt>Nivel de experiencia</dt>
                    <dd><x-cinta :nivel="$peleador->nivel" /></dd>
                </div>
                <div>
                    <dt>Estado</dt>
                    <dd>{{ $peleador->estado === 'activo' ? 'Activo' : 'Inactivo' }}</dd>
                </div>
                <div>
                    <dt>Récord</dt>
                    <dd>{{ $victorias }} {{ $victorias === 1 ? 'victoria' : 'victorias' }} en {{ $combates }} {{ $combates === 1 ? 'combate' : 'combates' }}</dd>
                </div>
            </dl>
            <p class="texto-gris texto-chico margen-arriba">Un peleador inactivo conserva su historial, pero no se ofrece al programar nuevos duelos.</p>
        </aside>
    </div>
@endsection
