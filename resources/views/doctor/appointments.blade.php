<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My agenda
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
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
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Date</th>
                            <th class="py-2">Time</th>
                            <th class="py-2">Patient</th>
                            <th class="py-2">Phone</th>
                            <th class="py-2">Reason</th>
                            <th class="py-2">Status</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments as $appointment)
                            <tr class="border-b">
                                <td class="py-2">{{ $appointment->appointment_date->format('Y-m-d') }}</td>
                                <td class="py-2">{{ substr($appointment->appointment_time, 0, 5) }}</td>
                                <td class="py-2">{{ $appointment->patient->name }}</td>
                                <td class="py-2">{{ $appointment->patient->phone ?? '-' }}</td>
                                <td class="py-2">{{ $appointment->reason ?? '-' }}</td>
                                <td class="py-2">{{ ucfirst($appointment->status) }}</td>
                                <td class="py-2">
                                    @if ($appointment->status === 'pending')
                                        <form action="{{ route('doctor.appointments.confirm', $appointment) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-700 hover:underline">Confirm</button>
                                        </form>
                                    @endif

                                    @if ($appointment->status === 'confirmed')
                                        <a href="{{ route('doctor.consultations.create', $appointment) }}" class="text-indigo-600 hover:underline">Write report</a>
                                    @endif

                                    @if (in_array($appointment->status, ['pending', 'confirmed']))
                                        <form action="{{ route('doctor.appointments.refuse', $appointment) }}" method="POST" class="inline" onsubmit="return confirm('Refuse this appointment?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="ml-3 text-red-600 hover:underline">Refuse</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-gray-500">No appointments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>