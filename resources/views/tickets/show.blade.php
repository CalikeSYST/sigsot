@extends('layouts.app')

@section('title', 'Detalle de solicitud')

@section('content')

    <div class="mb-4">

        <a href="{{ route('tickets.index') }}" class="text-muted">

            <i class="bi bi-arrow-left me-1"></i>
            Volver a mis solicitudes

        </a>

        <h1 class="page-title mt-3">
            Detalle de solicitud
        </h1>

        <p class="text-muted">
            Consulta la información y el estado actual de tu solicitud.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="panel-card">

                <div class="p-4 border-bottom">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                        <span class="text-muted">
                            Solicitud #{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                        </span>

                        <x-ticket-status :status="$ticket->status" />

                    </div>

                    <h3 class="fw-bold mb-0">
                        {{ $ticket->title }}
                    </h3>

                </div>

                <div class="p-4">

                    <h6 class="fw-bold mb-3">
                        Descripción del problema
                    </h6>

                    <div class="detail-description">{{ $ticket->description }}</div>

                </div>

                <div class="p-4 border-top d-flex flex-wrap gap-2">

                    <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-outline-primary">

                        <i class="bi bi-pencil-square me-1"></i>
                        Editar solicitud

                    </a>

                    <form action="{{ route('tickets.destroy', $ticket) }}" method="POST"
                        onsubmit="return confirm('¿Deseas eliminar esta solicitud?');">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-outline-danger" type="submit">

                            <i class="bi bi-trash me-1"></i>
                            Eliminar

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="panel-card p-4">

                <h5 class="fw-bold mb-4">
                    Información general
                </h5>

                <div class="mb-3">

                    <small class="text-muted d-block mb-1">
                        Categoría
                    </small>

                    <strong>
                        {{ ucfirst($ticket->category) }}
                    </strong>

                </div>

                <div class="mb-3">

                    <small class="text-muted d-block mb-1">
                        Prioridad
                    </small>

                    <x-ticket-priority :priority="$ticket->priority" />

                </div>

                <div class="mb-3">

                    <small class="text-muted d-block mb-1">
                        Estado actual
                    </small>

                    <x-ticket-status :status="$ticket->status" />

                </div>

                <hr>

                <div class="mb-3">

                    <small class="text-muted d-block">
                        Fecha de registro
                    </small>

                    {{ $ticket->created_at->format('d/m/Y H:i') }}

                </div>

                <div>

                    <small class="text-muted d-block">
                        Última actualización
                    </small>

                    {{ $ticket->updated_at->format('d/m/Y H:i') }}

                </div>

            </div>

        </div>

    </div>

@endsection
