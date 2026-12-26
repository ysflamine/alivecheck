<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if (request()->routeIs('services.index'))
        <meta http-equiv="refresh" content="60">
    @endif
    <title>{{ $titulo ?? 'AliveCheck' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .btn, .card, .form-control {
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            border-color: rgba(var(--bs-primary-rgb), 0.45) !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3) !important;
        }

        .form-control:hover:not(:focus) {
            border-color: var(--bs-secondary-color);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">
    
    <nav class="navbar bg-body border-bottom shadow-sm py-3 mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="/">
                <i class="bi bi-activity text-primary"></i>
                <span>AliveCheck</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-body-secondary small d-none d-md-inline-flex align-items-center gap-2" title="Actualización automática cada 60 segundos">
                    <span class="spinner-grow spinner-grow-sm text-success" style="width: 0.5rem; height: 0.5rem;" aria-hidden="true"></span>
                    <span>Comprobación cada 60s</span>
                </span>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i>
                        <span>Añadir servicio</span>
                    </a>
                    <x-logout />
                </div>
            </div>
        </div>     
    </nav>

    <main class="container flex-grow-1">
        {{ $slot }}
    </main>

    <footer class="border-top text-center text-body-secondary py-3 mt-5">
        <small>&copy; 2026 AliveCheck. Todos los derechos reservados.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>        
</body>
</html>