@extends('layouts.app')

@section('titulo', 'Duelos')

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>Duelos</h1>
            <p class="texto-gris texto-chico" style="margin-top: 6px;">
                {{ $resumen['programados'] }} {{ $resumen['programados'] === 1 ? 'programado' : 'programados' }} · {{ $resumen['enCurso'] }} en curso · {{ $resumen['finalizados'] }} {{ $resumen['finalizados'] === 1 ? 'finalizado' : 'finalizados' }} · {{ $resumen['cancelados'] }} {{ $resumen['cancelados'] === 1 ? 'cancelado' : 'cancelados' }}
            </p>
        </div>
        @if (auth()->user()?->esAdmin())
            <div class="encabezado-pagina__acciones">
                <a class="boton" href="{{ route('duelos.create') }}">
                    <x-icono nombre="plus" :tamano="16" />
                    Programar duelo
                </a>
            </div>
        @endif
    </div>

    <form class="filtros" method="GET" action="{{ route('duelos.index') }}" role="search">
        <label class="solo-lectores" for="q">Buscar duelo</label>
        <input id="q" name="q" type="search" value="{{ $filtros['q'] ?? '' }}" placeholder="Peleador o arena">

        <label class="solo-lectores" for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todo estado</option>
            @foreach (App\Models\Duelo::ESTADOS as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <label class="solo-lectores" for="ronda">Ronda</label>
        <select id="ronda" name="ronda">
            <option value="">Toda ronda</option>
            @foreach (App\Models\Duelo::RONDAS as $ronda)
                <option value="{{ $ronda }}" @selected(($filtros['ronda'] ?? '') === $ronda)>{{ $ronda }}</option>
            @endforeach
        </select>

        <label class="solo-lectores" for="arena">Arena</label>
        <select id="arena" name="arena">
            <option value="">Toda arena</option>
            @foreach ($arenas as $arena)
                <option value="{{ $arena }}" @selected(($filtros['arena'] ?? '') === $arena)>{{ $arena }}</option>
            @endforeach
        </select>

        <button class="boton" type="submit">
            <x-icono nombre="buscar" :tamano="16" />
            Filtrar
        </button>

        @if (array_filter($filtros))
            <a class="limpiar" href="{{ route('duelos.index') }}">Limpiar filtros</a>
        @endif
    </form>

    <div class="guia">
        <span>Cartelera oficial</span>
        <span>{{ $duelos->total() }} {{ $duelos->total() === 1 ? 'duelo' : 'duelos' }}</span>
    </div>

    <div class="tabla-envoltorio">
        <table class="tabla">
            <thead>
                <tr>
                    <th scope="col" class="oculto-movil">N.º</th>
                    <th scope="col">Combate</th>
                    <th scope="col">Fecha y hora</th>
                    <th scope="col" class="oculto-movil">Arena</th>
                    <th scope="col" class="oculto-movil">Ronda</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Ganador</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($duelos as $duelo)
                    <tr>
                        <td class="num oculto-movil">{{ str_pad($duelo->id, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="principal">
                            <a href="{{ route('duelos.show', $duelo) }}">{{ $duelo->peleador1->nombre }} vs {{ $duelo->peleador2->nombre }}</a>
                            <span class="secundario">{{ $duelo->peleador1->alias }} · {{ $duelo->peleador2->alias }}</span>
                            <span class="secundario solo-movil">{{ $duelo->ronda }} · {{ $duelo->arena }}</span>
                        </td>
                        <td class="fecha">
                            {{ ucfirst($duelo->fecha->locale('es')->isoFormat('D MMM YYYY')) }}
                            <span class="secundario">{{ $duelo->hora_humana }}</span>
                        </td>
                        <td class="oculto-movil">{{ $duelo->arena }}</td>
                        <td class="oculto-movil">{{ $duelo->ronda }}</td>
                        <td><x-sello :estado="$duelo->estado" /></td>
                        <td class="principal">{{ $duelo->resultado?->ganador?->nombre ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="tabla__vacia">Ningún duelo coincide con los filtros. Probá limpiarlos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.paginacion', ['paginador' => $duelos])
@endsection
