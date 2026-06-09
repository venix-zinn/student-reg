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

                    {{-- Teacher Select --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Teacher
                        </label>
                        <select name="teacher_id"
                            class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                            required>
                            <option value="">-- Select Teacher --</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Course Name --}}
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

                    {{-- Cover Photo အပိုင်း (ပုံဟောင်း ပြသခြင်း) --}}
                    <div class="space-y-2">
                        <label for="cover_photo" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Cover
                            Photo</label>

                        @if ($course->cover_photo)
                            @php
                                // 💡 Database ထဲက အပိုပါနေတဲ့ Quotes နဲ့ Slash တွေကို အကုန်အစင် သန့်ရှင်းရေးလုပ်တာပါ
                                $cleanCover = trim($course->cover_photo, '"');
                                $cleanCover = str_replace('\\', '', $cleanCover);

                                // တစ်ခါတည်း သန့်စင်ပြီးသား JSON ဖြစ်နေရင် Decode ထပ်လုပ်ပေးပါတယ်
                                $decoded = json_decode($cleanCover, true);
                                $finalCover = $decoded ?: $cleanCover;
                            @endphp

                            @if (!empty($finalCover))
                                <div
                                    class="mb-3 p-2 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 inline-block">
                                    <p class="text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500 mb-1">Current
                                        Cover</p>

                                    {{-- 📸 ပုံလမ်းကြောင်းမှန်သွားလို့ အခုဆိုရင် ပုံပေါ်လာပါလိမ့်မယ် --}}
                                    <img src="{{ url('images/courses/' . $finalCover) }}"
                                        class="w-24 h-24 object-cover rounded-lg shadow-sm border border-gray-200/60 dark:border-gray-700"
                                        alt="Current Cover"
                                        onerror="this.src='https://placehold.co/100x100?text=File+Not+Found';">
                                </div>
                            @endif
                        @endif

                        <input type="file" name="cover_photo" id="cover_photo" accept="image/*"
                            class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200 transition-all">
                        @error('cover_photo')
                            <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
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

                    {{-- Course Attached Files အပိုင်း --}}
                    <div class="space-y-2">
                        <label for="file" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Course
                            Attached Files</label>

                        @if (!empty($course->file))
                            @php
                                $fileArray = json_decode($course->file, true);
                            @endphp
                            @if (is_array($fileArray) && count($fileArray) > 0)
                                <div class="mb-3 flex flex-col gap-1.5 max-w-md">
                                    <p class="text-[10px] uppercase font-bold text-gray-400 dark:text-gray-500">Current
                                        Files</p>

                                    @foreach ($fileArray as $singleFile)
                                        @php
                                            $cleanName = \Illuminate\Support\Str::after($singleFile, '_');
                                        @endphp
                                        {{-- 💡 ဖိုင်တစ်ခုချင်းစီကို လှမ်းဖျက်ရလွယ်အောင် id နဲ့ တက်ဂ်မှတ်ထားပါတယ် --}}
                                        <div id="file-row-{{ md5($singleFile) }}"
                                            class="flex items-center justify-between p-2.5 bg-gray-50 dark:bg-gray-900/60 border border-gray-200 dark:border-gray-700 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-300">
                                            <div class="flex items-center gap-2 truncate flex-1">
                                                <i class="fas fa-file text-gray-400 dark:text-gray-500 text-sm"></i>
                                                <span class="truncate"
                                                    title="{{ $cleanName }}">{{ $cleanName }}</span>
                                            </div>

                                            {{-- 🗑️ ဒါကတော့ ဖျက်မယ့် အမှိုက်ပုံး Button လေးဖြစ်ပါတယ် --}}
                                            <button type="button"
                                                onclick="deleteAttachedFile('{{ $course->id }}', '{{ $singleFile }}', '{{ md5($singleFile) }}')"
                                                class="text-rose-500 hover:text-rose-700 p-1 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors ml-2"
                                                title="Delete File">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        <input type="file" name="file[]" id="file" multiple
                            class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-800 dark:file:text-slate-200 transition-all">

                        @error('file')
                            <p class="text-xs text-rose-500 mt-1 font-medium">⚠️ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 💡 AJAX ဖြင့် နောက်ကွယ်ကနေ လှမ်းဖျက်ပေးမယ့် JavaScript ကုဒ် --}}
                    <script>
                        function deleteAttachedFile(courseId, filename, rowId) {
                            if (confirm('Are you sure you want to delete this file?')) {
                                // Laravel ရဲ့ CSRF Token ကို ခေါင်းစီးမှာ ထည့်ရပါမယ်
                                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                                    '{{ csrf_token() }}';

                                fetch(`/courses/${courseId}/file/${encodeURIComponent(filename)}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': token,
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json'
                                        }
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            // ဖျက်တာ အောင်မြင်ရင် အဲဒီဖိုင်တန်းလေးကို မျက်စိရှေ့ကနေ ပျောက်အောင် လုပ်လိုက်မယ်
                                            const row = document.getElementById(`file-row-${rowId}`);
                                            if (row) {
                                                row.remove();
                                            }
                                        } else {
                                            alert('Error: ' + data.message);
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        alert('Something went wrong!');
                                    });
                            }
                        }
                    </script>

                    <hr class="border-gray-200 dark:border-gray-700/60 my-6">

                    {{-- Buttons --}}
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('courses.index') }}"
                            class="inline-flex items-center justify-center bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium px-5 py-2.5 rounded-xl text-sm transition-colors shadow-sm">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium px-5 py-2.5 rounded-xl text-sm shadow-sm transition-all transform hover:-translate-y-0.5">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
