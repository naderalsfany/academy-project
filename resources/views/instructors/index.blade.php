<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Instructors Management</h2>
            <a href="{{ route('instructors.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">+ Add New</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">Photo</th>
                                <th class="px-4 py-3 text-left">Name</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($instructors as $instructor)
                            <tr>
                                <td class="px-4 py-3"><img src="{{ $instructor->photo ? asset('storage/'.$instructor->photo) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->name) }}" class="h-10 w-10 rounded-full"></td>
                                <td class="px-4 py-3 font-medium">{{ $instructor->name }}</td>
                                <td class="px-4 py-3 flex gap-3 relative">
                                    <a href="{{ route('instructors.edit', $instructor->id) }}" class="text-blue-600 font-bold">Edit</a>
                                    <form action="{{ route('instructors.destroy', $instructor->id) }}" method="POST" onsubmit="return confirm('Sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>