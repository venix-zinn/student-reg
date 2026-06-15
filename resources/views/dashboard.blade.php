<x-app-layout>
    <div class="py-12 bg-purple-50/20 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @auth
                    @if (auth()->user()->role_id == 1)
                        <div
                            class="group relative bg-white rounded-2xl border border-purple-100 p-6 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-fuchsia-500/10 hover:border-fuchsia-500/30">
                            <div class="flex items-start justify-between">
                                <div class="space-y-2">
                                    <p class="text-xs font-bold text-purple-700 uppercase">Total Users</p>
                                    <h3
                                        class="text-3xl font-bold text-slate-800 transition-colors duration-300 group-hover:text-fuchsia-600">
                                        {{ number_format($userCount) }}
                                    </h3>
                                    <div class="flex items-center text-xs font-medium text-emerald-600 pt-1">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 4.5v15m0-15l6 6m-6-6l-6 6"></path>
                                        </svg>
                                        <span>+{{ $newUsersToday }} New Today</span>
                                    </div>
                                </div>
                                <div
                                    class="p-3 bg-fuchsia-50 text-fuchsia-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth

                <div
                    class="group relative bg-white rounded-2xl border border-purple-100 p-6 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-purple-500/10 hover:border-purple-700/30">
                    <div class="flex items-start justify-between">
                        <div class="space-y-2">
                            <p class="text-xs font-bold text-purple-700 uppercase ">Total Teachers
                            </p>
                            <h3
                                class="text-3xl font-bold text-slate-800 tracking-tight group-hover:text-purple-600 transition-colors duration-300">
                                {{ number_format($activeTeachersCount) }} <span
                                    class="text-xs text-gray-400 font-normal">/ {{ $teacherCount }} Total</span>
                            </h3>
                            <div class="flex items-center text-xs font-medium text-purple-600 pt-1">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 4.5v15m0-15l6 6m-6-6l-6 6"></path>
                                </svg>
                                <span>+{{ $newTeachersThisMonth }} This Month</span>
                            </div>
                        </div>
                        <div
                            class="p-3 bg-purple-50 text-purple-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.26 10.174c-.055-.24-.074-.5-.06-.764a5.5 5.5 0 1 1 10.574-2.28m-4.644 1.977a5.5 5.5 0 0 0-6.501 7.623m9.75-9.6a11.95 11.95 0 0 1 3.218 1.812m-6.515 3.525a11.95 11.95 0 0 0-5.72 4.757m0 0a11.94 11.94 0 0 1 4.298-5.761M13.5 10.5a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm1.5 6a4.875 4.875 0 1 1-9.75 0 4.875 4.875 0 0 1 9.75 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div
                    class="group relative bg-white rounded-2xl border border-purple-100 p-6 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-500/10 hover:border-amber-500/30">
                    <div class="flex items-start justify-between">
                        <div class="space-y-2">
                            <p class="text-xs font-bold text-purple-700 uppercase">Total Courses</p>
                            <h3
                                class="text-3xl font-bold text-slate-800 tracking-tight group-hover:text-amber-600 transition-colors duration-300">
                                {{ number_format($courseCount) }}
                            </h3>
                            <p class="text-xs text-gray-400 font-medium pt-1">Active curriculum packages</p>
                        </div>
                        <div
                            class="p-3 bg-amber-50 text-amber-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div
                    class="group relative bg-white rounded-2xl border border-purple-100 p-6 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/10 hover:border-emerald-500/30">
                    <div class="flex items-start justify-between">
                        <div class="space-y-2">
                            <p class="text-xs font-bold text-purple-700 uppercase ">Total Students
                            </p>
                            <h3
                                class="text-3xl font-bold text-slate-800 tracking-tight group-hover:text-emerald-600 transition-colors duration-300">
                                {{ number_format($activeStudentsCount) }} <span
                                    class="text-xs text-gray-400 font-normal">/ {{ $studentCount }} Total</span>
                            </h3>
                            <div class="flex items-center text-xs font-medium text-emerald-600 pt-1">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 4.5v15m0-15l6 6m-6-6l-6 6"></path>
                                </svg>
                                <span>+{{ $newStudentsThisMonth }} This Month</span>
                            </div>
                        </div>
                        <div
                            class="p-3 bg-emerald-50 text-emerald-500 rounded-xl group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/xl" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.26 10.174c-.055-.24-.074-.5-.06-.764a5.5 5.5 0 1 1 10.574-2.28m-4.644 1.977a5.5 5.5 0 0 0-6.501 7.623m9.75-9.6a11.95 11.95 0 0 1 3.218 1.812m-6.515 3.525a11.95 11.95 0 0 0-5.72 4.757m0 0a11.94 11.94 0 0 1 4.298-5.761M13.5 10.5a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm1.5 6a4.875 4.875 0 1 1-9.75 0 4.875 4.875 0 0 1 9.75 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
</x-app-layout>
