<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    private function currentDoctor(Request $request): Doctor
    {
        $doctor = Doctor::where('user_id', $request->user()->id)->first();

        abort_if($doctor === null, 403, 'No doctor profile is linked to this account.');

        return $doctor;
    }

    public function index(Request $request): View
    {
        $doctor = $this->currentDoctor($request);

        $availabilities = Availability::where('doctor_id', $doctor->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('availabilities.index', compact('availabilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $doctor = $this->currentDoctor($request);

        $data = $request->validate([
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $overlaps = Availability::where('doctor_id', $doctor->id)
            ->where('day_of_week', $data['day_of_week'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($overlaps) {
            return back()->withInput()->withErrors([
                'start_time' => 'This time slot overlaps with an existing one on the same day.',
            ]);
        }

        Availability::create([
            'doctor_id' => $doctor->id,
            'day_of_week' => $data['day_of_week'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);

        return redirect()->route('availabilities.index')->with('status', 'Availability added.');
    }

    public function destroy(Request $request, Availability $availability): RedirectResponse
    {
        $doctor = $this->currentDoctor($request);

        abort_if($availability->doctor_id !== $doctor->id, 403);

        $availability->delete();

        return redirect()->route('availabilities.index')->with('status', 'Availability deleted.');
    }
}