<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">📚 Courses Management</h2>
            
            <div class="flex items-center gap-2">
                @role('admin')
                    <a href="{{ route('courses.export') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm flex items-center gap-2 transition">
                        📊 Export
                    </a>

                    <form action="{{ route('courses.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 mb-0 bg-white p-1 rounded-lg shadow-sm border border-gray-200">
                        @csrf
                        <input type="file" name="file" accept=".zip" required class="block w-48 text-sm text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-1.5 px-4 rounded transition">
                            📥 Import
                        </button>
                    </form>
                @endrole

                @hasanyrole('admin|trainer')
                    <a href="{{ route('courses.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition">
                        + New Course
                    </a>
                @endhasanyrole
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg sm:rounded-xl border border-gray-100 p-6" data-aos="fade-up">
                
                <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 bg-white text-sm">
                        <thead class="bg-gray-50 text-left">
                            <tr>
                                <th class="px-6 py-4 font-bold text-gray-700 uppercase">Image</th>
                                <th class="px-6 py-4 font-bold text-gray-700 uppercase">Title</th>
                                <th class="px-6 py-4 font-bold text-gray-700 uppercase">Price</th>
                                <th class="px-6 py-4 font-bold text-gray-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($courses as $course)
                                <tr class="hover:bg-indigo-50 transition-colors">
                                    {{-- عرض الصورة بشكل صحيح --}}
                                    <td class="px-6 py-4">
                                        @if($course->image)
                                            <img src="{{ asset('storage/' . $course->image) }}" class="h-12 w-12 object-cover rounded-full shadow-sm">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($course->title) }}" class="h-12 w-12 object-cover rounded-full shadow-sm">
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $course->title }}</td>
                                    <td class="px-6 py-4 text-green-600 font-bold">${{ number_format($course->price, 2) }}</td>
                                    
                                    <td class="px-6 py-4 flex gap-4 items-center">
                                        @hasanyrole('admin|trainer')
                                            <a href="{{ route('courses.edit', $course->id) }}" 
                                               class="text-indigo-600 hover:text-indigo-900 font-bold transition">Edit</a>
                                        @endhasanyrole

                                        @role('admin')
                                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="m-0">
                                                @csrf @method('DELETE')
                                                <button type="submit" 
                                                        class="text-red-600 hover:text-red-900 font-bold transition">Delete</button>
                                            </form>
                                        @endrole
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-12 text-gray-500">No data found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>