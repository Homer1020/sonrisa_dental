@extends('layouts.guest')

@section('title', 'Confirmar correo')

@section('content')
    <main class="auth-wrap">
        <section class="auth-visual">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true"><i class="ti ti-mail-check"></i></span>
                <span class="brand-copy"><strong>Sonrisa</strong><small>Tu clínica, en armonía</small></span>
            </div>
            <div class="auth-visual-copy">
                <span class="eyebrow">Un último paso</span>
                <h1>Tu clínica está casi lista.</h1>
                <p>Confirma tu correo para proteger el acceso a tu espacio profesional.</p>
            </div>
            <ul class="auth-feature-list">
                <li><i class="ti ti-shield-check" aria-hidden="true"></i> Acceso seguro a la información de tu clínica</li>
                <li><i class="ti ti-circle-check" aria-hidden="true"></i> El enlace de confirmación es temporal</li>
            </ul>
        </section>
        <section class="auth-form-panel">
            <div class="auth-form-inner">
                <span class="eyebrow">Verificación de cuenta</span>
                <h2>Revisa tu correo</h2>
                <p>Enviamos un enlace de confirmación a <strong>{{ auth()->user()->email }}</strong>. Ábrelo para activar tu cuenta.</p>
                @if (session('status'))
                    <div class="alert alert-success" role="status"><i class="ti ti-circle-check" aria-hidden="true"></i><span>{{ session('status') }}</span></div>
                @endif
                <form class="auth-form" method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="button button-primary" type="submit">Reenviar correo <i class="ti ti-send" aria-hidden="true"></i></button>
                </form>
                <form class="auth-form" method="POST" action="{{ route('logout') }}" style="margin-top: 10px">
                    @csrf
                    <button class="button button-secondary" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </section>
    </main>
@endsection