@extends('layouts.app')

@section('title', 'Panel administrativo')

@section('content')

    <div class="mb-4">

        <h1 class="page-title">
            Panel administrativo
        </h1>

        <p class="text-muted mb-0">
            Monitorea y gestiona las solicitudes de soporte técnico de la institución.
        </p>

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

                    <div class="d-flex justify-content-between align-items-center gap-2">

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

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>

                    <h5 class="fw-bold mb-1">
                        Solicitudes registradas
                    </h5>

                    <p class="text-muted small mb-0">
                        Gestiona las incidencias reportadas por los usuarios.
                    </p>

                </div>

                <form action="{{ route('admin.tickets.index') }}" method="GET"
                    class="d-flex flex-wrap gap-2 align-items-center">

                    <select name="status" aria-label="Filtrar por estado" class="form-select w-auto"
                        onchange="this.form.submit()">

                        <option value="">
                            Todos los estados
                        </option>

                        <option value="pendiente" @selected(request('status') === 'pendiente')>

                            Pendientes

                        </option>

                        <option value="en_proceso" @selected(request('status') === 'en_proceso')>

                            En proceso

                        </option>

                        <option value="resuelto" @selected(request('status') === 'resuelto')>

                            Resueltas

                        </option>

                    </select>

                    <button type="submit" class="btn btn-primary" title="Filtrar">

                        <i class="bi bi-funnel"></i>

                    </button>

                    <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-secondary" title="Limpiar filtro">

                        <i class="bi bi-arrow-clockwise"></i>

                    </a>

                </form>

            </div>

        </div>

        @if ($tickets->count())

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>

                        <tr>
                            <th>Código</th>
                            <th>Solicitud</th>
                            <th>Solicitante</th>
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

                                    <div class="fw-semibold">
                                        {{ $ticket->user->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $ticket->user->email }}
                                    </small>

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

                                <td class="text-center">

                                    <a href="{{ route('admin.tickets.show', $ticket) }}"
                                        class="btn btn-sm btn-outline-primary text-nowrap">

                                        <i class="bi bi-eye me-1"></i>
                                        Gestionar

                                    </a>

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
                    No se encontraron solicitudes
                </h5>

                <p>
                    No existen registros que coincidan con la consulta.
                </p>

                <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-primary">

                    Ver todas las solicitudes

                </a>

            </div>

        @endif

    </div>

@endsection
