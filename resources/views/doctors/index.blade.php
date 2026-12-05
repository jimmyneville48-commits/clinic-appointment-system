<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Doctors
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <a href="{{ route('doctors.create') }}" class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">Add a doctor</a>
                </div>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Name</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Specialty</th>
                            <th class="py-2">Consultation (min)</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctors as $doctor)
                            <tr class="border-b">
                                <td class="py-2">{{ $doctor->user->name }}</td>
                                <td class="py-2">{{ $doctor->user->email }}</td>
                                <td class="py-2">{{ $doctor->specialty->name }}</td>
                                <td class="py-2">{{ $doctor->consultation_duration }}</td>
                                <td class="py-2">
                                    <a href="{{ route('doctors.edit', $doctor) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" class="inline" onsubmit="return confirm('Delete this doctor and their login account?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-gray-500">No doctors yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>