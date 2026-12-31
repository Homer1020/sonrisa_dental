<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#087f72">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') · {{ auth()->user()->clinic_name ?: 'Sonrisa' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $navigation = [
            ['label' => 'Resumen', 'route' => 'dashboard', 'href' => route('dashboard'), 'icon' => 'layout-dashboard'],
            ['label' => 'Pacientes', 'route' => 'patients.*', 'href' => route('patients.index'), 'icon' => 'users'],
            ['label' => 'Agenda', 'route' => 'appointments.*', 'href' => route('appointments.index'), 'icon' => 'calendar-event'],
            ['label' => 'Servicios', 'route' => 'services.*', 'href' => route('services.index'), 'icon' => 'medical-cross'],
        ];
    @endphp
    <div class="app-shell">
        <aside class="sidebar" data-sidebar-close>
            <a class="brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('logo.svg') }}" alt="Sonrisa Clínica Dental">
            </a>
            <p class="clinic-label">{{ auth()->user()->clinic_name ?: 'Tu espacio clínico' }}</p>
            <p class="nav-caption">Espacio de trabajo</p>
            <nav class="side-nav" aria-label="Navegación principal">
                @foreach ($navigation as $item)
                    <a class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}" href="{{ $item['href'] }}">
                        <span class="nav-icon" aria-hidden="true"><i class="ti ti-{{ $item['icon'] }}"></i></span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="sidebar-spacer"></div>
            <div class="sidebar-note">
                <strong>Atención más cercana</strong>
                <p>Un expediente claro te ayuda a cuidar mejor cada sonrisa.</p>
            </div>
            <div class="sidebar-footer"><i class="ti ti-heart" aria-hidden="true"></i><span>Hecho para cuidar sonrisas</span></div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="icon-button mobile-menu" type="button" data-sidebar-toggle aria-label="Abrir navegación"><i class="ti ti-menu-2" aria-hidden="true"></i></button>
                    <div class="topbar-title">
                        <strong>{{ auth()->user()->clinic_name ?: 'Mi clínica' }}</strong>
                        <span>Administración clínica</span>
                    </div>
                </div>
                <div class="header-actions">
                    <span class="topbar-date">{{ now()->translatedFormat('l, j F Y') }}</span>
                    <button type="button" class="icon-button" data-theme-toggle aria-label="Cambiar a modo oscuro"><i class="ti ti-moon" data-theme-icon aria-hidden="true"></i></button>
                    <div class="user-chip">
                        <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="user-meta"><strong>{{ auth()->user()->name }}</strong><span>Odontología</span></div>
                    </div>
                    <form class="logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit"><i class="ti ti-logout" aria-hidden="true"></i> Salir</button>
                    </form>
                </div>
            </header>

            <main class="page-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status"><i class="ti ti-circle-check" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span>Revisa los datos indicados.</span>
                        <ul class="error-list">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>