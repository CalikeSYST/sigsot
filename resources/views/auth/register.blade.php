@extends('layouts.auth')

@section('title', 'Crear cuenta')

@section('content')

    <h4 class="fw-bold mb-1">Crear cuenta</h4>

    <p class="text-muted small mb-4">
        Regístrate para solicitar soporte técnico.
    </p>

    <form method="POST" action="{{ route('register.store') }}">

        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">
                Nombres y apellidos
            </label>

            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                placeholder="Ingresa tu nombre completo" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">
                Correo electrónico
            </label>

            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                placeholder="correo@ejemplo.com" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                Contraseña
            </label>

            <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 8 caracteres"
                autocomplete="new-password" required>

            <small class="text-muted">
                Utiliza al menos 8 caracteres.
            </small>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">
                Confirmar contraseña
            </label>

            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                placeholder="Repite tu contraseña" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-person-plus me-2"></i>
            Crear cuenta
        </button>

    </form>

    <div class="text-center mt-4 small">
        ¿Ya tienes una cuenta?
        <a href="{{ route('login') }}" class="fw-bold">
            Inicia sesión
        </a>
    </div>

@endsection
