<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ClinicalRecord;
use App\Models\Patient;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoClinicSeeder extends Seeder
{
    public function run(): void
    {
        $provider = User::updateOrCreate(
            ['email' => 'demo@sonrisa.local'],
            [
                'name' => 'Dra. Mariana Solís',
                'clinic_name' => 'Sonrisa Dental',
                'email_verified_at' => now(),
                'password' => Hash::make('sonrisa123'),
            ],
        );

        $services = collect([
            ['name' => 'Valoración odontológica', 'description' => 'Primera consulta y plan de atención.', 'duration_minutes' => 30, 'price' => 0],
            ['name' => 'Limpieza dental', 'description' => 'Profilaxis y orientación preventiva.', 'duration_minutes' => 45, 'price' => 650],
            ['name' => 'Restauración con resina', 'description' => 'Tratamiento restaurador estético.', 'duration_minutes' => 60, 'price' => 950],
        ])->mapWithKeys(function (array $attributes) use ($provider) {
            $service = Service::firstOrCreate(
                ['provider_id' => $provider->id, 'name' => $attributes['name']],
                $attributes + ['is_active' => true],
            );

            return [$service->name => $service];
        });

        $patientData = [
            ['name' => 'Sofía Herrera', 'email' => 'sofia@example.test', 'phone' => '555 010 2040', 'birth_date' => '1992-04-16', 'allergies' => 'Sin alergias conocidas', 'medical_conditions' => 'Sin antecedentes relevantes.'],
            ['name' => 'Daniel Ortega', 'email' => 'daniel@example.test', 'phone' => '555 010 3180', 'birth_date' => '1986-09-02', 'allergies' => 'Látex', 'medical_conditions' => 'Hipertensión controlada. Confirmar medicación en consulta.'],
            ['name' => 'Valentina Cruz', 'email' => 'valentina@example.test', 'phone' => '555 010 4420', 'birth_date' => '2001-02-11', 'allergies' => null, 'medical_conditions' => 'Sin antecedentes relevantes.'],
        ];

        $patients = collect($patientData)->map(function (array $attributes) use ($provider) {
            return Patient::firstOrCreate(
                ['provider_id' => $provider->id, 'email' => $attributes['email']],
                $attributes,
            );
        });

        ClinicalRecord::firstOrCreate(
            ['provider_id' => $provider->id, 'patient_id' => $patients[0]->id, 'title' => 'Limpieza dental'],
            ['performed_at' => now()->subDays(12)->toDateString(), 'status' => ClinicalRecord::STATUS_COMPLETED, 'amount' => 650, 'diagnosis' => 'Profilaxis preventiva y revisión general.', 'notes' => 'Control preventivo recomendado en seis meses.'],
        );
        ClinicalRecord::firstOrCreate(
            ['provider_id' => $provider->id, 'patient_id' => $patients[1]->id, 'title' => 'Restauración con resina'],
            ['performed_at' => now()->subDays(4)->toDateString(), 'tooth_number' => '16', 'status' => ClinicalRecord::STATUS_COMPLETED, 'amount' => 950, 'diagnosis' => 'Restauración oclusal.', 'notes' => 'Evolución sin complicaciones.'],
        );
        ClinicalRecord::firstOrCreate(
            ['provider_id' => $provider->id, 'patient_id' => $patients[2]->id, 'title' => 'Valoración odontológica'],
            ['performed_at' => now()->addDays(2)->toDateString(), 'status' => ClinicalRecord::STATUS_PLANNED, 'amount' => 0, 'diagnosis' => 'Valoración inicial y plan de atención.'],
        );

        Appointment::firstOrCreate(
            ['provider_id' => $provider->id, 'patient_id' => $patients[2]->id, 'service_name' => 'Valoración odontológica'],
            ['starts_at' => now()->addDay()->setTime(10, 30, 0), 'service_id' => $services['Valoración odontológica']->id, 'duration_minutes' => 30, 'status' => Appointment::STATUS_CONFIRMED, 'price' => 0],
        );
    }
}
