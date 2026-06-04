@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl">

        @if (session('success'))
            <div class="mb-4 p-4 text-sm text-green-800 bg-green-50 rounded-lg dark:bg-gray-800 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Teachers List</h3>
            <a href="{{ route('teachers.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition shadow">
                Create Teacher
            </a>
        </div>

        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 p-5 rounded-2xl shadow-sm mb-6">
            <form action="{{ route('teachers.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                <div class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                            <i class="fas fa-search text-sm"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search teacher name..."
                            class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 rounded-xl border border-slate-200 dark:border-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    </div>

                    <button type="submit" title="Filter"
                        class="flex items-center justify-center bg-slate-800 hover:bg-slate-700 text-white w-[38px] h-[38px] rounded-xl transition-all shadow-sm shrink-0">
                        <i class="fas fa-filter text-sm"></i>
                    </button>

                    @if (request('search') || request('teacher_id'))
                        <a href="{{ route('teachers.index') }}" title="Clear Filter"
                            class="flex items-center justify-center bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 w-[38px] h-[38px] rounded-xl transition-all shrink-0">
                            <i class="fas fa-times text-sm"></i>
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <div
            class="bg-white dark:bg-gray-800 shadow-md rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">No</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Name</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Email
                            </th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Phone
                            </th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">
                                Department</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase text-right"
                                width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($teachers as $teacher)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $teacher->id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-950 dark:text-white font-medium">{{ $teacher->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $teacher->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $teacher->phone }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-white font-medium">
                                    {{ $teacher->department }}
                                </td>
                                <td class="px-6 py-4 text-sm text-right space-x-2">
                                    <a href="{{ route('teachers.edit', $teacher) }}"
                                        class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-medium"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <div class="text-2xl mb-2">👨‍🏫</div>
                                    No teachers available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4 px-2">
            {{ $teachers->links() }}
        </div>
    </div>
@endsection
