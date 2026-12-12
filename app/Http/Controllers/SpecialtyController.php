<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SpecialtyController extends Controller
{
    public function index(): View
    {
        $specialties = Specialty::orderBy('name')->get();

        return view('specialties.index', compact('specialties'));
    }

    public function create(): View
    {
        return view('specialties.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:specialties,name'],
        ]);

        Specialty::create($data);

        return redirect()->route('specialties.index')->with('status', 'Specialty added.');
    }

    public function edit(Specialty $specialty): View
    {
        return view('specialties.edit', compact('specialty'));
    }

    public function update(Request $request, Specialty $specialty): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('specialties', 'name')->ignore($specialty->id),
            ],
        ]);

        $specialty->update($data);

        return redirect()->route('specialties.index')->with('status', 'Specialty updated.');
    }

    public function destroy(Specialty $specialty): RedirectResponse
    {
        if (Doctor::where('specialty_id', $specialty->id)->exists()) {
            return redirect()->route('specialties.index')
                ->with('error', 'This specialty cannot be deleted because doctors are linked to it.');
        }

        $specialty->delete();

        return redirect()->route('specialties.index')->with('status', 'Specialty deleted.');
    }
}