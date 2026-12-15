@props(['nombre' => 'punto', 'tamano' => 18])

@php
    $trazos = [
        'panel' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'peleadores' => '<circle cx="9" cy="8" r="3.2"/><path d="M3.5 20c0-3.3 2.5-5.5 5.5-5.5s5.5 2.2 5.5 5.5"/><path d="M16 5.2a3 3 0 0 1 0 5.6"/><path d="M17.2 14.8c2 .7 3.3 2.5 3.3 5.2"/>',
        'duelos' => '<path d="M4 7h11"/><path d="M12 4l3 3-3 3"/><path d="M20 17H9"/><path d="M12 14l-3 3 3 3"/>',
        'resultados' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'plus' => '<path d="M12 5v14"/><path d="M5 12h14"/>',
        'check' => '<path d="M4 12.5l5 5L20 6.5"/>',
        'alerta' => '<path d="M12 3.5L22 20H2L12 3.5z"/><path d="M12 9.5v5"/><path d="M12 17.2v.3"/>',
        'flecha' => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
        'editar' => '<path d="M4 20h4l10-10-4-4L4 16v4z"/><path d="M13.5 5.5l4 4"/>',
        'eliminar' => '<path d="M4 7h16"/><path d="M9 7V4h6v3"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v5"/><path d="M14 11v5"/>',
        'salir' => '<path d="M14 4h5v16h-5"/><path d="M10 8l-4 4 4 4"/><path d="M6 12h9"/>',
        'buscar' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/>',
        'reloj' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5.5l3.5 2"/>',
        'lugar' => '<path d="M12 21s7-6.4 7-11a7 7 0 1 0-14 0c0 4.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.4"/>',
        'candado' => '<rect x="5" y="10" width="14" height="10" rx="1.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'punto' => '<circle cx="12" cy="12" r="2"/>',
    ];
    $contenido = $trazos[$nombre] ?? $trazos['punto'];
@endphp

<svg {{ $attributes->merge(['class' => 'icono']) }} width="{{ $tamano }}" height="{{ $tamano }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    {!! $contenido !!}
</svg>
