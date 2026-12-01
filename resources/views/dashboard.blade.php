<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | SIGSOT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                SIGSOT
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-outline-light">
                    Cerrar sesión
                </button>
            </form>

        </div>
    </nav>

    <div class="container py-5">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <h2>Bienvenido, {{ auth()->user()->name }}</h2>

                <p class="text-muted">
                    Sistema de Gestión de Soporte Técnico
                </p>

                <hr>

                <p>
                    <strong>Correo:</strong>
                    {{ auth()->user()->email }}
                </p>

                <p>
                    <strong>Rol:</strong>
                    {{ auth()->user()->role }}
                </p>

                <div class="alert alert-success mb-0">
                    Has iniciado sesión correctamente.
                </div>

            </div>
        </div>

    </div>

</body>

</html>
