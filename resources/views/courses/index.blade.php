@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Success Alert --}}
        @if (session('success'))
            <div
                class="flex items-center gap-3 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 p-4 rounded-xl text-emerald-800 dark:text-emerald-400 text-sm shadow-sm">
                <span>✅</span>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Page Header --}}
        <div class="flex items-center justify-between">
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight">Courses List</h3>
            <a href="{{ route('courses.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2.5 rounded-xl transition shadow-sm shadow-blue-600/10 flex items-center gap-2 text-sm">
                Create Course
            </a>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-5 rounded-2xl shadow-sm">
            <form action="{{ route('courses.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">

                {{-- 🔽 Course Name Dropdown --}}
                <div class="flex-1 w-full space-y-1.5">
                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Course
                        Name</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                            <i class="fas fa-book-open text-sm"></i>
                        </span>
                        <select name="search"
                            class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 rounded-xl border border-slate-200 dark:border-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none">
                            <option value="">All Courses</option>
                            @foreach ($courses->unique('course_name') as $course)
                                <option value="{{ $course->course_name }}"
                                    {{ request('search') == $course->course_name ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                        {{-- Custom Down Arrow Icon for styling --}}
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 pointer-events-none">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </div>
                </div>

                {{-- 👨‍🏫 Teacher Name Input Box --}}
                <div class="flex-1 w-full space-y-1.5">
                    <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Filter
                        by Teacher</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                            <i class="fas fa-chalkboard-user text-sm"></i>
                        </span>
                        <input type="text" name="teacher_id" value="{{ request('teacher_id') }}"
                            placeholder="Search by teacher name..."
                            class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 rounded-xl border border-slate-200 dark:border-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>
                </div>

                {{-- ⚡ Action Buttons (Filter + Clear) --}}
                <div class="flex items-center gap-2 w-full md:w-auto shrink-0">
                    <button type="submit" title="Filter"
                        class="flex-1 md:flex-none flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-white w-full md:w-[38px] h-[38px] rounded-xl transition-all shadow-sm">
                        <i class="fas fa-filter text-sm md:mr-0 mr-1.5"></i>
                        <span class="md:hidden text-sm font-medium">Filter</span>
                    </button>

                    @if (request('search') || request('teacher_id'))
                        <a href="{{ route('courses.index') }}" title="Clear All Filters"
                            class="flex-1 md:flex-none flex items-center justify-center bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 w-full md:w-[38px] h-[38px] rounded-xl transition-all border border-slate-200/50 dark:border-slate-700">
                            <i class="fas fa-times text-sm md:mr-0 mr-1.5"></i>
                            <span class="md:hidden text-sm font-medium">Clear</span>
                        </a>
                    @endif
                </div>

            </form>
        </div>

        {{-- Table Section --}}
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/40 border-b border-slate-200/60 dark:border-slate-800">
                            <th
                                class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-16">
                                No</th>
                            <th
                                class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Teacher Name</th>
                            <th
                                class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Course Name</th>
                            <th
                                class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Cover</th>
                            <th
                                class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                Description</th>
                            <th class="px-6 py-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center"
                                width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                        @forelse ($courses as $index => $course)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                                    {{ $courses->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-900 dark:text-white font-medium">
                                    {{ $course->teacher?->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-900 dark:text-white font-semibold">
                                    {{ $course->course_name }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($course->cover_photo)
                                        <img src="{{ url('images/courses/' . $course->cover_photo) }}"
                                            class="w-16 h-10 object-cover rounded-lg shadow-sm border border-slate-100 dark:border-slate-800">
                                    @else
                                        <span
                                            class="text-xs text-slate-400 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-md">No
                                            Cover</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400 max-w-xs truncate">
                                    {{ $course->description ?? 'No description provided.' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('courses.edit', $course->id) }}"
                                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                                            Edit
                                        </a>
                                        <span class="text-slate-200 dark:text-slate-800">|</span>
                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this course?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-sm font-semibold text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-6 py-16 text-center text-sm text-slate-400 dark:text-slate-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-book-open text-2xl text-slate-300 dark:text-slate-700"></i>
                                        <p class="font-medium">No courses found matching your criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination Links --}}
        <div class="px-2">
            {{ $courses->links() }}
        </div>

    </div>
@endsection
