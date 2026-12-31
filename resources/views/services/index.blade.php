@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Atención a tu manera</span><h1>Servicios de la clínica</h1><p>Administra los procedimientos disponibles para tus citas.</p></div>
    </div>
    <div class="dashboard-grid">
        <section class="card">
            <div class="card-header"><div><h2 class="card-title">Tu catálogo</h2><p class="card-subtitle">{{ $services->count() }} {{ $services->count() === 1 ? 'servicio' : 'servicios' }} registrados</p></div></div>
            @forelse ($services as $service)
                <div class="quick-action" style="margin: 12px 15px">
                    <span class="stat-icon"><i class="ti ti-medical-cross" aria-hidden="true"></i></span>
                    <span style="flex: 1"><strong>{{ $service->name }}</strong><small>{{ $service->duration_minutes }} min · ${{ number_format((float) $service->price, 2) }} @if($service->description) · {{ $service->description }} @endif</small></span>
                    <span class="status-pill {{ $service->is_active ? 'status-confirmed' : 'status-cancelled' }}">{{ $service->is_active ? 'Activo' : 'Pausado' }}</span>
                    <form method="POST" action="{{ route('services.toggle', $service) }}">@csrf @method('PATCH')<button class="button button-secondary button-small" type="submit">{{ $service->is_active ? 'Pausar' : 'Activar' }}</button></form>
                </div>
            @empty
                <div class="empty-state"><span class="empty-icon"><i class="ti ti-medical-cross" aria-hidden="true"></i></span><strong>Aún no hay servicios</strong><p>Agrega los tipos de atención que ofreces.</p></div>
            @endforelse
        </section>
        <section class="card">
            <div class="card-header"><div><h2 class="card-title">Agregar servicio</h2><p class="card-subtitle">Podrás ajustar los precios en cualquier momento.</p></div></div>
            <div class="card-body">
                <form method="POST" action="{{ route('services.store') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field field-wide"><label for="name">Nombre del servicio *</label><input class="input" id="name" name="name" value="{{ old('name') }}" placeholder="Ej. Limpieza dental" required maxlength="150"></div>
                        <div class="field"><label for="duration_minutes">Duración (minutos) *</label><input class="input" id="duration_minutes" name="duration_minutes" type="number" min="10" max="240" step="5" value="{{ old('duration_minutes', 30) }}" required></div>
                        <div class="field"><label for="price">Precio *</label><input class="input" id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', '0.00') }}" required></div>
                        <div class="field field-wide"><label for="description">Descripción breve</label><textarea class="textarea" id="description" name="description" maxlength="500" placeholder="Qué incluye este servicio">{{ old('description') }}</textarea></div>
                    </div>
                    <div class="form-actions"><button class="button button-primary" type="submit">Guardar servicio</button></div>
                </form>
            </div>
        </section>
    </div>
@endsection