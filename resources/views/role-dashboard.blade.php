@php
    $user = Auth::user();
    $links = [];

    if ($user->isAdmin()) {
        $links[] = ['Specialties', 'specialties.index'];
        $links[] = ['Doctors', 'doctors.index'];
        $links[] = ['All appointments and statistics', 'admin.appointments.index'];
    } elseif ($user->isDoctor()) {
        $links[] = ['My agenda', 'doctor.appointments.index'];
        $links[] = ['My availabilities', 'availabilities.index'];
    } else {
        $links[] = ['My appointments', 'appointments.index'];
        $links[] = ['Book an appointment', 'appointments.create'];
        $links[] = ['My consultation history', 'patient.history'];
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Welcome, {{ Auth::user()->name }}.</p>
                    <p class="mt-2">{{ $message }}</p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @foreach ($links as [$label, $routeName])
                            @if (\Illuminate\Support\Facades\Route::has($routeName))
                                <a href="{{ route($routeName) }}" class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">{{ $label }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>