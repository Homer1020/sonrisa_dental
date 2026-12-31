<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClinicalRecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ServiceController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/iniciar-sesion');
Route::get('/iniciar-sesion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/iniciar-sesion', [AuthController::class, 'login'])->name('login.store');
Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registro', [AuthController::class, 'register'])->name('register.store');

Route::get('/correo/verificar', fn (Request $request) => $request->user()->hasVerifiedEmail()
    ? redirect()->route('dashboard')
    : view('auth.verify-email'))->middleware('auth')->name('verification.notice');
Route::get('/correo/verificar/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect()->route('dashboard')->with('success', 'Tu correo quedó confirmado. Ya puedes usar tu clínica.');
})->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
    Route::post('/correo/verificar', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Te enviamos un nuevo enlace de confirmación.');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::middleware('verified')->group(function () {
        Route::get('/panel', DashboardController::class)->name('dashboard');

        Route::get('/pacientes', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/pacientes/nuevo', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/pacientes', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/pacientes/{patient}/editar', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/pacientes/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::get('/pacientes/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::post('/pacientes/{patient}/historial', [ClinicalRecordController::class, 'store'])->name('patients.records.store');

        Route::get('/citas', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/citas/nueva', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/citas', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::patch('/citas/{appointment}/estado', [AppointmentController::class, 'updateStatus'])->name('appointments.status');

        Route::get('/servicios', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/servicios', [ServiceController::class, 'store'])->name('services.store');
        Route::patch('/servicios/{service}/estado', [ServiceController::class, 'toggle'])->name('services.toggle');
    });
});
