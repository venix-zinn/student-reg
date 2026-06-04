@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Edit User Profile</h1>
        </div>

        <div
            class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-2xl shadow-sm overflow-hidden">

            <div class="p-6 sm:p-8">
                <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Name
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="text" name="name"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('name', $user->name) }}" required placeholder="e.g. Daw Aye Aye">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Role
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <select name="role_id" id="role_id"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">--Select a role--</option>

                                @foreach ($roles->unique('role_name') as $role)
                                    <option value="{{ $role->id }}"
                                        {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                        {{ $role->role_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Email
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="email" name="email"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('email', $user->email) }}" required placeholder="user@example.com">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Password
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="password" name="password"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('password', $user->password) }}">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Confirm Password
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <input type="password" name="password_confirmation"
                                class="block w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all text-sm"
                                value="{{ old('password_confirmation', $user->password_confirmation) }}">
                        </div>
                    </div>

                    <hr class="border-gray-200 dark:border-gray-700/60 my-6">

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('users.index') }}"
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
