<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="font-extrabold text-2xl text-indigo-600">🎓 ACADEMY</a>
                
                <div class="hidden sm:flex space-x-8">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
                    @hasanyrole('admin|trainer')
                        <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')">Courses</x-nav-link>
                    @endhasanyrole
                    @role('admin')
                        <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">Students</x-nav-link>
                        <x-nav-link :href="route('instructors.index')" :active="request()->routeIs('instructors.*')">Instructors</x-nav-link>
                    @endrole
                </div>
            </div>

            <div class="flex items-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-600 font-bold transition">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>