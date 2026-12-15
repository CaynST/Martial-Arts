<section class="seccion {{ $clase ?? '' }}" aria-labelledby="jornada-titulo{{ $sufijo }}">
    <div class="seccion__cabeza">
        <h2 id="jornada-titulo{{ $sufijo }}">Orden de hoy</h2>
        <a class="enlace" href="{{ route('duelos.index') }}">Ver toda la cartelera →</a>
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
                @forelse ($jornada as $duelo)
                    <tr>
                        <td class="fecha">{{ $duelo->hora_humana }}</td>
                        <td class="principal">
                            <a href="{{ route('duelos.show', $duelo) }}">{{ $duelo->peleador1->nombre }} <span class="texto-gris">vs</span> {{ $duelo->peleador2->nombre }}</a>
                            <span class="secundario">{{ $duelo->ronda }}<span class="solo-movil"> · {{ $duelo->arena }}</span></span>
                        </td>
                        <td class="oculto-movil">{{ $duelo->arena }}</td>
                        <td><x-sello :estado="$duelo->estado" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="tabla__vacia">No hay combates agendados para hoy.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
