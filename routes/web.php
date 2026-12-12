<?php

use App\Http\Controllers\AdminAppointmentController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorAppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpecialtyController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// After login, send each user to the dashboard of their role.
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isDoctor()) {
        return redirect()->route('doctor.dashboard');
    }

    return redirect()->route('patient.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('role-dashboard', [
            'title' => 'Admin Dashboard',
            'message' => 'Manage doctors, specialties and appointments, and view statistics.',
        ]);
    })->name('admin.dashboard');

    Route::resource('specialties', SpecialtyController::class)->except('show');
    Route::resource('doctors', DoctorController::class)->except('show');
    Route::get('/admin/appointments', [AdminAppointmentController::class, 'index'])->name('admin.appointments.index');
});

Route::middleware(['auth', 'role:doctor'])->group(function () {
    Route::get('/doctor', function () {
        return view('role-dashboard', [
            'title' => 'Doctor Dashboard',
            'message' => 'View your agenda and write consultation reports.',
        ]);
    })->name('doctor.dashboard');

    Route::resource('availabilities', AvailabilityController::class)->only(['index', 'store', 'destroy']);

    Route::get('/doctor/appointments', [DoctorAppointmentController::class, 'index'])->name('doctor.appointments.index');
    Route::patch('/doctor/appointments/{appointment}/confirm', [DoctorAppointmentController::class, 'confirm'])->name('doctor.appointments.confirm');
    Route::patch('/doctor/appointments/{appointment}/refuse', [DoctorAppointmentController::class, 'refuse'])->name('doctor.appointments.refuse');

    Route::get('/doctor/appointments/{appointment}/report', [ConsultationController::class, 'create'])->name('doctor.consultations.create');
    Route::post('/doctor/appointments/{appointment}/report', [ConsultationController::class, 'store'])->name('doctor.consultations.store');
});

Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/patient', function () {
        return view('role-dashboard', [
            'title' => 'Patient Dashboard',
            'message' => 'Book and manage your appointments.',
        ]);
    })->name('patient.dashboard');

    Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store']);
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    Route::get('/history', [ConsultationController::class, 'history'])->name('patient.history');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';