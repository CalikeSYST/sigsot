@extends('layouts.app')

@section('title', 'Editar solicitud')

@section('content')

    <div class="mb-4">

        <a href="{{ route('tickets.index') }}" class="text-muted">

            <i class="bi bi-arrow-left me-1"></i>
            Volver a mis solicitudes

        </a>

        <h1 class="page-title mt-3">
            Editar solicitud
        </h1>

        <p class="text-muted">
            Modifica la información de tu solicitud de soporte técnico.
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-xl-9">

            <div class="panel-card">

                <div class="p-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Solicitud #{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                        </h5>

                        <span class="text-muted small">
                            Actualiza los datos necesarios.
                        </span>

                    </div>

                    <x-ticket-status :status="$ticket->status" />

                </div>

                <div class="p-4">

                    <form action="{{ route('tickets.update', $ticket) }}" method="POST">

                        @csrf
                        @method('PUT')

                        @include('tickets.form', [
                            'buttonText' => 'Guardar cambios',
                        ])

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection
