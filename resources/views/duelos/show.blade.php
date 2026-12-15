@extends('layouts.app')

@section('titulo', 'Duelo N.º '.str_pad($duelo->id, 2, '0', STR_PAD_LEFT))

@section('contenido')
    <div style="display: flex; justify-content: space-between; gap: 18px; flex-wrap: wrap; margin-bottom: 18px;">
        <a class="enlace-accion" href="{{ route('duelos.index') }}">← Volver a la cartelera</a>
        @if (auth()->user()?->esAdmin())
            <div class="acciones">
                <a class="boton boton--linea boton--chico" href="{{ route('duelos.edit', $duelo) }}">
                    <x-icono nombre="editar" :tamano="15" />
                    Editar
                </a>

                @if ($duelo->estado === 'programado')
                    <form method="POST" action="{{ route('duelos.iniciar', $duelo) }}">
                        @csrf
                        @method('PATCH')
                        <button class="boton boton--linea boton--chico" type="submit">Iniciar combate</button>
                    </form>
                @endif

                @if (! $duelo->resultado && $duelo->estado !== 'cancelado')
                    <form method="POST" action="{{ route('duelos.cancelar', $duelo) }}" data-confirmar="¿Cancelar este duelo? No admitirá resultados.">
                        @csrf
                        @method('PATCH')
                        <button class="boton boton--peligro boton--chico" type="submit">Cancelar duelo</button>
                    </form>
                @endif

                @if (! $duelo->resultado)
                    <form method="POST" action="{{ route('duelos.destroy', $duelo) }}" data-confirmar="¿Eliminar este duelo de la cartelera?">
                        @csrf
                        @method('DELETE')
                        <button class="boton boton--peligro boton--chico" type="submit">Eliminar</button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <div class="encabezado-pagina">
        <div>
            <h1>Duelo {{ str_pad($duelo->id, 2, '0', STR_PAD_LEFT) }}</h1>
            <p class="texto-gris texto-chico" style="margin-top: 6px;">{{ $duelo->ronda }} · {{ $duelo->arena }}</p>
        </div>
        <div class="encabezado-pagina__acciones">
            <x-sello :estado="$duelo->estado" />
        </div>
    </div>

    <section class="placa" aria-label="Ficha del combate">
        <div class="placa__cabeza">
            <span>{{ ucfirst($duelo->fecha->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY')) }}</span>
            <span>{{ $duelo->hora_humana }}</span>
        </div>

        <div class="combate">
            <div class="combate__lado">
                <div class="combate__alias">{{ $duelo->peleador1->universo }}</div>
                <div class="combate__nombre">
                    <a href="{{ route('peleadores.show', $duelo->peleador1) }}" style="text-decoration: none;">{{ $duelo->peleador1->nombre }}</a>
                </div>
                <div class="combate__meta">{{ $duelo->peleador1->alias }} · {{ $duelo->peleador1->raza }} · {{ $duelo->peleador1->nivel_etiqueta }}</div>
            </div>
            <div class="combate__versus" aria-hidden="true">対</div>
            <div class="combate__lado combate__lado--der">
                <div class="combate__alias">{{ $duelo->peleador2->universo }}</div>
                <div class="combate__nombre">
                    <a href="{{ route('peleadores.show', $duelo->peleador2) }}" style="text-decoration: none;">{{ $duelo->peleador2->nombre }}</a>
                </div>
                <div class="combate__meta">{{ $duelo->peleador2->alias }} · {{ $duelo->peleador2->raza }} · {{ $duelo->peleador2->nivel_etiqueta }}</div>
            </div>
        </div>

        <dl class="combate__datos">
            <div class="combate__dato">
                <dt>Ronda</dt>
                <dd>{{ $duelo->ronda }}</dd>
            </div>
            <div class="combate__dato">
                <dt>Fecha y hora</dt>
                <dd>{{ ucfirst($duelo->fecha->locale('es')->isoFormat('D MMM')) }} · {{ $duelo->hora_humana }}</dd>
            </div>
            <div class="combate__dato">
                <dt>Arena</dt>
                <dd>{{ $duelo->arena }}</dd>
            </div>
        </dl>
    </section>

    <section class="seccion" aria-labelledby="resultado-titulo">
        <div class="seccion__cabeza">
            <h2 id="resultado-titulo">Resultado</h2>
            @if ($duelo->resultado)
                <span class="texto-gris texto-chico">Asentado</span>
            @endif
        </div>

        @if ($duelo->resultado)
            <div class="resultado-placa">
                <div class="resultado-placa__ganador">
                    <h2>{{ $duelo->resultado->ganador->nombre }}</h2>
                    <span class="texto-gris">ganó por {{ strtolower($duelo->resultado->tipo_etiqueta) }}</span>
                    <span class="sello-placa sello-placa--enlinea estampar" aria-hidden="true">Finalizado</span>
                </div>

                <dl>
                    <div>
                        <dt>Tipo de victoria</dt>
                        <dd>{{ $duelo->resultado->tipo_etiqueta }}</dd>
                    </div>
                    <div>
                        <dt>Duración</dt>
                        <dd>{{ $duelo->resultado->duracion_humana }}</dd>
                    </div>
                    <div>
                        <dt>Contrincante</dt>
                        <dd>{{ $duelo->perdedor?->nombre }}</dd>
                    </div>
                </dl>

                @if ($duelo->resultado->observaciones)
                    <div class="observaciones">
                        <strong>Observaciones</strong>
                        {{ $duelo->resultado->observaciones }}
                    </div>
                @endif

                @if (auth()->user()?->esAdmin())
                    <div class="acciones-linea margen-arriba">
                        <a class="enlace-accion" href="{{ route('resultados.edit', $duelo->resultado) }}">Corregir resultado</a>
                        <form method="POST" action="{{ route('resultados.destroy', $duelo->resultado) }}" data-confirmar="¿Eliminar el resultado? El duelo volverá a estar programado.">
                            @csrf
                            @method('DELETE')
                            <button class="enlace-accion" type="submit">Eliminar resultado</button>
                        </form>
                    </div>
                @endif
            </div>
        @elseif ($duelo->estado === 'cancelado')
            <div class="aviso" style="margin-bottom: 0;">
                <x-icono nombre="alerta" />
                <span>Este duelo fue cancelado. No admite resultados; si vuelve a realizarse, reprogramalo desde la edición.</span>
            </div>
        @else
            <div class="placa">
                <div style="padding: 24px 26px; display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;">
                    <div>
                        <p style="font-weight: 500;">El combate todavía no tiene resultado.</p>
                        <p class="texto-gris texto-chico" style="margin-top: 3px;">El ganador debe ser uno de los dos contendientes y el duelo no puede estar cancelado.</p>
                    </div>
                    @if (auth()->user()?->esAdmin())
                        <a class="boton" href="{{ route('resultados.create', $duelo) }}">Registrar resultado</a>
                    @endif
                </div>
            </div>
        @endif
    </section>

    @if ($mismoDia->isNotEmpty())
        <section class="seccion" aria-labelledby="dia-titulo">
            <div class="seccion__cabeza">
                <h2 id="dia-titulo">Otros combates del día</h2>
                <span class="texto-gris texto-chico">{{ ucfirst($duelo->fecha->locale('es')->isoFormat('D [de] MMMM')) }}</span>
            </div>
            <div class="tabla-envoltorio">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th scope="col">Hora</th>
                            <th scope="col">Combate</th>
                            <th scope="col" class="oculto-movil">Arena</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mismoDia as $otro)
                            <tr>
                                <td class="fecha">{{ $otro->hora_humana }}</td>
                                <td class="principal">
                                    <a href="{{ route('duelos.show', $otro) }}">{{ $otro->peleador1->nombre }} vs {{ $otro->peleador2->nombre }}</a>
                                    <span class="secundario">{{ $otro->ronda }}<span class="solo-movil"> · {{ $otro->arena }}</span></span>
                                </td>
                                <td class="oculto-movil">{{ $otro->arena }}</td>
                                <td><x-sello :estado="$otro->estado" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
