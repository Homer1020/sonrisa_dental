<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::where('provider_id', auth()->id())->orderBy('name')->get();

        return view('services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'duration_minutes' => ['required', 'integer', 'between:10,240'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        Service::create($validated + ['provider_id' => auth()->id(), 'is_active' => true]);

        return back()->with('success', 'Servicio agregado a tu catálogo.');
    }

    public function toggle(Service $service): RedirectResponse
    {
        abort_unless($service->provider_id === auth()->id(), 404);
        $service->update(['is_active' => ! $service->is_active]);

        return back()->with('success', 'Estado del servicio actualizado.');
    }
}
