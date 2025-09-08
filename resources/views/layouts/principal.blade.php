<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestión de Citas')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --corporate-yellow: #FFD700;
            --corporate-black: #1a1a1a;
            --corporate-dark-gray: #2c2c2c;
            --corporate-light-gray: #f8f9fa;
        }
        
        body {
            background-color: #ffffff;
            color: var(--corporate-black);
        }
        
        .navbar {
            background-color: var(--corporate-black) !important;
            border-bottom: 3px solid var(--corporate-yellow);
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--corporate-yellow) !important;
            font-size: 1.5rem;
        }
        
        .navbar-nav .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--corporate-yellow) !important;
        }
        
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-top: 3px solid var(--corporate-yellow);
        }
        
        .card-header {
            background-color: var(--corporate-light-gray);
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
            font-weight: 600;
        }
        
        .btn-primary {
            background-color: var(--corporate-black);
            border-color: var(--corporate-black);
        }
        
        .btn-primary:hover {
            background-color: var(--corporate-dark-gray);
            border-color: var(--corporate-dark-gray);
        }
        
        .btn-success {
            background-color: var(--corporate-yellow);
            border-color: var(--corporate-yellow);
            color: var(--corporate-black);
        }
        
        .btn-success:hover {
            background-color: #e6c200;
            border-color: #e6c200;
            color: var(--corporate-black);
        }
        
        .btn-warning {
            background-color: var(--corporate-yellow);
            border-color: var(--corporate-yellow);
            color: var(--corporate-black);
        }
        
        .btn-warning:hover {
            background-color: #e6c200;
            border-color: #e6c200;
            color: var(--corporate-black);
        }
        
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        
        .table {
            border-collapse: collapse;
        }
        
        .table thead th {
            background-color: var(--corporate-light-gray);
            border-bottom: 2px solid var(--corporate-yellow);
            font-weight: 600;
        }
        
        .table tbody tr:hover {
            background-color: rgba(255, 215, 0, 0.1);
        }
        
        .form-control:focus {
            border-color: var(--corporate-yellow);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        .form-select:focus {
            border-color: var(--corporate-yellow);
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }
        
        .jumbotron {
            background: linear-gradient(135deg, var(--corporate-light-gray) 0%, #ffffff 100%);
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        .jumbotron h1 {
            color: var(--corporate-black);
        }
        
        .jumbotron p {
            color: var(--corporate-dark-gray);
        }
        
        .fas, .far {
            color: var(--corporate-yellow);
        }
        
        .text-primary {
            color: var(--corporate-black) !important;
        }
        
        .border-primary {
            border-color: var(--corporate-yellow) !important;
        }
        
        .bg-primary {
            background-color: var(--corporate-black) !important;
        }
        
        .page-title {
            color: var(--corporate-black);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .page-title i {
            color: var(--corporate-yellow);
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">
                <i class="fas fa-calendar-check me-2"></i>
                Sistema de Gestión de Citas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('inicio') }}">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('clientes') }}">
                            <i class="fas fa-users me-1"></i>Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('citas') }}">
                            <i class="fas fa-calendar-alt me-1"></i>Citas
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @yield('scripts')
</body>
</html>