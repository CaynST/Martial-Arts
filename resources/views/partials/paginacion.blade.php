@if ($paginador->hasPages())
    <nav class="paginacion" aria-label="Paginación">
        <span>
            @if ($paginador->total() > 0)
                Mostrando <b>{{ $paginador->firstItem() }}–{{ $paginador->lastItem() }}</b> de <b>{{ $paginador->total() }}</b>
            @else
                Sin resultados
            @endif
        </span>

        <div class="paginacion__enlaces">
            @if ($paginador->onFirstPage())
                <span class="apagado" aria-hidden="true">←</span>
            @else
                <a href="{{ $paginador->previousPageUrl() }}" rel="prev" aria-label="Página anterior">←</a>
            @endif

            @foreach ($paginador->getUrlRange(max(1, $paginador->currentPage() - 2), min($paginador->lastPage(), $paginador->currentPage() + 2)) as $pagina => $url)
                @if ($pagina === $paginador->currentPage())
                    <span class="actual" aria-current="page">{{ $pagina }}</span>
                @else
                    <a href="{{ $url }}">{{ $pagina }}</a>
                @endif
            @endforeach

            @if ($paginador->hasMorePages())
                <a href="{{ $paginador->nextPageUrl() }}" rel="next" aria-label="Página siguiente">→</a>
            @else
                <span class="apagado" aria-hidden="true">→</span>
            @endif
        </div>
    </nav>
@endif
