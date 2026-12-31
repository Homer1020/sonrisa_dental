@extends('layouts.app')

@section('title', 'Agendar cita')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Agenda de la clínica</span><h1>Agendar cita</h1><p>Reserva un espacio para un paciente de tu expediente.</p></div>
        <div class="heading-actions"><a class="button button-secondary" href="{{ route('appointments.index') }}"><i class="ti ti-arrow-left" aria-hidden="true"></i> Volver a la agenda</a></div>
    </div>

    @if ($patients->isEmpty())
        <section class="card"><div class="empty-state"><span class="empty-icon"><i class="ti ti-users" aria-hidden="true"></i></span><strong>Primero agrega un paciente</strong><p>Las citas se vinculan al expediente clínico para mantener toda la atención en contexto.</p><a class="button button-primary" href="{{ route('patients.create') }}">Registrar paciente</a></div></section>
    @else
        <form class="card" method="POST" action="{{ route('appointments.store') }}">
            @csrf
            <div class="card-header"><div><h2 class="card-title">Detalles de la cita</h2><p class="card-subtitle">Los horarios que se cruzan con otra cita se bloquean automáticamente.</p></div></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="field field-wide"><label for="patient_id">Paciente *</label><select class="select" id="patient_id" name="patient_id" required><option value="">Selecciona un paciente</option>@foreach ($patients as $patient)<option value="{{ $patient->id }}" @selected((string) old('patient_id', request('patient_id')) === (string) $patient->id)>{{ $patient->name }}{{ $patient->phone ? ' · '.$patient->phone : '' }}</option>@endforeach</select></div>
                    <div class="field field-wide"><label for="service_id">Servicio del catálogo</label><select class="select" id="service_id" name="service_id"><option value="">Consulta personalizada</option>@foreach ($services as $service)<option value="{{ $service->id }}" @selected((string) old('service_id') === (string) $service->id)>{{ $service->name }} · {{ $service->duration_minutes }} min · ${{ number_format((float) $service->price, 2) }}</option>@endforeach</select><span class="field-hint">Si eliges un servicio, se usarán su duración y precio.</span></div>
                    <div class="field"><label for="service_name">Nombre de la consulta personalizada</label><input class="input" id="service_name" name="service_name" value="{{ old('service_name') }}" placeholder="Ej. Revisión de seguimiento"></div>
                    <div class="field"><label for="starts_at">Fecha y hora *</label><input class="input" id="starts_at" type="datetime-local" name="starts_at" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" value="{{ old('starts_at') }}" required></div>
                    <div class="field"><label for="duration_minutes">Duración (minutos)</label><input class="input" id="duration_minutes" type="number" name="duration_minutes" min="10" max="240" step="5" value="{{ old('duration_minutes', 30) }}"></div>
                    <div class="field"><label for="price">Importe de consulta personalizada</label><input class="input" id="price" type="number" name="price" min="0" step="0.01" value="{{ old('price', '0.00') }}"></div>
                    <div class="field field-wide"><label for="notes">Notas para la cita</label><textarea class="textarea" id="notes" name="notes" placeholder="Motivo, preparación o recordatorio">{{ old('notes') }}</textarea></div>
                </div>
                <div class="form-actions"><a class="button button-secondary" href="{{ route('appointments.index') }}">Cancelar</a><button class="button button-primary" type="submit">Guardar cita</button></div>
            </div>
        </form>
    @endif
@endsection