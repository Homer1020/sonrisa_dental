<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ClinicalRecord;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $providerId = auth()->id();
        $today = now()->toDateString();

        $todayAppointments = Appointment::query()
            ->where('provider_id', $providerId)
            ->whereDate('starts_at', $today)
            ->whereNotIn('status', [Appointment::STATUS_CANCELLED])
            ->with('patient')
            ->orderBy('starts_at')
            ->get();

        $upcomingAppointments = Appointment::query()
            ->where('provider_id', $providerId)
            ->where('starts_at', '>=', now())
            ->whereIn('status', [Appointment::STATUS_SCHEDULED, Appointment::STATUS_CONFIRMED])
            ->with('patient')
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        $monthRevenue = ClinicalRecord::query()
            ->where('provider_id', $providerId)
            ->where('status', ClinicalRecord::STATUS_COMPLETED)
            ->whereBetween('performed_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');

        return view('dashboard', [
            'patientCount' => auth()->user()->patients()->count(),
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
            'monthRevenue' => $monthRevenue,
            'completedTreatments' => ClinicalRecord::query()
                ->where('provider_id', $providerId)
                ->where('status', ClinicalRecord::STATUS_COMPLETED)
                ->whereMonth('performed_at', now()->month)
                ->whereYear('performed_at', now()->year)
                ->count(),
            'recentPatients' => auth()->user()->patients()->withCount('clinicalRecords')->latest()->limit(4)->get(),
        ]);
    }
}
