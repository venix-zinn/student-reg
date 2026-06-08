@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">

        {{-- Page Header --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('courses.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-white transition-colors">
                ⬅️ Back to List
            </a>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white tracking-tight">Create New Course</h3>
        </div>

        {{-- Form Card --}}
        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/60 dark:border-slate-800">
            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- 👨‍🏫 Select Teacher --}}
                <div class="space-y-1.5">
                    <label for="teacher_id"
                        class="block text-sm font-medium text-slate-700 dark:text-slate-300">Teacher</label>
                    <select name="teacher_id" id="teacher_id" required
                        class="w-full text-sm rounded-xl border-slate-200 dark:border-slate-800 dark:bg-slate-950 text-slate-800 dark:text-slate-100 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                        <option value="">-- Select Teacher --</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                {{-- 📖 Course Name --}}
                <div class="space-y-1.5">
                    <label for="course_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Course
                        Name</label>
                    <input type="text" name="course_name" id="course_name" value="{{ old('course_name') }}" required
                        placeholder="e.g., Web Development with Laravel"
                        class="w-full text-sm rounded-xl border-slate-200 dark:border-slate-800 dark:bg-slate-950 text-slate-800 dark:text-slate-100 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                    @error('course_name')
                        <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                {{-- 🖼️ Cover Photo (Single File) --}}
                <div class="space-y-1.5">
                    <label for="cover_photo" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Cover
                        Photo</label>
                    <input type="file" name="cover_photo" id="cover_photo" accept="image/*"
                        class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200 transition-all">
                    <p class="text-[11px] text-slate-400">Allowed formats: JPG, JPEG, PNG, JFIF (Max: 2MB)</p>
                    @error('cover_photo')
                        <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                {{-- 📝 Description --}}
                <div class="space-y-1.5">
                    <label for="description"
                        class="block text-sm font-medium text-slate-700 dark:text-slate-300">Description</label>
                    <textarea name="description" id="description" rows="4" placeholder="Provide a brief overview of the course..."
                        class="w-full text-sm rounded-xl border-slate-200 dark:border-slate-800 dark:bg-slate-950 text-slate-800 dark:text-slate-100 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                {{-- 📁 Course Files (🌟 Multiple Files Setup) --}}
                <div class="space-y-1.5">
                    <label for="file" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Course
                        Attached Files</label>

                    {{-- 💡 name="file[]" နှင့် multiple ထည့်သွင်းပြင်ဆင်ထားပါတယ် --}}
                    <input type="file" name="file[]" id="file" multiple
                        class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200 transition-all">
                    <p class="text-[11px] text-slate-400">You can select multiple files (PDF, ZIP, Docx, etc.)</p>

                    @error('file')
                        <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                    @error('file.*')
                        <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="flex justify-end pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2.5 rounded-xl transition shadow-sm shadow-blue-600/10">
                        Save Course
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection
