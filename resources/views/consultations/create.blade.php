<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Consultation report
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="mb-4 text-gray-700">
                    Patient: <strong>{{ $appointment->patient->name }}</strong><br>
                    Date: {{ $appointment->appointment_date->format('Y-m-d') }} at {{ substr($appointment->appointment_time, 0, 5) }}<br>
                    Reason: {{ $appointment->reason ?? '-' }}
                </p>

                <form action="{{ route('doctor.consultations.store', $appointment) }}" method="POST">
                    @csrf

                    <div>
                        <x-input-label for="report" value="Report" />
                        <textarea id="report" name="report" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('report') }}</textarea>
                        <x-input-error :messages="$errors->get('report')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="prescription" value="Prescription (optional)" />
                        <textarea id="prescription" name="prescription" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('prescription') }}</textarea>
                        <x-input-error :messages="$errors->get('prescription')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Save report</x-primary-button>
                        <a href="{{ route('doctor.appointments.index') }}" class="text-gray-600 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>