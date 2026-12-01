<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inicio') | SIGSOT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>

<body>

    <div class="mobile-overlay" id="overlay"></div>

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-headset"></i>
            </div>

            <div>
                <div class="brand-name">SIGSOT</div>

                <div class="brand-description">
                    GESTIÓN DE SOPORTE TÉCNICO
                </div>
            </div>
        </div>

        <div class="menu-label">
            MENÚ PRINCIPAL
        </div>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.tickets.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2"></i>
                Panel administrativo

            </a>
        @else
            <a href="{{ route('tickets.index') }}"
                class="sidebar-link {{ request()->routeIs('tickets.index', 'tickets.show', 'tickets.edit') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2"></i>
                Mis solicitudes

            </a>

            <a href="{{ route('tickets.create') }}"
                class="sidebar-link {{ request()->routeIs('tickets.create') ? 'active' : '' }}">

                <i class="bi bi-plus-circle"></i>
                Nueva solicitud

            </a>
        @endif

        <div class="sidebar-footer">

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start">

                    <i class="bi bi-box-arrow-right"></i>
                    Cerrar sesión

                </button>

            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light d-lg-none" id="menuToggle" type="button" aria-label="Abrir menú">

                    <i class="bi bi-list fs-5"></i>

                </button>

                <div class="text-muted">
                    Inicio / @yield('title', 'Panel principal')
                </div>

            </div>

            <div class="d-flex align-items-center gap-2">

                <div class="avatar">

                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div class="d-none d-sm-block">

                    <div class="fw-semibold">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="small text-muted">

                        {{ auth()->user()->isAdmin() ? 'Administrador' : 'Usuario' }}

                    </div>

                </div>

            </div>

        </header>

        <section class="content-area">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar">
                    </button>

                </div>
            @endif

            @if ($errors->any())

                <div class="alert alert-danger">

                    <strong>
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Verifica los datos ingresados.
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            @yield('content')

            <footer class="text-center text-muted small mt-5">

                &copy; {{ date('Y') }} SIGSOT |
                Sistema de Gestión de Soporte Técnico

            </footer>

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        document.getElementById('menuToggle')
            .addEventListener('click', function() {

                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');

            });

        overlay.addEventListener('click', function() {

            sidebar.classList.remove('open');
            overlay.classList.remove('open');

        });
    </script>

    @stack('scripts')

</body>

</html>
