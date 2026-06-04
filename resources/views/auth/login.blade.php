<x-guest-layout>
    <div
        class="min-h-[80vh] flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 bg-gray-50/50 rounded-2xl p-6 sm:p-10">

        <div
            class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-gray-100 p-8 sm:p-10 transition-all duration-300 hover:shadow-2xl">

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email Address')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2" />

                    <x-text-input id="email"
                        class="w-full px-4 py-3 bg-gray-50/50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 text-sm transition-all focus:outline-none focus:border-[#ff4d4d] focus:bg-white focus:ring-4 focus:ring-[#ff4d4d]/10 shadow-none block mt-1"
                        type="email" name="email" :value="old('email')" required autofocus
                        placeholder="name@example.com" autocomplete="username" />

                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-500 font-medium" />
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <x-input-label for="password" :value="__('Password')"
                            class="block text-xs font-semibold text-gray-700 uppercase tracking-wider" />

                        @if (Route::has('password.request'))
                            <a class="text-xs font-medium text-[#ff4d4d] hover:text-[#e64040] hover:underline transition-colors focus:outline-none"
                                href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <x-text-input id="password"
                        class="w-full px-4 py-3 bg-gray-50/50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 text-sm transition-all focus:outline-none focus:border-[#ff4d4d] focus:bg-white focus:ring-4 focus:ring-[#ff4d4d]/10 shadow-none block mt-1"
                        type="password" name="password" required placeholder="••••••••"
                        autocomplete="current-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-500 font-medium" />
                </div>

                <div class="flex items-center">
                    <label for="remember_me" class="inline-flex items-center select-none cursor-pointer">
                        <input id="remember_me" type="checkbox"
                            class="h-4 w-4 text-[#ff4d4d] border-gray-300 rounded focus:ring-[#ff4d4d] dark:focus:ring-[#ff4d4d] dark:bg-white dark:border-gray-300 transition-colors cursor-pointer"
                            name="remember">
                        <span class="ms-2.5 block text-sm text-gray-600 font-medium">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center items-center bg-[#ff4d4d] hover:bg-[#e64040] text-white font-semibold tracking-wide py-3.5 px-4 rounded-xl text-sm shadow-md shadow-[#ff4d4d]/20 hover:shadow-lg hover:shadow-[#ff4d4d]/30 transition-all transform active:scale-[0.98] duration-150 cursor-pointer">
                        {{ __('Log in') }}
                    </button>
                </div>
            </form>

            @if (Route::has('register'))
                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500">
                        Don't have an account?
                        <a href="{{ route('register') }}"
                            class="font-semibold text-[#ff4d4d] hover:text-[#e64040] hover:underline transition-colors">
                            Register here
                        </a>
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-guest-layout>
