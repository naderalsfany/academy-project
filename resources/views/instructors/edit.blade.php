<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">Edit Instructor: {{ $instructor->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <form action="{{ route('instructors.update', $instructor->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Full Name</label><input type="text" name="name" value="{{ $instructor->name }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">Email</label><input type="email" name="email" value="{{ $instructor->email }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Phone</label><input type="text" name="phone" value="{{ $instructor->phone }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">Specialization</label><input type="text" name="specialization" value="{{ $instructor->specialization }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">Current Photo</label>
                        <img src="{{ $instructor->photo ? asset('storage/'.$instructor->photo) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->name) }}" class="h-20 w-20 object-cover rounded-full mb-4 shadow-sm">
                        <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-700">
                    </div>

                    <div class="flex justify-end gap-4 pt-6 border-t">
                        <a href="{{ route('instructors.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-8 rounded-lg shadow-lg">Update Instructor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>