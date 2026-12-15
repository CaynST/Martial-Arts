@extends('layouts.app')

@section('titulo', 'Panel del torneo')

@section('contenido')
    <div class="encabezado-pagina">
        <h1>Panel del torneo</h1>
        <div class="contexto">
            <b>{{ ucfirst(now()->locale('es')->isoFormat('dddd D [de] MMMM')) }}</b>
            Torneo 27 · Arena del Torneo
        </div>
    </div>

    <div class="grilla-panel">
        <div>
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
                            <div class="combate__meta">{{ $proximo->peleador1->alias }} · {{ $proximo->peleador1->edad }} años · {{ $proximo->peleador1->nivel_etiqueta }}</div>
                        </div>
                        <div class="combate__versus" aria-hidden="true">対</div>
                        <div class="combate__lado combate__lado--der">
                            <div class="combate__alias">{{ $proximo->peleador2->universo }}</div>
                            <div class="combate__nombre">{{ $proximo->peleador2->nombre }}</div>
                            <div class="combate__meta">{{ $proximo->peleador2->alias }} · {{ $proximo->peleador2->edad }} años · {{ $proximo->peleador2->nivel_etiqueta }}</div>
                        </div>
                    </div>

                    <dl class="combate__datos">
                        <div class="combate__dato">
                            <dt>Fecha</dt>
                            <dd>{{ ucfirst($proximo->fecha->locale('es')->isoFormat('ddd D [de] MMMM')) }}</dd>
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
                        <span class="nota">
                            @if ($proximo->resultado)
                                Cerrado por {{ $proximo->ganador?->nombre }}.
                            @elseif ($proximo->estado === 'cancelado')
                                Este duelo no admite resultado.
                            @else
                                Sin resultado registrado.
                            @endif
                        </span>
                        <a class="boton boton--linea boton--chico" href="{{ route('duelos.show', $proximo) }}">Ver duelo</a>
                        @if (auth()->user()?->esAdmin() && $proximo->puede_tener_resultado)
                            <a class="boton boton--chico" href="{{ route('resultados.create', $proximo) }}">Registrar resultado</a>
                        @endif
                    </div>
                </section>
            @else
                <section class="placa">
                    <div class="placa__cabeza"><span>Próximo combate</span></div>
                    <div style="padding: 34px 26px;">
                        <h2 style="font-family: var(--display); font-size: 26px;">No hay combates programados.</h2>
                        <p class="texto-gris margen-arriba" style="max-width: 48ch;">La cartelera quedó vacía. Programá un duelo para reabrir la jornada.</p>
                        @if (auth()->user()?->esAdmin())
                            <a class="boton margen-arriba" href="{{ route('duelos.create') }}">Programar duelo</a>
                        @endif
                    </div>
                </section>
            @endif

            @include('panel.orden', ['sufijo' => '-escritorio', 'clase' => 'bloque-escritorio'])

            <section class="seccion" aria-labelledby="recientes-titulo">
                <div class="seccion__cabeza">
                    <h2 id="recientes-titulo">Últimos resultados</h2>
                    <a class="enlace" href="{{ route('resultados.index') }}">Ver resultados →</a>
                </div>
                <div class="tabla-envoltorio">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th scope="col">Combate</th>
                                <th scope="col">Ganador</th>
                                <th scope="col" class="oculto-movil">Victoria</th>
                                <th scope="col" class="der oculto-movil">Duración</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recientes as $duelo)
                                <tr>
                                    <td class="principal">
                                        <a href="{{ route('duelos.show', $duelo) }}">{{ $duelo->peleador1->nombre }} vs {{ $duelo->peleador2->nombre }}</a>
                                        <span class="secundario">{{ ucfirst($duelo->fecha->locale('es')->isoFormat('ddd D MMM')) }} · {{ $duelo->arena }}</span>
                                        <span class="secundario solo-movil">{{ $duelo->resultado?->tipo_etiqueta }} · {{ $duelo->resultado?->duracion_humana }}</span>
                                    </td>
                                    <td class="principal">{{ $duelo->resultado?->ganador?->nombre ?? 'Sin definir' }}</td>
                                    <td class="oculto-movil">{{ $duelo->resultado?->tipo_etiqueta ?? '—' }}</td>
                                    <td class="der fecha oculto-movil">{{ $duelo->resultado?->duracion_humana ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="tabla__vacia">Todavía no se registraron resultados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside>
            <section aria-labelledby="acciones-titulo">
                <div class="seccion__cabeza">
                    <h2 id="acciones-titulo">Acciones</h2>
                </div>
                <ul class="acciones-panel">
                    @if (auth()->user()?->esAdmin())
                        <li>
                            <a href="{{ route('duelos.create') }}">
                                <x-icono nombre="duelos" />
                                Programar duelo
                                <span class="flecha" aria-hidden="true">→</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('peleadores.create') }}">
                                <x-icono nombre="peleadores" />
                                Inscribir peleador
                                <span class="flecha" aria-hidden="true">→</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('cartelera') }}">
                                <x-icono nombre="duelos" />
                                Consultar la cartelera
                                <span class="flecha" aria-hidden="true">→</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('peleadores.index') }}">
                                <x-icono nombre="peleadores" />
                                Ver el plantel
                                <span class="flecha" aria-hidden="true">→</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('resultados.index') }}">
                                <x-icono nombre="resultados" />
                                Leer los resultados
                                <span class="flecha" aria-hidden="true">→</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </section>

            @include('panel.orden', ['sufijo' => '-movil', 'clase' => 'bloque-movil'])

            <section class="seccion" aria-labelledby="jornada-datos-titulo">
                <div class="seccion__cabeza">
                    <h2 id="jornada-datos-titulo">La jornada</h2>
                </div>
                <dl class="datos">
                    <div><dt>Combates de hoy</dt><dd>{{ $resumen['jornada'] }}</dd></div>
                    <div><dt>Resueltos hoy</dt><dd>{{ $resumen['finalizadosHoy'] }}</dd></div>
                    <div><dt>Duelos programados</dt><dd>{{ $resumen['programados'] }}</dd></div>
                    <div><dt>Duelos en curso</dt><dd>{{ $resumen['enCurso'] }}</dd></div>
                    <div><dt>Resultados en el torneo</dt><dd>{{ $resumen['resueltos'] }}</dd></div>
                    <div><dt>Peleadores activos</dt><dd>{{ $resumen['activos'] }}</dd></div>
                    <div><dt>Peleadores inactivos</dt><dd>{{ $resumen['inactivos'] }}</dd></div>
                </dl>
            </section>

            <section class="seccion" aria-labelledby="plantel-reciente-titulo">
                <div class="seccion__cabeza">
                    <h2 id="plantel-reciente-titulo">Plantel reciente</h2>
                    <a class="enlace" href="{{ route('peleadores.index') }}">Ver plantel →</a>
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

            @if ($resumen['cancelados'] > 0)
                <div class="aviso" style="margin-top: 24px; margin-bottom: 0;">
                    <x-icono nombre="alerta" />
                    <span>
                        <strong>{{ $resumen['cancelados'] }} {{ $resumen['cancelados'] === 1 ? 'duelo cancelado' : 'duelos cancelados' }}.</strong>
                        {{ $resumen['cancelados'] === 1 ? 'No admite resultado' : 'No admiten resultados' }} hasta reprogramarse.
                    </span>
                </div>
            @endif
        </aside>
    </div>
@endsection
