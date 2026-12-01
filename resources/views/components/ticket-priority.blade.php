@props(['priority'])

@php

    $config = match ($priority) {
        'baja' => [
            'label' => 'Baja',
            'class' => 'tone-green',
        ],

        'media' => [
            'label' => 'Media',
            'class' => 'tone-orange',
        ],

        'alta' => [
            'label' => 'Alta',
            'class' => 'tone-red',
        ],

        default => [
            'label' => 'Desconocida',
            'class' => 'tone-gray',
        ],
    };

@endphp

<span class="status-tag {{ $config['class'] }}">

    <i class="bi bi-flag-fill"></i>

    {{ $config['label'] }}

</span>
