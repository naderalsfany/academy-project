<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">Add New Instructor</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-6">
            <div data-aos="fade-up" class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <form action="{{ route('instructors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Full Name</label><input type="text" name="name" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">Email</label><input type="email" name="email" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block font-bold text-gray-700 mb-2">Phone</label><input type="text" name="phone" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                        <div><label class="block font-bold text-gray-700 mb-2">Specialization</label><input type="text" name="specialization" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 shadow-sm"></div>
                    </div>
                    <div><label class="block font-bold text-gray-700 mb-2">Photo</label><input type="file" name="photo" accept="image/*" class="w-full border-gray-300 rounded-lg"></div>
                    
                    <div class="flex justify-end gap-4 pt-6 border-t">
                        <a href="{{ route('instructors.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-8 rounded-lg shadow-lg">Save Instructor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>