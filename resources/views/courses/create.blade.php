<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800">{{ __('Create New Course') }}</h2>
            <a href="{{ route('courses.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition">Back to List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div data-aos="fade-up" class="bg-white shadow-lg rounded-xl p-8 border border-gray-100">
                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6">
                        <ul class="list-disc pl-5">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Course Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="4" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Price ($)</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-2">Instructor</label>
                            <select name="instructor_id" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                                <option value="">Select Instructor</option>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Start Date</label><input type="date" name="start_date" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">End Date</label><input type="date" name="end_date" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Course Image</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
                        <a href="{{ route('courses.index') }}" class="text-gray-600 hover:text-gray-900 font-semibold px-4 py-2">Cancel</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-8 rounded-lg shadow-lg transition transform hover:scale-105">Save Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>