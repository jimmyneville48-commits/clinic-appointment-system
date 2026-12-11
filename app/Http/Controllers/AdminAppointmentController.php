<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\View\View;

class AdminAppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Appointment::with(['patient', 'doctor.user', 'doctor.specialty'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->get();

        $counts = $appointments->countBy('status');

        $perDoctor = $appointments->groupBy('doctor_id')->map(fn ($items) => [
            'name' => $items->first()->doctor->user->name,
            'total' => $items->count(),
        ]);

        $perMonth = $appointments
            ->groupBy(fn ($appointment) => $appointment->appointment_date->format('Y-m'))
            ->map(fn ($items) => $items->count())
            ->sortKeys();

        return view('admin.appointments', compact('appointments', 'counts', 'perDoctor', 'perMonth'));
    }
}