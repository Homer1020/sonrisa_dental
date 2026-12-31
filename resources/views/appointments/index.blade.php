@extends('layouts.app')

@section('title', 'Agenda')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Organiza tu día</span><h1>Agenda de citas</h1><p>Consulta, confirma y actualiza las visitas de tu clínica.</p></div>
        <div class="heading-actions"><a class="button button-primary" href="{{ route('appointments.create') }}"><i class="ti ti-plus" aria-hidden="true"></i> Agendar cita</a></div>
    </div>
    <section class="card">
        <div class="card-header"><div><h2 class="card-title">Todas las citas</h2><p class="card-subtitle">Las citas más próximas aparecen primero.</p></div></div>
        @if ($appointments->isEmpty())
            <div class="empty-state"><span class="empty-icon"><i class="ti ti-calendar-event" aria-hidden="true"></i></span><strong>Tu agenda comienza aquí</strong><p>Agenda la primera cita de tu clínica cuando estés listo.</p><a class="button button-primary button-small" href="{{ route('appointments.create') }}">Agendar cita</a></div>
        @else
            <div class="table-wrap"><table class="data-table"><thead><tr><th>Fecha y hora</th><th>Paciente</th><th>Atención</th><th>Duración</th><th>Importe</th><th>Estado</th><th>Actualizar</th></tr></thead><tbody>
                @foreach ($appointments as $appointment)
                    <tr>
                        <td><strong>{{ $appointment->starts_at->translatedFormat('d M Y') }}</strong><small style="display:block;color:var(--muted)">{{ $appointment->starts_at->format('H:i') }}</small></td>
                        <td><a class="table-person" href="{{ route('patients.show', $appointment->patient) }}"><span class="mini-avatar">{{ str($appointment->patient->name)->initials() }}</span><strong>{{ $appointment->patient->name }}</strong></a></td>
                        <td>{{ $appointment->service_name }}</td>
                        <td>{{ $appointment->duration_minutes }} min</td>
                        <td class="amount">${{ number_format((float) $appointment->price, 2) }}</td>
                        <td><span class="status-pill status-{{ $appointment->status }}">{{ ['scheduled' => 'Programada', 'confirmed' => 'Confirmada', 'completed' => 'Completada', 'cancelled' => 'Cancelada'][$appointment->status] }}</span></td>
                        <td><form method="POST" action="{{ route('appointments.status', $appointment) }}">@csrf @method('PATCH')<select class="select" style="min-width:125px;min-height:33px;padding:5px 8px" name="status" aria-label="Estado de la cita" onchange="this.form.submit()"><option value="scheduled" @selected($appointment->status === 'scheduled')>Programada</option><option value="confirmed" @selected($appointment->status === 'confirmed')>Confirmada</option><option value="completed" @selected($appointment->status === 'completed')>Completada</option><option value="cancelled" @selected($appointment->status === 'cancelled')>Cancelada</option></select></form></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div style="padding: 0 16px 16px">{{ $appointments->links() }}</div>
        @endif
    </section>
@endsection