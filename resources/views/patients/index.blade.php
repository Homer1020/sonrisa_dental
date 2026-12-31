@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Relaciones de confianza</span><h1>Pacientes</h1><p>Expedientes y datos de contacto de tu clínica.</p></div>
        <div class="heading-actions"><a class="button button-primary" href="{{ route('patients.create') }}"><i class="ti ti-user-plus" aria-hidden="true"></i> Nuevo paciente</a></div>
    </div>

    <section class="card">
        <div class="card-header">
            <div><h2 class="card-title">Directorio de pacientes</h2><p class="card-subtitle">{{ $patients->total() }} {{ $patients->total() === 1 ? 'expediente' : 'expedientes' }} en tu espacio</p></div>
            <form class="search-row" method="GET" action="{{ route('patients.index') }}">
                <input class="input" type="search" name="q" value="{{ $search }}" placeholder="Nombre, correo o teléfono" aria-label="Buscar paciente">
                <button class="button button-secondary" type="submit"><i class="ti ti-search" aria-hidden="true"></i> Buscar</button>
            </form>
        </div>
        @if ($patients->isEmpty())
            <div class="empty-state"><span class="empty-icon"><i class="ti ti-users" aria-hidden="true"></i></span><strong>{{ $search ? 'No encontramos coincidencias' : 'Tu lista está lista para crecer' }}</strong><p>{{ $search ? 'Prueba con otro nombre, correo o teléfono.' : 'Agrega un paciente para abrir su expediente y registrar su atención.' }}</p>@unless ($search)<a class="button button-primary button-small" href="{{ route('patients.create') }}">Registrar paciente</a>@endunless</div>
        @else
            <div class="table-wrap"><table class="data-table"><thead><tr><th>Paciente</th><th>Contacto</th><th>Tratamientos</th><th>Expediente</th></tr></thead><tbody>
                @foreach ($patients as $patient)
                    <tr>
                        <td><a class="table-person" href="{{ route('patients.show', $patient) }}"><span class="mini-avatar">{{ str($patient->name)->initials() }}</span><span><strong>{{ $patient->name }}</strong><small>Paciente · #{{ str_pad((string) $patient->id, 4, '0', STR_PAD_LEFT) }}</small></span></a></td>
                        <td>{{ $patient->phone ?: ($patient->email ?: 'Sin contacto registrado') }}</td>
                        <td><span class="status-pill">{{ $patient->clinical_records_count }} {{ $patient->clinical_records_count === 1 ? 'registro' : 'registros' }}</span></td>
                        <td><a class="button button-secondary button-small" href="{{ route('patients.show', $patient) }}">Abrir expediente <i class="ti ti-arrow-right" aria-hidden="true"></i></a></td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div style="padding: 0 16px 16px">{{ $patients->links() }}</div>
        @endif
    </section>
@endsection