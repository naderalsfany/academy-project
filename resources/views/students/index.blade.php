<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Students Management</h2>
            <a href="{{ route('students.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">+ Add New Student</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-6">
                    <form action="{{ route('students.index') }}" method="GET" class="flex max-w-md gap-2">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm">Search</button>
                    </form>
                </div>

                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                        <thead class="bg-gray-50 text-left">
                            <tr>
                                <th class="px-4 py-3 font-medium text-gray-900">Photo</th>
                                <th class="px-4 py-3 font-medium text-gray-900">Name</th>
                                <th class="px-4 py-3 font-medium text-gray-900">Email</th>
                                <th class="px-4 py-3 font-medium text-gray-900">Phone</th>
                                <th class="px-4 py-3 font-medium text-gray-900">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($students as $student)
                                <tr data-aos="fade-up">
                                    <td class="px-4 py-3">
                                        <img src="{{ $student->photo ? asset('storage/'.$student->photo) : 'https://ui-avatars.com/api/?name='.urlencode($student->name) }}" class="h-10 w-10 object-cover rounded-full shadow-sm">
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $student->name }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $student->email }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $student->phone }}</td>
                                    <td class="px-4 py-3 flex gap-2">
                                        <a href="{{ route('students.edit', $student->id) }}" class="text-blue-600 hover:text-blue-900 font-semibold">Edit</a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-8 text-gray-500">No students found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6">{{ $students->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>