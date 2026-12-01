<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | SIGSOT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 440px;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .08);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #1e3a5f;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            border-radius: 18px;
            margin: 0 auto 15px;
        }

        .brand-title {
            color: #1e3a5f;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .form-control {
            min-height: 47px;
            border-radius: 10px;
            border-color: #dce3ec;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .btn-primary {
            background: #1e3a5f;
            border-color: #1e3a5f;
            border-radius: 10px;
            min-height: 47px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #152b48;
            border-color: #152b48;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">
        <div class="auth-card">

            <div class="text-center mb-4">
                <div class="brand-icon">
                    <i class="bi bi-headset"></i>
                </div>

                <h2 class="brand-title">SIGSOT</h2>

                <p class="text-muted small">
                    Sistema de Gestión de Soporte Técnico
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <div class="text-center mt-4 text-muted small">
                &copy; {{ date('Y') }} SIGSOT
                <br>
                Plataforma de soporte institucional
            </div>

        </div>
    </div>

</body>

</html>
