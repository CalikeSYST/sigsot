@props(['status'])

@php

    $config = match ($status) {
        'pendiente' => [
            'label' => 'Pendiente',
            'class' => 'tone-orange',
            'icon' => 'bi-clock',
        ],

        'en_proceso' => [
            'label' => 'En proceso',
            'class' => 'tone-blue',
            'icon' => 'bi-arrow-repeat',
        ],

        'resuelto' => [
            'label' => 'Resuelto',
            'class' => 'tone-green',
            'icon' => 'bi-check-circle',
        ],

        default => [
            'label' => 'Desconocido',
            'class' => 'tone-gray',
            'icon' => 'bi-question-circle',
        ],
    };

@endphp

<span class="status-tag {{ $config['class'] }}">

    <i class="bi {{ $config['icon'] }}"></i>

    {{ $config['label'] }}

</span>
