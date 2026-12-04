<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FitCenter')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7f6;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .main-content {
            min-height: 75vh;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0d2b36;">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">FitCenter</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Головна</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('memberships.web.index') }}">Абонементи</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('memberships.web.create') }}">Додати абонемент</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-content py-4">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</div>

<footer class="text-center py-3 text-muted">
    <small>© {{ date('Y') }} FitCenter. Система управління фітнес-центром.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
