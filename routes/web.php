<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\DoctorProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SymptomController;

/*
|--------------------------------------------------------------------------
| Welcome Page (LOGIN / REGISTER VISIBLE)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Redirect AFTER LOGIN (ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/redirect', function () {

    $user = auth()->user()->load('role');

    if (!$user->role) {
        Auth::logout();
        return redirect()->route('login')
            ->withErrors('Your role is not assigned.');
    }

    if ($user->role->name === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role->name === 'doctor') {
        return redirect()->route('doctor.dashboard');
    }

    if ($user->role->name === 'patient') {
        return redirect()->route('patient.dashboard');
    }

    Auth::logout();
    return redirect()->route('login')->withErrors('Invalid role.');
})->name('redirect');

/*
|--------------------------------------------------------------------------
| Authenticated Users
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // OLD /dashboard -> redirect safely
    Route::get('/dashboard', function () {
        return redirect()->route('redirect');
    })->name('dashboard');

    // Logout (VISIBLE IN DASHBOARD)
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('welcome');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| Doctor Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:doctor'])->group(function () {

    Route::get('/doctor/dashboard', [DoctorProfileController::class, 'dashboard'])
        ->name('doctor.dashboard');

    Route::get('/doctor/profile', [DoctorProfileController::class, 'edit'])
        ->name('doctor.profile.edit');

    Route::post('/doctor/profile', [DoctorProfileController::class, 'update'])
        ->name('doctor.profile.update');

    Route::get('/doctor/availability', [DoctorProfileController::class, 'availability'])
        ->name('doctor.availability');

    Route::post('/doctor/availability', [DoctorProfileController::class, 'storeAvailability'])
        ->name('doctor.availability.store');

    Route::get('/doctor/appointments', [AppointmentController::class, 'doctorAppointments'])
        ->name('doctor.appointments');

    Route::post('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.updateStatus');
});

/*
|--------------------------------------------------------------------------
| Patient Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:patient'])->group(function () {

    Route::get('/patient/dashboard', [AppointmentController::class, 'patientDashboard'])
        ->name('patient.dashboard');

    Route::get('/appointments/create', [AppointmentController::class, 'create'])
        ->name('appointments.create');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    Route::get('/my-medical-records', [MedicalRecordController::class, 'patientRecords'])
        ->name('medical-records.patient');

    Route::get('/symptom-checker', [SymptomController::class, 'index'])
        ->name('symptom-checker');

    Route::post('/symptom-checker', [SymptomController::class, 'check'])
        ->name('symptom-checker.check');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (LOGIN / REGISTER)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
