<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $patients = Patient::query()
            ->where('provider_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                });
            })
            ->withCount('clinicalRecords')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function create(): View
    {
        return view('patients.form', ['patient' => new Patient, 'editing' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $patient = Patient::create($this->validated($request) + ['provider_id' => auth()->id()]);

        return redirect()->route('patients.show', $patient)->with('success', 'Paciente agregado a tu clínica.');
    }

    public function show(Patient $patient): View
    {
        $this->authorizePatient($patient);

        $patient->load([
            'clinicalRecords' => fn ($query) => $query->latest('performed_at'),
            'appointments' => fn ($query) => $query
                ->where('starts_at', '>=', now())
                ->whereIn('status', ['scheduled', 'confirmed'])
                ->orderBy('starts_at')
                ->limit(6),
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient): View
    {
        $this->authorizePatient($patient);

        return view('patients.form', ['patient' => $patient, 'editing' => true]);
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $this->authorizePatient($patient);
        $patient->update($this->validated($request));

        return redirect()->route('patients.show', $patient)->with('success', 'Expediente actualizado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'in:female,male,other,prefer_not_to_say'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:40'],
            'allergies' => ['nullable', 'string', 'max:5000'],
            'medical_conditions' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
    }

    private function authorizePatient(Patient $patient): void
    {
        abort_unless($patient->provider_id === auth()->id(), 404);
    }
}
