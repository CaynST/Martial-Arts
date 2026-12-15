@props(['estado', 'texto' => null])

@php
    $etiquetas = [
        'programado' => 'Programado',
        'en_curso' => 'En curso',
        'finalizado' => 'Finalizado',
        'cancelado' => 'Cancelado',
        'activo' => 'Activo',
        'inactivo' => 'Inactivo',
    ];
    $clases = [
        'programado' => 'sello--programado',
        'en_curso' => 'sello--en-curso',
        'finalizado' => 'sello--finalizado',
        'cancelado' => 'sello--cancelado',
        'activo' => 'sello--activo',
        'inactivo' => 'sello--inactivo',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'sello '.($clases[$estado] ?? '')]) }}>{{ $texto ?? $etiquetas[$estado] ?? $estado }}</span>
