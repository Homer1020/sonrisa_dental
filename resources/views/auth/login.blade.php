@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
    <main class="auth-wrap">
        <section class="auth-visual">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true"><i class="ti ti-sparkles"></i></span>
                <span class="brand-copy"><strong>Sonrisa</strong><small>Tu clínica, en armonía</small></span>
            </div>
            <div class="auth-visual-copy">
                <span class="eyebrow">Gestión dental más humana</span>
                <h1>Más tiempo para cuidar. Menos tiempo organizando.</h1>
                <p>Pacientes, agenda e historial clínico reunidos en un espacio pensado para tu consulta.</p>
            </div>
            <ul class="auth-feature-list">
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> Expedientes y antecedentes en un solo lugar</li>
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> Agenda clara, día a día</li>
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> Modo oscuro para trabajar a tu manera</li>
            </ul>
        </section>
        <section class="auth-form-panel">
            <div class="auth-form-inner">
                <span class="eyebrow">Bienvenido de vuelta</span>
                <h2>Inicia sesión</h2>
                <p>Accede al espacio de tu clínica dental.</p>
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <ul class="error-list">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <form class="auth-form" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="field">
                        <label for="email">Correo electrónico</label>
                        <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="tu@clinica.com" autocomplete="email" required autofocus>
                    </div>
                    <div class="field">
                        <label for="password">Contraseña</label>
                        <input class="input" id="password" name="password" type="password" placeholder="Tu contraseña" autocomplete="current-password" required>
                    </div>
                    <label class="remember-row"><input type="checkbox" name="remember" value="1"> Mantener sesión iniciada</label>
                    <button class="button button-primary" type="submit">Entrar a mi clínica <i class="ti ti-arrow-right" aria-hidden="true"></i></button>
                </form>
                <div class="auth-footer">¿Aún no tienes cuenta? <a href="{{ route('register') }}">Crea tu espacio gratis</a></div>
            </div>
        </section>
    </main>
@endsection