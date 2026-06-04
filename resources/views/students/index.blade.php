@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl">

        @if (session('success'))
            <div class="mb-4 p-4 text-sm text-green-800 bg-green-50 rounded-lg dark:bg-gray-800 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Students List</h3>
            <a href="{{ route('students.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition shadow">
                Create Student
            </a>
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
                                Gender</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">
                                Address</th>
                            <th class="px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase text-right"
                                width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($students as $student)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $student->id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-950 dark:text-white font-medium">{{ $student->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $student->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $student->phone }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-white font-medium">
                                    {{ $student->gender }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $student->address }}</td>
                                <td class="px-6 py-4 text-sm text-right space-x-2">
                                    <a href="{{ route('students.edit', $student) }}"
                                        class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST"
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
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <div class="text-2xl mb-2">🎓</div>
                                    No students available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
