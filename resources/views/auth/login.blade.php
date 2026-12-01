@extends('layouts.auth')

@section('title', 'Iniciar sesión')

@section('content')

    <h4 class="fw-bold mb-1">Bienvenido</h4>

    <p class="text-muted small mb-4">
        Ingresa tus credenciales para continuar.
    </p>

    <form method="POST" action="{{ route('login.store') }}">

        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">
                Correo electrónico
            </label>

            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                placeholder="correo@ejemplo.com" autocomplete="email" required>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">
                Contraseña
            </label>

            <input type="password" id="password" name="password" class="form-control" placeholder="Ingresa tu contraseña"
                autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Iniciar sesión
        </button>

    </form>

    <div class="text-center mt-4 small">
        ¿No tienes una cuenta?
        <a href="{{ route('register') }}" class="fw-bold">
            Regístrate aquí
        </a>
    </div>

@endsection
