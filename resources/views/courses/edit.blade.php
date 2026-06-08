@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Edit Course</h1>
        </div>

        <div
            class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-2xl shadow-sm overflow-hidden">

            <div class="p-6 sm:p-8">
                <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <select name="teacher_id" class="form-control" required>
                            <option value="">-- Select Teacher --</option>

                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Course Name
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="text" name="course_name"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('course_name', $course->course_name) }}" required
                                placeholder="e.g. Daw Aye Aye">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="cover_photo" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Cover
                            Photo</label>
                        <input type="file" name="cover_photo" id="cover_photo" accept="image/*"
                            class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200 transition-all">
                        @error('cover_photo')
                            <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Description
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="text" name="description"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('description', $course->description) }}"
                                placeholder="Enter course description">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="file" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Course
                            Attached Files</label>

                        <input type="file" name="file[]" id="file" multiple
                            class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200 transition-all">

                        @error('file')
                            <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                        @enderror
                    </div>

                    <hr class="border-gray-200 dark:border-gray-700/60 my-6">

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('courses.index') }}"
                            class="inline-flex items-center justify-center bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium px-5 py-2.5 rounded-xl text-sm transition-colors shadow-sm">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-black bg:blue font-medium px-5 py-2.5 rounded-xl text-sm shadow-sm transition-all transform hover:-translate-y-0.5">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
