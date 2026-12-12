<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit a doctor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('doctors.update', $doctor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Full name" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $doctor->user->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $doctor->user->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="phone" value="Phone (optional)" />
                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $doctor->user->phone)" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password" value="New password (leave empty to keep the current one)" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="specialty_id" value="Specialty" />
                        <select id="specialty_id" name="specialty_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty->id }}" @selected(old('specialty_id', $doctor->specialty_id) == $specialty->id)>{{ $specialty->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('specialty_id')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="consultation_duration" value="Consultation length (minutes)" />
                        <x-text-input id="consultation_duration" name="consultation_duration" type="number" min="10" max="120" class="mt-1 block w-full" :value="old('consultation_duration', $doctor->consultation_duration)" required />
                        <x-input-error :messages="$errors->get('consultation_duration')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('doctors.index') }}" class="text-gray-600 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>