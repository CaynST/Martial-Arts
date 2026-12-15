@extends('layouts.app')

@section('titulo', 'Peleadores')

@section('contenido')
    <div class="encabezado-pagina">
        <div>
            <h1>Peleadores</h1>
            <p class="texto-gris texto-chico" style="margin-top: 6px;">{{ $resumen['activos'] }} activos · {{ $resumen['inactivos'] }} inactivos · {{ $resumen['total'] }} fichas</p>
        </div>
        @if (auth()->user()?->esAdmin())
            <div class="encabezado-pagina__acciones">
                <a class="boton" href="{{ route('peleadores.create') }}">
                    <x-icono nombre="plus" :tamano="16" />
                    Inscribir peleador
                </a>
            </div>
        @endif
    </div>

    <form class="filtros" method="GET" action="{{ route('peleadores.index') }}" role="search">
        <label class="solo-lectores" for="q">Buscar peleador</label>
        <input id="q" name="q" type="search" value="{{ $filtros['q'] ?? '' }}" placeholder="Nombre, alias, universo o raza">

        <label class="solo-lectores" for="categoria">Categoría</label>
        <select id="categoria" name="categoria">
            <option value="">Toda categoría</option>
            @foreach (App\Models\Peleador::CATEGORIAS as $categoria)
                <option value="{{ $categoria }}" @selected(($filtros['categoria'] ?? '') === $categoria)>{{ $categoria }}</option>
            @endforeach
        </select>

        <label class="solo-lectores" for="nivel">Nivel</label>
        <select id="nivel" name="nivel">
            <option value="">Todo nivel</option>
            @foreach (App\Models\Peleador::NIVELES as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected(($filtros['nivel'] ?? '') === $valor)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <label class="solo-lectores" for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todo estado</option>
            @foreach (App\Models\Peleador::ESTADOS as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $etiqueta }}</option>
            @endforeach
        </select>

        <button class="boton" type="submit">
            <x-icono nombre="buscar" :tamano="16" />
            Filtrar
        </button>

        @if (array_filter($filtros))
            <a class="limpiar" href="{{ route('peleadores.index') }}">Limpiar filtros</a>
        @endif
    </form>

    <div class="guia">
        <span>Plantel del torneo</span>
        <span>{{ $peleadores->total() }} {{ $peleadores->total() === 1 ? 'peleador' : 'peleadores' }}</span>
    </div>

    <div class="tabla-envoltorio">
        <table class="tabla">
            <thead>
                <tr>
                    <th scope="col">Peleador</th>
                    <th scope="col" class="oculto-movil">Origen</th>
                    <th scope="col" class="oculto-movil">Categoría</th>
                    <th scope="col">Nivel</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="der oculto-movil">Edad</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peleadores as $peleador)
                    <tr>
                        <td class="principal">
                            <a href="{{ route('peleadores.show', $peleador) }}">{{ $peleador->nombre }}</a>
                            <span class="secundario">{{ $peleador->alias }}</span>
                            <span class="secundario solo-movil">{{ $peleador->universo }} · {{ $peleador->categoria }}</span>
                        </td>
                        <td class="oculto-movil">
                            {{ $peleador->universo }}
                            <span class="secundario">{{ $peleador->raza }}</span>
                        </td>
                        <td class="oculto-movil">{{ $peleador->categoria }}</td>
                        <td><x-cinta :nivel="$peleador->nivel" /></td>
                        <td><x-sello :estado="$peleador->estado" /></td>
                        <td class="der fecha oculto-movil">{{ $peleador->edad }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="tabla__vacia">Ningún peleador coincide con los filtros. Probá limpiarlos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.paginacion', ['paginador' => $peleadores])
@endsection
