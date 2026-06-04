@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">

        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('courses.index') }}"
                class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">
                ⬅️ Back
            </a>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Create New Course</h3>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 border border-gray-200 dark:border-gray-700">
            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <select name="teacher_id" class="form-control" required>
                    <option value="">-- Select Teacher --</option>

                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>

                <div>
                    <label for="course_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Course
                        Name</label>
                    <input type="text" name="course_name" id="course_name" value="{{ old('course_name') }}" required
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Cover Photo</label>
                    <input type="file" name="cover_photo" class="form-control">
                </div>

                <div>
                    <label for="description"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2 rounded-lg transition shadow">
                        Save Course
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
