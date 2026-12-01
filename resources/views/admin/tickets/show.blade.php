@extends('layouts.app')

@section('title', 'Gestionar solicitud')

@section('content')

    <div class="mb-4">

        <a href="{{ route('admin.tickets.index') }}" class="text-muted">

            <i class="bi bi-arrow-left me-1"></i>
            Volver al panel administrativo

        </a>

        <h1 class="page-title mt-3">
            Gestionar solicitud
        </h1>

        <p class="text-muted">
            Consulta los datos del solicitante y actualiza el estado de atención.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="panel-card mb-4">

                <div class="p-4 border-bottom">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                        <span class="text-muted">
                            Solicitud #{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                        </span>

                        <x-ticket-status :status="$ticket->status" />

                    </div>

                    <h3 class="fw-bold mb-3">
                        {{ $ticket->title }}
                    </h3>

                    <div class="d-flex flex-wrap gap-3 align-items-center">

                        <span class="text-muted">

                            <i class="bi bi-folder me-1"></i>

                            {{ ucfirst($ticket->category) }}

                        </span>

                        <x-ticket-priority :priority="$ticket->priority" />

                    </div>

                </div>

                <div class="p-4">

                    <h6 class="fw-bold mb-3">
                        Descripción del problema
                    </h6>

                    <div class="detail-description">{{ $ticket->description }}</div>

                </div>

                <div class="p-4 border-top text-muted small">

                    <i class="bi bi-calendar3 me-1"></i>

                    Registrado el
                    {{ $ticket->created_at->format('d/m/Y H:i') }}

                </div>

            </div>

            <div class="panel-card">

                <div class="p-4 border-bottom">

                    <h5 class="fw-bold mb-0">

                        <i class="bi bi-person-circle me-2"></i>
                        Datos del solicitante

                    </h5>

                </div>

                <div class="p-4">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="avatar">

                            {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}

                        </div>

                        <div>

                            <strong>
                                {{ $ticket->user->name }}
                            </strong>

                            <div class="small text-muted">
                                Usuario solicitante
                            </div>

                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <small class="text-muted d-block">
                                Correo electrónico
                            </small>

                            {{ $ticket->user->email }}

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted d-block">
                                Fecha de registro del usuario
                            </small>

                            {{ $ticket->user->created_at->format('d/m/Y') }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="panel-card">

                <div class="p-4 border-bottom">

                    <h5 class="fw-bold mb-1">
                        Actualizar estado
                    </h5>

                    <small class="text-muted">
                        Gestiona el avance de la atención.
                    </small>

                </div>

                <div class="p-4">

                    <div class="mb-4">

                        <small class="text-muted d-block mb-2">
                            Estado actual
                        </small>

                        <x-ticket-status :status="$ticket->status" />

                    </div>

                    <form action="{{ route('admin.tickets.status', $ticket) }}" method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="mb-3">

                            <label for="status" class="form-label">
                                Seleccionar nuevo estado
                            </label>

                            <select name="status" id="status" class="form-select" required>

                                <option value="pendiente" @selected(old('status', $ticket->status) === 'pendiente')>

                                    Pendiente

                                </option>

                                <option value="en_proceso" @selected(old('status', $ticket->status) === 'en_proceso')>

                                    En proceso

                                </option>

                                <option value="resuelto" @selected(old('status', $ticket->status) === 'resuelto')>

                                    Resuelto

                                </option>

                            </select>

                        </div>

                        <button type="submit" class="btn btn-primary w-100">

                            <i class="bi bi-check-lg me-1"></i>
                            Actualizar estado

                        </button>

                    </form>

                    <hr class="my-4">

                    <div class="small text-muted">

                        Última actualización:

                        <div class="fw-semibold mt-1">
                            {{ $ticket->updated_at->format('d/m/Y H:i') }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
