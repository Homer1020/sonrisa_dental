<?php

namespace App\Http\Controllers;

use App\Models\ClinicalRecord;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClinicalRecordController extends Controller
{
    public function store(Request $request, Patient $patient): RedirectResponse
    {
        abort_unless($patient->provider_id === auth()->id(), 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'tooth_number' => ['nullable', 'string', Rule::in($this->fdiToothNumbers())],
            'diagnosis' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in([ClinicalRecord::STATUS_PLANNED, ClinicalRecord::STATUS_COMPLETED])],
            'performed_at' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $patient->clinicalRecords()->create($validated + ['provider_id' => auth()->id()]);

        return redirect()->route('patients.show', $patient)->with('success', 'Tratamiento agregado al historial clínico.');
    }

    private function fdiToothNumbers(): array
    {
        return array_map('strval', [
            ...range(11, 18), ...range(21, 28), ...range(31, 38), ...range(41, 48),
        ]);
    }
}
