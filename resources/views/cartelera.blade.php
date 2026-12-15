@extends('layouts.app')

@section('titulo', 'Cartelera')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Cartelera del torneo</h1>
        <div class="contexto">
            <b>Torneo 27 · Tenkaichi Budōkai</b>
            {{ $resumen['peleadores'] }} peleadores activos · {{ $resumen['duelos'] }} duelos
        </div>
    </div>

    @if ($proximo)
        <section class="placa" aria-labelledby="proximo-titulo">
            <div class="placa__cabeza">
                <span id="proximo-titulo">Próximo combate · N.º {{ str_pad($proximo->id, 2, '0', STR_PAD_LEFT) }} · {{ $proximo->ronda }}</span>
                <x-sello :estado="$proximo->estado" />
            </div>

            <div class="combate">
                <div class="combate__lado">
                    <div class="combate__alias">{{ $proximo->peleador1->universo }}</div>
                    <div class="combate__nombre">{{ $proximo->peleador1->nombre }}</div>
                    <div class="combate__meta">{{ $proximo->peleador1->alias }} · {{ $proximo->peleador1->nivel_etiqueta }}</div>
                </div>
                <div class="combate__versus" aria-hidden="true">対</div>
                <div class="combate__lado combate__lado--der">
                    <div class="combate__alias">{{ $proximo->peleador2->universo }}</div>
                    <div class="combate__nombre">{{ $proximo->peleador2->nombre }}</div>
                    <div class="combate__meta">{{ $proximo->peleador2->alias }} · {{ $proximo->peleador2->nivel_etiqueta }}</div>
                </div>
            </div>

            <dl class="combate__datos">
                <div class="combate__dato">
                    <dt>Fecha</dt>
                    <dd>{{ ucfirst($proximo->fecha->locale('es')->isoFormat('dddd D [de] MMMM')) }}</dd>
                </div>
                <div class="combate__dato">
                    <dt>Hora</dt>
                    <dd>{{ $proximo->hora_humana }}</dd>
                </div>
                <div class="combate__dato">
                    <dt>Arena</dt>
                    <dd>{{ $proximo->arena }}</dd>
                </div>
            </dl>

            <div class="placa__pie">
                <span class="nota">{{ $proximo->estado === 'en_curso' ? 'El combate está en curso.' : 'Entrada abierta hasta el inicio del combate.' }}</span>
                <a class="boton boton--linea boton--chico" href="{{ route('duelos.show', $proximo) }}">Ver ficha</a>
                @guest
                    <a class="boton boton--chico" href="{{ route('login') }}">Ingresar</a>
                @endguest
            </div>
        </section>
    @else
        <section class="placa">
            <div class="placa__cabeza"><span>Próximo combate</span></div>
            <div style="padding: 34px 26px;">
                <h2 style="font-family: var(--display); font-size: 26px;">La cartelera está en preparación.</h2>
                <p class="texto-gris margen-arriba">Cuando la oficina programe el primer duelo, aparecerá acá.</p>
            </div>
        </section>
    @endif

    <div class="grilla-panel" style="margin-top: 34px;">
        <div>
            <section aria-labelledby="programados-titulo">
                <div class="seccion__cabeza">
                    <h2 id="programados-titulo">Próximos combates</h2>
                    <a class="enlace" href="{{ route('duelos.index') }}">Toda la cartelera →</a>
                </div>
                <div class="tabla-envoltorio">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Fecha</th>
                                <th scope="col">Combate</th>
                                <th scope="col" class="oculto-movil">Arena</th>
                                <th scope="col">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($programados as $duelo)
                                <tr>
                                    <td class="fecha">
                                        {{ ucfirst($duelo->fecha->locale('es')->isoFormat('ddd D MMM')) }}
                                        <span class="secundario">{{ $duelo->hora_humana }}</span>
                                    </td>
                                    <td class="principal">
                                        <a href="{{ route('duelos.show', $duelo) }}">{{ $duelo->peleador1->nombre }} vs {{ $duelo->peleador2->nombre }}</a>
                                        <span class="secundario">{{ $duelo->ronda }}<span class="solo-movil"> · {{ $duelo->arena }}</span></span>
                                    </td>
                                    <td class="oculto-movil">{{ $duelo->arena }}</td>
                                    <td><x-sello :estado="$duelo->estado" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="tabla__vacia">No hay combates programados por ahora.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside>
            <section aria-labelledby="plantel-titulo">
                <div class="seccion__cabeza">
                    <h2 id="plantel-titulo">Peleadores activos</h2>
                    <a class="enlace" href="{{ route('peleadores.index') }}">{{ $plantel->count() }} de {{ $resumen['peleadores'] }} · Ver plantel →</a>
                </div>
                <div class="tabla-envoltorio">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Peleador</th>
                                <th scope="col" class="der">Nivel</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plantel as $peleador)
                                <tr>
                                    <td class="principal">
                                        <a href="{{ route('peleadores.show', $peleador) }}">{{ $peleador->nombre }}</a>
                                        <span class="secundario">{{ $peleador->alias }}</span>
                                    </td>
                                    <td class="der"><x-cinta :nivel="$peleador->nivel" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </aside>
    </div>

    <section class="seccion" aria-labelledby="resultados-titulo">
        <div class="seccion__cabeza">
            <h2 id="resultados-titulo">Últimos resultados</h2>
            <a class="enlace" href="{{ route('resultados.index') }}">Ver todos →</a>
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
                    @forelse ($finalizados as $duelo)
                        <tr>
                            <td class="fecha">{{ ucfirst($duelo->fecha->locale('es')->isoFormat('D MMM')) }}</td>
                            <td class="principal">
                                <a href="{{ route('duelos.show', $duelo) }}">{{ $duelo->peleador1->nombre }} vs {{ $duelo->peleador2->nombre }}</a>
                                <span class="secundario">{{ $duelo->ronda }} · {{ $duelo->arena }}</span>
                                <span class="secundario solo-movil">{{ $duelo->resultado?->tipo_etiqueta }} · {{ $duelo->resultado?->duracion_humana }}</span>
                            </td>
                            <td class="principal">{{ $duelo->resultado?->ganador?->nombre }}</td>
                            <td class="oculto-movil">{{ $duelo->resultado?->tipo_etiqueta }}</td>
                            <td class="der fecha oculto-movil">{{ $duelo->resultado?->duracion_humana }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="tabla__vacia">Todavía no hay resultados registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
