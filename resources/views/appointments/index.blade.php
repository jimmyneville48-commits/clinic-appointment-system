<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My appointments
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <a href="{{ route('appointments.create') }}" class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">Book an appointment</a>
                </div>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Date</th>
                            <th class="py-2">Time</th>
                            <th class="py-2">Doctor</th>
                            <th class="py-2">Specialty</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments as $appointment)
                            <tr class="border-b">
                                <td class="py-2">{{ $appointment->appointment_date->format('Y-m-d') }}</td>
                                <td class="py-2">{{ substr($appointment->appointment_time, 0, 5) }}</td>
                                <td class="py-2">{{ $appointment->doctor->user->name }}</td>
                                <td class="py-2">{{ $appointment->doctor->specialty->name }}</td>
                                <td class="py-2">{{ ucfirst($appointment->status) }}</td>
                                <td class="py-2">
                                    @if (in_array($appointment->status, ['pending', 'confirmed']))
                                        <form action="{{ route('appointments.cancel', $appointment) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this appointment?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-red-600 hover:underline">Cancel</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-gray-500">You have no appointments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>