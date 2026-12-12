@php
    $statusCards = [
        'Total' => $appointments->count(),
        'Pending' => $counts->get('pending', 0),
        'Confirmed' => $counts->get('confirmed', 0),
        'Cancelled' => $counts->get('cancelled', 0),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            All appointments and statistics
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                @foreach ($statusCards as $label => $value)
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold">{{ $value }}</div>
                        <div class="text-gray-500 text-sm">{{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-3">Appointments per doctor</h3>
                    <table class="w-full text-left">
                        @forelse ($perDoctor as $row)
                            <tr class="border-b">
                                <td class="py-1">{{ $row['name'] }}</td>
                                <td class="py-1">{{ $row['total'] }}</td>
                            </tr>
                        @empty
                            <tr><td class="py-1 text-gray-500">No data yet.</td></tr>
                        @endforelse
                    </table>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-3">Appointments per month</h3>
                    <table class="w-full text-left">
                        @forelse ($perMonth as $month => $total)
                            <tr class="border-b">
                                <td class="py-1">{{ $month }}</td>
                                <td class="py-1">{{ $total }}</td>
                            </tr>
                        @empty
                            <tr><td class="py-1 text-gray-500">No data yet.</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">All appointments</h3>
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Date</th>
                            <th class="py-2">Time</th>
                            <th class="py-2">Patient</th>
                            <th class="py-2">Doctor</th>
                            <th class="py-2">Specialty</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments as $appointment)
                            <tr class="border-b">
                                <td class="py-2">{{ $appointment->appointment_date->format('Y-m-d') }}</td>
                                <td class="py-2">{{ substr($appointment->appointment_time, 0, 5) }}</td>
                                <td class="py-2">{{ $appointment->patient->name }}</td>
                                <td class="py-2">{{ $appointment->doctor->user->name }}</td>
                                <td class="py-2">{{ $appointment->doctor->specialty->name }}</td>
                                <td class="py-2">{{ ucfirst($appointment->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-gray-500">No appointments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>