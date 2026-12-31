@extends('layouts.guest')

@section('title', 'Crear cuenta')

@section('content')
    <main class="auth-wrap">
        <section class="auth-visual">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true"><i class="ti ti-sparkles"></i></span>
                <span class="brand-copy"><strong>Sonrisa</strong><small>Tu clínica, en armonía</small></span>
            </div>
            <div class="auth-visual-copy">
                <span class="eyebrow">Un comienzo sencillo</span>
                <h1>Tu consulta merece un espacio que crezca contigo.</h1>
                <p>Configura tu clínica en minutos y empieza a organizar la atención desde el primer paciente.</p>
            </div>
            <ul class="auth-feature-list">
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> Pacientes y antecedentes médicos</li>
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> Tratamientos y notas clínicas</li>
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> Agenda y servicios de consulta</li>
            </ul>
        </section>
        <section class="auth-form-panel">
            <div class="auth-form-inner">
                <span class="eyebrow">Tu espacio profesional</span>
                <h2>Crear cuenta</h2>
                <p>Registra tu clínica para empezar a organizar tu consulta. Te enviaremos un enlace para confirmar tu correo.</p>
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <ul class="error-list">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <form class="auth-form" method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="field"><label for="name">Tu nombre</label><input class="input" id="name" name="name" value="{{ old('name') }}" placeholder="Dra. Laura Méndez" autocomplete="name" required></div>
                    <div class="field"><label for="clinic_name">Nombre de la clínica</label><input class="input" id="clinic_name" name="clinic_name" value="{{ old('clinic_name') }}" placeholder="Clínica Dental Sonrisa" autocomplete="organization" required></div>
                    <div class="field"><label for="email">Correo electrónico</label><input class="input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="tu@clinica.com" autocomplete="email" required></div>
                    <div class="field"><label for="password">Contraseña</label><input class="input" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required></div>
                    <div class="field"><label for="password_confirmation">Confirmar contraseña</label><input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></div>
                    <button class="button button-primary" type="submit">Crear mi espacio <i class="ti ti-arrow-right" aria-hidden="true"></i></button>
                </form>
                <div class="auth-footer">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a></div>
            </div>
        </section>
    </main>
@endsection