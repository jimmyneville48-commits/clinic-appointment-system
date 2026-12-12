<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::with(['user', 'specialty'])
            ->get()
            ->sortBy(fn ($doctor) => $doctor->user->name);

        return view('doctors.index', compact('doctors'));
    }

    public function create(): View
    {
        $specialties = Specialty::orderBy('name')->get();

        return view('doctors.create', compact('specialties'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(8)],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'consultation_duration' => ['required', 'integer', 'min:10', 'max:120'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => User::ROLE_DOCTOR,
                'password' => $data['password'],
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'specialty_id' => $data['specialty_id'],
                'consultation_duration' => $data['consultation_duration'],
            ]);
        });

        return redirect()->route('doctors.index')->with('status', 'Doctor added.');
    }

    public function edit(Doctor $doctor): View
    {
        $specialties = Specialty::orderBy('name')->get();

        return view('doctors.edit', compact('doctor', 'specialties'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($doctor->user_id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', Password::min(8)],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'consultation_duration' => ['required', 'integer', 'min:10', 'max:120'],
        ]);

        DB::transaction(function () use ($data, $doctor) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ];

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $doctor->user->update($userData);

            $doctor->update([
                'specialty_id' => $data['specialty_id'],
                'consultation_duration' => $data['consultation_duration'],
            ]);
        });

        return redirect()->route('doctors.index')->with('status', 'Doctor updated.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        // Deleting the user also deletes the doctor profile (cascade).
        $doctor->user->delete();

        return redirect()->route('doctors.index')->with('status', 'Doctor deleted.');
    }
}