@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">

        <div class="flex items-center gap-4 mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Create New Teacher</h3>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 border border-gray-200 dark:border-gray-700">
            <form action="{{ route('teachers.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Department
                    </label>

                    <select name="department" id="department"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        required>

                        <option value="">-- Select Department --</option>

                        <option value="FCST"
                            {{ old('department') == 'Faculty of Computer Systems and Technologies (FCST)' ? 'selected' : '' }}>
                            Faculty of Computer Systems and Technologies (FCST)
                        </option>

                        <option value="FCS"
                            {{ old('department') == 'Faculty of Computer Science (FCS)' ? 'selected' : '' }}>
                            Faculty of Computer Science (FCS)
                        </option>

                        <option value="FIS"
                            {{ old('department') == 'Faculty of Information Science (FIS)' ? 'selected' : '' }}>
                            Faculty of Information Science (FIS)
                        </option>

                        <option value="FCM" {{ old('department') == 'Faculty of Computing (FCM)' ? 'selected' : '' }}>
                            Faculty of Computing (FCM)
                        </option>

                        <option value="DL" {{ old('department') == 'Department of Language' ? 'selected' : '' }}>
                            Department of Language
                        </option>

                        <option value="DNS"
                            {{ old('department') == 'Department of Natural Science' ? 'selected' : '' }}>
                            Department of Natural Science
                        </option>

                        <option value="ITSM"
                            {{ old('department') == 'Department of Information Technology Supporting and Maintenance (ITSM)' ? 'selected' : '' }}>
                            Department of Information Technology Supporting and Maintenance (ITSM)
                        </option>

                    </select>
                </div>

                <div class="flex items-center justify-end space-x-3 mt-6">
                    <a class="btn btn-secondary" href="{{ route('teachers.index') }}" role="button">Back</a>
                    <button class="btn btn-primary" type="submit">Save Teacher</button>
                </div>
            </form>
        </div>

    </div>
@endsection
