@extends('layouts.app')

@section('title', $patient->name)

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Expediente · #{{ str_pad((string) $patient->id, 4, '0', STR_PAD_LEFT) }}</span><h1>{{ $patient->name }}</h1><p>Información personal, antecedentes e historial de atención.</p></div>
        <div class="heading-actions"><a class="button button-secondary" href="{{ route('patients.index') }}"><i class="ti ti-arrow-left" aria-hidden="true"></i> Pacientes</a><a class="button button-primary" href="{{ route('patients.edit', $patient) }}">Editar expediente</a></div>
    </div>

    <div class="dashboard-grid">
        <div class="stack">
            <section class="card">
                <div class="patient-overview"><span class="patient-avatar">{{ str($patient->name)->initials() }}</span><div><h2>{{ $patient->name }}</h2><p>{{ $patient->birth_date ? $patient->birth_date->age.' años' : 'Edad no registrada' }} @if($patient->phone) · {{ $patient->phone }} @endif</p></div></div>
                <div class="card-body"><div class="detail-grid">
                    <div class="detail-box"><span>Correo electrónico</span><strong>{{ $patient->email ?: 'No registrado' }}</strong></div>
                    <div class="detail-box"><span>Contacto de emergencia</span><strong>{{ $patient->emergency_contact_name ?: 'No registrado' }}@if($patient->emergency_contact_phone)<br>{{ $patient->emergency_contact_phone }}@endif</strong></div>
                    <div class="detail-box"><span>Alergias</span><strong>{{ $patient->allergies ?: 'Sin alergias registradas' }}</strong></div>
                    <div class="detail-box"><span>Antecedentes médicos</span><strong>{{ $patient->medical_conditions ?: 'Sin antecedentes registrados' }}</strong></div>
                    @if($patient->notes)<div class="detail-box field-wide"><span>Notas del expediente</span><strong>{{ $patient->notes }}</strong></div>@endif
                </div></div>
            </section>

            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Historial clínico</h2><p class="card-subtitle">Procedimientos, diagnósticos y seguimiento</p></div><span class="status-pill">{{ $patient->clinicalRecords->count() }} {{ $patient->clinicalRecords->count() === 1 ? 'registro' : 'registros' }}</span></div>
                <div class="card-body">
                    @forelse ($patient->clinicalRecords as $record)
                        <article class="clinical-item">
                            <span class="clinical-dot"></span>
                            <div><h3>{{ $record->title }} @if($record->tooth_number)<span class="status-pill">Pieza {{ $record->tooth_number }}</span>@endif</h3>
                                @if($record->diagnosis)<p>{{ $record->diagnosis }}</p>@endif
                                @if($record->notes)<p>{{ $record->notes }}</p>@endif
                                <div class="clinical-meta"><span>{{ $record->performed_at->format('d/m/Y') }}</span><span class="status-pill status-{{ $record->status }}">{{ $record->status === 'completed' ? 'Completado' : 'Planificado' }}</span><strong class="amount">${{ number_format((float) $record->amount, 2) }}</strong></div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state"><span class="empty-icon"><i class="ti ti-medical-cross" aria-hidden="true"></i></span><strong>Aún no hay tratamientos</strong><p>Registra la primera atención para iniciar su evolución clínica.</p></div>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Registrar atención</h2><p class="card-subtitle">Agrega un procedimiento al historial</p></div></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('patients.records.store', $patient) }}">
                        @csrf
                        <div class="form-grid">
                            <div class="field field-wide"><label for="title">Procedimiento *</label><input class="input" id="title" name="title" value="{{ old('title') }}" placeholder="Ej. Limpieza dental" required maxlength="150"></div>
                            <div class="field"><label for="tooth_number">Pieza dental</label><select class="select" id="tooth_number" name="tooth_number"><option value="">No aplica</option>@foreach ([...range(18, 11), ...range(21, 28), ...range(38, 31), ...range(41, 48)] as $tooth)<option value="{{ $tooth }}" @selected(old('tooth_number') === (string) $tooth)>{{ $tooth }}</option>@endforeach</select></div>
                            <div class="field"><label for="status">Estado *</label><select class="select" id="status" name="status"><option value="completed" @selected(old('status', 'completed') === 'completed')>Completado</option><option value="planned" @selected(old('status') === 'planned')>Planificado</option></select></div>
                            <div class="field"><label for="performed_at">Fecha *</label><input class="input" id="performed_at" type="date" name="performed_at" value="{{ old('performed_at', now()->toDateString()) }}" required></div>
                            <div class="field"><label for="amount">Importe</label><input class="input" id="amount" name="amount" type="number" min="0" step="0.01" value="{{ old('amount', '0.00') }}" required></div>
                            <div class="field field-wide"><label for="diagnosis">Diagnóstico</label><textarea class="textarea" id="diagnosis" name="diagnosis" placeholder="Hallazgos y diagnóstico">{{ old('diagnosis') }}</textarea></div>
                            <div class="field field-wide"><label for="notes">Notas de evolución</label><textarea class="textarea" id="record_notes" name="notes" placeholder="Materiales, indicaciones o seguimiento">{{ old('notes') }}</textarea></div>
                        </div>
                        <div class="tooth-help" style="margin-top: 12px">Numeración FDI: cuadrantes 1–4, piezas permanentes 1–8.</div>
                        <div class="form-actions"><button class="button button-primary" type="submit">Guardar en historial</button></div>
                    </form>
                </div>
            </section>
            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Próximas visitas</h2><p class="card-subtitle">Citas de este paciente</p></div></div>
                @forelse ($patient->appointments as $appointment)
                    <div class="quick-action" style="margin: 11px 15px"><span class="stat-icon"><i class="ti ti-clock" aria-hidden="true"></i></span><span style="flex: 1"><strong>{{ $appointment->service_name }}</strong><small>{{ $appointment->starts_at->translatedFormat('d M Y · H:i') }}</small></span><span class="status-pill status-{{ $appointment->status }}">{{ ['scheduled' => 'Programada', 'confirmed' => 'Confirmada', 'completed' => 'Completada', 'cancelled' => 'Cancelada'][$appointment->status] }}</span></div>
                @empty
                    <div class="empty-state"><strong>Sin citas registradas</strong><p>Agenda una visita para este paciente.</p><a class="button button-secondary button-small" href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}">Agendar visita</a></div>
                @endforelse
            </section>
        </div>
    </div>
@endsection