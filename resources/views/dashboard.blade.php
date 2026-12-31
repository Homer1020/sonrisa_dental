@extends('layouts.app')

@section('title', 'Resumen')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">Tu espacio de trabajo</span>
            <h1>Hola, {{ str(auth()->user()->name)->before(' ') }} 👋</h1>
            <p>Este es el resumen de hoy en {{ auth()->user()->clinic_name ?: 'tu clínica' }}.</p>
        </div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('patients.create') }}"><i class="ti ti-plus" aria-hidden="true"></i> Nuevo paciente</a>
            <a class="button button-primary" href="{{ route('appointments.create') }}"><i class="ti ti-plus" aria-hidden="true"></i> Agendar cita</a>
        </div>
    </div>

    <section class="stat-grid" aria-label="Indicadores de la clínica">
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Pacientes registrados</span><span class="stat-icon"><i class="ti ti-users" aria-hidden="true"></i></span></div><strong class="stat-value">{{ number_format($patientCount) }}</strong><span class="stat-foot">Expedientes en tu clínica</span></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Citas para hoy</span><span class="stat-icon"><i class="ti ti-calendar-event" aria-hidden="true"></i></span></div><strong class="stat-value">{{ $todayAppointments->count() }}</strong><span class="stat-foot">{{ now()->translatedFormat('j \\d\\e F') }}</span></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Tratamientos del mes</span><span class="stat-icon"><i class="ti ti-medical-cross" aria-hidden="true"></i></span></div><strong class="stat-value">{{ $completedTreatments }}</strong><span class="stat-foot">Procedimientos completados</span></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-label">Ingresos registrados</span><span class="stat-icon"><i class="ti ti-currency-dollar" aria-hidden="true"></i></span></div><strong class="stat-value">${{ number_format((float) $monthRevenue, 2) }}</strong><span class="stat-foot">Tratamientos completados este mes</span></article>
    </section>

    <div class="dashboard-grid">
        <div class="stack">
            <section class="card">
                <div class="card-header">
                    <div><h2 class="card-title">Agenda de hoy</h2><p class="card-subtitle">{{ $todayAppointments->count() }} {{ $todayAppointments->count() === 1 ? 'cita programada' : 'citas programadas' }}</p></div>
                    <a class="button button-ghost button-small" href="{{ route('appointments.index') }}">Ver agenda <i class="ti ti-arrow-right" aria-hidden="true"></i></a>
                </div>
                @if ($todayAppointments->isEmpty())
                    <div class="empty-state"><span class="empty-icon"><i class="ti ti-calendar-event" aria-hidden="true"></i></span><strong>Tu día empieza con espacio</strong><p>Aún no hay citas para hoy. Puedes agendar una cuando quieras.</p><a class="button button-secondary button-small" href="{{ route('appointments.create') }}">Agendar una cita</a></div>
                @else
                    <div class="table-wrap"><table class="data-table"><thead><tr><th>Hora</th><th>Paciente</th><th>Atención</th><th>Estado</th></tr></thead><tbody>
                        @foreach ($todayAppointments as $appointment)
                            <tr>
                                <td><strong>{{ $appointment->starts_at->format('H:i') }}</strong></td>
                                <td><a class="table-person" href="{{ route('patients.show', $appointment->patient) }}"><span class="mini-avatar">{{ str($appointment->patient->name)->initials() }}</span><strong>{{ $appointment->patient->name }}</strong></a></td>
                                <td>{{ $appointment->service_name }}</td>
                                <td><span class="status-pill status-{{ $appointment->status }}">{{ ['scheduled' => 'Programada', 'confirmed' => 'Confirmada', 'completed' => 'Completada', 'cancelled' => 'Cancelada'][$appointment->status] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody></table></div>
                @endif
            </section>

            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Próximas citas</h2><p class="card-subtitle">Lo que sigue en tu agenda</p></div></div>
                @forelse ($upcomingAppointments as $appointment)
                    <div class="data-table" style="padding: 0 15px"><div class="table-person" style="padding: 12px 0; border-bottom: 1px solid var(--border)">
                        <span class="mini-avatar">{{ str($appointment->patient->name)->initials() }}</span>
                        <div style="flex: 1"><strong>{{ $appointment->patient->name }}</strong><small>{{ $appointment->service_name }}</small></div>
                        <span class="status-pill">{{ $appointment->starts_at->translatedFormat('D j M · H:i') }}</span>
                    </div></div>
                @empty
                    <div class="empty-state"><strong>Sin próximas citas</strong><p>Cuando agendes una consulta, aparecerá aquí.</p></div>
                @endforelse
            </section>
        </div>

        <div class="stack">
            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Accesos rápidos</h2><p class="card-subtitle">Lo esencial, a un clic</p></div></div>
                <div class="card-body quick-actions">
                    <a class="quick-action" href="{{ route('patients.create') }}"><span class="stat-icon"><i class="ti ti-user-plus" aria-hidden="true"></i></span><span><strong>Registrar paciente</strong><small>Abre un nuevo expediente</small></span></a>
                    <a class="quick-action" href="{{ route('appointments.create') }}"><span class="stat-icon"><i class="ti ti-clock-plus" aria-hidden="true"></i></span><span><strong>Agendar consulta</strong><small>Reserva un espacio en tu agenda</small></span></a>
                    <a class="quick-action" href="{{ route('services.index') }}"><span class="stat-icon"><i class="ti ti-medical-cross" aria-hidden="true"></i></span><span><strong>Configurar servicios</strong><small>Duración y precio de atención</small></span></a>
                </div>
            </section>

            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Pacientes recientes</h2><p class="card-subtitle">Últimos expedientes agregados</p></div><a class="button button-ghost button-small" href="{{ route('patients.index') }}">Todos <i class="ti ti-arrow-right" aria-hidden="true"></i></a></div>
                @forelse ($recentPatients as $patient)
                    <a class="quick-action" style="margin: 11px 15px" href="{{ route('patients.show', $patient) }}"><span class="mini-avatar">{{ str($patient->name)->initials() }}</span><span style="flex: 1"><strong>{{ $patient->name }}</strong><small>{{ $patient->clinical_records_count ?? $patient->clinicalRecords()->count() }} tratamientos registrados</small></span><i class="ti ti-arrow-right" aria-hidden="true"></i></a>
                @empty
                    <div class="empty-state"><strong>Tu primer paciente</strong><p>Registra un paciente para empezar a construir su historial.</p><a class="button button-secondary button-small" href="{{ route('patients.create') }}">Agregar paciente</a></div>
                @endforelse
            </section>
        </div>
    </div>
@endsection