<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Appointment::query()
            ->where('provider_id', auth()->id())
            ->with('patient')
            ->orderByRaw('CASE WHEN starts_at >= ? THEN 0 ELSE 1 END', [now()->toDateTimeString()])
            ->orderByRaw('CASE WHEN starts_at >= ? THEN starts_at END ASC', [now()->toDateTimeString()])
            ->orderByDesc('starts_at')
            ->paginate(12);

        return view('appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        return view('appointments.create', [
            'patients' => Patient::where('provider_id', auth()->id())->orderBy('name')->get(),
            'services' => Service::where('provider_id', auth()->id())->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'id')->where('provider_id', auth()->id())],
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('provider_id', auth()->id())->where('is_active', true)],
            'starts_at' => ['required', 'date', 'after:now'],
            'service_name' => ['nullable', 'string', 'max:150'],
            'duration_minutes' => ['nullable', 'integer', 'between:10,240'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $service = isset($validated['service_id'])
            ? Service::where('provider_id', auth()->id())->findOrFail($validated['service_id'])
            : null;
        $start = Carbon::parse($validated['starts_at']);
        $duration = $service?->duration_minutes ?? ($validated['duration_minutes'] ?? 30);
        $end = $start->copy()->addMinutes($duration);

        $conflict = Appointment::query()
            ->where('provider_id', auth()->id())
            ->whereDate('starts_at', $start->toDateString())
            ->whereNotIn('status', [Appointment::STATUS_CANCELLED])
            ->get(['starts_at', 'duration_minutes'])
            ->contains(function (Appointment $appointment) use ($start, $end) {
                $existingStart = Carbon::parse($appointment->starts_at);
                $existingEnd = $existingStart->copy()->addMinutes($appointment->duration_minutes);

                return $existingStart->lt($end) && $existingEnd->gt($start);
            });

        if ($conflict) {
            return back()->withInput()->withErrors(['starts_at' => 'Ese horario se cruza con otra cita. Elige otro espacio.']);
        }

        Appointment::create([
            'provider_id' => auth()->id(),
            'patient_id' => $validated['patient_id'],
            'service_id' => $service?->id,
            'starts_at' => $start,
            'duration_minutes' => $duration,
            'service_name' => $service?->name ?? (($validated['service_name'] ?? null) ?: 'Consulta odontológica'),
            'status' => Appointment::STATUS_SCHEDULED,
            'price' => $service?->price ?? ($validated['price'] ?? 0),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Cita agendada correctamente.');
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->provider_id === auth()->id(), 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Appointment::STATUS_SCHEDULED,
                Appointment::STATUS_CONFIRMED,
                Appointment::STATUS_COMPLETED,
                Appointment::STATUS_CANCELLED,
            ])],
        ]);

        $appointment->update($validated);

        return back()->with('success', 'Estado de la cita actualizado.');
    }
}
