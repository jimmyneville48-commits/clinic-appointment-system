<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Book an appointment
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-semibold mb-4">1. Choose a doctor and a date</h3>

                <form action="{{ route('appointments.create') }}" method="GET">
                    <div>
                        <x-input-label for="doctor_id" value="Doctor" />
                        <select id="doctor_id" name="doctor_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">Choose a doctor</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" @selected(optional($selectedDoctor)->id === $doctor->id)>
                                    {{ $doctor->user->name }} ({{ $doctor->specialty->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="date" value="Date" />
                        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" min="{{ now()->format('Y-m-d') }}" :value="$date" required />
                    </div>

                    <div class="mt-4">
                        <x-primary-button>Show available times</x-primary-button>
                    </div>
                </form>
            </div>

            @if ($selectedDoctor && $date)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-4">
                        2. Available times with {{ $selectedDoctor->user->name }} on {{ $date }}
                    </h3>

                    @if (count($slots) === 0)
                        <p class="text-gray-500">No free time on this date. Please try another date or another doctor.</p>
                    @else
                        <form action="{{ route('appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                            <input type="hidden" name="appointment_date" value="{{ $date }}">

                            <div class="flex flex-wrap gap-3">
                                @foreach ($slots as $slot)
                                    <label class="inline-flex items-center gap-2 border rounded px-3 py-2">
                                        <input type="radio" name="appointment_time" value="{{ $slot }}" required>
                                        <span>{{ $slot }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('appointment_time')" class="mt-2" />

                            <div class="mt-4">
                                <x-input-label for="reason" value="Reason for the visit (optional)" />
                                <x-text-input id="reason" name="reason" type="text" class="mt-1 block w-full" :value="old('reason')" />
                                <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                            </div>

                            <div class="mt-4 flex items-center gap-4">
                                <x-primary-button>Book this appointment</x-primary-button>
                                <a href="{{ route('appointments.index') }}" class="text-gray-600 hover:underline">Cancel</a>
                            </div>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>