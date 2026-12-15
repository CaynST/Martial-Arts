@props(['nivel'])

@php
    $etiquetas = App\Models\Peleador::NIVELES;
    $cintas = App\Models\Peleador::CINTAS;
    $cinta = $cintas[$nivel] ?? 'blanca';
@endphp

<span {{ $attributes->merge(['class' => 'cinta cinta--'.$cinta]) }}>
    <i aria-hidden="true"></i>
    {{ $etiquetas[$nivel] ?? ucfirst($nivel) }}
</span>
