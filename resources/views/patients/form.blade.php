@extends('layouts.app')

@section('title', $editing ? 'Editar paciente' : 'Nuevo paciente')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Expediente clínico</span><h1>{{ $editing ? 'Editar paciente' : 'Registrar paciente' }}</h1><p>La información solo será visible para tu clínica.</p></div>
        <div class="heading-actions"><a class="button button-secondary" href="{{ $editing ? route('patients.show', $patient) : route('patients.index') }}"><i class="ti ti-arrow-left" aria-hidden="true"></i> Volver</a></div>
    </div>

    <form class="card" method="POST" action="{{ $editing ? route('patients.update', $patient) : route('patients.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="card-header"><div><h2 class="card-title">Datos personales</h2><p class="card-subtitle">Los campos marcados son necesarios para crear el expediente.</p></div></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field"><label for="name">Nombre completo *</label><input class="input" id="name" name="name" value="{{ old('name', $patient->name) }}" required maxlength="150" autocomplete="name"></div>
                <div class="field"><label for="birth_date">Fecha de nacimiento</label><input class="input" id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}"></div>
                <div class="field"><label for="email">Correo electrónico</label><input class="input" id="email" name="email" type="email" value="{{ old('email', $patient->email) }}" autocomplete="email"></div>
                <div class="field"><label for="phone">Teléfono</label><input class="input" id="phone" name="phone" type="tel" value="{{ old('phone', $patient->phone) }}" autocomplete="tel"></div>
                <div class="field"><label for="gender">Género (opcional)</label><select class="select" id="gender" name="gender"><option value="">Prefiero no especificar</option><option value="female" @selected(old('gender', $patient->gender) === 'female')>Femenino</option><option value="male" @selected(old('gender', $patient->gender) === 'male')>Masculino</option><option value="other" @selected(old('gender', $patient->gender) === 'other')>Otro</option><option value="prefer_not_to_say" @selected(old('gender', $patient->gender) === 'prefer_not_to_say')>Prefiero no decirlo</option></select></div>
                <div class="field"><label for="emergency_contact_name">Contacto de emergencia</label><input class="input" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" placeholder="Nombre y relación"></div>
                <div class="field"><label for="emergency_contact_phone">Teléfono de emergencia</label><input class="input" id="emergency_contact_phone" name="emergency_contact_phone" type="tel" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}"></div>
                <div class="field field-wide"><label for="allergies">Alergias conocidas</label><textarea class="textarea" id="allergies" name="allergies" placeholder="Medicamentos, materiales u otras alergias">{{ old('allergies', $patient->allergies) }}</textarea></div>
                <div class="field field-wide"><label for="medical_conditions">Antecedentes y condiciones médicas</label><textarea class="textarea" id="medical_conditions" name="medical_conditions" placeholder="Condiciones relevantes para la atención odontológica">{{ old('medical_conditions', $patient->medical_conditions) }}</textarea></div>
                <div class="field field-wide"><label for="notes">Notas del expediente</label><textarea class="textarea" id="notes" name="notes" placeholder="Preferencias, observaciones o información para futuras visitas">{{ old('notes', $patient->notes) }}</textarea></div>
            </div>
            <div class="form-actions"><a class="button button-secondary" href="{{ $editing ? route('patients.show', $patient) : route('patients.index') }}">Cancelar</a><button class="button button-primary" type="submit">{{ $editing ? 'Guardar cambios' : 'Crear expediente' }}</button></div>
        </div>
    </form>
@endsection