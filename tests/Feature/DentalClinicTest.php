<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\ClinicalRecord;
use App\Models\Patient;
use App\Models\Service;
use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Database\Seeders\DemoClinicSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DentalClinicTest extends TestCase
{
    use RefreshDatabase;

    public function test_clinic_owner_can_register_and_add_a_patient(): void
    {
        Notification::fake();

        $this->post('/registro', [
            'name' => 'Dra. Laura Méndez',
            'clinic_name' => 'Sonrisa Dental',
            'email' => 'laura@example.test',
            'password' => 'sonrisa123',
            'password_confirmation' => 'sonrisa123',
        ])->assertRedirect(route('verification.notice'));

        $owner = User::where('email', 'laura@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($owner);
        $this->assertFalse($owner->hasVerifiedEmail());
        Notification::assertSentTo($owner, VerifyEmailNotification::class);

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Revisa tu correo')
            ->assertSee($owner->email);
        $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
        $this->get('/correo/verificar/'.$owner->id.'/'.sha1($owner->getEmailForVerification()))->assertForbidden();

        $verificationUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $owner->id,
            'hash' => sha1($owner->getEmailForVerification()),
        ]);
        $this->get($verificationUrl)->assertRedirect(route('dashboard'));
        $this->assertTrue($owner->fresh()->hasVerifiedEmail());

        $this->post('/pacientes', [
            'name' => 'Lucía Ramírez',
            'email' => 'lucia@example.test',
            'phone' => '555-0101',
            'birth_date' => '1994-06-18',
            'allergies' => 'Penicilina',
            'medical_conditions' => 'Hipertensión controlada',
        ])->assertRedirect('/pacientes/'.Patient::where('provider_id', $owner->id)->value('id'));

        $this->assertDatabaseHas('patients', [
            'provider_id' => $owner->id,
            'name' => 'Lucía Ramírez',
            'allergies' => 'Penicilina',
        ]);
    }

    public function test_unverified_owner_can_resend_verification_email(): void
    {
        Notification::fake();
        $owner = User::factory()->unverified()->create();

        $this->actingAs($owner)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($owner, VerifyEmailNotification::class);
    }

    public function test_clinic_owner_can_sign_in_and_sign_out(): void
    {
        $owner = User::factory()->create(['email' => 'dentist@example.test']);

        $this->post('/iniciar-sesion', [
            'email' => $owner->email,
            'password' => 'password',
        ])->assertRedirect('/panel');

        $this->assertAuthenticatedAs($owner);
        $this->post('/salir')->assertRedirect('/iniciar-sesion');
        $this->assertGuest();
    }

    public function test_patient_records_are_private_to_their_clinic(): void
    {
        $owner = User::factory()->create();
        $otherOwner = User::factory()->create();
        $patient = Patient::create([
            'provider_id' => $owner->id,
            'name' => 'Paciente Privado',
        ]);

        $this->actingAs($otherOwner)
            ->get('/pacientes/'.$patient->id)
            ->assertNotFound();

        $this->actingAs($otherOwner)
            ->post('/pacientes/'.$patient->id.'/historial', [
                'title' => 'No autorizado',
                'status' => ClinicalRecord::STATUS_COMPLETED,
                'performed_at' => now()->toDateString(),
                'amount' => '0',
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->post('/pacientes/'.$patient->id.'/historial', [
                'title' => 'Restauración con resina',
                'tooth_number' => '16',
                'diagnosis' => 'Caries oclusal superficial',
                'status' => ClinicalRecord::STATUS_COMPLETED,
                'performed_at' => now()->toDateString(),
                'amount' => '850.00',
                'notes' => 'Sin complicaciones.',
            ])
            ->assertRedirect('/pacientes/'.$patient->id);

        $this->assertDatabaseHas('clinical_records', [
            'provider_id' => $owner->id,
            'patient_id' => $patient->id,
            'tooth_number' => '16',
            'title' => 'Restauración con resina',
        ]);
        $this->actingAs($owner)->get('/pacientes/'.$patient->id)->assertOk()->assertSee('Historial clínico');
    }

    public function test_clinical_record_rejects_an_invalid_fdi_tooth_number(): void
    {
        $owner = User::factory()->create();
        $patient = Patient::create([
            'provider_id' => $owner->id,
            'name' => 'Paciente de Prueba',
        ]);

        $this->actingAs($owner)
            ->post('/pacientes/'.$patient->id.'/historial', [
                'title' => 'Consulta',
                'tooth_number' => '99',
                'status' => ClinicalRecord::STATUS_PLANNED,
                'performed_at' => now()->toDateString(),
                'amount' => '0',
            ])
            ->assertSessionHasErrors('tooth_number');
    }

    public function test_clinic_pages_render_for_an_authenticated_owner(): void
    {
        $owner = User::factory()->create(['clinic_name' => 'Clínica Sonrisa']);

        $this->actingAs($owner)->get('/panel')->assertOk()->assertSee('Agenda de hoy');
        $this->get('/pacientes')->assertOk()->assertSee('Directorio de pacientes');
        $this->get('/pacientes/nuevo')->assertOk()->assertSee('Registrar paciente');
        $this->get('/citas')->assertOk()->assertSee('Agenda de citas');
        $this->get('/citas/nueva')->assertOk()->assertSee('Agendar cita');
        $this->get('/servicios')->assertOk()->assertSee('Servicios de la clínica');
    }

    public function test_authentication_pages_render_for_guests(): void
    {
        $this->get('/iniciar-sesion')->assertOk()->assertSee('Inicia sesión');
        $this->get('/registro')->assertOk()->assertSee('Crear cuenta');
    }

    public function test_patient_form_rejects_a_future_birth_date(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)->post('/pacientes', [
            'name' => 'Paciente de Prueba',
            'birth_date' => now()->addDay()->toDateString(),
        ])->assertSessionHasErrors('birth_date');
    }

    public function test_demo_seeder_can_run_more_than_once_without_duplicates(): void
    {
        $this->seed(DemoClinicSeeder::class);
        $this->seed(DemoClinicSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('services', 3);
        $this->assertDatabaseCount('patients', 3);
        $this->assertDatabaseCount('clinical_records', 3);
        $this->assertDatabaseCount('appointments', 1);
        $this->assertTrue(User::where('email', 'demo@sonrisa.local')->firstOrFail()->hasVerifiedEmail());
    }

    public function test_appointments_cannot_overlap_for_the_same_clinic(): void
    {
        $owner = User::factory()->create();
        $patient = Patient::create([
            'provider_id' => $owner->id,
            'name' => 'Paciente de Agenda',
        ]);
        $service = Service::create([
            'provider_id' => $owner->id,
            'name' => 'Valoración',
            'duration_minutes' => 60,
            'price' => 500,
            'is_active' => true,
        ]);
        $startsAt = now()->addDay()->setTime(10, 0, 0);

        $this->actingAs($owner)->post('/citas', [
            'patient_id' => $patient->id,
            'service_id' => $service->id,
            'starts_at' => $startsAt->toDateTimeString(),
        ])->assertRedirect('/citas');

        $this->post('/citas', [
            'patient_id' => $patient->id,
            'service_id' => $service->id,
            'starts_at' => $startsAt->copy()->addMinutes(30)->toDateTimeString(),
        ])->assertSessionHasErrors('starts_at');

        $this->assertDatabaseCount('appointments', 1);
        $this->assertSame(Appointment::STATUS_SCHEDULED, Appointment::firstOrFail()->status);
    }
}
