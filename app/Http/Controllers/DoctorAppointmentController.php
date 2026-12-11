<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorAppointmentController extends Controller
{
    private function currentDoctor(Request $request): Doctor
    {
        $doctor = Doctor::where('user_id', $request->user()->id)->first();

        abort_if($doctor === null, 403, 'No doctor profile is linked to this account.');

        return $doctor;
    }

    private function ensureOwnership(Request $request, Appointment $appointment): void
    {
        $doctor = $this->currentDoctor($request);

        abort_if($appointment->doctor_id !== $doctor->id, 403);
    }

    public function index(Request $request): View
    {
        $doctor = $this->currentDoctor($request);

        $appointments = Appointment::with('patient')
            ->where('doctor_id', $doctor->id)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        return view('doctor.appointments', compact('appointments'));
    }

    public function confirm(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->ensureOwnership($request, $appointment);

        if ($appointment->status !== Appointment::STATUS_PENDING) {
            return back()->with('error', 'Only pending appointments can be confirmed.');
        }

        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        return back()->with('status', 'Appointment confirmed.');
    }

    public function refuse(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->ensureOwnership($request, $appointment);

        $refusable = [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED];

        if (! in_array($appointment->status, $refusable, true)) {
            return back()->with('error', 'This appointment can no longer be refused.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return back()->with('status', 'Appointment refused.');
    }
}