@extends('layouts.app')

@section('title', 'Nueva solicitud')

@section('content')

    <div class="mb-4">

        <a href="{{ route('tickets.index') }}" class="text-muted">

            <i class="bi bi-arrow-left me-1"></i>
            Volver a mis solicitudes

        </a>

        <h1 class="page-title mt-3">
            Nueva solicitud
        </h1>

        <p class="text-muted mb-0">
            Completa la información del problema que deseas reportar.
        </p>

    </div>

    <div class="row justify-content-center">

        <div class="col-xl-9">

            <div class="panel-card">

                <div class="p-4 border-bottom d-flex align-items-center gap-3">

                    <div class="stat-icon tone-blue">
                        <i class="bi bi-file-earmark-plus"></i>
                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Información de la solicitud
                        </h5>

                        <div class="text-muted small">
                            Los campos con (*) son obligatorios.
                        </div>

                    </div>

                </div>

                <div class="p-4">

                    <form action="{{ route('tickets.store') }}" method="POST">

                        @csrf

                        @include('tickets.form', [
                            'buttonText' => 'Registrar solicitud',
                        ])

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection
