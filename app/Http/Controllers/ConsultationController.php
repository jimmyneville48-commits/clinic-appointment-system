<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    private function ownAppointment(Request $request, Appointment $appointment): void
    {
        $doctor = Doctor::where('user_id', $request->user()->id)->first();

        abort_if($doctor === null || $appointment->doctor_id !== $doctor->id, 403);
    }

    public function create(Request $request, Appointment $appointment): View|RedirectResponse
    {
        $this->ownAppointment($request, $appointment);

        if ($appointment->status !== Appointment::STATUS_CONFIRMED) {
            return redirect()->route('doctor.appointments.index')
                ->with('error', 'A report can only be written for a confirmed appointment.');
        }

        $appointment->load('patient');

        return view('consultations.create', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->ownAppointment($request, $appointment);

        if ($appointment->status !== Appointment::STATUS_CONFIRMED) {
            return redirect()->route('doctor.appointments.index')
                ->with('error', 'A report can only be written for a confirmed appointment.');
        }

        $data = $request->validate([
            'report' => ['required', 'string', 'max:5000'],
            'prescription' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($appointment, $data) {
            Consultation::create([
                'appointment_id' => $appointment->id,
                'report' => $data['report'],
                'prescription' => $data['prescription'] ?? null,
            ]);

            $appointment->update(['status' => Appointment::STATUS_COMPLETED]);
        });

        return redirect()->route('doctor.appointments.index')->with('status', 'Consultation report saved.');
    }

    public function history(Request $request): View
    {
        $consultations = Consultation::with(['appointment.doctor.user', 'appointment.doctor.specialty'])
            ->whereHas('appointment', fn ($query) => $query->where('patient_id', $request->user()->id))
            ->get()
            ->sortByDesc(fn ($consultation) => $consultation->appointment->appointment_date->format('Y-m-d'));

        return view('consultations.history', compact('consultations'));
    }
}