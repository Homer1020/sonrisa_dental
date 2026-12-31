<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#087f72">
    <title>@yield('title', 'Bienvenido') · Sonrisa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <header class="auth-top">
        <a class="brand" href="{{ route('login') }}" aria-label="Sonrisa, inicio">
            <img src="{{ asset('logo.svg') }}" alt="Sonrisa Clínica Dental">
        </a>
        <div class="auth-top-actions">
            <button type="button" class="icon-button" data-theme-toggle aria-label="Cambiar a modo oscuro"><i class="ti ti-moon" data-theme-icon aria-hidden="true"></i></button>
        </div>
    </header>
    @yield('content')
</body>
</html>