<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('لوحة التحكم والإحصائيات العامة') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                
                <div data-aos="zoom-in" class="bg-white rounded-xl shadow-sm p-6 border border-gray-150 transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Active Courses</p>
                            <h3 class="text-3xl font-extrabold text-indigo-600 mt-2">{{ $courses }}</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-lg text-indigo-600 text-2xl">📚</div>
                    </div>
                    <div class="mt-4 border-t pt-2">
                        <a href="{{ route('courses.index') }}" class="text-xs text-indigo-500 hover:text-indigo-700 font-bold flex items-center gap-1">
                            Manage Courses →
                        </a>
                    </div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="100" class="bg-white rounded-xl shadow-sm p-6 border border-gray-150 transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Total Students</p>
                            <h3 class="text-3xl font-extrabold text-green-600 mt-2">{{ $students }}</h3>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg text-green-600 text-2xl">👨‍🎓</div>
                    </div>
                    <div class="mt-4 border-t pt-2">
                        <span class="text-xs text-gray-400 italic">View offline metrics</span>
                    </div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="200" class="bg-white rounded-xl shadow-sm p-6 border border-gray-150 transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Instructors</p>
                            <h3 class="text-3xl font-extrabold text-amber-600 mt-2">{{ $instructors }}</h3>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-lg text-amber-600 text-2xl">👨‍🏫</div>
                    </div>
                    <div class="mt-4 border-t pt-2">
                        <span class="text-xs text-gray-400 italic">View directory</span>
                    </div>
                </div>

                <div data-aos="zoom-in" data-aos-delay="300" class="bg-white rounded-xl shadow-sm p-6 border border-gray-150 transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Archived (Deleted)</p>
                            <h3 class="text-3xl font-extrabold text-red-600 mt-2">{{ $deletedCourses }}</h3>
                        </div>
                        <div class="p-3 bg-red-50 rounded-lg text-red-600 text-2xl">🗑️</div>
                    </div>
                    <div class="mt-4 border-t pt-2">
                        <span class="text-xs text-red-400 font-medium">Soft deletes active</span>
                    </div>
                </div>

            </div>

            <div data-aos="fade-up" data-aos-delay="400" class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-sm p-8 text-white">
                <h4 class="text-xl font-bold mb-2">أهلاً بك مجدداً في لوحة إدارة الأكاديمية! 👋</h4>
                <p class="text-indigo-100 text-sm max-w-2xl">
                    من هنا يمكنك التحكم في كافة عناصر النظام الحالية، استخدام القائمة العلوية الجديدة للانتقال الفوري والمباشر بين إدارة الكورسات والإحصائيات دون عناء.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>