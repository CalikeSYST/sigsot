@extends('layouts.app')

@section('title', 'Mis solicitudes')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h1 class="page-title">Mis solicitudes</h1>

            <p class="text-muted mb-0">
                Registra y realiza el seguimiento de tus solicitudes de soporte.
            </p>

        </div>

        <a href="{{ route('tickets.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-lg me-2"></i>
            Nueva solicitud

        </a>

    </div>

    @php

        $cards = [
            [
                'label' => 'Total solicitudes',
                'value' => $statistics['total'],
                'icon' => 'bi-ticket-perforated',
                'color' => 'tone-gray',
            ],
            [
                'label' => 'Pendientes',
                'value' => $statistics['pendiente'],
                'icon' => 'bi-clock',
                'color' => 'tone-orange',
            ],
            [
                'label' => 'En proceso',
                'value' => $statistics['en_proceso'],
                'icon' => 'bi-arrow-repeat',
                'color' => 'tone-blue',
            ],
            [
                'label' => 'Resueltas',
                'value' => $statistics['resuelto'],
                'icon' => 'bi-check-circle',
                'color' => 'tone-green',
            ],
        ];

    @endphp

    <div class="row g-3 mb-4">

        @foreach ($cards as $card)
            <div class="col-6 col-xl-3">

                <div class="stat-card">

                    <div class="d-flex align-items-center justify-content-between gap-2">

                        <div>

                            <div class="stat-label">
                                {{ $card['label'] }}
                            </div>

                            <div class="stat-value">
                                {{ $card['value'] }}
                            </div>

                        </div>

                        <div class="stat-icon {{ $card['color'] }}">
                            <i class="bi {{ $card['icon'] }}"></i>
                        </div>

                    </div>

                </div>

            </div>
        @endforeach

    </div>

    <div class="panel-card">

        <div class="p-4 border-bottom">

            <h5 class="fw-bold mb-1">
                Historial de solicitudes
            </h5>

            <p class="text-muted small mb-0">
                Consulta y administra tus incidencias registradas.
            </p>

        </div>

        @if ($tickets->count())

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Solicitud</th>
                            <th>Categoría</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($tickets as $ticket)
                            <tr>

                                <td class="text-muted">
                                    #{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $ticket->title }}
                                </td>

                                <td>
                                    {{ ucfirst($ticket->category) }}
                                </td>

                                <td>
                                    <x-ticket-priority :priority="$ticket->priority" />
                                </td>

                                <td>
                                    <x-ticket-status :status="$ticket->status" />
                                </td>

                                <td class="text-muted text-nowrap">
                                    {{ $ticket->created_at->format('d/m/Y') }}
                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('tickets.show', $ticket) }}" class="btn-action tone-blue"
                                            title="Visualizar">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn-action tone-orange"
                                            title="Editar">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST"
                                            onsubmit="return confirm('¿Estás seguro de eliminar esta solicitud?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-action tone-red" title="Eliminar">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="p-3">
                {{ $tickets->links() }}
            </div>
        @else
            <div class="empty-state">

                <i class="bi bi-inbox"></i>

                <h5 class="mt-3">
                    Aún no tienes solicitudes
                </h5>

                <p>
                    Registra tu primera solicitud de soporte técnico.
                </p>

                <a href="{{ route('tickets.create') }}" class="btn btn-primary">

                    <i class="bi bi-plus-lg me-1"></i>
                    Registrar solicitud

                </a>

            </div>

        @endif

    </div>

@endsection
