<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">Edit Course: {{ $course->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf @method('PUT')

                    <div><label class="block font-bold text-gray-700 mb-2">Course Title</label><input type="text" name="title" value="{{ old('title', $course->title) }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                    <div><label class="block font-bold text-gray-700 mb-2">Description</label><textarea name="description" rows="4" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm">{{ old('description', $course->description) }}</textarea></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Price ($)</label><input type="number" step="0.01" name="price" value="{{ old('price', $course->price) }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">Instructor</label>
                            <select name="instructor_id" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm">
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" {{ $course->instructor_id == $instructor->id ? 'selected' : '' }}>{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Start Date</label><input type="date" name="start_date" value="{{ $course->start_date }}" required class="w-full rounded-lg border-gray-300 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">End Date</label><input type="date" name="end_date" value="{{ $course->end_date }}" required class="w-full rounded-lg border-gray-300 shadow-sm"></div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Course Image</label>
                        @if($course->image)
                            <img src="{{ asset('storage/'.$course->image) }}" class="h-24 w-40 object-cover rounded-lg mb-4 shadow-sm">
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700">
                    </div>

                    <div class="flex justify-end gap-4 pt-6 border-t">
                        <a href="{{ route('courses.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-8 rounded-lg shadow-lg">Update Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>