@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Edit Teacher Profile</h1>
        </div>

        <div
            class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Full Name</label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="text" name="name"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border @error('name') border-rose-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('name', $teacher->name) }}" required placeholder="e.g. Daw Aye Aye">
                        </div>
                        @error('name')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Email Address</label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="email" name="email"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border @error('email') border-rose-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('email', $teacher->email) }}" required placeholder="teacher@example.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Phone</label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="text" name="phone"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border @error('phone') border-rose-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('phone', $teacher->phone) }}" required placeholder="e.g. 09123456789">
                        </div>
                        @error('phone')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Department</label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="text" name="department"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border @error('department') border-rose-500 @else border-gray-200 dark:border-gray-700 @enderror rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('department', $teacher->department) }}" required
                                placeholder="e.g. Computer Science">
                        </div>
                        @error('department')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <hr class="border-gray-200 dark:border-gray-700/60 my-6">

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('teachers.index') }}"
                            class="inline-flex items-center justify-center bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium px-5 py-2.5 rounded-xl text-sm transition-colors shadow-sm">
                            Cancel
                        </a>
                        {{-- 💡 Button ဒီဇိုင်းထဲက text-black bg:blue အရှုပ်အထွေးကို ဖယ်ရှားပြီး text-white စာလုံးအဖြူ ပြောင်းပေးထားပါတယ် --}}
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
