<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $appointments = Appointment::with(['doctor.user', 'doctor.specialty'])
            ->where('patient_id', $request->user()->id)
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create(Request $request): View
    {
        $request->validate([
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $doctors = Doctor::with(['user', 'specialty'])
            ->get()
            ->sortBy(fn ($doctor) => $doctor->user->name);

        $selectedDoctor = null;
        $date = $request->query('date');
        $slots = [];

        if ($request->filled('doctor_id') && $date) {
            $selectedDoctor = Doctor::with(['user', 'specialty'])->find($request->query('doctor_id'));
            $slots = $this->freeSlots($selectedDoctor, Carbon::parse($date));
        }

        return view('appointments.create', compact('doctors', 'selectedDoctor', 'date', 'slots'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $doctor = Doctor::findOrFail($data['doctor_id']);

        // The chosen time must be one of the free slots: inside the doctor's
        // availability, in the future, and not already booked.
        $freeSlots = $this->freeSlots($doctor, Carbon::parse($data['appointment_date']));

        if (! in_array($data['appointment_time'], $freeSlots, true)) {
            return redirect()
                ->route('appointments.create', [
                    'doctor_id' => $doctor->id,
                    'date' => $data['appointment_date'],
                ])
                ->with('error', 'This time slot is not available any more. Please choose another one.');
        }

        Appointment::create([
            'patient_id' => $request->user()->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status' => Appointment::STATUS_PENDING,
            'reason' => $data['reason'] ?? null,
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('status', 'Appointment booked. The doctor will confirm it.');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_if($appointment->patient_id !== $request->user()->id, 403);

        if (in_array($appointment->status, [Appointment::STATUS_CANCELLED, Appointment::STATUS_COMPLETED], true)) {
            return redirect()
                ->route('appointments.index')
                ->with('error', 'This appointment can no longer be cancelled.');
        }

        if (now()->addHours(24)->gt($appointment->startsAt())) {
            return redirect()
                ->route('appointments.index')
                ->with('error', 'An appointment can only be cancelled up to 24 hours before it starts.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return redirect()
            ->route('appointments.index')
            ->with('status', 'Appointment cancelled.');
    }

    /**
     * Free time slots (as "H:i" strings) of a doctor on a given date.
     */
    private function freeSlots(Doctor $doctor, Carbon $date): array
    {
        $availabilities = Availability::where('doctor_id', $doctor->id)
            ->where('day_of_week', $date->dayOfWeekIso)
            ->orderBy('start_time')
            ->get();

        $taken = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date->toDateString())
            ->where('status', '!=', Appointment::STATUS_CANCELLED)
            ->pluck('appointment_time')
            ->map(fn ($time) => substr($time, 0, 5))
            ->all();

        $duration = $doctor->consultation_duration;
        $now = now();
        $slots = [];

        foreach ($availabilities as $availability) {
            $start = Carbon::parse($date->toDateString().' '.$availability->start_time);
            $end = Carbon::parse($date->toDateString().' '.$availability->end_time);

            while ($start->copy()->addMinutes($duration)->lte($end)) {
                $time = $start->format('H:i');

                if ($start->gt($now) && ! in_array($time, $taken, true)) {
                    $slots[] = $time;
                }

                $start->addMinutes($duration);
            }
        }

        return $slots;
    }
}