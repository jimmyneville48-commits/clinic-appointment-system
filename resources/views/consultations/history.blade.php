<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My consultation history
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @forelse ($consultations as $consultation)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <p class="font-semibold">
                        {{ $consultation->appointment->appointment_date->format('Y-m-d') }}
                        at {{ substr($consultation->appointment->appointment_time, 0, 5) }}
                        with {{ $consultation->appointment->doctor->user->name }}
                        ({{ $consultation->appointment->doctor->specialty->name }})
                    </p>

                    <h3 class="mt-3 font-semibold text-sm text-gray-500">Report</h3>
                    <p class="whitespace-pre-line">{{ $consultation->report }}</p>

                    @if ($consultation->prescription)
                        <h3 class="mt-3 font-semibold text-sm text-gray-500">Prescription</h3>
                        <p class="whitespace-pre-line">{{ $consultation->prescription }}</p>
                    @endif
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-500">
                    You have no consultation history yet.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>